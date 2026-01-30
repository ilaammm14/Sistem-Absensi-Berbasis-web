<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Edit Mata Kuliah
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/mata-kuliah/edit/' . $mata_kuliah['id_mk']) ?>
                    <div class="mb-3">
                        <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                        <input type="text" 
                               class="form-control <?= session('errors.kode_mk') ? 'is-invalid' : '' ?>" 
                               id="kode_mk" 
                               name="kode_mk" 
                               value="<?= old('kode_mk', $mata_kuliah['kode_mk']) ?>"
                               required>
                        <?php if (session('errors.kode_mk')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.kode_mk') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                        <input type="text" 
                               class="form-control <?= session('errors.nama_mk') ? 'is-invalid' : '' ?>" 
                               id="nama_mk" 
                               name="nama_mk" 
                               value="<?= old('nama_mk', $mata_kuliah['nama_mk']) ?>"
                               required>
                        <?php if (session('errors.nama_mk')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.nama_mk') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="dosen" class="form-label">Dosen Pengampu</label>
                        <input type="text" 
                               class="form-control" 
                               id="dosen" 
                               name="dosen" 
                               value="<?= old('dosen', $mata_kuliah['dosen']) ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="sks" class="form-label">SKS</label>
                        <select class="form-select" id="sks" name="sks" required>
                            <option value="">Pilih SKS</option>
                            <option value="1" <?= old('sks', $mata_kuliah['sks']) == '1' ? 'selected' : '' ?>>1 SKS</option>
                            <option value="2" <?= old('sks', $mata_kuliah['sks']) == '2' ? 'selected' : '' ?>>2 SKS</option>
                            <option value="3" <?= old('sks', $mata_kuliah['sks']) == '3' ? 'selected' : '' ?>>3 SKS</option>
                            <option value="4" <?= old('sks', $mata_kuliah['sks']) == '4' ? 'selected' : '' ?>>4 SKS</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/admin/mata-kuliah" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>