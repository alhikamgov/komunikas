<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-upload"></i> Import Anggota dari CSV</div>
            <div class="card-body">
                <form method="post" action="<?= base_url('bendahara/anggota/import') ?>"
                      enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">File CSV <span class="text-danger">*</span></label>
                        <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                        <small class="text-muted">Maksimal 2MB. Format: CSV dengan header di baris pertama.</small>
                    </div>

                    <div class="alert alert-warning" style="font-size:13px;">
                        <strong><i class="bi bi-info-circle"></i> Format CSV:</strong>
                        <pre class="mt-2 mb-0" style="font-size:12px;background:#fff;padding:10px;border-radius:6px;">id_anggota,nama,tanggal_lahir,no_wa,email,alamat
10000010,Dedi Kurniawan,1993-05-12,628111222333,dedi@mail.com,Jl. Merdeka 1
10000011,Eka Putri,1997-08-25,628111222334,,</pre>
                    </div>

                    <div class="alert alert-danger" style="font-size:13px;">
                        <strong><i class="bi bi-exclamation-triangle"></i> Aturan:</strong>
                        <ul class="mb-0 mt-1">
                            <li><strong>ID Anggota</strong>: 8–16 digit angka, unik</li>
                            <li><strong>Tanggal lahir</strong>: diterima <code>1995-03-15</code>, <code>15/03/1995</code>, atau <code>19950315</code> → otomatis dinormalisasi</li>
                            <li><strong>No WA</strong>: diterima <code>081234567890</code>, <code>6281234567890</code>, atau <code>+6281234567890</code> → otomatis dinormalisasi ke <code>62xxx</code>. Total 10–15 digit.</li>
                            <li>Baris yang gagal validasi akan dilewati (tidak menggagalkan seluruh proses)</li>
                            <li>Status otomatis <code>aktif</code></li>
                        </ul>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">
                            <i class="bi bi-upload"></i> Mulai Import
                        </button>
                        <a href="<?= base_url('bendahara/anggota') ?>" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-file-earmark-text"></i> Template CSV</div>
            <div class="card-body">
                <p class="text-muted" style="font-size:13px;">
                    Download template di bawah, isi dengan data anggota, lalu upload kembali.
                </p>
                <a href="<?= base_url('bendahara/anggota/import?template=1') ?>"
                   id="btnTemplate" class="btn btn-outline-secondary w-100 mb-2">
                    <i class="bi bi-download"></i> Download Template
                </a>
                <button type="button" class="btn btn-outline-secondary w-100" onclick="copyTemplate()">
                    <i class="bi bi-clipboard"></i> Copy Template Header
                </button>
                <div class="mt-3 p-2 bg-light" style="font-size:12px;border-radius:8px;">
                    <strong>Tips:</strong> Buka CSV di Excel atau Google Sheets. Simpan dengan encoding <code>UTF-8</code>.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyTemplate() {
    const header = 'id_anggota,nama,tanggal_lahir,no_wa,email,alamat';
    navigator.clipboard.writeText(header).then(() => {
        alert('Header CSV berhasil di-copy!');
    });
}
// Download template via JS (client-side, tanpa buat file di server)
document.getElementById('btnTemplate').addEventListener('click', function(e) {
    e.preventDefault();
    const content = "id_anggota,nama,tanggal_lahir,no_wa,email,alamat\n" +
                    "10000010,Dedi Kurniawan,1993-05-12,628111222333,dedi@mail.com,Jl. Merdeka 1\n" +
                    "10000011,Eka Putri,1997-08-25,628111222334,,\n";
    const blob = new Blob([content], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'template-anggota.csv';
    a.click();
    URL.revokeObjectURL(a.href);
});
</script>
<?= $this->endSection() ?>