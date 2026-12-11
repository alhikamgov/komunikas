<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $anggota !== null; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-person-plus"></i> <?= $isEdit ? 'Edit' : 'Tambah' ?> Anggota
    </div>
    <div class="card-body">

        <form method="post" action="<?= base_url($isEdit ? 'bendahara/anggota/update/' . $anggota['id'] : 'bendahara/anggota/store') ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID Anggota <span class="text-danger">*</span></label>
                    <input type="text" name="id_anggota" class="form-control"
                           value="<?= esc(old('id_anggota', $anggota['id_anggota'] ?? '')) ?>"
                           minlength="8" maxlength="16" inputmode="numeric"
                           pattern="\d{8,16}" required
                           placeholder="8–16 digit angka">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= esc(old('nama', $anggota['nama'] ?? '')) ?>"
                           maxlength="100" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                           value="<?= esc(old('tanggal_lahir', $anggota['tanggal_lahir'] ?? '')) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">PIN Keamanan (6 Angka)</label>
                    <input type="text" name="pin" class="form-control"
                           placeholder="<?= $isEdit ? 'Kosongkan jika tidak ingin ganti' : 'Default: 123456' ?>"
                           maxlength="6" pattern="\d{6}" inputmode="numeric">
                </div>

                <div class="col-md-6">
                    <label class="form-label">No. WhatsApp</label>
                    <input type="text" name="no_wa" class="form-control"
                           value="<?= esc(old('no_wa', $anggota['no_wa'] ?? '')) ?>"
                           maxlength="20" placeholder="628xxxxxxxxxx">
                    <small class="text-muted">Format: <code>6281234567890</code> (untuk notifikasi).</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= esc(old('email', $anggota['email'] ?? '')) ?>"
                           maxlength="150">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="aktif"    <?= old('status', $anggota['status'] ?? 'aktif') === 'aktif'    ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= old('status', $anggota['status'] ?? 'aktif') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" maxlength="500"><?= esc(old('alamat', $anggota['alamat'] ?? '')) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Anggota' ?>
                </button>
                <a href="<?= base_url('bendahara/anggota') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>