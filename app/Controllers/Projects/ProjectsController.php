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
            'title' => 'New Project'
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'title' => 'required|min_length[3]|max_length[150]',
            'description' => 'required|min_length[10]',
            'logo' => 'uploaded[logo]|max_size[logo,2048]|mime_in[logo,image/jpg,image/jpeg,image/png]',
            'favicon' => 'uploaded[favicon]|max_size[favicon,512]|mime_in[favicon,image/jpg,image/jpeg,image/png,image/x-icon]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Please check the required fields')
                ->with('errors', $this->validator->getErrors());
        }

        $logoFile = $this->request->getFile('logo');
        $faviconFile = $this->request->getFile('favicon');

        $logoResult = $this->fileService->upload($logoFile, 'projects/logos', ['image/jpg', 'image/jpeg', 'image/png'], 2048);
        $faviconResult = $this->fileService->upload($faviconFile, 'projects/favicons', ['image/jpg', 'image/jpeg', 'image/png', 'image/x-icon'], 512);

        if (!$logoResult['success'] || !$faviconResult['success']) {
            return redirect()->back()->withInput()->with('error', 'File upload failed');
        }

        $userId = user_id();
        
        $projectName = $this->request->getPost('name');
        $projectId = $this->projectModel->insert([
            'user_id' => $userId,
            'name' => $projectName,
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'logo_path' => $logoResult['path'],
            'favicon_path' => $faviconResult['path'],
            'readme_content' => $this->request->getPost('readme'),
            'demo_link' => $this->request->getPost('demo_link'),
            'progress_score' => 50
        ]);

        // Handle optional files
        $extraData = [];

        $coverFile = $this->request->getFile('cover');
        if ($coverFile && $coverFile->isValid()) {
            $coverResult = $this->fileService->upload($coverFile, 'projects/covers', ['image/jpg', 'image/jpeg', 'image/png'], 2048);
            if ($coverResult['success']) {
                $extraData['cover_image_path'] = $coverResult['path'];
            }
        }

        $landingFile = $this->request->getFile('landing_zip');
        if ($landingFile && $landingFile->isValid()) {
            $landingResult = $this->fileService->upload($landingFile, 'projects/zips', ['application/zip', 'application/x-zip-compressed'], 10240);
            if ($landingResult['success']) {
                $extraData['landing_zip_path'] = $landingResult['path'];
            }
        }

        $docFile = $this->request->getFile('doc_zip');
        if ($docFile && $docFile->isValid()) {
            $docResult = $this->fileService->upload($docFile, 'projects/zips', ['application/zip', 'application/x-zip-compressed'], 10240);
            if ($docResult['success']) {
                $extraData['doc_zip_path'] = $docResult['path'];
            }
        }

        if (!empty($extraData)) {
            $this->projectModel->update($projectId, $extraData);
        }

        // Recalculate progress
        $project = $this->projectModel->find($projectId);
        $progress = $this->progressService->calculateProgress($project);
        $this->projectModel->update($projectId, ['progress_score' => $progress]);

        $this->activityService->logProjectCreated($projectId, $projectName);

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
        
        $project = $this->projectModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found');
        }

        $progress = $this->progressService->calculateProgress($project);

        return view('projects/edit', [
            'title' => 'Edit Project',
            'project' => $project,
            'progress' => $progress
        ]);
    }

    public function update($id)
    {
        $userId = user_id();
        
        $project = $this->projectModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found');
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'title' => 'required|min_length[3]|max_length[150]',
            'description' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Please check the required fields')
                ->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name' => $this->request->getPost('name'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'readme_content' => $this->request->getPost('readme'),
            'demo_link' => $this->request->getPost('demo_link')
        ];

        // Handle Cover Image (delete old if new uploaded)
        $coverFile = $this->request->getFile('cover');
        if ($coverFile && $coverFile->isValid()) {
            // Delete old cover
            if (!empty($project['cover_image_path'])) {
                $this->fileService->delete($project['cover_image_path']);
            }
            $coverResult = $this->fileService->upload($coverFile, 'projects/covers', ['image/jpg', 'image/jpeg', 'image/png'], 2048);
            if ($coverResult['success']) {
                $updateData['cover_image_path'] = $coverResult['path'];
            }
        }

        // Handle Landing ZIP (delete old if new uploaded)
        $landingFile = $this->request->getFile('landing_zip');
        if ($landingFile && $landingFile->isValid()) {
            if (!empty($project['landing_zip_path'])) {
                $this->fileService->delete($project['landing_zip_path']);
            }
            $landingResult = $this->fileService->upload($landingFile, 'projects/zips', ['application/zip', 'application/x-zip-compressed'], 10240);
            if ($landingResult['success']) {
                $updateData['landing_zip_path'] = $landingResult['path'];
            }
        }

        // Handle Doc ZIP (delete old if new uploaded)
        $docFile = $this->request->getFile('doc_zip');
        if ($docFile && $docFile->isValid()) {
            if (!empty($project['doc_zip_path'])) {
                $this->fileService->delete($project['doc_zip_path']);
            }
            $docResult = $this->fileService->upload($docFile, 'projects/zips', ['application/zip', 'application/x-zip-compressed'], 10240);
            if ($docResult['success']) {
                $updateData['doc_zip_path'] = $docResult['path'];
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
        
        $project = $this->projectModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found');
        }

        // Delete all project files
        $filesToDelete = [
            $project['logo_path'],
            $project['favicon_path'],
            $project['cover_image_path'],
            $project['landing_zip_path'],
            $project['doc_zip_path']
        ];

        foreach ($filesToDelete as $filePath) {
            if (!empty($filePath)) {
                $this->fileService->delete($filePath);
            }
        }

        // Delete project (cascade will delete columns, tasks, attachments)
        $projectName = $project['name'];
        $this->projectModel->delete($id);
        $this->activityService->logProjectDeleted($id, $projectName);

        return redirect()->to('/projects')->with('success', 'Project deleted successfully!');
    }
}
