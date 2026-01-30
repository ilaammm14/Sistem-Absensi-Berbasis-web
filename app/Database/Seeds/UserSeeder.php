<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Administrator',
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'username' => 'mahasiswa1',
                'email' => 'mahasiswa1@example.com',
                'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'John Doe',
                'role' => 'mahasiswa',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'username' => 'mahasiswa2',
                'email' => 'mahasiswa2@example.com',
                'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Jane Smith',
                'role' => 'mahasiswa',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Insert data
        $this->db->table('users')->insertBatch($data);
    }
}