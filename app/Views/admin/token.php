<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-key me-2"></i>
                Kelola Token Absensi
            </h2>
            <div>
                <a href="/admin/token/cleanup" class="btn btn-outline-secondary me-2"
                   onclick="return confirm('Yakin ingin menghapus semua token yang sudah kadaluarsa/nonaktif?')">
                    <i class="fas fa-broom me-2"></i>
                    Bersihkan Token Lama
                </a>
                <a href="/admin/token/generate" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>
                    Generate Token
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Token -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $stats['active'] ?></h4>
                        <p class="mb-0">Token Aktif</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $stats['expired'] ?></h4>
                        <p class="mb-0">Token Kadaluarsa</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $stats['inactive'] ?></h4>
                        <p class="mb-0">Token Nonaktif</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-stop-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $stats['total'] ?></h4>
                        <p class="mb-0">Total Token</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-key fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if (empty($tokens)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-key fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada token</h5>
                        <p class="text-muted">Klik tombol "Generate Token" untuk membuat token absensi</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Token</th>
                                    <th>Mata Kuliah</th>
                                    <th>Jadwal</th>
                                    <th>Waktu Aktif</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tokens as $index => $token): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <span class="badge bg-primary fs-6" style="letter-spacing: 2px;">
                                            <?= $token['kode_token'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?= $token['nama_mk'] ?></strong><br>
                                        <small class="text-muted"><?= $token['kode_mk'] ?></small>
                                    </td>
                                    <td>
                                        <?= $token['hari'] ?><br>
                                        <small class="text-muted">
                                            <?= $token['jam_mulai'] ?>-<?= $token['jam_selesai'] ?> | <?= $token['ruangan'] ?>
                                        </small>
                                    </td>
                                    <td>
                                        <small>
                                            <?= date('d/m/Y H:i', strtotime($token['waktu_mulai'])) ?><br>
                                            s/d <?= date('d/m/Y H:i', strtotime($token['waktu_selesai'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($token['status'] === 'aktif' && strtotime($token['waktu_selesai']) > time()): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $isExpired = strtotime($token['waktu_selesai']) < time();
                                        $isActive = $token['status'] === 'aktif' && !$isExpired;
                                        $canDelete = $isExpired || $token['status'] === 'nonaktif';
                                        ?>
                                        
                                        <?php if ($isActive): ?>
                                            <a href="/admin/token/deactivate/<?= $token['id_token'] ?>" 
                                               class="btn btn-sm btn-outline-warning me-1"
                                               title="Nonaktifkan Token"
                                               onclick="return confirm('Yakin ingin menonaktifkan token ini?')">
                                                <i class="fas fa-stop"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($canDelete): ?>
                                            <a href="/admin/token/delete/<?= $token['id_token'] ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               title="Hapus Token"
                                               onclick="return confirm('Yakin ingin menghapus token ini? Token yang sudah dihapus tidak dapat dikembalikan!')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if (!$isActive && !$canDelete): ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>