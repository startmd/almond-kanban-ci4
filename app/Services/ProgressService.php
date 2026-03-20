<?php

namespace App\Services;

class ProgressService
{
    /**
     * Project requirements with weights
     */
    protected array $requirements = [
        ['key' => 'name', 'weight' => 10, 'required' => true],
        ['key' => 'title', 'weight' => 10, 'required' => true],
        ['key' => 'description', 'weight' => 10, 'required' => true],
        ['key' => 'logo_path', 'weight' => 15, 'required' => true],
        ['key' => 'favicon_path', 'weight' => 5, 'required' => true],
        ['key' => 'cover_image_path', 'weight' => 10, 'required' => false],
        ['key' => 'landing_zip_path', 'weight' => 10, 'required' => false],
        ['key' => 'doc_zip_path', 'weight' => 10, 'required' => false],
        ['key' => 'readme_content', 'weight' => 10, 'required' => false],
        ['key' => 'demo_link', 'weight' => 10, 'required' => false],
    ];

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

        return round(($earnedWeight / $totalWeight) * 100);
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
}
