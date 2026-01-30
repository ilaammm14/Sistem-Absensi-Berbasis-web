<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Edit Jadwal
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/admin/jadwal/edit/' . $jadwal['id_jadwal']) ?>
                    <div class="mb-3">
                        <label for="id_mk" class="form-label">Mata Kuliah</label>
                        <select class="form-select <?= session('errors.id_mk') ? 'is-invalid' : '' ?>" 
                                id="id_mk" 
                                name="id_mk" 
                                required>
                            <option value="">Pilih Mata Kuliah</option>
                            <?php foreach ($mata_kuliah as $mk): ?>
                                <option value="<?= $mk['id_mk'] ?>" 
                                        <?= old('id_mk', $jadwal['id_mk']) == $mk['id_mk'] ? 'selected' : '' ?>>
                                    <?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (session('errors.id_mk')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.id_mk') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="hari" class="form-label">Hari</label>
                        <select class="form-select <?= session('errors.hari') ? 'is-invalid' : '' ?>" 
                                id="hari" 
                                name="hari" 
                                required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin" <?= old('hari', $jadwal['hari']) == 'Senin' ? 'selected' : '' ?>>Senin</option>
                            <option value="Selasa" <?= old('hari', $jadwal['hari']) == 'Selasa' ? 'selected' : '' ?>>Selasa</option>
                            <option value="Rabu" <?= old('hari', $jadwal['hari']) == 'Rabu' ? 'selected' : '' ?>>Rabu</option>
                            <option value="Kamis" <?= old('hari', $jadwal['hari']) == 'Kamis' ? 'selected' : '' ?>>Kamis</option>
                            <option value="Jumat" <?= old('hari', $jadwal['hari']) == 'Jumat' ? 'selected' : '' ?>>Jumat</option>
                            <option value="Sabtu" <?= old('hari', $jadwal['hari']) == 'Sabtu' ? 'selected' : '' ?>>Sabtu</option>
                        </select>
                        <?php if (session('errors.hari')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.hari') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                                <input type="time" 
                                       class="form-control <?= session('errors.jam_mulai') ? 'is-invalid' : '' ?>" 
                                       id="jam_mulai" 
                                       name="jam_mulai" 
                                       value="<?= old('jam_mulai', $jadwal['jam_mulai']) ?>"
                                       required>
                                <?php if (session('errors.jam_mulai')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.jam_mulai') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                                <input type="time" 
                                       class="form-control <?= session('errors.jam_selesai') ? 'is-invalid' : '' ?>" 
                                       id="jam_selesai" 
                                       name="jam_selesai" 
                                       value="<?= old('jam_selesai', $jadwal['jam_selesai']) ?>"
                                       required>
                                <?php if (session('errors.jam_selesai')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.jam_selesai') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="ruangan" class="form-label">Ruangan</label>
                        <input type="text" 
                               class="form-control" 
                               id="ruangan" 
                               name="ruangan" 
                               value="<?= old('ruangan', $jadwal['ruangan']) ?>"
                               placeholder="Contoh: Lab Komputer 1"
                               required>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/admin/jadwal" class="btn btn-secondary me-md-2">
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