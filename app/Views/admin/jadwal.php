<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-calendar me-2"></i>
                Kelola Jadwal
            </h2>
            <a href="/admin/jadwal/create" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Tambah Jadwal
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if (empty($jadwal)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada jadwal</h5>
                        <p class="text-muted">Klik tombol "Tambah Jadwal" untuk menambah jadwal perkuliahan</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mata Kuliah</th>
                                    <th>Dosen</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Ruangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jadwal as $index => $j): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= $j['nama_mk'] ?></strong><br>
                                        <small class="text-muted"><?= $j['kode_mk'] ?></small>
                                    </td>
                                    <td><?= $j['dosen'] ?></td>
                                    <td><?= $j['hari'] ?></td>
                                    <td><?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?></td>
                                    <td><?= $j['ruangan'] ?></td>
                                    <td>
                                        <a href="/admin/jadwal/edit/<?= $j['id_jadwal'] ?>" 
                                           class="btn btn-sm btn-outline-primary me-1" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <a href="/admin/jadwal/delete/<?= $j['id_jadwal'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus jadwal <?= $j['nama_mk'] ?> - <?= $j['hari'] ?>?\n\nSemua token dan data absensi terkait akan ikut terhapus.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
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