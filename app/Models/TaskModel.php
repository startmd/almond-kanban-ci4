<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['column_id', 'title', 'description', 'sort_order'];
    protected $useTimestamps = true;
}
