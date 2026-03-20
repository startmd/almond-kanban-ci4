<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_log';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'action', 'entity_type', 'entity_id', 'description', 'metadata', 'ip_address', 'user_agent'];
    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function log(string $action, string $entityType, int $entityId, string $description = '', array $metadata = [])
    {
        return $this->insert([
            'user_id' => user_id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'metadata' => !empty($metadata) ? json_encode($metadata) : null,
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => (string) service('request')->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function getActivityByEntity(string $entityType, int $entityId, int $limit = 50)
    {
        return $this->select('activity_log.*, users.email')
            ->join('users', 'users.id = activity_log.user_id')
            ->where('activity_log.entity_type', $entityType)
            ->where('activity_log.entity_id', $entityId)
            ->orderBy('activity_log.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function getRecentActivity(int $userId, int $limit = 20)
    {
        return $this->select('activity_log.*, users.email')
            ->join('users', 'users.id = activity_log.user_id')
            ->where('activity_log.user_id', $userId)
            ->orderBy('activity_log.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
