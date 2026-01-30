<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-key me-2"></i>
                Generate Token Absensi
            </h2>
            <a href="/admin/token" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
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
                    <i class="fas fa-plus-circle me-2"></i>
                    Buat Token Baru
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/token/generate') ?>
                    <div class="mb-3">
                        <label for="id_jadwal" class="form-label">Pilih Jadwal</label>
                        <select class="form-select" id="id_jadwal" name="id_jadwal" required>
                            <option value="">Pilih Jadwal Perkuliahan</option>
                            <?php foreach ($jadwal as $j): ?>
                                <option value="<?= $j['id_jadwal'] ?>" <?= old('id_jadwal') == $j['id_jadwal'] ? 'selected' : '' ?>>
                                    <?= $j['nama_mk'] ?> - <?= $j['hari'] ?> (<?= $j['jam_mulai'] ?>-<?= $j['jam_selesai'] ?>) - <?= $j['ruangan'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="durasi" class="form-label">Durasi Token (Menit)</label>
                        <select class="form-select" id="durasi" name="durasi" required>
                            <option value="">Pilih Durasi</option>
                            <option value="5" <?= old('durasi') == '5' ? 'selected' : '' ?>>5 Menit</option>
                            <option value="10" <?= old('durasi') == '10' ? 'selected' : '' ?>>10 Menit</option>
                            <option value="15" <?= old('durasi') == '15' ? 'selected' : '' ?>>15 Menit</option>
                            <option value="20" <?= old('durasi') == '20' ? 'selected' : '' ?>>20 Menit</option>
                            <option value="30" <?= old('durasi') == '30' ? 'selected' : '' ?>>30 Menit</option>
                        </select>
                        <div class="form-text">Token akan aktif selama durasi yang dipilih</div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Token akan dibuat secara otomatis dengan kode unik</li>
                            <li>Token akan aktif segera setelah dibuat</li>
                            <li>Mahasiswa dapat menggunakan token untuk absensi selama durasi yang ditentukan</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/admin/token" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-key me-2"></i>
                            Generate Token
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>