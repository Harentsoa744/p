<?php

namespace App\Models;

use CodeIgniter\Model;

class CreneauModel extends Model
{
    protected $table            = 'creneaux';

    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';

    protected $protectFields    = true;

    protected $allowedFields = [
        'resource_id',
        'date_debut',
        'date_fin',
        'places_dispo',
        'actif'
    ];

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'resource_id' => 'required|integer',
        'date_debut' => 'required',
        'date_fin' => 'required',
        'places_dispo' => 'required|integer'
    ];

    public function getCreneauxAvecResource()
    {
        return $this->select('
                creneaux.*,
                resources.nom as resource_nom,
                resources.type as resource_type
            ')
            ->join('resources', 'resources.id = creneaux.resource_id')
            ->findAll();
    }
}