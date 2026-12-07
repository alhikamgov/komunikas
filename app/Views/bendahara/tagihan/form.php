<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $tagihan !== null; ?>
<?php $prefillAnggota = (int) ($_GET['anggota'] ?? ($tagihan['id_anggota'] ?? 0)); ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-receipt"></i> <?= $isEdit ? 'Edit' : 'Tambah' ?> Tagihan
    </div>
    <div class="card-body">
        <form method="post"
              action="<?= base_url($isEdit ? 'bendahara/tagihan/update/' . $tagihan['id'] : 'bendahara/tagihan/store') ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Tagihan <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control"
                           value="<?= esc(old('judul', $tagihan['judul'] ?? '')) ?>"
                           maxlength="200" required placeholder="mis. Kas Bulanan Januari 2025">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Periode</label>
                    <input type="text" name="periode" class="form-control"
                           value="<?= esc(old('periode', $tagihan['periode'] ?? '')) ?>"
                           maxlength="50" placeholder="mis. 2025-01">
                    <small class="text-muted">Bebas sesuai kebutuhan.</small>
                </div>

                <?php if (!$isEdit): ?>
                    <div class="col-md-6">
                        <label class="form-label">Anggota <span class="text-danger">*</span></label>
                        <select name="id_anggota" class="form-select" required>
                            <option value="">— Pilih Anggota —</option>
                            <?php foreach ($anggota as $a): ?>
                                <option value="<?= $a['id'] ?>"
                                    <?= (int) old('id_anggota', $prefillAnggota) === (int) $a['id'] ? 'selected' : '' ?>>
                                    <?= esc($a['id_anggota']) ?> — <?= esc($a['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php else: ?>
                    <div class="col-md-6">
                        <label class="form-label">Anggota</label>
                        <input type="text" class="form-control" disabled
                               value="<?= esc($anggota[array_search($tagihan['id_anggota'], array_column($anggota, 'id'))]['nama'] ?? '—') ?>">
                        <small class="text-muted">Anggota tidak dapat diubah saat edit.</small>
                    </div>
                <?php endif; ?>

                <div class="col-md-3">
                    <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="nominal" class="form-control"
                           value="<?= esc(old('nominal', $tagihan['nominal'] ?? '')) ?>"
                           min="1" step="any" required placeholder="50000">
                    <small class="text-muted">Bebas, mis. 20000 atau 25000.</small>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jatuh Tempo <span class="text-danger">*</span></label>
                    <input type="date" name="jatuh_tempo" class="form-control"
                           value="<?= esc(old('jatuh_tempo', $tagihan['jatuh_tempo'] ?? '')) ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" maxlength="500"
                              placeholder="Opsional — penjelasan tagihan"><?= esc(old('deskripsi', $tagihan['deskripsi'] ?? '')) ?></textarea>
                </div>
            </div>

            <?php if ($isEdit && $tagihan['nominal_terbayar'] > 0): ?>
                <div class="alert alert-warning mt-3" style="font-size:13px;">
                    <i class="bi bi-exclamation-triangle"></i>
                    Tagihan ini sudah dibayar <strong><?= rupiah($tagihan['nominal_terbayar']) ?></strong>.
                    Perubahan nominal bisa memengaruhi status pembayaran.
                </div>
            <?php endif; ?>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Tagihan' ?>
                </button>
                <a href="<?= base_url('bendahara/tagihan') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>