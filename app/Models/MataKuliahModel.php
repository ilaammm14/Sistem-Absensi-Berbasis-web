<?php

namespace App\Models;

use CodeIgniter\Model;

class MataKuliahModel extends Model
{
    protected $table            = 'mata_kuliah';
    protected $primaryKey       = 'id_mk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_mk', 'kode_mk', 'dosen', 'sks'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'nama_mk' => 'required|min_length[3]|max_length[100]',
        'kode_mk' => 'required|min_length[3]|max_length[20]',
        'dosen'   => 'required|min_length[3]|max_length[100]',
        'sks'     => 'required|integer|greater_than[0]|less_than[7]'
    ];
    
    protected $validationMessages   = [];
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
    
    // Validasi untuk create (insert)
    public function getValidationRulesForCreate()
    {
        return [
            'nama_mk' => 'required|min_length[3]|max_length[100]',
            'kode_mk' => 'required|min_length[3]|max_length[20]|is_unique[mata_kuliah.kode_mk]',
            'dosen'   => 'required|min_length[3]|max_length[100]',
            'sks'     => 'required|integer|greater_than[0]|less_than[7]'
        ];
    }
    
    // Validasi untuk update
    public function getValidationRulesForUpdate($id_mk)
    {
        return [
            'nama_mk' => 'required|min_length[3]|max_length[100]',
            'kode_mk' => "required|min_length[3]|max_length[20]|is_unique[mata_kuliah.kode_mk,id_mk,{$id_mk}]",
            'dosen'   => 'required|min_length[3]|max_length[100]',
            'sks'     => 'required|integer|greater_than[0]|less_than[7]'
        ];
    }
}
