<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-user-edit me-2"></i>
                Edit Mahasiswa: <?= $mahasiswa['nama_lengkap'] ?>
            </h2>
            <a href="/admin/mahasiswa" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-form me-2"></i>
                    Form Edit Mahasiswa
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/mahasiswa/edit/' . $mahasiswa['id_user']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                       value="<?= old('nama_lengkap', $mahasiswa['nama_lengkap']) ?>" required>
                                <div class="form-text">Masukkan nama lengkap mahasiswa</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM *</label>
                                <input type="text" class="form-control" id="nim" name="nim" 
                                       value="<?= old('nim', $mahasiswa['nim']) ?>" required>
                                <div class="form-text">Nomor Induk Mahasiswa (harus unik)</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?= old('username', $mahasiswa['username']) ?>" required>
                                <div class="form-text">Username untuk login (harus unik)</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= old('email', $mahasiswa['email']) ?>" required>
                                <div class="form-text">Alamat email mahasiswa</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password">
                                <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                <div class="form-text">Ulangi password baru jika diubah</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Info Mahasiswa -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Informasi Mahasiswa</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>ID User:</strong> <?= $mahasiswa['id_user'] ?></p>
                                        <p class="mb-1"><strong>Role:</strong> <?= ucfirst($mahasiswa['role']) ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Terdaftar:</strong> <?= date('d/m/Y H:i', strtotime($mahasiswa['created_at'])) ?></p>
                                        <p class="mb-1"><strong>Update Terakhir:</strong> <?= date('d/m/Y H:i', strtotime($mahasiswa['updated_at'])) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="/admin/mahasiswa" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>
                                Batal
                            </a>
                            <a href="/admin/mahasiswa/reset-password/<?= $mahasiswa['id_user'] ?>" 
                               class="btn btn-warning"
                               onclick="return confirm('Reset password ke default (mahasiswa123)?')">
                                <i class="fas fa-key me-1"></i>
                                Reset Password
                            </a>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Update Mahasiswa
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<!-- Tips Edit -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Tips Edit Mahasiswa
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Username dan NIM harus tetap unik
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Password kosong = tidak diubah
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Reset password = "mahasiswa123"
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Mahasiswa bisa login dengan username atau NIM
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Validasi password match
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password && confirmPassword && password !== confirmPassword) {
        this.setCustomValidity('Password tidak cocok');
    } else {
        this.setCustomValidity('');
    }
});

// Validasi password harus sama jika diisi
document.getElementById('password').addEventListener('input', function() {
    const confirmPassword = document.getElementById('confirm_password');
    if (this.value && confirmPassword.value && this.value !== confirmPassword.value) {
        confirmPassword.setCustomValidity('Password tidak cocok');
    } else {
        confirmPassword.setCustomValidity('');
    }
});
</script>
<?= $this->endSection() ?>