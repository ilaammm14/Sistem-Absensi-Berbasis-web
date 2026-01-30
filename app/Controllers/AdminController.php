<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;
use App\Models\JadwalModel;
use App\Models\TokenModel;
use App\Models\AbsensiModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    protected $mataKuliahModel;
    protected $jadwalModel;
    protected $tokenModel;
    protected $absensiModel;
    protected $userModel;
    
    public function __construct()
    {
        $this->mataKuliahModel = new MataKuliahModel();
        $this->jadwalModel = new JadwalModel();
        $this->tokenModel = new TokenModel();
        $this->absensiModel = new AbsensiModel();
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }
    
    private function checkAdminAuth()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin');
        }
        return null;
    }
    
    public function dashboard()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $data = [
            'title' => 'Dashboard Admin',
            'total_mk' => $this->mataKuliahModel->countAll(),
            'total_jadwal' => $this->jadwalModel->countAll(),
            'total_token' => $this->tokenModel->countAll(),
            'total_absensi' => $this->absensiModel->countAll(),
            'total_mahasiswa' => $this->userModel->where('role', 'mahasiswa')->countAllResults()
        ];
        
        return view('admin/dashboard', $data);
    }
    
    // MATA KULIAH
    public function mataKuliah()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $data = [
            'title' => 'Kelola Mata Kuliah',
            'mata_kuliah' => $this->mataKuliahModel->findAll()
        ];
        
        return view('admin/mata_kuliah', $data);
    }
    
    public function createMataKuliah()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'nama_mk' => $this->request->getPost('nama_mk'),
                'kode_mk' => $this->request->getPost('kode_mk'),
                'dosen' => $this->request->getPost('dosen'),
                'sks' => $this->request->getPost('sks')
            ];
            
            // Gunakan validasi khusus untuk create
            $validationRules = $this->mataKuliahModel->getValidationRulesForCreate();
            
            if ($this->validate($validationRules)) {
                try {
                    if ($this->mataKuliahModel->insert($data)) {
                        return redirect()->to('/admin/mata-kuliah')->with('success', 'Mata kuliah berhasil ditambahkan!');
                    } else {
                        $errors = $this->mataKuliahModel->errors();
                        $errorMsg = !empty($errors) ? implode(', ', $errors) : 'Unknown error';
                        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan mata kuliah! Error: ' . $errorMsg);
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        
        return view('admin/create_mata_kuliah', ['title' => 'Tambah Mata Kuliah']);
    }
    
    public function editMataKuliah($id_mk)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $mataKuliah = $this->mataKuliahModel->find($id_mk);
        
        if (!$mataKuliah) {
            return redirect()->to('/admin/mata-kuliah')->with('error', 'Mata kuliah tidak ditemukan!');
        }
        
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'nama_mk' => $this->request->getPost('nama_mk'),
                'kode_mk' => $this->request->getPost('kode_mk'),
                'dosen' => $this->request->getPost('dosen'),
                'sks' => $this->request->getPost('sks')
            ];
            
            // Gunakan validasi khusus untuk update
            $validationRules = $this->mataKuliahModel->getValidationRulesForUpdate($id_mk);
            
            if ($this->validate($validationRules)) {
                try {
                    if ($this->mataKuliahModel->update($id_mk, $data)) {
                        return redirect()->to('/admin/mata-kuliah')->with('success', 'Mata kuliah berhasil diupdate!');
                    } else {
                        $errors = $this->mataKuliahModel->errors();
                        $errorMsg = !empty($errors) ? implode(', ', $errors) : 'Unknown error';
                        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate mata kuliah! Error: ' . $errorMsg);
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        
        $data = [
            'title' => 'Edit Mata Kuliah',
            'mata_kuliah' => $mataKuliah
        ];
        
        return view('admin/edit_mata_kuliah', $data);
    }
    
    public function deleteMataKuliah($id_mk)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $mataKuliah = $this->mataKuliahModel->find($id_mk);
        
        if (!$mataKuliah) {
            return redirect()->to('/admin/mata-kuliah')->with('error', 'Mata kuliah tidak ditemukan!');
        }
        
        $jadwalCount = $this->jadwalModel->where('id_mk', $id_mk)->countAllResults();
        
        if ($jadwalCount > 0) {
            return redirect()->to('/admin/mata-kuliah')->with('error', 'Mata kuliah tidak dapat dihapus karena masih digunakan dalam jadwal!');
        }
        
        if ($this->mataKuliahModel->delete($id_mk)) {
            return redirect()->to('/admin/mata-kuliah')->with('success', 'Mata kuliah berhasil dihapus!');
        } else {
            return redirect()->to('/admin/mata-kuliah')->with('error', 'Gagal menghapus mata kuliah!');
        }
    }
    
    // JADWAL
    public function jadwal()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $data = [
            'title' => 'Kelola Jadwal',
            'jadwal' => $this->jadwalModel->getJadwalWithMataKuliah()
        ];
        
        return view('admin/jadwal', $data);
    }
    
    public function createJadwal()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'id_mk' => $this->request->getPost('id_mk'),
                'hari' => $this->request->getPost('hari'),
                'jam_mulai' => $this->request->getPost('jam_mulai'),
                'jam_selesai' => $this->request->getPost('jam_selesai'),
                'ruangan' => $this->request->getPost('ruangan')
            ];
            
            if ($this->jadwalModel->insert($data)) {
                return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil ditambahkan!');
            } else {
                return redirect()->back()->withInput()->with('errors', $this->jadwalModel->errors());
            }
        }
        
        $data = [
            'title' => 'Tambah Jadwal',
            'mata_kuliah' => $this->mataKuliahModel->findAll()
        ];
        
        return view('admin/create_jadwal', $data);
    }
    
    public function editJadwal($id_jadwal)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $jadwal = $this->jadwalModel->find($id_jadwal);
        
        if (!$jadwal) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak ditemukan!');
        }
        
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'id_mk' => $this->request->getPost('id_mk'),
                'hari' => $this->request->getPost('hari'),
                'jam_mulai' => $this->request->getPost('jam_mulai'),
                'jam_selesai' => $this->request->getPost('jam_selesai'),
                'ruangan' => $this->request->getPost('ruangan')
            ];
            
            $validationRules = [
                'id_mk'       => 'required|integer',
                'hari'        => 'required|in_list[Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu]',
                'jam_mulai'   => 'required',
                'jam_selesai' => 'required',
                'ruangan'     => 'required|min_length[2]|max_length[50]'
            ];
            
            if ($this->validate($validationRules)) {
                if ($this->jadwalModel->update($id_jadwal, $data)) {
                    return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil diupdate!');
                } else {
                    return redirect()->back()->withInput()->with('error', 'Gagal mengupdate jadwal!');
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        
        $data = [
            'title' => 'Edit Jadwal',
            'jadwal' => $jadwal,
            'mata_kuliah' => $this->mataKuliahModel->findAll()
        ];
        
        return view('admin/edit_jadwal', $data);
    }
    
    public function deleteJadwal($id_jadwal)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        try {
            $db = \Config\Database::connect();
            $db->transStart();
            
            // Hapus berurutan: absensi -> token -> jadwal
            $db->query("DELETE FROM absensi WHERE id_jadwal = ?", [$id_jadwal]);
            $db->query("DELETE FROM token WHERE id_jadwal = ?", [$id_jadwal]);  
            $db->query("DELETE FROM jadwal WHERE id_jadwal = ?", [$id_jadwal]);
            
            $db->transComplete();
            
            if ($db->transStatus()) {
                return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil dihapus!');
            } else {
                return redirect()->to('/admin/jadwal')->with('error', 'Gagal menghapus jadwal!');
            }
            
        } catch (Exception $e) {
            return redirect()->to('/admin/jadwal')->with('error', 'Error: ' . $e->getMessage());
        }
    }
    
    // TOKEN
    public function token()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $tokens = $this->tokenModel->getTokenWithJadwal();
        
        $activeCount = 0;
        $expiredCount = 0;
        $inactiveCount = 0;
        
        foreach ($tokens as $token) {
            $isExpired = strtotime($token['waktu_selesai']) < time();
            if ($token['status'] === 'aktif' && !$isExpired) {
                $activeCount++;
            } elseif ($isExpired) {
                $expiredCount++;
            } else {
                $inactiveCount++;
            }
        }
        
        $data = [
            'title' => 'Kelola Token Absensi',
            'tokens' => $tokens,
            'stats' => [
                'active' => $activeCount,
                'expired' => $expiredCount,
                'inactive' => $inactiveCount,
                'total' => count($tokens)
            ]
        ];
        
        return view('admin/token', $data);
    }
    
    public function generateToken()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        if ($this->request->getMethod() === 'POST') {
            $id_jadwal = $this->request->getPost('id_jadwal');
            $durasi = $this->request->getPost('durasi');
            
            $kode_token = $this->tokenModel->generateToken();
            $waktu_mulai = date('Y-m-d H:i:s');
            $waktu_selesai = date('Y-m-d H:i:s', strtotime("+{$durasi} minutes"));
            
            $data = [
                'kode_token' => $kode_token,
                'id_jadwal' => $id_jadwal,
                'waktu_mulai' => $waktu_mulai,
                'waktu_selesai' => $waktu_selesai,
                'status' => 'aktif'
            ];
            
            if ($this->tokenModel->insert($data)) {
                return redirect()->to('/admin/token')->with('success', "Token berhasil dibuat! Kode: {$kode_token}");
            } else {
                return redirect()->back()->with('error', 'Gagal membuat token!');
            }
        }
        
        $data = [
            'title' => 'Generate Token',
            'jadwal' => $this->jadwalModel->getJadwalWithMataKuliah()
        ];
        
        return view('admin/generate_token', $data);
    }
    
    public function deactivateToken($id_token)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $data = ['status' => 'nonaktif'];
        
        if ($this->tokenModel->update($id_token, $data)) {
            return redirect()->to('/admin/token')->with('success', 'Token berhasil dinonaktifkan!');
        } else {
            return redirect()->to('/admin/token')->with('error', 'Gagal menonaktifkan token!');
        }
    }
    
    public function deleteToken($id_token)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $token = $this->tokenModel->find($id_token);
        
        if (!$token) {
            return redirect()->to('/admin/token')->with('error', 'Token tidak ditemukan!');
        }
        
        $isExpired = strtotime($token['waktu_selesai']) < time();
        $isInactive = $token['status'] === 'nonaktif';
        
        if (!$isExpired && !$isInactive) {
            return redirect()->to('/admin/token')->with('error', 'Hanya token yang sudah kadaluarsa atau nonaktif yang dapat dihapus!');
        }
        
        if ($this->tokenModel->delete($id_token)) {
            return redirect()->to('/admin/token')->with('success', 'Token berhasil dihapus!');
        } else {
            return redirect()->to('/admin/token')->with('error', 'Gagal menghapus token!');
        }
    }
    
    public function cleanupExpiredTokens()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $expiredTokens = $this->tokenModel->getExpiredTokens();
        
        if (empty($expiredTokens)) {
            return redirect()->to('/admin/token')->with('info', 'Tidak ada token kadaluarsa yang perlu dibersihkan.');
        }
        
        $deletedCount = 0;
        
        foreach ($expiredTokens as $token) {
            if ($this->tokenModel->delete($token['id_token'])) {
                $deletedCount++;
            }
        }
        
        $message = "Pembersihan selesai! {$deletedCount} token berhasil dihapus.";
        
        return redirect()->to('/admin/token')->with('success', $message);
    }
    
    // REKAP ABSENSI
    public function rekapAbsensi()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $data = [
            'title' => 'Rekap Absensi',
            'absensi' => $this->absensiModel->getAbsensiWithDetails()
        ];
        
        return view('admin/rekap_absensi', $data);
    }
    
    // KELOLA MAHASISWA
    public function mahasiswa()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $mahasiswa = $this->userModel->where('role', 'mahasiswa')->findAll();
        
        $data = [
            'title' => 'Kelola Mahasiswa',
            'mahasiswa' => $mahasiswa
        ];
        
        return view('admin/mahasiswa', $data);
    }
    
    public function createMahasiswa()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'username' => $this->request->getPost('username'),
                'nim' => $this->request->getPost('nim'),
                'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'email' => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
                'role' => 'mahasiswa'
            ];
            
            // Gunakan validasi khusus untuk create
            $validationRules = $this->userModel->getValidationRulesForCreate();
            
            if ($this->validate($validationRules)) {
                try {
                    if ($this->userModel->insert($data)) {
                        return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan!');
                    } else {
                        $errors = $this->userModel->errors();
                        $errorMsg = !empty($errors) ? implode(', ', $errors) : 'Unknown error';
                        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan mahasiswa! Error: ' . $errorMsg);
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        
        $data = [
            'title' => 'Tambah Mahasiswa'
        ];
        
        return view('admin/create_mahasiswa', $data);
    }
    
    public function editMahasiswa($id_user)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $mahasiswa = $this->userModel->find($id_user);
        
        if (!$mahasiswa || $mahasiswa['role'] !== 'mahasiswa') {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan!');
        }
        
        if ($this->request->getMethod() === 'POST') {
            $data = [
                'username' => $this->request->getPost('username'),
                'nim' => $this->request->getPost('nim'),
                'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'email' => $this->request->getPost('email')
            ];
            
            // Jika password diisi, tambahkan ke data
            $password = $this->request->getPost('password');
            if (!empty($password)) {
                $data['password'] = $password;
            }
            
            // Gunakan validasi khusus untuk update
            $validationRules = $this->userModel->getValidationRulesForUpdate($id_user);
            
            // Jika password kosong, hapus validasi password
            if (empty($password)) {
                unset($validationRules['password']);
            }
            
            if ($this->validate($validationRules)) {
                try {
                    // Update data mahasiswa
                    if ($this->userModel->update($id_user, $data)) {
                        return redirect()->to('/admin/mahasiswa')->with('success', 'Data mahasiswa berhasil diupdate!');
                    } else {
                        $errors = $this->userModel->errors();
                        $errorMsg = !empty($errors) ? implode(', ', $errors) : 'Unknown error';
                        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data mahasiswa! Error: ' . $errorMsg);
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }
        
        $data = [
            'title' => 'Edit Mahasiswa',
            'mahasiswa' => $mahasiswa
        ];
        
        return view('admin/edit_mahasiswa', $data);
    }
    
    public function deleteMahasiswa($id_user)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $mahasiswa = $this->userModel->find($id_user);
        
        if (!$mahasiswa || $mahasiswa['role'] !== 'mahasiswa') {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan!');
        }
        
        // Cek apakah mahasiswa memiliki data absensi
        $absensiCount = $this->absensiModel->where('id_user', $id_user)->countAllResults();
        
        if ($absensiCount > 0) {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak dapat dihapus karena memiliki riwayat absensi!');
        }
        
        if ($this->userModel->delete($id_user)) {
            return redirect()->to('/admin/mahasiswa')->with('success', 'Mahasiswa berhasil dihapus!');
        } else {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Gagal menghapus mahasiswa!');
        }
    }
    
    public function resetPasswordMahasiswa($id_user)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) return $authCheck;
        
        $mahasiswa = $this->userModel->find($id_user);
        
        if (!$mahasiswa || $mahasiswa['role'] !== 'mahasiswa') {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Mahasiswa tidak ditemukan!');
        }
        
        // Reset password ke default "mahasiswa123"
        $defaultPassword = 'mahasiswa123';
        $data = ['password' => $defaultPassword];
        
        if ($this->userModel->update($id_user, $data)) {
            return redirect()->to('/admin/mahasiswa')->with('success', "Password {$mahasiswa['nama_lengkap']} berhasil direset ke: {$defaultPassword}");
        } else {
            return redirect()->to('/admin/mahasiswa')->with('error', 'Gagal mereset password!');
        }
    }
}