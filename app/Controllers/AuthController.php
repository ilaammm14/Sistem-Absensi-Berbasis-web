<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }
    
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to($this->getRedirectUrl());
        }
        
        return view('auth/login');
    }
    
    public function processLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $identifier = $this->request->getPost('username'); // Bisa username atau NIM
        $password = $this->request->getPost('password');
        
        // Cari user berdasarkan username atau NIM
        $user = $this->userModel->getUserByUsernameOrNim($identifier);
        
        if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
            // Simple session creation - back to working version
            session()->regenerate(true);
            
            $sessionData = [
                'logged_in' => true,
                'id_user' => $user['id_user'],
                'username' => $user['username'],
                'nim' => $user['nim'] ?? '', // Handle null NIM for admin
                'role' => $user['role'],
                'nama_lengkap' => $user['nama_lengkap'],
                'login_time' => time(),
                'last_activity' => time()
            ];
            
            foreach ($sessionData as $key => $value) {
                session()->set($key, $value);
            }
            
            return redirect()->to($this->getRedirectUrl())->with('success', 'Login berhasil!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Username/NIM atau password salah!');
        }
    }
    
    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to($this->getRedirectUrl());
        }
        
        return view('auth/register');
    }
    
    public function processRegister()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'role' => 'required|in_list[admin,mahasiswa]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role' => $this->request->getPost('role')
        ];
        
        if ($this->userModel->insert($data)) {
            return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal!');
        }
    }
    
    public function logout()
    {
        // Simple logout - back to working version
        session()->remove('logged_in');
        session()->remove('id_user');
        session()->remove('username');
        session()->remove('nim');
        session()->remove('role');
        session()->remove('nama_lengkap');
        session()->remove('login_time');
        session()->remove('last_activity');
        session()->destroy();
        
        return redirect()->to('/login')->with('success', 'Logout berhasil!');
    }
    
    private function getRedirectUrl()
    {
        $role = session()->get('role');
        return $role === 'admin' ? '/admin/dashboard' : '/mahasiswa/dashboard';
    }
}