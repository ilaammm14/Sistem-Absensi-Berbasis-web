<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-chart-bar me-2"></i>
            Rekap Absensi
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>
                        Data Absensi Mahasiswa
                    </h5>
                    <button class="btn btn-success btn-sm">
                        <i class="fas fa-download me-1"></i>
                        Export Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($absensi)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data absensi</h5>
                        <p class="text-muted">Data absensi akan muncul setelah mahasiswa melakukan absensi</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Mahasiswa</th>
                                    <th>Mata Kuliah</th>
                                    <th>Dosen</th>
                                    <th>Jadwal</th>
                                    <th>Waktu Absen</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($absensi as $index => $abs): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= $abs['nama_lengkap'] ?></strong><br>
                                        <small class="text-muted">NIM: <?= $abs['nim'] ?></small>
                                    </td>
                                    <td>
                                        <strong><?= $abs['nama_mk'] ?></strong><br>
                                        <small class="text-muted"><?= $abs['kode_mk'] ?></small>
                                    </td>
                                    <td><?= $abs['dosen'] ?></td>
                                    <td>
                                        <?= $abs['hari'] ?><br>
                                        <small class="text-muted">
                                            <?= $abs['jam_mulai'] ?>-<?= $abs['jam_selesai'] ?> | <?= $abs['ruangan'] ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($abs['waktu_absen'])) ?><br>
                                        <small class="text-muted">
                                            <?= date('H:i:s', strtotime($abs['waktu_absen'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php
                                        $badge_class = [
                                            'hadir' => 'bg-success',
                                            'terlambat' => 'bg-warning',
                                            'tidak_hadir' => 'bg-danger'
                                        ];
                                        $status_text = [
                                            'hadir' => 'Hadir',
                                            'terlambat' => 'Terlambat',
                                            'tidak_hadir' => 'Tidak Hadir'
                                        ];
                                        ?>
                                        <span class="badge <?= $badge_class[$abs['status']] ?? 'bg-secondary' ?>">
                                            <?= $status_text[$abs['status']] ?? $abs['status'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Statistik -->
                    <div class="mt-4">
                        <h5 class="mb-3">
                            <i class="fas fa-chart-pie me-2"></i>
                            Statistik Kehadiran
                        </h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count(array_filter($absensi, fn($a) => $a['status'] === 'hadir')) ?></h3>
                                        <p class="mb-0">Hadir</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count(array_filter($absensi, fn($a) => $a['status'] === 'terlambat')) ?></h3>
                                        <p class="mb-0">Terlambat</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count(array_filter($absensi, fn($a) => $a['status'] === 'tidak_hadir')) ?></h3>
                                        <p class="mb-0">Tidak Hadir</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count($absensi) ?></h3>
                                        <p class="mb-0">Total Absensi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>