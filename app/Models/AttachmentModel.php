<?php

namespace App\Models;

use CodeIgniter\Model;

class AttachmentModel extends Model
{
    protected $table = 'attachments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'attachable_type', 'attachable_id', 'file_path', 'file_name', 'mime_type', 'size_bytes'];
    protected $useTimestamps = true;
}
