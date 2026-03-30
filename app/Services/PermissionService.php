<?php

namespace App\Services;

use App\Models\UserModel;

class PermissionService
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Get user's role level
     */
    public function getUserLevel(int $userId): int
    {
        $user = $this->userModel->select('roles.level')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.id', $userId)
            ->first();
            
        return $user['level'] ?? 10;
    }

    /**
     * Check if user can view project
     * Higher levels can see lower levels' work
     */
    public function canViewProject(int $viewerId, int $ownerId): bool
    {
        if ($viewerId === $ownerId) {
            return true;
        }

        $viewerLevel = $this->getUserLevel($viewerId);
        $ownerLevel = $this->getUserLevel($ownerId);

        return $viewerLevel >= $ownerLevel;
    }

    /**
     * Check if user can edit project
     */
    public function canEditProject(int $userId, int $ownerId): bool
    {
        if ($userId === $ownerId) {
            return true;
        }

        $userLevel = $this->getUserLevel($userId);
        $ownerLevel = $this->getUserLevel($ownerId);

        // Admin (100) can edit anything, Manager (50) can edit Users (10)
        return $userLevel > $ownerLevel;
    }

    /**
     * Check if user can delete project
     */
    public function canDeleteProject(int $userId, int $ownerId): bool
    {
        // Only owner or Admin can delete
        if ($userId === $ownerId) {
            return true;
        }

        $userLevel = $this->getUserLevel($userId);
        return $userLevel >= 100; // Admin only
    }

    /**
     * Check if user has specific role
     */
    public function hasRole(int $userId, int $roleId): bool
    {
        $user = $this->userModel->find($userId);
        return $user['role_id'] === $roleId;
    }

    /**
     * Check if user has minimum role level
     */
    public function hasMinLevel(int $userId, int $minLevel): bool
    {
        $userLevel = $this->getUserLevel($userId);
        return $userLevel >= $minLevel;
    }
}
