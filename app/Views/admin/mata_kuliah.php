<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-book me-2"></i>
                Kelola Mata Kuliah
            </h2>
            <a href="/admin/mata-kuliah/create" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Tambah Mata Kuliah
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if (empty($mata_kuliah)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada mata kuliah</h5>
                        <p class="text-muted">Klik tombol "Tambah Mata Kuliah" untuk menambah data</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode MK</th>
                                    <th>Nama Mata Kuliah</th>
                                    <th>Dosen</th>
                                    <th>SKS</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mata_kuliah as $index => $mk): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><strong><?= $mk['kode_mk'] ?></strong></td>
                                    <td><?= $mk['nama_mk'] ?></td>
                                    <td><?= $mk['dosen'] ?></td>
                                    <td><?= $mk['sks'] ?></td>
                                    <td>
                                        <a href="/admin/mata-kuliah/edit/<?= $mk['id_mk'] ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/admin/mata-kuliah/delete/<?= $mk['id_mk'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus mata kuliah <?= $mk['nama_mk'] ?>?')">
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