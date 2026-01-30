<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-users me-2"></i>
                Kelola Mahasiswa
            </h2>
            <a href="/admin/mahasiswa/create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                Tambah Mahasiswa
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-table me-2"></i>
                    Daftar Mahasiswa
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($mahasiswa)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data mahasiswa</h5>
                        <p class="text-muted">Klik tombol "Tambah Mahasiswa" untuk menambah data mahasiswa baru</p>
                        <a href="/admin/mahasiswa/create" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Mahasiswa
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>NIM</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mahasiswa as $index => $mhs): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= $mhs['nama_lengkap'] ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= $mhs['nim'] ?></span>
                                    </td>
                                    <td><?= $mhs['username'] ?></td>
                                    <td><?= $mhs['email'] ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('d/m/Y', strtotime($mhs['created_at'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="/admin/mahasiswa/edit/<?= $mhs['id_user'] ?>" 
                                               class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/admin/mahasiswa/reset-password/<?= $mhs['id_user'] ?>" 
                                               class="btn btn-info btn-sm" title="Reset Password"
                                               onclick="return confirm('Reset password <?= $mhs['nama_lengkap'] ?> ke default?')">
                                                <i class="fas fa-key"></i>
                                            </a>
                                            <a href="/admin/mahasiswa/delete/<?= $mhs['id_user'] ?>" 
                                               class="btn btn-danger btn-sm" title="Hapus"
                                               onclick="return confirm('Yakin ingin menghapus mahasiswa <?= $mhs['nama_lengkap'] ?>?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Statistik -->
                    <div class="mt-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count($mahasiswa) ?></h3>
                                        <p class="mb-0">Total Mahasiswa</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count(array_filter($mahasiswa, fn($m) => strtotime($m['created_at']) > strtotime('-30 days'))) ?></h3>
                                        <p class="mb-0">Baru (30 Hari)</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count(array_filter($mahasiswa, fn($m) => !empty($m['nim']))) ?></h3>
                                        <p class="mb-0">Dengan NIM</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h3><?= count(array_filter($mahasiswa, fn($m) => filter_var($m['email'], FILTER_VALIDATE_EMAIL))) ?></h3>
                                        <p class="mb-0">Email Valid</p>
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

<!-- Tips -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Tips Kelola Mahasiswa
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-edit text-warning me-2"></i>
                                <strong>Edit:</strong> Ubah data mahasiswa dan password
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-key text-info me-2"></i>
                                <strong>Reset Password:</strong> Reset ke "mahasiswa123"
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-trash text-danger me-2"></i>
                                <strong>Hapus:</strong> Hanya jika tidak ada riwayat absensi
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-plus text-success me-2"></i>
                                <strong>Tambah:</strong> Username dan NIM harus unik
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>