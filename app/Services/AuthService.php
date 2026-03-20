<?php

namespace App\Services;

use App\Models\UserModel;

class AuthService
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Attempt to login user
     */
    public function attemptLogin(string $email, string $password): bool
    {
        $user = $this->userModel->where('email', $email)->first();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            session()->set([
                'isLoggedIn' => true,
                'userId' => $user['id'],
                'email' => $user['email'],
                'roleId' => $user['role_id'],
                'avatar_path' => $user['avatar_path']
            ]);
            return true;
        }
        
        return false;
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        session()->destroy();
    }

    /**
     * Assign random avatar from directory
     */
    public function assignRandomAvatar(): string
    {
        $avatarDir = ROOTPATH . 'public/assets/images/avatars';
        
        if (!is_dir($avatarDir)) {
            return 'default.png';
        }
        
        $avatars = array_diff(scandir($avatarDir), ['.', '..']);
        $avatars = array_values($avatars);
        
        if (empty($avatars)) {
            return 'default.png';
        }
        
        return $avatars[array_rand($avatars)];
    }

    /**
     * Generate password reset token
     */
    public function generateResetToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Hash password
     */
    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
