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
            if (!in_array($mimeType, $allowedTypes)) {
                $result['error'] = 'Invalid file type';
                return $result;
            }
        }

        if ($file->getSize() / 1024 > $maxSize) {
            $result['error'] = 'File too large';
            return $result;
        }

        $filename = $this->generateFilename($file->getName());
        $uploadPath = ROOTPATH . 'public/uploads/' . $directory;
        
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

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

    public function generateFilename(string $originalName): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $basename = bin2hex(random_bytes(16));
        return strtolower($basename . '.' . $extension);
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
