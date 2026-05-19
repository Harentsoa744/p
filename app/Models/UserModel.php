<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';

    protected $useSoftDeletes   = false;

    protected $protectFields    = true;

    protected $allowedFields = [
        'firstname',
        'lastname',
        'email',
        'password',
        'role'
    ];

    protected bool $allowEmptyInserts = false;

    protected bool $updateOnlyChanged = true;

    protected array $casts = [];

    protected array $castHandlers = [];

    protected $useTimestamps = true;

    protected $dateFormat    = 'datetime';

    protected $createdField  = 'created_at';

    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'firstname' => 'required|min_length[2]',
        'lastname' => 'required|min_length[2]',
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'role' => 'permit_empty'
    ];

    protected $validationMessages = [];

    protected $skipValidation = false;
/**
     * Recherche un utilisateur par email
     */
    public function searchUser($email)
    {
        return $this
            ->where('email', $email)
            ->findAll();
    }

    /**
     * Obtient un utilisateur par email
     */
    public function getByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
}