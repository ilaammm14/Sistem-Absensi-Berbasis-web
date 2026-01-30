<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt me-2"></i>
            Dashboard Admin
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?= $total_mk ?></h4>
                        <p class="card-text">Mata Kuliah</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="/admin/mata-kuliah" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?= $total_jadwal ?></h4>
                        <p class="card-text">Jadwal</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="/admin/jadwal" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?= $total_token ?></h4>
                        <p class="card-text">Token</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-key fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="/admin/token" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?= $total_absensi ?></h4>
                        <p class="card-text">Absensi</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="/admin/rekap-absensi" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title"><?= $total_mahasiswa ?></h4>
                        <p class="card-text">Mahasiswa</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="/admin/mahasiswa" class="text-white text-decoration-none">
                    <small>Lihat Detail <i class="fas fa-arrow-right"></i></small>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Selamat Datang, <?= session()->get('nama_lengkap') ?>!
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-3">Anda login sebagai <strong>Admin</strong>. Berikut adalah fitur yang tersedia:</p>
                
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-book text-primary me-2"></i>
                                Kelola Mata Kuliah
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-calendar text-success me-2"></i>
                                Kelola Jadwal Perkuliahan
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-users text-secondary me-2"></i>
                                Kelola Data Mahasiswa
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-key text-warning me-2"></i>
                                Generate Token Absensi
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-chart-bar text-info me-2"></i>
                                Lihat Rekap Absensi
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>