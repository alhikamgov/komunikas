<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header"><i class="bi bi-people"></i> Tambah Tagihan Massal</div>
    <div class="card-body">
        <form method="post" action="<?= base_url('bendahara/tagihan/massal') ?>" id="formMassal">
            <?= csrf_field() ?>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Judul Tagihan <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" required
                           maxlength="200" placeholder="mis. Kas Bulanan Januari 2025">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Periode</label>
                    <input type="text" name="periode" class="form-control"
                           maxlength="50" placeholder="2025-01">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jatuh Tempo <span class="text-danger">*</span></label>
                    <input type="date" name="jatuh_tempo" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2" maxlength="500"
                              placeholder="Opsional — berlaku untuk semua baris"></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <div class="fw-semibold" style="font-size:14px;">Pilih Anggota & Isi Nominal</div>
                <div class="d-flex gap-2">
                    <input type="number" id="nominalDefault" class="form-control form-control-sm"
                           style="width:130px" placeholder="Nominal default" min="1" step="any">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="isiSemua()">
                        <i class="bi bi-check-all"></i> Terapkan ke Semua
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="pilihSemua()">
                        <i class="bi bi-check-square"></i> Pilih Semua
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="kosongkanSemua()">
                        <i class="bi bi-x-square"></i> Kosongkan
                    </button>
                </div>
            </div>

            <div class="table-responsive" style="max-height:500px;overflow-y:auto;">
                <table class="table align-middle mb-0">
                    <thead style="position:sticky;top:0;background:#fff;z-index:2;">
                        <tr>
                            <th style="width:40px;">
                                <input type="checkbox" id="checkAll" onchange="toggleAll(this)">
                            </th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th style="width:180px;" class="text-end">Nominal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($anggota)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">
                                Belum ada anggota aktif.
                            </td></tr>
                        <?php else: foreach ($anggota as $a): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="anggota_id[]" value="<?= $a['id'] ?>"
                                           class="check-row" onchange="toggleNominal(this)">
                                </td>
                                <td><code style="font-size:11.5px"><?= esc($a['id_anggota']) ?></code></td>
                                <td><?= esc($a['nama']) ?></td>
                                <td>
                                    <input type="number" name="nominal[<?= $a['id'] ?>]"
                                           class="form-control form-control-sm text-end nominal-input"
                                           min="1" step="any" placeholder="0" disabled>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Semua Tagihan
                </button>
                <a href="<?= base_url('bendahara/tagihan') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleAll(el) {
    document.querySelectorAll('.check-row').forEach(cb => {
        cb.checked = el.checked;
        toggleNominal(cb);
    });
}
function toggleNominal(cb) {
    const nominal = cb.closest('tr').querySelector('.nominal-input');
    nominal.disabled = !cb.checked;
    if (!cb.checked) nominal.value = '';
}
function pilihSemua() {
    document.getElementById('checkAll').checked = true;
    document.querySelectorAll('.check-row').forEach(cb => {
        cb.checked = true;
        toggleNominal(cb);
    });
}
function kosongkanSemua() {
    document.getElementById('checkAll').checked = false;
    document.querySelectorAll('.check-row').forEach(cb => {
        cb.checked = false;
        toggleNominal(cb);
    });
}
function isiSemua() {
    const def = parseFloat(document.getElementById('nominalDefault').value);
    if (!def || def <= 0) { alert('Isi nominal default dulu.'); return; }
    document.querySelectorAll('.check-row').forEach(cb => {
        if (cb.checked) {
            const nominal = cb.closest('tr').querySelector('.nominal-input');
            nominal.value = def;
        }
    });
}
</script>
<?= $this->endSection() ?>