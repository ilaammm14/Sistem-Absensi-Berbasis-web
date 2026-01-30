<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-check-circle me-2"></i>
            Input Absensi
        </h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center bg-success text-white">
                <h4 class="mb-0">
                    <i class="fas fa-qrcode me-2"></i>
                    Masukkan Kode Token
                </h4>
            </div>
            <div class="card-body">
                <?= form_open('/mahasiswa/absensi/process') ?>
                    <div class="mb-4">
                        <label for="kode_token" class="form-label">Kode Token Absensi</label>
                        <input type="text" class="form-control form-control-lg text-center" 
                               id="kode_token" name="kode_token" placeholder="Masukkan kode token" 
                               style="letter-spacing: 3px; font-weight: bold; font-size: 1.5rem;" 
                               maxlength="10" required>
                        <div class="form-text text-center">
                            Dapatkan kode token dari dosen pengampu mata kuliah
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check me-2"></i>
                            Submit Absensi
                        </button>
                    </div>
                <?= form_close() ?>
                
                <hr>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Petunjuk:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Pastikan Anda berada di kelas saat melakukan absensi</li>
                        <li>Token hanya berlaku dalam waktu terbatas</li>
                        <li>Satu mahasiswa hanya bisa absen sekali per pertemuan</li>
                        <li>Status kehadiran ditentukan berdasarkan waktu absensi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar me-2"></i>
                    Jadwal Hari Ini
                </h5>
            </div>
            <div class="card-body">
                <?php 
                $hari_ini = date('l');
                $hari_indonesia = [
                    'Monday' => 'Senin',
                    'Tuesday' => 'Selasa', 
                    'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis',
                    'Friday' => 'Jumat',
                    'Saturday' => 'Sabtu',
                    'Sunday' => 'Minggu'
                ];
                $jadwal_hari_ini = array_filter($jadwal, function($j) use ($hari_indonesia, $hari_ini) {
                    return $j['hari'] === $hari_indonesia[$hari_ini];
                });
                ?>
                
                <?php if (empty($jadwal_hari_ini)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Tidak ada jadwal kuliah hari ini</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($jadwal_hari_ini as $j): ?>
                        <div class="border rounded p-3 mb-3">
                            <h6 class="mb-1"><?= $j['nama_mk'] ?></h6>
                            <p class="text-muted mb-1">
                                <i class="fas fa-user me-1"></i><?= $j['dosen'] ?>
                            </p>
                            <p class="text-muted mb-1">
                                <i class="fas fa-clock me-1"></i><?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?>
                            </p>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i><?= $j['ruangan'] ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('kode_token').addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
});
</script>
<?= $this->endSection() ?>