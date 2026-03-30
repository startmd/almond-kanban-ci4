<?php

namespace App\Services;

class ProgressService
{
    /**
     * Project requirements with weights
     */
    protected array $requirements = [];

    public function __construct()
    {
        $this->loadRequirements();
    }

    /**
     * Load requirements from JSON and fixed fields
     */
    protected function loadRequirements(): void
    {
        // Fixed Fields
        $this->requirements = [
            ['key' => 'name', 'weight' => 10, 'required' => true],
            ['key' => 'excerpt', 'weight' => 10, 'required' => true],
            ['key' => 'logo_path', 'weight' => 15, 'required' => true],
            ['key' => 'favicon_path', 'weight' => 5, 'required' => false],
        ];

        // Dynamic Fields from JSON
        $jsonPath = APPPATH . 'Config/project_fields.json';
        if (file_exists($jsonPath)) {
            $dynamicFields = json_decode(file_get_contents($jsonPath), true);
            if ($dynamicFields) {
                foreach ($dynamicFields as $field) {
                    $key = $field['name'];
                    
                    // Map form field names to database column names
                    $mapping = [
                        'cover' => 'cover_image_path',
                        'landing_zip' => 'landing_zip_path',
                        'doc_zip' => 'doc_zip_path',
                        'readme' => 'readme_content',
                        'demo_link' => 'demo_link',
                        'description' => 'description'
                    ];

                    $dbKey = $mapping[$key] ?? $key;

                    $this->requirements[] = [
                        'key' => $dbKey,
                        'weight' => $field['weight'] ?? 0,
                        'required' => strpos($field['validation'] ?? '', 'required') !== false
                    ];
                }
            }
        }
    }

    /**
     * Calculate project completion percentage
     */
    public function calculateProgress(array $project): int
    {
        $totalWeight = array_sum(array_column($this->requirements, 'weight'));
        $earnedWeight = 0;

        foreach ($this->requirements as $req) {
            if (!empty($project[$req['key']])) {
                $earnedWeight += $req['weight'];
            }
        }

        return ($totalWeight > 0) ? round(($earnedWeight / $totalWeight) * 100) : 0;
    }

    /**
     * Get completed count
     */
    public function getCompletedCount(array $project): int
    {
        $count = 0;
        foreach ($this->requirements as $req) {
            if (!empty($project[$req['key']])) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Get total requirements count
     */
    public function getTotalCount(): int
    {
        return count($this->requirements);
    }

    /**
     * Get all requirements
     */
    public function getRequirements(): array
    {
        return $this->requirements;
    }

    /**
     * Get required fields only
     */
    public function getRequiredFields(): array
    {
        return array_filter($this->requirements, fn($r) => $r['required']);
    }

    /**
     * Get dynamic fields config
     */
    public function getDynamicFields(): array
    {
        $jsonPath = APPPATH . 'Config/project_fields.json';
        if (file_exists($jsonPath)) {
            return json_decode(file_get_contents($jsonPath), true) ?? [];
        }
        return [];
    }
}
