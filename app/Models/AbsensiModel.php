<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi';
    protected $primaryKey       = 'id_absen';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_user', 'id_jadwal', 'waktu_absen', 'status', 'keterangan'];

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
        'id_user'     => 'required|integer',
        'id_jadwal'   => 'required|integer',
        'waktu_absen' => 'required',
        'status'      => 'required|in_list[hadir,terlambat,tidak_hadir]'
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
    
    public function getAbsensiWithDetails()
    {
        return $this->select('absensi.*, users.username, users.nim, users.nama_lengkap, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, jadwal.ruangan, mata_kuliah.nama_mk, mata_kuliah.kode_mk, mata_kuliah.dosen')
                    ->join('users', 'users.id_user = absensi.id_user')
                    ->join('jadwal', 'jadwal.id_jadwal = absensi.id_jadwal')
                    ->join('mata_kuliah', 'mata_kuliah.id_mk = jadwal.id_mk')
                    ->findAll();
    }
    
    public function getAbsensiByUser($id_user)
    {
        return $this->select('absensi.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, jadwal.ruangan, mata_kuliah.nama_mk, mata_kuliah.kode_mk, mata_kuliah.dosen')
                    ->join('jadwal', 'jadwal.id_jadwal = absensi.id_jadwal')
                    ->join('mata_kuliah', 'mata_kuliah.id_mk = jadwal.id_mk')
                    ->where('absensi.id_user', $id_user)
                    ->orderBy('absensi.waktu_absen', 'DESC')
                    ->findAll();
    }
    
    public function checkExistingAbsensi($id_user, $id_jadwal, $date)
    {
        return $this->where('id_user', $id_user)
                    ->where('id_jadwal', $id_jadwal)
                    ->where('DATE(waktu_absen)', $date)
                    ->first();
    }
}
