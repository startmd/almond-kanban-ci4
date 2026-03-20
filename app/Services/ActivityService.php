<?php

namespace App\Services;

use App\Models\ActivityLogModel;

class ActivityService
{
    protected $activityModel;

    public function __construct()
    {
        $this->activityModel = new ActivityLogModel();
    }

    public function logProjectCreated(int $projectId, string $projectName)
    {
        $this->activityModel->log('project.created', 'Project', $projectId, "Created project: {$projectName}", ['project_name' => $projectName]);
    }

    public function logProjectUpdated(int $projectId, string $projectName)
    {
        $this->activityModel->log('project.updated', 'Project', $projectId, "Updated project: {$projectName}", ['project_name' => $projectName]);
    }

    public function logProjectDeleted(int $projectId, string $projectName)
    {
        $this->activityModel->log('project.deleted', 'Project', $projectId, "Deleted project: {$projectName}", ['project_name' => $projectName]);
    }

    public function logTaskCreated(int $taskId, int $projectId, string $taskTitle)
    {
        $this->activityModel->log('task.created', 'Task', $taskId, "Created task: {$taskTitle}", ['task_title' => $taskTitle, 'project_id' => $projectId]);
    }

    public function logTaskMoved(int $taskId, string $fromColumn, string $toColumn)
    {
        $this->activityModel->log('task.moved', 'Task', $taskId, "Moved task from '{$fromColumn}' to '{$toColumn}'", ['from_column' => $fromColumn, 'to_column' => $toColumn]);
    }

    public function logTaskUpdated(int $taskId, string $taskTitle)
    {
        $this->activityModel->log('task.updated', 'Task', $taskId, "Updated task: {$taskTitle}", ['task_title' => $taskTitle]);
    }

    public function logTaskDeleted(int $taskId, string $taskTitle)
    {
        $this->activityModel->log('task.deleted', 'Task', $taskId, "Deleted task: {$taskTitle}", ['task_title' => $taskTitle]);
    }

    public function logFileUploaded(int $attachmentId, string $fileName)
    {
        $this->activityModel->log('file.uploaded', 'Attachment', $attachmentId, "Uploaded file: {$fileName}", ['file_name' => $fileName]);
    }

    public function logFileDeleted(int $attachmentId, string $fileName)
    {
        $this->activityModel->log('file.deleted', 'Attachment', $attachmentId, "Deleted file: {$fileName}", ['file_name' => $fileName]);
    }

    public function logUserLogin(int $userId, string $email)
    {
        $this->activityModel->log('user.login', 'User', $userId, "User logged in: {$email}", ['email' => $email]);
    }
}
