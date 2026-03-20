<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table = 'task_comments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['task_id', 'user_id', 'comment'];
    protected $useTimestamps = true;

    public function getCommentsByTask(int $taskId, int $limit = 50)
    {
        return $this->select('task_comments.*, users.email, users.avatar_path')
            ->join('users', 'users.id = task_comments.user_id')
            ->where('task_comments.task_id', $taskId)
            ->orderBy('task_comments.created_at', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    public function getCommentsCount(int $taskId): int
    {
        return $this->where('task_id', $taskId)->countAllResults();
    }
}
