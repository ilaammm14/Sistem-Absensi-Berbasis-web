<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="fas fa-plus me-2"></i>
                Tambah Mata Kuliah
            </h2>
            <a href="/admin/mata-kuliah" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <?= form_open('/admin/mata-kuliah/create') ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                                <input type="text" class="form-control" id="kode_mk" name="kode_mk" 
                                       value="<?= old('kode_mk') ?>" placeholder="Contoh: TI001" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sks" class="form-label">SKS</label>
                                <select class="form-select" id="sks" name="sks" required>
                                    <option value="">Pilih SKS</option>
                                    <option value="1" <?= old('sks') == '1' ? 'selected' : '' ?>>1 SKS</option>
                                    <option value="2" <?= old('sks') == '2' ? 'selected' : '' ?>>2 SKS</option>
                                    <option value="3" <?= old('sks') == '3' ? 'selected' : '' ?>>3 SKS</option>
                                    <option value="4" <?= old('sks') == '4' ? 'selected' : '' ?>>4 SKS</option>
                                    <option value="6" <?= old('sks') == '6' ? 'selected' : '' ?>>6 SKS</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                        <input type="text" class="form-control" id="nama_mk" name="nama_mk" 
                               value="<?= old('nama_mk') ?>" placeholder="Contoh: Pemrograman Web" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="dosen" class="form-label">Nama Dosen</label>
                        <input type="text" class="form-control" id="dosen" name="dosen" 
                               value="<?= old('dosen') ?>" placeholder="Contoh: Dr. John Doe, M.Kom" required>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/admin/mata-kuliah" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Simpan
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>