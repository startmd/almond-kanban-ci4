<?php

/**
 * Format date to readable string
 */
if (!function_exists('format_date')) {
    function format_date($date, string $format = 'M d, Y'): string
    {
        if (is_string($date)) {
            $date = strtotime($date);
        }
        return date($format, $date);
    }
}

/**
 * Format file size to human readable
 */
if (!function_exists('format_filesize')) {
    function format_filesize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        return round($bytes / (1024 ** $pow), 2) . ' ' . $units[$pow];
    }
}

/**
 * Format number as percentage
 */
if (!function_exists('format_percent')) {
    function format_percent($number): string
    {
        return round($number) . '%';
    }
}

/**
 * Time ago format
 */
if (!function_exists('time_ago')) {
    function time_ago($datetime): string
    {
        if (is_string($datetime)) {
            $datetime = strtotime($datetime);
        }
        
        $diff = time() - $datetime;
        
        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . ' minutes ago';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . ' hours ago';
        } elseif ($diff < 604800) {
            return floor($diff / 86400) . ' days ago';
        } else {
            return date('M d, Y', $datetime);
        }
    }
}

/**
 * Truncate text
 */
if (!function_exists('truncate')) {
    function truncate(string $text, int $length = 50): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }
}
