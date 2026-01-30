<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-header text-center bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Login
                </h4>
            </div>
            <div class="card-body">
                <?= form_open('/login') ?>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username atau NIM</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" class="form-control" id="username" name="username" 
                                   placeholder="Masukkan username atau NIM"
                                   value="<?= old('username') ?>" required>
                        </div>
                        <small class="text-muted">Anda bisa login menggunakan username atau NIM</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login
                        </button>
                    </div>
                <?= form_close() ?>
                
                <hr>
                <div class="text-center">
                    <p class="mb-0">Belum punya akun?</p>
                    <a href="/register" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user-plus me-1"></i>
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>