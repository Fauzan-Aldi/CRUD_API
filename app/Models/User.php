<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
    // Database
    protected $DBGroup          = 'default';
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'age'];

    // Dates
    protected $useTimestamps = false; // true jika ingin otomatis created_at/updated_at
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'name' => 'required|min_length[3]',
        'age'  => 'required|integer'
    ];
    protected $validationMessages   = [
        'name' => [
            'required' => 'Nama wajib diisi',
            'min_length' => 'Nama minimal 3 karakter'
        ],
        'age' => [
            'required' => 'Umur wajib diisi',
            'integer'  => 'Umur harus angka'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
