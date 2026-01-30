<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Debug Info -->
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info">
            <h6><i class="fas fa-info-circle me-2"></i>Debug Info</h6>
            <p><strong>Waktu Sekarang:</strong> <?= $current_time ?></p>
            <?php if (!empty($token_info)): ?>
                <p><strong>Token Aktif:</strong></p>
                <?php foreach ($token_info as $token): ?>
                    <div class="ms-3">
                        <strong><?= $token['kode'] ?></strong> - 
                        Status: <?= $token['status'] ?> - 
                        Mulai: <?= $token['mulai'] ?> - 
                        Selesai: <?= $token['selesai'] ?> - 
                        <span class="badge <?= $token['is_active'] ? 'bg-success' : 'bg-danger' ?>">
                            <?= $token['is_active'] ? 'AKTIF' : 'TIDAK AKTIF' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak ada token aktif</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt me-2"></i>
            Dashboard Mahasiswa
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar me-2"></i>
                    Jadwal Perkuliahan
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($jadwal)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada jadwal perkuliahan</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Mata Kuliah</th>
                                    <th>Dosen</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Ruangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jadwal as $j): ?>
                                <tr>
                                    <td>
                                        <strong><?= $j['nama_mk'] ?></strong><br>
                                        <small class="text-muted"><?= $j['kode_mk'] ?></small>
                                    </td>
                                    <td><?= $j['dosen'] ?></td>
                                    <td><?= $j['hari'] ?></td>
                                    <td><?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?></td>
                                    <td><?= $j['ruangan'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-check-circle me-2"></i>
                    Quick Absensi
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Masukkan kode token untuk melakukan absensi:</p>
                
                <?= form_open('/mahasiswa/absensi/process') ?>
                    <div class="mb-3">
                        <label for="kode_token" class="form-label">Kode Token</label>
                        <input type="text" class="form-control form-control-lg text-center" 
                               id="kode_token" name="kode_token" placeholder="Masukkan kode token" 
                               style="letter-spacing: 2px; font-weight: bold;" required>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check me-2"></i>
                            Absen Sekarang
                        </button>
                    </div>
                <?= form_close() ?>
                
                <hr>
                <div class="text-center">
                    <a href="/mahasiswa/absensi" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-external-link-alt me-1"></i>
                        Halaman Absensi
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Informasi
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>Nama:</strong> <?= session()->get('nama_lengkap') ?>
                </p>
                <p class="mb-2">
                    <strong>NIM:</strong> <?= session()->get('nim') ?>
                </p>
                <p class="mb-2">
                    <strong>Username:</strong> <?= session()->get('username') ?>
                </p>
                <p class="mb-0">
                    <strong>Role:</strong> 
                    <span class="badge bg-primary">Mahasiswa</span>
                </p>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($riwayat_absensi)): ?>
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Riwayat Absensi Terbaru
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Mata Kuliah</th>
                                <th>Waktu Absen</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($riwayat_absensi, 0, 5) as $absen): ?>
                            <tr>
                                <td>
                                    <strong><?= $absen['nama_mk'] ?></strong><br>
                                    <small class="text-muted"><?= $absen['kode_mk'] ?></small>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($absen['waktu_absen'])) ?></td>
                                <td>
                                    <span class="status-<?= $absen['status'] ?>">
                                        <?= ucfirst(str_replace('_', ' ', $absen['status'])) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="text-center mt-3">
                    <a href="/mahasiswa/riwayat" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-1"></i>
                        Lihat Semua Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>