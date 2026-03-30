<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameTitleToExcerptInProjects extends Migration
{
    public function up()
    {
        $fields = [
            'title' => [
                'name' => 'excerpt',
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false,
            ],
        ];
        $this->forge->modifyColumn('projects', $fields);
    }

    public function down()
    {
        $fields = [
            'excerpt' => [
                'name' => 'title',
                'type' => 'VARCHAR',
                'constraint' => 150,
                'null' => false,
            ],
        ];
        $this->forge->modifyColumn('projects', $fields);
    }
}
