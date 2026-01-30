<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'id_jadwal';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_mk', 'hari', 'jam_mulai', 'jam_selesai', 'ruangan'];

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
        'id_mk'       => 'required|integer',
        'hari'        => 'required|in_list[Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu]',
        'jam_mulai'   => 'required',
        'jam_selesai' => 'required',
        'ruangan'     => 'required|min_length[2]|max_length[50]'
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
    
    public function getJadwalWithMataKuliah()
    {
        return $this->select('jadwal.*, mata_kuliah.nama_mk, mata_kuliah.kode_mk, mata_kuliah.dosen')
                    ->join('mata_kuliah', 'mata_kuliah.id_mk = jadwal.id_mk')
                    ->findAll();
    }
    
    public function getJadwalById($id)
    {
        return $this->select('jadwal.*, mata_kuliah.nama_mk, mata_kuliah.kode_mk, mata_kuliah.dosen')
                    ->join('mata_kuliah', 'mata_kuliah.id_mk = jadwal.id_mk')
                    ->where('jadwal.id_jadwal', $id)
                    ->first();
    }
}
