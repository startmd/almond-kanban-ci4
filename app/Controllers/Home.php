<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use App\Models\TaskModel;

class Home extends BaseController
{
    public function index()
    {
        $projectModel = new ProjectModel();
        $taskModel = new TaskModel();
        $userId = user_id();

        // Get user's projects
        $projects = $projectModel->where('user_id', $userId)->findAll();

        // Calculate stats
        $stats = [
            'total' => count($projects),
            'in_progress' => 0,
            'completed' => 0,
            'pending_tasks' => 0
        ];

        foreach ($projects as $project) {
            if ($project['progress_score'] >= 100) {
                $stats['completed']++;
            } elseif ($project['progress_score'] > 0) {
                $stats['in_progress']++;
            }
        }

        // Get pending tasks count
        $stats['pending_tasks'] = $taskModel
            ->select('tasks.*')
            ->join('kanban_columns', 'kanban_columns.id = tasks.column_id')
            ->join('projects', 'projects.id = kanban_columns.project_id')
            ->where('projects.user_id', $userId)
            ->where('kanban_columns.title !=', 'Completed')
            ->countAllResults();

        $data = [
            'title' => 'Dashboard',
            'projects' => $projects,
            'stats' => $stats
        ];

        return view('dashboard/index', $data);
    }

    public function createTestUser()
    {
        $userModel = new \App\Models\UserModel();
        $authService = new \App\Services\AuthService();

        $email = 'admin@almond.com';
        $password = 'password';

        $exists = $userModel->where('email', $email)->first();

        if ($exists) {
            return "✅ Test user already exists!<br><br>Email: admin@almond.com<br>Password: password<br><br><a href='/login'>Go to Login</a>";
        }

        $avatars = glob(FCPATH . 'assets/images/avatars/*.png');
        $avatarFiles = array_map('basename', $avatars);
        $randomAvatar = !empty($avatarFiles) ? $avatarFiles[array_rand($avatarFiles)] : 'default.png';

        $userModel->insert([
            'role_id' => 1,
            'email' => $email,
            'password_hash' => $authService->hashPassword($password),
            'avatar_path' => $randomAvatar,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return "✅ Test user created!<br><br>Email: admin@almond.com<br>Password: password<br><br><a href='/login'>Go to Login</a>";
    }
}
