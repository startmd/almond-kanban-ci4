<?php

namespace App\Controllers\Files;

use App\Controllers\BaseController;
use App\Models\AttachmentModel;
use App\Models\ProjectModel;
use App\Services\FileService;
use App\Services\ActivityService;

class FilesController extends BaseController
{
    protected $attachmentModel;
    protected $projectModel;
    protected $fileService;
    protected $activityService;

    public function __construct()
    {
        $this->attachmentModel = new AttachmentModel();
        $this->projectModel = new ProjectModel();
        $this->fileService = new FileService();
        $this->activityService = new ActivityService();
    }

    public function index()
    {
        $userId = user_id();
        $projectId = $this->request->getGet('project');
        $type = $this->request->getGet('type') ?? 'all';

        $query = $this->attachmentModel->where('user_id', $userId);

        if ($projectId) {
            $query = $query->where('attachable_id', $projectId);
        }

        if ($type === 'projects') {
            $query = $query->where('attachable_type', 'App\Models\Project');
        } elseif ($type === 'tasks') {
            $query = $query->where('attachable_type', 'App\Models\Task');
        }

        $attachments = $query->orderBy('created_at', 'DESC')->findAll();

        // Enrich with parent info
        foreach ($attachments as &$attachment) {
            if ($attachment['attachable_type'] === 'App\Models\Project') {
                $attachment['parent'] = $this->projectModel->find($attachment['attachable_id']);
                $attachment['parent_type'] = 'Project';
                $attachment['parent_link'] = site_url('kanban/' . $attachment['attachable_id']);
            }
        }

        $projects = $this->projectModel->where('user_id', $userId)->findAll();

        return view('files/index', [
            'title' => 'Files',
            'attachments' => $attachments,
            'projects' => $projects,
            'currentProject' => $projectId ? $this->projectModel->find($projectId) : null
        ]);
    }

    public function upload()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $file = $this->request->getFile('file');
        $attachableType = $this->request->getPost('attachable_type');
        $attachableId = $this->request->getPost('attachable_id');

        if (!$file || !$file->isValid()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'No file uploaded']);
        }

        if (!$attachableType || !$attachableId) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Missing attachment context']);
        }

        // Verify ownership
        if ($attachableType === 'App\Models\Project') {
            $project = $this->projectModel->where('id', $attachableId)->where('user_id', user_id())->first();
            if (!$project) {
                return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
            }
        }

        // Allowed types based on context
        $allowedTypes = [
            'image/jpg', 'image/jpeg', 'image/png', 'image/gif', 'image/webp',
            'application/pdf', 'application/zip', 'application/x-zip-compressed',
            'text/plain', 'text/csv', 'application/json'
        ];

        $maxSize = 10240; // 10MB

        // Determine upload directory based on context
        if ($attachableType === 'App\Models\Project') {
            $uploadDir = 'projects/' . $attachableId . '/attachments';
        } else {
            // Task context
            $task = (new \App\Models\TaskModel())->find($attachableId);
            $column = (new \App\Models\ColumnModel())->find($task['column_id']);
            $uploadDir = 'projects/' . $column['project_id'] . '/tasks/' . $attachableId;
        }

        $uploadResult = $this->fileService->upload($file, $uploadDir, $allowedTypes, $maxSize);

        if (!$uploadResult['success']) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => $uploadResult['error']]);
        }

        $fileName = $file->getName();
        $attachmentId = $this->attachmentModel->insert([
            'user_id' => user_id(),
            'attachable_type' => $attachableType,
            'attachable_id' => $attachableId,
            'file_path' => $uploadResult['path'],
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize()
        ]);

        $this->activityService->logFileUploaded($attachmentId, $fileName);

        return $this->response->setJSON([
            'success' => true,
            'attachment_id' => $attachmentId,
            'file_name' => $fileName,
            'file_path' => $uploadResult['path']
        ]);
    }

    public function download($id)
    {
        $userId = user_id();
        
        $attachment = $this->attachmentModel->find($id);
        
        if (!$attachment || $attachment['user_id'] !== $userId) {
            return redirect()->to('/files')->with('error', 'File not found');
        }

        $filePath = ROOTPATH . 'public/uploads/' . $attachment['file_path'];
        
        if (!file_exists($filePath)) {
            return redirect()->to('/files')->with('error', 'File not found on server');
        }

        return $this->response->download($filePath, $attachment['file_name']);
    }

    public function delete($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $userId = user_id();
        
        $attachment = $this->attachmentModel->find($id);
        
        if (!$attachment || $attachment['user_id'] !== $userId) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'error' => 'File not found']);
        }

        // Delete physical file
        $this->fileService->delete($attachment['file_path']);

        // Delete database record
        $this->activityService->logFileDeleted($id, $attachment['file_name']);
        $this->attachmentModel->delete($id);

        return $this->response->setJSON(['success' => true]);
    }
}
