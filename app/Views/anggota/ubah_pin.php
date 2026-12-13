<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-shield-lock"></i> Ubah PIN Keamanan</div>
            <div class="card-body">
                <form method="post" action="<?= base_url('anggota/ubah-pin') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">PIN Lama</label>
                        <input type="password" name="pin_lama" class="form-control" maxlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">PIN Baru (6 Angka)</label>
                        <input type="password" name="pin_baru" class="form-control" maxlength="6" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Konfirmasi PIN Baru</label>
                        <input type="password" name="konfirmasi_pin" class="form-control" maxlength="6" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Simpan PIN Baru</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>