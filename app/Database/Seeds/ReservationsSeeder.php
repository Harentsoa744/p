<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReservationsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id' => 2,
                'creneau_id' => 1,
                'statut' => 'confirmee',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => 2,
                'creneau_id' => 2,
                'statut' => 'en_attente',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('reservations')->insertBatch($data);
    }
}