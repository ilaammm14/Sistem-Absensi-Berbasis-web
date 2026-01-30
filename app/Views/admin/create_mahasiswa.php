<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-user-plus me-2"></i>
                Tambah Mahasiswa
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
                    Form Tambah Mahasiswa
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/mahasiswa/create') ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                       value="<?= old('nama_lengkap') ?>" required>
                                <div class="form-text">Masukkan nama lengkap mahasiswa</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM *</label>
                                <input type="text" class="form-control" id="nim" name="nim" 
                                       value="<?= old('nim') ?>" required>
                                <div class="form-text">Nomor Induk Mahasiswa (harus unik)</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?= old('username') ?>" required>
                                <div class="form-text">Username untuk login (harus unik)</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= old('email') ?>" required>
                                <div class="form-text">Alamat email mahasiswa</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password *</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="form-text">Minimal 6 karakter</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password *</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <div class="form-text">Ulangi password yang sama</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hidden field untuk role -->
                    <input type="hidden" name="role" value="mahasiswa">
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="/admin/mahasiswa" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Mahasiswa
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<!-- Contoh Data -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    Contoh Data Mahasiswa
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Contoh 1:</strong>
                        <ul class="list-unstyled ms-3">
                            <li>Nama: Andi Wijaya</li>
                            <li>NIM: 2024006</li>
                            <li>Username: andi_wijaya</li>
                            <li>Email: andi.wijaya@university.ac.id</li>
                            <li>Password: andi123</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <strong>Contoh 2:</strong>
                        <ul class="list-unstyled ms-3">
                            <li>Nama: Sari Dewi</li>
                            <li>NIM: 2024007</li>
                            <li>Username: sari_dewi</li>
                            <li>Email: sari.dewi@university.ac.id</li>
                            <li>Password: sari123</li>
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
    
    if (password !== confirmPassword) {
        this.setCustomValidity('Password tidak cocok');
    } else {
        this.setCustomValidity('');
    }
});

// Auto generate username dari nama
document.getElementById('nama_lengkap').addEventListener('input', function() {
    const nama = this.value.toLowerCase().replace(/\s+/g, '_');
    document.getElementById('username').value = nama;
});
</script>
<?= $this->endSection() ?>