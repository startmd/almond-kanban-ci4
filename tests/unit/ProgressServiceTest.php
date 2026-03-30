<?php

namespace Tests\Unit;

use App\Services\ProgressService;
use CodeIgniter\Test\CIUnitTestCase;

class ProgressServiceTest extends CIUnitTestCase
{
    protected $progressService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->progressService = new ProgressService();
    }

    public function testCalculateProgressEmptyProject()
    {
        $project = [
            'name' => '',
            'excerpt' => '',
            'logo_path' => '',
            'favicon_path' => '',
            'description' => '',
            'cover_image_path' => '',
            'landing_zip_path' => '',
            'doc_zip_path' => '',
            'readme_content' => '',
            'demo_link' => '',
        ];

        $progress = $this->progressService->calculateProgress($project);
        $this->assertEquals(0, $progress);
    }

    public function testCalculateProgressFullProject()
    {
        $project = [
            'name' => 'Project Name',
            'excerpt' => 'Project Excerpt',
            'logo_path' => 'logo.png',
            'favicon_path' => 'favicon.ico',
            'description' => 'Description with more than ten characters',
            'cover_image_path' => 'cover.jpg',
            'landing_zip_path' => 'landing.zip',
            'doc_zip_path' => 'doc.zip',
            'readme_content' => '# Readme',
            'demo_link' => 'https://example.com',
        ];

        $progress = $this->progressService->calculateProgress($project);
        $this->assertEquals(100, $progress);
    }

    public function testCalculateProgressPartialProject()
    {
        // Name (10) + Excerpt (10) + Logo (15) = 35%
        // Total weight is 100 based on my JSON and Fixed fields
        $project = [
            'name' => 'Project Name',
            'excerpt' => 'Project Excerpt',
            'logo_path' => 'logo.png',
            'favicon_path' => '',
            'description' => '',
            'cover_image_path' => '',
            'landing_zip_path' => '',
            'doc_zip_path' => '',
            'readme_content' => '',
            'demo_link' => '',
        ];

        $progress = $this->progressService->calculateProgress($project);
        $this->assertEquals(35, $progress);
    }

    public function testGetDynamicFields()
    {
        $fields = $this->progressService->getDynamicFields();
        $this->assertIsArray($fields);
        $this->assertNotEmpty($fields);
        
        $fieldNames = array_column($fields, 'name');
        $this->assertContains('description', $fieldNames);
        $this->assertContains('cover', $fieldNames);
    }
}
