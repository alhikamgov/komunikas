<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $isEdit = $kas !== null; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-safe"></i> <?= $isEdit ? 'Edit' : 'Tambah' ?> Transaksi Kas
    </div>
    <div class="card-body">
        <form method="post"
              action="<?= base_url($isEdit ? 'bendahara/kas-besar/update/' . $kas['id'] : 'bendahara/kas-besar/store') ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" required
                           value="<?= esc(old('tanggal', $kas['tanggal'] ?? date('Y-m-d'))) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tipe <span class="text-danger">*</span></label>
                    <select name="tipe" id="tipe" class="form-select" required
                            onchange="updateKategori()">
                        <option value="masuk"  <?= old('tipe', $kas['tipe'] ?? 'masuk')  === 'masuk'  ? 'selected' : '' ?>>Masuk</option>
                        <option value="keluar" <?= old('tipe', $kas['tipe'] ?? 'masuk')  === 'keluar' ? 'selected' : '' ?>>Keluar</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategori" class="form-select" required>
                        <!-- diisi JS -->
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="nominal" class="form-control" required
                           min="1" step="any"
                           value="<?= esc(old('nominal', $kas['nominal'] ?? '')) ?>"
                           placeholder="50000">
                </div>

                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" maxlength="500"
                              placeholder="Deskripsi transaksi (opsional)"><?= esc(old('keterangan', $kas['keterangan'] ?? '')) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Transaksi' ?>
                </button>
                <a href="<?= base_url('bendahara/kas-besar') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    const KATEGORI_MASUK  = <?= json_encode($masuk) ?>;
    const KATEGORI_KELUAR = <?= json_encode($keluar) ?>;
    const currentKat = <?= json_encode(old('kategori', $kas['kategori'] ?? '')) ?>;

    function updateKategori() {
        const tipe = document.getElementById('tipe').value;
        const list = tipe === 'masuk' ? KATEGORI_MASUK : KATEGORI_KELUAR;
        const sel  = document.getElementById('kategori');
        sel.innerHTML = '';
        list.forEach((k) => {
            const opt = document.createElement('option');
            opt.value = k;
            opt.textContent = k;
            if (k === currentKat) opt.selected = true;
            sel.appendChild(opt);
        });
    }
    updateKategori();
</script>
<?= $this->endSection() ?>