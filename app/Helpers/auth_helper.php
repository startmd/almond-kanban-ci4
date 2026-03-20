<?php

/**
 * Check if user is logged in
 */
if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return session()->get('isLoggedIn') === true;
    }
}

/**
 * Check if user has specific role
 */
if (!function_exists('has_role')) {
    function has_role(int $roleId): bool
    {
        return session()->get('roleId') === $roleId;
    }
}

/**
 * Check if user has minimum role level
 */
if (!function_exists('can_access')) {
    function can_access(int $minLevel): bool
    {
        $userLevel = session()->get('roleLevel') ?? 10;
        return $userLevel >= $minLevel;
    }
}

/**
 * Get current user data
 */
if (!function_exists('current_user')) {
    function current_user(): array
    {
        return [
            'id' => session()->get('userId'),
            'email' => session()->get('email'),
            'role_id' => session()->get('roleId'),
            'avatar_path' => session()->get('avatar_path')
        ];
    }
}

/**
 * Get current user ID
 */
if (!function_exists('current_user_id')) {
    function current_user_id(): int
    {
        return session()->get('userId') ?? 0;
    }
}
