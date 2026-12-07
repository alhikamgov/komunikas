<?= $this->extend('layouts/main') ?>

<?= $this->section('sidebar_menu') ?>
<li><a href="<?= base_url('anggota/dashboard') ?>" class="active"><i class="bi bi-house"></i> Beranda</a></li>
<li><a href="#"><i class="bi bi-receipt"></i> Tagihan Saya</a></li>
<li><a href="#"><i class="bi bi-clock-history"></i> Riwayat</a></li>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">
        <h5 class="mb-2">Selamat datang, <?= esc($nama) ?> 🌿</h5>
        <p class="text-muted mb-0">
            Halaman tagihan & pembayaran akan muncul di <em>Modul 2 & 3</em>.
        </p>
    </div>
</div>
<?= $this->endSection() ?>