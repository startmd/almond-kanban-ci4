<?php

namespace App\Services;

use CodeIgniter\Files\File;

class FileService
{
    public function upload($file, string $directory, array $allowedTypes = [], int $maxSize = 2048): array
    {
        $result = [
            'success' => false,
            'path' => '',
            'error' => ''
        ];

        if (!$file->isValid()) {
            $result['error'] = $file->getErrorString();
            return $result;
        }

        if (!empty($allowedTypes)) {
            $mimeType = $file->getMimeType();
            // Normalize common MIME aliases
            $mimeAliases = [
                'image/vnd.microsoft.icon' => 'image/x-icon',
            ];
            $normalizedMime = $mimeAliases[$mimeType] ?? $mimeType;

            if (!in_array($mimeType, $allowedTypes) && !in_array($normalizedMime, $allowedTypes)) {
                $result['error'] = 'Invalid file type';
                return $result;
            }
        }

        if ($file->getSize() / 1024 > $maxSize) {
            $result['error'] = 'File too large';
            return $result;
        }

        $uploadPath = ROOTPATH . 'public/uploads/' . $directory;

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Keep the original filename; only rename if a collision exists
        $filename = $this->safeFilename($file->getName(), $uploadPath);

        $file->move($uploadPath, $filename);

        $result['success'] = true;
        $result['path'] = $directory . '/' . $filename;
        
        return $result;
    }

    public function delete(string $filePath): bool
    {
        if (empty($filePath)) {
            return false;
        }

        $fullPath = ROOTPATH . 'public/uploads/' . $filePath;
        
        if (file_exists($fullPath) && !is_dir($fullPath)) {
            return unlink($fullPath);
        }
        
        return false;
    }

    public function deleteDirectory(string $dirPath): bool
    {
        if (empty($dirPath)) {
            return false;
        }

        $fullPath = ROOTPATH . 'public/uploads/' . $dirPath;
        
        if (is_dir($fullPath)) {
            helper('filesystem');
            return delete_files($fullPath, true) && rmdir($fullPath);
        }
        
        return false;
    }

    /**
     * Return the original filename if no collision exists in the target
     * directory, otherwise append a short suffix to make it unique.
     */
    public function safeFilename(string $originalName, string $directory): string
    {
        // Sanitize: replace spaces, strip dangerous chars
        $name = preg_replace('/[^\w.\-]/', '_', $originalName);
        $name = strtolower($name);

        if (!file_exists($directory . '/' . $name)) {
            return $name;
        }

        // Collision — append a short random suffix before the extension
        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $basename  = pathinfo($name, PATHINFO_FILENAME);
        $suffix    = bin2hex(random_bytes(4)); // 8 hex chars

        return $basename . '_' . $suffix . '.' . $extension;
    }

    public function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        return round($bytes / (1024 ** $pow), 2) . ' ' . $units[$pow];
    }
}
