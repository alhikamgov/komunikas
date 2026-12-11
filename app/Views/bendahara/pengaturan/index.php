<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<form method="post" action="<?= base_url('bendahara/pengaturan') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="card mb-3">
        <div class="card-header py-2"><i class="bi bi-building"></i> Identitas Organisasi</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Organisasi</label>
                    <input type="text" name="nama_organisasi" class="form-control" required maxlength="100"
                           value="<?= esc($setting['nama_organisasi'] ?? 'KomuniKas') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nama Ketua</label>
                    <input type="text" name="nama_ketua" class="form-control" maxlength="100"
                           value="<?= esc($setting['nama_ketua'] ?? 'Ketua Organisasi') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nama Bendahara</label>
                    <input type="text" name="nama_bendahara" class="form-control" maxlength="100"
                           value="<?= esc($setting['nama_bendahara'] ?? 'Bendahara Utama') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">WA Bendahara</label>
                    <input type="text" name="wa_bendahara" class="form-control" maxlength="20"
                           value="<?= esc($setting['wa_bendahara'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">WA Ketua</label>
                    <input type="text" name="wa_ketua" class="form-control" maxlength="20"
                           value="<?= esc($setting['wa_ketua'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control" maxlength="200"
                           value="<?= esc($setting['alamat'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi" class="form-control" maxlength="150"
                           value="<?= esc($setting['deskripsi'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header py-2"><i class="bi bi-image"></i> Logo & Tema</div>
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-2 text-center">
                    <?php if ($logoUrl = app_logo_url()): ?>
                        <img src="<?= esc($logoUrl) ?>?v=<?= time() ?>" style="max-width:80px;max-height:80px;object-fit:contain;">
                    <?php else: ?>
                        <div class="text-muted" style="font-size:12px;">No Logo</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <input type="file" name="logo" class="form-control form-control-sm" accept=".png,.jpg,.jpeg,.svg">
                    <?php if (!empty($setting['logo'])): ?>
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" name="clear_logo" id="clear_logo" value="1">
                            <label class="form-check-label text-danger" for="clear_logo" style="font-size:12px;">Hapus Logo</label>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Warna Primer</label>
                    <input type="color" name="tema_primary" class="form-control form-control-color w-100"
                           value="<?= esc(app_tema('primary', '#7FB77E')) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Warna Gelap</label>
                    <input type="color" name="tema_primary_dark" class="form-control form-control-color w-100"
                           value="<?= esc(app_tema('primary_dark', '#5B8A72')) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Warna Sekunder</label>
                    <input type="color" name="tema_secondary" class="form-control form-control-color w-100"
                           value="<?= esc(app_tema('secondary', '#D4E7C5')) ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header py-2"><i class="bi bi-key"></i> Kredensial Integrasi</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">DOKU Client ID</label>
                    <input type="text" name="doku_client_id" class="form-control" value="<?= esc($setting['doku_client_id'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">DOKU Secret Key</label>
                    <input type="password" name="doku_secret" class="form-control" value="<?= esc($setting['doku_secret'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fonnte Token</label>
                    <input type="password" name="fonnte_token" class="form-control" value="<?= esc($setting['fonnte_token'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Pengaturan</button>
</form>

<?= $this->endSection() ?>