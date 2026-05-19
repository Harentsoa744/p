<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCreneauxTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'resource_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'date_debut' => [
                'type' => 'DATETIME',
            ],
            'date_fin' => [
                'type' => 'DATETIME',
            ],
            'places_dispo' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
            ],
            'actif' => [
                'type'       => 'BOOLEAN',
                'default'    => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('resource_id');

        $this->forge->addForeignKey(
            'resource_id',
            'resources',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('creneaux');
    }

    public function down()
    {
        $this->forge->dropTable('creneaux');
    }
}