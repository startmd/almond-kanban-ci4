<?php

/**
 * Get project status label based on progress
 */
if (!function_exists('get_project_status')) {
    function get_project_status(int $progress): string
    {
        if ($progress >= 100) {
            return 'Completed';
        } elseif ($progress >= 50) {
            return 'In Progress';
        } elseif ($progress > 0) {
            return 'Pending';
        }
        return 'Not Started';
    }
}

/**
 * Get project status color class
 */
if (!function_exists('get_project_status_color')) {
    function get_project_status_color(int $progress): string
    {
        if ($progress >= 100) {
            return 'bg-green-100 text-green-700';
        } elseif ($progress >= 50) {
            return 'bg-blue-100 text-blue-700';
        } elseif ($progress > 0) {
            return 'bg-yellow-100 text-yellow-700';
        }
        return 'bg-gray-100 text-gray-700';
    }
}

/**
 * Get kanban column color class
 */
if (!function_exists('get_column_color')) {
    function get_column_color(string $columnTitle): string
    {
        $colors = [
            'Waiting for Approval' => 'bg-yellow-50 border-yellow-200',
            'Pending' => 'bg-gray-50 border-gray-200',
            'In Progress' => 'bg-blue-50 border-blue-200',
            'Testing' => 'bg-purple-50 border-purple-200',
            'Completed' => 'bg-green-50 border-green-200',
        ];
        
        return $colors[$columnTitle] ?? 'bg-gray-50 border-gray-200';
    }
}

/**
 * Get kanban column pill/label color class
 */
if (!function_exists('get_column_pill_color')) {
    function get_column_pill_color(string $columnTitle): string
    {
        $colors = [
            'Waiting for Approval' => 'bg-yellow-100 text-yellow-700',
            'Pending' => 'bg-gray-100 text-gray-700',
            'In Progress' => 'bg-blue-100 text-blue-700',
            'Testing' => 'bg-purple-100 text-purple-700',
            'Completed' => 'bg-green-100 text-green-700',
        ];
        
        return $colors[$columnTitle] ?? 'bg-gray-100 text-gray-700';
    }
}

/**
 * Get requirement weight
 */
if (!function_exists('get_requirement_weight')) {
    function get_requirement_weight(string $key): int
    {
        $weights = [
            'name' => 10,
            'title' => 10,
            'description' => 10,
            'logo_path' => 15,
            'favicon_path' => 5,
            'cover_image_path' => 10,
            'landing_zip_path' => 10,
            'doc_zip_path' => 10,
            'readme_content' => 10,
            'demo_link' => 10,
        ];
        
        return $weights[$key] ?? 0;
    }
}

/**
 * Check if requirement is required
 */
if (!function_exists('is_requirement_required')) {
    function is_requirement_required(string $key): bool
    {
        $required = ['name', 'title', 'description', 'logo_path', 'favicon_path'];
        return in_array($key, $required);
    }
}
