<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-history me-2"></i>
            Riwayat Absensi
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if (empty($riwayat)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada riwayat absensi</h5>
                        <p class="text-muted">Lakukan absensi untuk melihat riwayat kehadiran Anda</p>
                        <a href="/mahasiswa/absensi" class="btn btn-primary">
                            <i class="fas fa-check-circle me-2"></i>
                            Absensi Sekarang
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mata Kuliah</th>
                                    <th>Dosen</th>
                                    <th>Jadwal</th>
                                    <th>Waktu Absen</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $index => $absen): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= $absen['nama_mk'] ?></strong><br>
                                        <small class="text-muted"><?= $absen['kode_mk'] ?></small>
                                    </td>
                                    <td><?= $absen['dosen'] ?></td>
                                    <td>
                                        <?= $absen['hari'] ?><br>
                                        <small class="text-muted">
                                            <?= $absen['jam_mulai'] ?>-<?= $absen['jam_selesai'] ?> | <?= $absen['ruangan'] ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($absen['waktu_absen'])) ?><br>
                                        <small class="text-muted">
                                            <?= date('H:i:s', strtotime($absen['waktu_absen'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <span class="status-<?= $absen['status'] ?>">
                                            <?php
                                            $status_text = [
                                                'hadir' => 'Hadir',
                                                'terlambat' => 'Terlambat',
                                                'tidak_hadir' => 'Tidak Hadir'
                                            ];
                                            echo $status_text[$absen['status']] ?? $absen['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $absen['keterangan'] ?? '-' ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h4><?= count(array_filter($riwayat, fn($r) => $r['status'] === 'hadir')) ?></h4>
                                        <p class="mb-0">Hadir</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h4><?= count(array_filter($riwayat, fn($r) => $r['status'] === 'terlambat')) ?></h4>
                                        <p class="mb-0">Terlambat</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h4><?= count(array_filter($riwayat, fn($r) => $r['status'] === 'tidak_hadir')) ?></h4>
                                        <p class="mb-0">Tidak Hadir</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h4><?= count($riwayat) ?></h4>
                                        <p class="mb-0">Total</p>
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