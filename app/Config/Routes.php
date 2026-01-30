<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Redirect root to login
$routes->get('/', function() {
    return redirect()->to('/login');
});

// Authentication Routes
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');
$routes->get('/logout', 'AuthController::logout');

// Development Routes removed - not needed for production

// Admin Routes
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    
    // Mata Kuliah
    $routes->get('mata-kuliah', 'AdminController::mataKuliah');
    $routes->get('mata-kuliah/create', 'AdminController::createMataKuliah');
    $routes->post('mata-kuliah/create', 'AdminController::createMataKuliah');
    $routes->get('mata-kuliah/edit/(:num)', 'AdminController::editMataKuliah/$1');
    $routes->post('mata-kuliah/edit/(:num)', 'AdminController::editMataKuliah/$1');
    $routes->get('mata-kuliah/delete/(:num)', 'AdminController::deleteMataKuliah/$1');
    
    // Jadwal
    $routes->get('jadwal', 'AdminController::jadwal');
    $routes->get('jadwal/create', 'AdminController::createJadwal');
    $routes->post('jadwal/create', 'AdminController::createJadwal');
    $routes->get('jadwal/edit/(:num)', 'AdminController::editJadwal/$1');
    $routes->post('jadwal/edit/(:num)', 'AdminController::editJadwal/$1');
    $routes->get('jadwal/delete/(:num)', 'AdminController::deleteJadwal/$1');
    $routes->post('jadwal/delete/(:num)', 'AdminController::deleteJadwal/$1');
    
    // Token
    $routes->get('token', 'AdminController::token');
    $routes->get('token/generate', 'AdminController::generateToken');
    $routes->post('token/generate', 'AdminController::generateToken');
    $routes->get('token/deactivate/(:num)', 'AdminController::deactivateToken/$1');
    $routes->get('token/cleanup', 'AdminController::cleanupExpiredTokens');
    $routes->get('token/delete/(:num)', 'AdminController::deleteToken/$1');
    
    // Rekap Absensi
    $routes->get('rekap-absensi', 'AdminController::rekapAbsensi');
    
    // Kelola Mahasiswa
    $routes->get('mahasiswa', 'AdminController::mahasiswa');
    $routes->get('mahasiswa/create', 'AdminController::createMahasiswa');
    $routes->post('mahasiswa/create', 'AdminController::createMahasiswa');
    $routes->get('mahasiswa/edit/(:num)', 'AdminController::editMahasiswa/$1');
    $routes->post('mahasiswa/edit/(:num)', 'AdminController::editMahasiswa/$1');
    $routes->get('mahasiswa/delete/(:num)', 'AdminController::deleteMahasiswa/$1');
    $routes->get('mahasiswa/reset-password/(:num)', 'AdminController::resetPasswordMahasiswa/$1');
    
    // Debug route (temporary)
    $routes->get('debug-jadwal/(:num)', 'AdminController::debugJadwal/$1');
    $routes->get('debug-jadwal', 'AdminController::debugJadwal');
});

// Mahasiswa Routes
$routes->group('mahasiswa', function($routes) {
    $routes->get('dashboard', 'MahasiswaController::dashboard');
    $routes->get('absensi', 'MahasiswaController::absensi');
    $routes->post('absensi/process', 'MahasiswaController::processAbsensi');
    $routes->get('riwayat', 'MahasiswaController::riwayatAbsensi');
});