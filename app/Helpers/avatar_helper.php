<?php
if (!function_exists('user_avatar')) {
    function user_avatar() {
        $avatar = session()->get('avatar_path');
        if ($avatar) {
            return base_url('assets/images/avatars/' . $avatar);
        }
        return base_url('assets/images/avatars/default.png');
    }
}
if (!function_exists('user_email')) {
    function user_email() {
        return session()->get('email') ?? 'User';
    }
}
if (!function_exists('user_id')) {
    function user_id() {
        return session()->get('userId');
    }
}
if (!function_exists('user_role')) {
    function user_role() {
        return session()->get('roleId');
    }
}
