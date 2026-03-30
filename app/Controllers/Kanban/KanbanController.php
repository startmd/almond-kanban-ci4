<?php

namespace App\Controllers\Kanban;

use App\Controllers\BaseController;
use App\Models\ProjectModel;
use App\Models\ColumnModel;
use App\Models\TaskModel;
use App\Models\CommentModel;
use App\Services\ActivityService;

class KanbanController extends BaseController
{
    protected $projectModel;
    protected $columnModel;
    protected $taskModel;
    protected $commentModel;
    protected $activityService;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        $this->columnModel = new ColumnModel();
        $this->taskModel = new TaskModel();
        $this->commentModel = new CommentModel();
        $this->activityService = new ActivityService();
    }

    public function index($projectId = null)
    {
        $userId = user_id();

        $projects = $this->projectModel->where('user_id', $userId)->findAll();

        if (!$projectId && !empty($projects)) {
            $projectId = $projects[0]['id'];
        }

        if (!$projectId) {
            return redirect()->to('/projects/create')->with('error', 'Create a project first');
        }

        $project = $this->projectModel->where('id', $projectId)->where('user_id', $userId)->first();

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found');
        }

        $columns = $this->columnModel->where('project_id', $projectId)->orderBy('sort_order', 'ASC')->findAll();

        foreach ($columns as &$column) {
            $column['tasks'] = $this->taskModel->where('column_id', $column['id'])->orderBy('sort_order', 'ASC')->findAll();
            foreach ($column['tasks'] as &$task) {
                $task['comments_count'] = $this->commentModel->getCommentsCount($task['id']);
            }
        }

        return view('kanban/index', [
            'title' => 'Kanban Board',
            'project' => $project,
            'projects' => $projects,
            'columns' => $columns,
            'currentProject' => $project,
            'wideLayout' => true
        ]);
    }

    public function createTask()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $columnId = $this->request->getPost('column_id');
        $title = trim($this->request->getPost('title'));
        $description = trim($this->request->getPost('description') ?? '');

        if (!$columnId || !$title) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Column ID and title required']);
        }

        $column = $this->columnModel->find($columnId);
        $project = $this->projectModel->where('id', $column['project_id'])->where('user_id', user_id())->first();

        if (!$project) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        $maxOrder = $this->taskModel->where('column_id', $columnId)->orderBy('sort_order', 'DESC')->first();

        $taskId = $this->taskModel->insert([
            'column_id' => $columnId,
            'title' => $title,
            'description' => $description,
            'sort_order' => $maxOrder ? $maxOrder['sort_order'] + 1 : 0
        ]);

        $this->activityService->logTaskCreated($taskId, $project['id'], $title);

        return $this->response->setJSON([
            'success' => true,
            'task_id' => $taskId,
            'sort_order' => $maxOrder ? $maxOrder['sort_order'] + 1 : 0
        ]);
    }

    public function moveTask()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $taskId = $this->request->getPost('task_id');
        $columnId = $this->request->getPost('column_id');
        $newOrder = $this->request->getPost('sort_order');

        if (!$taskId || !$columnId || $newOrder === null) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Missing parameters']);
        }

        $task = $this->taskModel->find($taskId);
        if (!$task) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'error' => 'Task not found']);
        }

        $oldColumn = $this->columnModel->find($task['column_id']);
        $newColumn = $this->columnModel->find($columnId);

        $project = $this->projectModel->where('id', $newColumn['project_id'])->where('user_id', user_id())->first();

        if (!$project) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        $this->taskModel->update($taskId, [
            'column_id' => $columnId,
            'sort_order' => (int)$newOrder
        ]);

        $this->activityService->logTaskMoved($taskId, $oldColumn['title'], $newColumn['title']);

        return $this->response->setJSON(['success' => true]);
    }

    public function updateTask()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $taskId = $this->request->getPost('task_id');
        $title = trim($this->request->getPost('title'));
        $description = trim($this->request->getPost('description') ?? '');

        if (!$taskId || !$title) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Task ID and title required']);
        }

        $task = $this->taskModel->find($taskId);
        $column = $this->columnModel->find($task['column_id']);
        $project = $this->projectModel->where('id', $column['project_id'])->where('user_id', user_id())->first();

        if (!$project) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        $this->taskModel->update($taskId, [
            'title' => $title,
            'description' => $description
        ]);

        $this->activityService->logTaskUpdated($taskId, $title);

        return $this->response->setJSON(['success' => true]);
    }

    public function deleteTask($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $task = $this->taskModel->find($id);
        if (!$task) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'error' => 'Task not found']);
        }

        $column = $this->columnModel->find($task['column_id']);
        $project = $this->projectModel->where('id', $column['project_id'])->where('user_id', user_id())->first();

        if (!$project) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        $taskTitle = $task['title'];
        $this->taskModel->delete($id);
        $this->activityService->logTaskDeleted($id, $taskTitle);

        return $this->response->setJSON(['success' => true]);
    }

    // Comments API

    public function getComments($taskId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $task = $this->taskModel->find($taskId);
        if (!$task) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'error' => 'Task not found']);
        }

        $column = $this->columnModel->find($task['column_id']);
        $project = $this->projectModel->where('id', $column['project_id'])->where('user_id', user_id())->first();
        if (!$project) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        $comments = $this->commentModel->getCommentsByTask($taskId);
        return $this->response->setJSON(['success' => true, 'comments' => $comments]);
    }

    public function addComment()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $taskId = $this->request->getPost('task_id');
        $comment = trim($this->request->getPost('comment'));

        if (!$taskId || !$comment) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Task ID and comment required']);
        }

        $task = $this->taskModel->find($taskId);
        if (!$task) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'error' => 'Task not found']);
        }

        $column = $this->columnModel->find($task['column_id']);
        $project = $this->projectModel->where('id', $column['project_id'])->where('user_id', user_id())->first();
        if (!$project) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        $commentId = $this->commentModel->insert([
            'task_id' => $taskId,
            'user_id' => user_id(),
            'comment' => $comment
        ]);

        $newComment = $this->commentModel
            ->select('task_comments.*, users.email, users.avatar_path')
            ->join('users', 'users.id = task_comments.user_id')
            ->find($commentId);

        return $this->response->setJSON(['success' => true, 'comment' => $newComment]);
    }

    public function deleteComment($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Invalid request']);
        }

        $comment = $this->commentModel->find($id);
        if (!$comment) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'error' => 'Comment not found']);
        }

        if ($comment['user_id'] != user_id()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        $this->commentModel->delete($id);
        return $this->response->setJSON(['success' => true]);
    }
}
