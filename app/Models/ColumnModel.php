<?php

namespace App\Models;

use CodeIgniter\Model;

class ColumnModel extends Model
{
    protected $table = 'kanban_columns';
    protected $primaryKey = 'id';
    protected $allowedFields = ['project_id', 'title', 'color_class', 'sort_order'];
    protected $useTimestamps = true;
}
