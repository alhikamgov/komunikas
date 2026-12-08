<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3">

    <div class="col-md-4">
        <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/laporan/bulanan') ?>"
           class="text-decoration-none">
            <div class="card h-100" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body text-center p-4">
                    <div class="icon-box mx-auto mb-3" style="width:64px;height:64px;background:var(--secondary);">
                        <i class="bi bi-calendar-month" style="font-size:28px;color:var(--primary-dark)"></i>
                    </div>
                    <h5 class="mb-2">Laporan Bulanan</h5>
                    <p class="text-muted mb-0" style="font-size:13px;">
                        Rekap tagihan & pemasukan per bulan dalam setahun.
                    </p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/laporan/anggota') ?>"
           class="text-decoration-none">
            <div class="card h-100" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body text-center p-4">
                    <div class="icon-box mx-auto mb-3" style="width:64px;height:64px;background:var(--secondary);">
                        <i class="bi bi-people" style="font-size:28px;color:var(--primary-dark)"></i>
                    </div>
                    <h5 class="mb-2">Laporan Per Anggota</h5>
                    <p class="text-muted mb-0" style="font-size:13px;">
                        Rekap tagihan & pembayaran setiap anggota dalam rentang tanggal.
                    </p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/laporan/tagihan') ?>"
           class="text-decoration-none">
            <div class="card h-100" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body text-center p-4">
                    <div class="icon-box mx-auto mb-3" style="width:64px;height:64px;background:var(--secondary);">
                        <i class="bi bi-receipt-cutoff" style="font-size:28px;color:var(--primary-dark)"></i>
                    </div>
                    <h5 class="mb-2">Laporan Per Tagihan</h5>
                    <p class="text-muted mb-0" style="font-size:13px;">
                        Daftar tagihan lengkap dengan filter tanggal & status.
                    </p>
                </div>
            </div>
        </a>
    </div>

</div>
<?= $this->endSection() ?>