<?php

namespace App\Controllers;

use App\Models\UserModel;

class MultiSessionController extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }
    
    public function sessionManager()
    {
        $data = [
            'title' => 'Session Manager - Multi User Testing',
            'users' => $this->userModel->findAll(),
            'current_session' => [
                'logged_in' => session()->get('logged_in'),
                'id_user' => session()->get('id_user'),
                'username' => session()->get('username'),
                'role' => session()->get('role'),
                'nama_lengkap' => session()->get('nama_lengkap')
            ]
        ];
        
        return view('multi_session/manager', $data);
    }
    
    public function createNewSession()
    {
        $userId = $this->request->getPost('user_id');
        
        if (!$userId) {
            return redirect()->back()->with('error', 'Pilih user terlebih dahulu!');
        }
        
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan!');
        }
        
        // Generate unique session identifier
        $sessionId = 'session_' . uniqid();
        
        // Store session data with unique identifier
        $sessionData = [
            'session_id' => $sessionId,
            'id_user' => $user['id_user'],
            'username' => $user['username'],
            'role' => $user['role'],
            'nama_lengkap' => $user['nama_lengkap'],
            'logged_in' => true,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Set session
        session()->set($sessionData);
        
        // Redirect with session info
        $redirectUrl = $user['role'] === 'admin' ? '/admin/dashboard' : '/mahasiswa/dashboard';
        $message = "Session baru dibuat untuk: {$user['nama_lengkap']} (ID: {$sessionId})";
        
        return redirect()->to($redirectUrl)->with('success', $message);
    }
    
    public function quickLogin($userId)
    {
        if (!$userId) {
            return redirect()->to('/multi-session')->with('error', 'User ID tidak valid!');
        }
        
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            return redirect()->to('/multi-session')->with('error', 'User tidak ditemukan!');
        }
        
        // Create session with timestamp to make it unique
        $sessionData = [
            'id_user' => $user['id_user'],
            'username' => $user['username'],
            'role' => $user['role'],
            'nama_lengkap' => $user['nama_lengkap'],
            'logged_in' => true,
            'login_time' => time(),
            'tab_id' => uniqid() // Unique identifier for this tab
        ];
        
        session()->set($sessionData);
        
        // Redirect berdasarkan role
        $redirectUrl = $user['role'] === 'admin' ? '/admin/dashboard' : '/mahasiswa/dashboard';
        
        return redirect()->to($redirectUrl)->with('success', "Login berhasil sebagai: {$user['nama_lengkap']}");
    }
}