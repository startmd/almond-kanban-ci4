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
    public function attemptLogin(string $email, string $password): array
    {
        $user = $this->userModel->where('email', $email)->first();
        
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'error' => 'Invalid email or password'];
        }

        if ($user['status'] === 'pending') {
            return ['success' => false, 'error' => 'Please verify your email address before logging in.', 'needs_verification' => true];
        }

        if ($user['status'] === 'suspended') {
            return ['success' => false, 'error' => 'Your account has been suspended.'];
        }
        
        session()->set([
            'isLoggedIn' => true,
            'userId' => $user['id'],
            'email' => $user['email'],
            'roleId' => $user['role_id'],
            'avatar_path' => $user['avatar_path']
        ]);

        return ['success' => true];
    }

    /**
     * Register a new user
     */
    public function registerUser(array $data): array
    {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $userId = $this->userModel->insert([
            'email' => $data['email'],
            'password_hash' => $this->hashPassword($data['password']),
            'role_id' => 3, // Default User role
            'avatar_path' => $this->assignRandomAvatar(),
            'status' => 'pending',
            'verification_token' => $token,
            'verification_expires' => $expires
        ]);

        if (!$userId) {
            return ['success' => false, 'error' => 'Failed to create account'];
        }

        return [
            'success' => true,
            'user_id' => $userId,
            'verification_token' => $token
        ];
    }

    /**
     * Verify email with token
     */
    public function verifyEmail(string $token): array
    {
        $user = $this->userModel->where('verification_token', $token)->first();

        if (!$user) {
            return ['success' => false, 'error' => 'Invalid verification link'];
        }

        if (strtotime($user['verification_expires']) < time()) {
            return ['success' => false, 'error' => 'Verification link has expired', 'email' => $user['email']];
        }

        $this->userModel->update($user['id'], [
            'status' => 'active',
            'verification_token' => null,
            'verification_expires' => null
        ]);

        return ['success' => true];
    }

    /**
     * Resend verification token
     */
    public function resendVerification(string $email): array
    {
        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return ['success' => false, 'error' => 'Email not found'];
        }

        if ($user['status'] !== 'pending') {
            return ['success' => false, 'error' => 'Account is already verified or active'];
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $this->userModel->update($user['id'], [
            'verification_token' => $token,
            'verification_expires' => $expires
        ]);

        return [
            'success' => true,
            'verification_token' => $token
        ];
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
