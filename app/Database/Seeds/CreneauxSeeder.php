<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CreneauxSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'resource_id' => 1,
                'date_debut' => '2026-05-13 08:00:00',
                'date_fin' => '2026-05-13 10:00:00',
                'places_dispo' => 20,
                'actif' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'resource_id' => 2,
                'date_debut' => '2026-05-13 14:00:00',
                'date_fin' => '2026-05-13 16:00:00',
                'places_dispo' => 10,
                'actif' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'resource_id' => 3,
                'date_debut' => '2026-05-14 09:00:00',
                'date_fin' => '2026-05-14 11:00:00',
                'places_dispo' => 15,
                'actif' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('creneaux')->insertBatch($data);
    }
}