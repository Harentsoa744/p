<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table            = 'reservations';

    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';

    protected $protectFields    = true;

    protected $allowedFields = [
        'user_id',
        'creneau_id',
        'statut'
    ];

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'user_id' => 'required|integer',
        'creneau_id' => 'required|integer',
        'statut' => 'required'
    ];

    public function getReservationsCompletes()
    {
        return $this->select('
                reservations.*,
                users.nom as client_nom,
                users.email,
                resources.nom as resource_nom,
                resources.type,
                creneaux.date_debut,
                creneaux.date_fin
            ')
            ->join('users', 'users.id = reservations.user_id')
            ->join('creneaux', 'creneaux.id = reservations.creneau_id')
            ->join('resources', 'resources.id = creneaux.resource_id')
            ->findAll();
    }

    public function getReservationsByUser($userId)
    {
        return $this->select('
                reservations.*,
                resources.nom as resource_nom,
                resources.type,
                creneaux.date_debut,
                creneaux.date_fin
            ')
            ->join('creneaux', 'creneaux.id = reservations.creneau_id')
            ->join('resources', 'resources.id = creneaux.resource_id')
            ->where('reservations.user_id', $userId)
            ->findAll();
    }
}