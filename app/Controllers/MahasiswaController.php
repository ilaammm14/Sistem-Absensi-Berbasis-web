<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\TokenModel;
use App\Models\AbsensiModel;

class MahasiswaController extends BaseController
{
    protected $jadwalModel;
    protected $tokenModel;
    protected $absensiModel;
    
    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->tokenModel = new TokenModel();
        $this->absensiModel = new AbsensiModel();
        helper(['form', 'url']);
    }
    
    private function checkMahasiswaAuth()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'mahasiswa') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai mahasiswa');
        }
        return null;
    }
    
    public function dashboard()
    {
        $authCheck = $this->checkMahasiswaAuth();
        if ($authCheck) return $authCheck;
        
        $id_user = session()->get('id_user');
        
        // Debug: Cek token aktif
        $activeTokens = $this->tokenModel->where('status', 'aktif')->findAll();
        $currentTime = date('Y-m-d H:i:s');
        
        $tokenInfo = [];
        foreach ($activeTokens as $token) {
            $isActive = ($currentTime >= $token['waktu_mulai'] && $currentTime <= $token['waktu_selesai']);
            $tokenInfo[] = [
                'kode' => $token['kode_token'],
                'mulai' => $token['waktu_mulai'],
                'selesai' => $token['waktu_selesai'],
                'status' => $token['status'],
                'is_active' => $isActive
            ];
        }
        
        $data = [
            'title' => 'Dashboard Mahasiswa',
            'jadwal' => $this->jadwalModel->getJadwalWithMataKuliah(),
            'riwayat_absensi' => $this->absensiModel->getAbsensiByUser($id_user),
            'current_time' => $currentTime,
            'token_info' => $tokenInfo
        ];
        
        return view('mahasiswa/dashboard', $data);
    }
    
    public function absensi()
    {
        $authCheck = $this->checkMahasiswaAuth();
        if ($authCheck) return $authCheck;
        
        $data = [
            'title' => 'Input Absensi',
            'jadwal' => $this->jadwalModel->getJadwalWithMataKuliah()
        ];
        
        return view('mahasiswa/absensi', $data);
    }
    
    public function processAbsensi()
    {
        $authCheck = $this->checkMahasiswaAuth();
        if ($authCheck) return $authCheck;
        
        $kode_token = $this->request->getPost('kode_token');
        $id_user = session()->get('id_user');
        
        if (empty($kode_token)) {
            return redirect()->back()->with('error', 'Kode token harus diisi!');
        }
        
        // Cari token berdasarkan kode
        $token = $this->tokenModel->where('kode_token', $kode_token)->first();
        
        if (!$token) {
            return redirect()->back()->with('error', 'Kode token tidak ditemukan!');
        }
        
        // Cek status token
        if ($token['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'Token sudah dinonaktifkan!');
        }
        
        // Cek waktu token
        $currentTime = date('Y-m-d H:i:s');
        if ($currentTime < $token['waktu_mulai']) {
            return redirect()->back()->with('error', 'Token belum aktif! Mulai: ' . $token['waktu_mulai']);
        }
        
        if ($currentTime > $token['waktu_selesai']) {
            return redirect()->back()->with('error', 'Token sudah expired! Berakhir: ' . $token['waktu_selesai']);
        }
        
        // Cek apakah sudah absen hari ini
        $today = date('Y-m-d');
        $existingAbsensi = $this->absensiModel->checkExistingAbsensi($id_user, $token['id_jadwal'], $today);
        
        if ($existingAbsensi) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi untuk mata kuliah ini hari ini!');
        }
        
        // Logika status absensi yang sederhana:
        // Jika berhasil input token yang valid = HADIR
        // Karena dosen yang mengontrol kapan token aktif
        
        $status = 'hadir';
        
        // Simpan absensi
        $data = [
            'id_user' => $id_user,
            'id_jadwal' => $token['id_jadwal'],
            'waktu_absen' => $currentTime,
            'status' => $status
        ];
        
        if ($this->absensiModel->insert($data)) {
            return redirect()->to('/mahasiswa/dashboard')->with('success', 'Absensi berhasil! Status: Hadir');
        } else {
            return redirect()->back()->with('error', 'Gagal melakukan absensi!');
        }
    }
    
    public function riwayatAbsensi()
    {
        $authCheck = $this->checkMahasiswaAuth();
        if ($authCheck) return $authCheck;
        
        $id_user = session()->get('id_user');
        
        $data = [
            'title' => 'Riwayat Absensi',
            'riwayat' => $this->absensiModel->getAbsensiByUser($id_user)
        ];
        
        return view('mahasiswa/riwayat_absensi', $data);
    }
}