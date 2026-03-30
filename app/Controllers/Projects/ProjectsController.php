<?php

namespace App\Controllers\Projects;

use App\Controllers\BaseController;
use App\Models\ProjectModel;
use App\Models\ColumnModel;
use App\Services\ProgressService;
use App\Services\FileService;
use App\Services\ActivityService;

class ProjectsController extends BaseController
{
    protected $projectModel;
    protected $columnModel;
    protected $progressService;
    protected $fileService;
    protected $activityService;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        $this->columnModel = new ColumnModel();
        $this->progressService = new ProgressService();
        $this->fileService = new FileService();
        $this->activityService = new ActivityService();
    }

    public function index()
    {
        $userId = user_id();
        $projects = $this->projectModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('projects/index', [
            'title' => 'Projects',
            'projects' => $projects
        ]);
    }

    public function create()
    {
        return view('projects/create', [
            'title' => 'New Project',
            'dynamicFields' => $this->progressService->getDynamicFields()
        ]);
    }

    public function store()
    {
        $dynamicFields = $this->progressService->getDynamicFields();
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'excerpt' => 'required|min_length[3]|max_length[150]',
            'logo' => 'uploaded[logo]|max_size[logo,5120]|mime_in[logo,image/jpg,image/jpeg,image/png]',
            'favicon' => 'permit_empty|max_size[favicon,2048]|mime_in[favicon,image/jpg,image/jpeg,image/png,image/x-icon,image/vnd.microsoft.icon]'
        ];

        // Add dynamic rules
        foreach ($dynamicFields as $field) {
            if ($field['type'] !== 'file') {
                $rules[$field['name']] = $field['validation'];
            } else {
                // File validation in CodeIgniter needs specific handling if not uploaded
                if (strpos($field['validation'], 'required') !== false) {
                    $rules[$field['name']] = 'uploaded[' . $field['name'] . ']|' . $field['validation'];
                } else {
                    $rules[$field['name']] = 'permit_empty|' . $field['validation'];
                }
            }
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Please check the required fields')
                ->with('errors', $this->validator->getErrors());
        }

        $userId = user_id();
        $projectName = $this->request->getPost('name');

        $projectData = [
            'user_id' => $userId,
            'name' => $projectName,
            'excerpt' => $this->request->getPost('excerpt'),
            'progress_score' => 0
        ];

        // Process Dynamic Fields (text/url only first)
        $mapping = [
            'cover' => 'cover_image_path',
            'landing_zip' => 'landing_zip_path',
            'doc_zip' => 'doc_zip_path',
            'readme' => 'readme_content',
            'demo_link' => 'demo_link',
            'description' => 'description'
        ];

        foreach ($dynamicFields as $field) {
            $dbKey = $mapping[$field['name']] ?? $field['name'];
            if ($field['type'] !== 'file') {
                $projectData[$dbKey] = $this->request->getPost($field['name']);
            }
        }

        $projectId = $this->projectModel->insert($projectData);
        $updateData = [];

        // Handle Fixed Files
        $logoFile = $this->request->getFile('logo');
        if ($logoFile && $logoFile->isValid()) {
            $logoResult = $this->fileService->upload($logoFile, 'projects/' . $projectId, ['image/jpg', 'image/jpeg', 'image/png'], 5120);
            if ($logoResult['success']) {
                $updateData['logo_path'] = $logoResult['path'];
            }
        }
        
        $faviconFile = $this->request->getFile('favicon');
        if ($faviconFile && $faviconFile->isValid()) {
            $faviconResult = $this->fileService->upload($faviconFile, 'projects/' . $projectId, ['image/jpg', 'image/jpeg', 'image/png', 'image/x-icon', 'image/vnd.microsoft.icon'], 2048);
            if ($faviconResult['success']) {
                $updateData['favicon_path'] = $faviconResult['path'];
            }
        }

        // Handle Dynamic Files
        foreach ($dynamicFields as $field) {
            $dbKey = $mapping[$field['name']] ?? $field['name'];
            
            if ($field['type'] === 'file') {
                $file = $this->request->getFile($field['name']);
                if ($file && $file->isValid()) {
                    $upload = $this->fileService->upload($file, 'projects/' . $projectId);
                    if ($upload['success']) {
                        $updateData[$dbKey] = $upload['path'];
                    }
                }
            }
        }

        if (!empty($updateData)) {
            $this->projectModel->update($projectId, $updateData);
        }

        // Calculate initial progress
        $project = $this->projectModel->find($projectId);
        $progress = $this->progressService->calculateProgress($project);
        $this->projectModel->update($projectId, ['progress_score' => $progress]);

        $this->activityService->logProjectCreated($projectId, $projectName);

        // Create Default Columns
        $columns = [
            ['title' => 'Waiting for Approval', 'color_class' => 'bg-yellow-50', 'sort_order' => 1],
            ['title' => 'Pending', 'color_class' => 'bg-gray-50', 'sort_order' => 2],
            ['title' => 'In Progress', 'color_class' => 'bg-blue-50', 'sort_order' => 3],
            ['title' => 'Testing', 'color_class' => 'bg-purple-50', 'sort_order' => 4],
            ['title' => 'Completed', 'color_class' => 'bg-green-50', 'sort_order' => 5]
        ];

        foreach ($columns as $column) {
            $this->columnModel->insert([
                'project_id' => $projectId,
                'title' => $column['title'],
                'color_class' => $column['color_class'],
                'sort_order' => $column['sort_order']
            ]);
        }

        return redirect()->to('/projects')->with('success', 'Project created successfully!');
    }

    public function edit($id)
    {
        $userId = user_id();
        $project = $this->projectModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found');
        }

        return view('projects/edit', [
            'title' => 'Edit Project',
            'project' => $project,
            'progress' => $this->progressService->calculateProgress($project),
            'dynamicFields' => $this->progressService->getDynamicFields()
        ]);
    }

    public function update($id)
    {
        $userId = user_id();
        $project = $this->projectModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found');
        }

        $dynamicFields = $this->progressService->getDynamicFields();
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'excerpt' => 'required|min_length[3]|max_length[150]',
            'logo' => 'permit_empty|max_size[logo,5120]|mime_in[logo,image/jpg,image/jpeg,image/png]',
            'favicon' => 'permit_empty|max_size[favicon,2048]|mime_in[favicon,image/jpg,image/jpeg,image/png,image/x-icon,image/vnd.microsoft.icon]'
        ];

        foreach ($dynamicFields as $field) {
            if ($field['type'] !== 'file') {
                $rules[$field['name']] = $field['validation'];
            } else {
                $rules[$field['name']] = 'permit_empty|' . $field['validation'];
            }
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Please check the required fields')
                ->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name' => $this->request->getPost('name'),
            'excerpt' => $this->request->getPost('excerpt')
        ];

        // Handle Fixed Files
        $logoFile = $this->request->getFile('logo');
        if ($logoFile && $logoFile->isValid()) {
            if (!empty($project['logo_path'])) $this->fileService->delete($project['logo_path']);
            $logoResult = $this->fileService->upload($logoFile, 'projects/' . $id);
            if ($logoResult['success']) $updateData['logo_path'] = $logoResult['path'];
        }

        $faviconFile = $this->request->getFile('favicon');
        if ($faviconFile && $faviconFile->isValid()) {
            if (!empty($project['favicon_path'])) $this->fileService->delete($project['favicon_path']);
            $faviconResult = $this->fileService->upload($faviconFile, 'projects/' . $id);
            if ($faviconResult['success']) $updateData['favicon_path'] = $faviconResult['path'];
        }

        // Handle Dynamic Fields
        $mapping = [
            'cover' => 'cover_image_path',
            'landing_zip' => 'landing_zip_path',
            'doc_zip' => 'doc_zip_path',
            'readme' => 'readme_content',
            'demo_link' => 'demo_link',
            'description' => 'description'
        ];

        foreach ($dynamicFields as $field) {
            $dbKey = $mapping[$field['name']] ?? $field['name'];
            
            if ($field['type'] === 'file') {
                $file = $this->request->getFile($field['name']);
                if ($file && $file->isValid()) {
                    if (!empty($project[$dbKey])) $this->fileService->delete($project[$dbKey]);
                    $upload = $this->fileService->upload($file, 'projects/' . $id);
                    if ($upload['success']) {
                        $updateData[$dbKey] = $upload['path'];
                    }
                }
            } else {
                $updateData[$dbKey] = $this->request->getPost($field['name']);
            }
        }

        $this->projectModel->update($id, $updateData);
        $this->activityService->logProjectUpdated($id, $project['name']);

        // Recalculate progress
        $updatedProject = $this->projectModel->find($id);
        $progress = $this->progressService->calculateProgress($updatedProject);
        $this->projectModel->update($id, ['progress_score' => $progress]);

        return redirect()->to('/projects/' . $id . '/edit')->with('success', 'Project updated successfully!');
    }

    public function delete($id)
    {
        $userId = user_id();
        $project = $this->projectModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found');
        }

        // Delete the entire project directory (logos, zips, covers, attachments)
        $this->fileService->deleteDirectory('projects/' . $id);

        $projectName = $project['name'];
        $this->projectModel->delete($id);
        $this->activityService->logProjectDeleted($id, $projectName);

        return redirect()->to('/projects')->with('success', 'Project deleted successfully!');
    }
}
