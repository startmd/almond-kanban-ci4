<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'name', 'excerpt', 'description', 'logo_path', 'favicon_path', 'cover_image_path', 'landing_zip_path', 'doc_zip_path', 'readme_content', 'demo_link', 'progress_score'];
    protected $useTimestamps = true;
}
