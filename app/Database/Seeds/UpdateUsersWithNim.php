<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UpdateUsersWithNim extends Seeder
{
    public function run()
    {
        // Update existing users dengan NIM
        $this->db->query("UPDATE users SET nim = '2024001' WHERE username = 'mahasiswa1'");
        $this->db->query("UPDATE users SET nim = '2024002' WHERE username = 'mahasiswa2'");
        
        // Tambah mahasiswa baru
        $data = [
            [
                'username' => 'mahasiswa3',
                'nim' => '2024003',
                'role' => 'mahasiswa',
                'email' => 'mahasiswa3@example.com',
                'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Ahmad Rizki',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'username' => 'mahasiswa4',
                'nim' => '2024004',
                'role' => 'mahasiswa',
                'email' => 'mahasiswa4@example.com',
                'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Siti Nurhaliza',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'username' => 'mahasiswa5',
                'nim' => '2024005',
                'role' => 'mahasiswa',
                'email' => 'mahasiswa5@example.com',
                'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Budi Santoso',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        $this->db->table('users')->insertBatch($data);
        
        echo "Data mahasiswa berhasil ditambahkan!\n";
        echo "Mahasiswa yang tersedia:\n";
        echo "- John Doe (NIM: 2024001)\n";
        echo "- Jane Smith (NIM: 2024002)\n";
        echo "- Ahmad Rizki (NIM: 2024003)\n";
        echo "- Siti Nurhaliza (NIM: 2024004)\n";
        echo "- Budi Santoso (NIM: 2024005)\n";
    }
}