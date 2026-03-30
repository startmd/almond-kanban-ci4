<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['role_id', 'email', 'password_hash', 'avatar_path', 'status', 'verification_token', 'verification_expires', 'reset_token', 'reset_expires'];
    protected $useTimestamps = true;
}
