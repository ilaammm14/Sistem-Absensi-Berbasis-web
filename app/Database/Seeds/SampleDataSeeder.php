<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Data Mata Kuliah
        $mataKuliah = [
            [
                'nama_mk' => 'Pemrograman Web',
                'kode_mk' => 'TI001',
                'dosen' => 'Dr. John Doe, M.Kom',
                'sks' => 3,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'nama_mk' => 'Basis Data',
                'kode_mk' => 'TI002',
                'dosen' => 'Prof. Jane Smith, Ph.D',
                'sks' => 3,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'nama_mk' => 'Algoritma dan Struktur Data',
                'kode_mk' => 'TI003',
                'dosen' => 'Dr. Bob Wilson, M.T',
                'sks' => 4,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'nama_mk' => 'Jaringan Komputer',
                'kode_mk' => 'TI004',
                'dosen' => 'Dr. Alice Brown, M.Kom',
                'sks' => 3,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('mata_kuliah')->insertBatch($mataKuliah);

        // Data Jadwal
        $jadwal = [
            [
                'id_mk' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:30:00',
                'ruangan' => 'Lab Komputer 1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id_mk' => 2,
                'hari' => 'Selasa',
                'jam_mulai' => '10:30:00',
                'jam_selesai' => '13:00:00',
                'ruangan' => 'Ruang 201',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id_mk' => 3,
                'hari' => 'Rabu',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '16:20:00',
                'ruangan' => 'Lab Komputer 2',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id_mk' => 4,
                'hari' => 'Kamis',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '10:30:00',
                'ruangan' => 'Lab Jaringan',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id_mk' => 1,
                'hari' => 'Jumat',
                'jam_mulai' => '10:30:00',
                'jam_selesai' => '13:00:00',
                'ruangan' => 'Lab Komputer 1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('jadwal')->insertBatch($jadwal);
    }
}