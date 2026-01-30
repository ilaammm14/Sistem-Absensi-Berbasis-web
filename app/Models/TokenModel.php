<?php

namespace App\Models;

use CodeIgniter\Model;

class TokenModel extends Model
{
    protected $table            = 'token';
    protected $primaryKey       = 'id_token';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_token', 'id_jadwal', 'waktu_mulai', 'waktu_selesai', 'status'];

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
        'kode_token'    => 'required|min_length[4]|max_length[10]',
        'id_jadwal'     => 'required|integer',
        'waktu_mulai'   => 'required',
        'waktu_selesai' => 'required',
        'status'        => 'required|in_list[aktif,nonaktif]'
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
    
    public function generateToken()
    {
        return strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
    }
    
    public function getActiveToken($kode_token)
    {
        $currentTime = date('Y-m-d H:i:s');
        
        $token = $this->where('kode_token', $kode_token)
                     ->where('status', 'aktif')
                     ->first();
        
        if (!$token) {
            return null;
        }
        
        // Debug: Log untuk melihat waktu
        log_message('info', "Token check - Current: {$currentTime}, Start: {$token['waktu_mulai']}, End: {$token['waktu_selesai']}");
        
        // Cek apakah token masih dalam periode aktif
        if ($currentTime >= $token['waktu_mulai'] && $currentTime <= $token['waktu_selesai']) {
            return $token;
        }
        
        return null;
    }
    
    public function getTokenWithJadwal()
    {
        return $this->select('token.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, jadwal.ruangan, mata_kuliah.nama_mk, mata_kuliah.kode_mk, mata_kuliah.dosen')
                    ->join('jadwal', 'jadwal.id_jadwal = token.id_jadwal')
                    ->join('mata_kuliah', 'mata_kuliah.id_mk = jadwal.id_mk')
                    ->findAll();
    }
    
    public function getExpiredTokens()
    {
        return $this->where('waktu_selesai <', date('Y-m-d H:i:s'))
                    ->orWhere('status', 'nonaktif')
                    ->findAll();
    }
    
    public function getActiveTokens()
    {
        return $this->where('status', 'aktif')
                    ->where('waktu_selesai >=', date('Y-m-d H:i:s'))
                    ->findAll();
    }
    
    public function isTokenExpired($token)
    {
        return strtotime($token['waktu_selesai']) < time();
    }
    
    public function canDeleteToken($id_token)
    {
        $token = $this->find($id_token);
        if (!$token) return false;
        
        $isExpired = $this->isTokenExpired($token);
        $isInactive = $token['status'] === 'nonaktif';
        
        return $isExpired || $isInactive;
    }
}
