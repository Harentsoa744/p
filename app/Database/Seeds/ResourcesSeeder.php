<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ResourcesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nom' => 'Salle Musculation',
                'type' => 'salle',
                'capacite' => 20,
                'description' => 'Salle principale de musculation',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'nom' => 'Terrain Basket',
                'type' => 'terrain',
                'capacite' => 10,
                'description' => 'Terrain intérieur basket',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'nom' => 'Cours Yoga',
                'type' => 'cours',
                'capacite' => 15,
                'description' => 'Cours collectif yoga',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('resources')->insertBatch($data);
    }
}