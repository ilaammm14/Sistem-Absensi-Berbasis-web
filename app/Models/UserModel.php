<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'nim', 'role', 'email', 'password', 'nama_lengkap'];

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
        'username' => 'required|min_length[3]|max_length[50]',
        'nim'      => 'permit_empty|min_length[5]|max_length[20]',
        'email'    => 'required|valid_email',
        'password' => 'permit_empty|min_length[6]',
        'nama_lengkap' => 'required|min_length[3]|max_length[100]',
        'role'     => 'required|in_list[admin,mahasiswa]'
    ];
    
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['hashPassword'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
    
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
    
    public function getUserByNim($nim)
    {
        return $this->where('nim', $nim)->first();
    }
    
    public function getUserByUsernameOrNim($identifier)
    {
        return $this->groupStart()
                    ->where('username', $identifier)
                    ->orWhere('nim', $identifier)
                    ->groupEnd()
                    ->first();
    }
    
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }
    
    // Validasi untuk create (insert)
    public function getValidationRulesForCreate()
    {
        return [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'nim'      => 'required|min_length[5]|max_length[20]|is_unique[users.nim]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'role'     => 'required|in_list[admin,mahasiswa]'
        ];
    }
    
    // Validasi untuk update
    public function getValidationRulesForUpdate($id_user)
    {
        return [
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id_user,{$id_user}]",
            'nim'      => "permit_empty|min_length[5]|max_length[20]|is_unique[users.nim,id_user,{$id_user}]",
            'email'    => "required|valid_email|is_unique[users.email,id_user,{$id_user}]",
            'password' => 'permit_empty|min_length[6]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'role'     => 'permit_empty|in_list[admin,mahasiswa]'
        ];
    }
}
