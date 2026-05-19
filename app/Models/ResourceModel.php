<?php

namespace App\Models;

use CodeIgniter\Model;

class ResourceModel extends Model
{
    protected $table            = 'resources';

    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';

    protected $protectFields    = true;

    protected $allowedFields = [
        'nom',
        'type',
        'capacite',
        'description'
    ];

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nom' => 'required',
        'type' => 'required',
        'capacite' => 'required|integer'
    ];
}