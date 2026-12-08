<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<form method="post" action="<?= base_url('bendahara/pengaturan') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- ============ IDENTITAS ORGANISASI ============ -->
    <div class="card mb-3">
        <div class="card-header"><i class="bi bi-building"></i> Identitas Organisasi</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Organisasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_organisasi" class="form-control" required maxlength="100"
                           value="<?= esc($setting['nama_organisasi'] ?? 'KomuniKas') ?>">
                    <small class="text-muted">Berlaku di sidebar, landing page, PDF, dan Excel.</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kontak (email/HP)</label>
                    <input type="text" name="kontak" class="form-control" maxlength="100"
                           value="<?= esc($setting['kontak'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">No. WA Bendahara</label>
                    <input type="text" name="wa_bendahara" class="form-control" maxlength="20"
                           value="<?= esc($setting['wa_bendahara'] ?? '') ?>"
                           placeholder="628xxxxxxxxxx">
                    <small class="text-muted">Penerima notifikasi &amp; laporan WA.</small>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="2" maxlength="300"><?= esc($setting['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" maxlength="300"><?= esc($setting['alamat'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ LOGO ============ -->
    <div class="card mb-3">
        <div class="card-header"><i class="bi bi-image"></i> Logo Organisasi</div>
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-3 text-center">
                    <?php if ($logoUrl = app_logo_url()): ?>
                        <img src="<?= esc($logoUrl) ?>?v=<?= time() ?>" alt="Logo"
                             style="max-width:120px;max-height:120px;object-fit:contain;
                                    border:1px solid var(--border);border-radius:10px;padding:8px;background:#fff;">
                    <?php else: ?>
                        <div class="text-muted" style="padding:30px;border:1px dashed var(--border);border-radius:10px;">
                            <i class="bi bi-image" style="font-size:32px;"></i>
                            <div class="mt-1" style="font-size:12px;">Belum ada logo</div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Upload Logo Baru</label>
                    <input type="file" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.svg,.webp">
                    <small class="text-muted">PNG/JPG/SVG/WEBP · maks 2MB · direkomendasikan 200×200px</small>
                    <?php if (!empty($setting['logo'])): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="clear_logo" id="clear_logo" value="1">
                            <label class="form-check-label" for="clear_logo" style="font-size:13px;color:#E5766E;">
                                Hapus logo saat ini
                            </label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ TEMA WARNA ============ -->
    <div class="card mb-3">
        <div class="card-header"><i class="bi bi-palette"></i> Tema Warna Aplikasi</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Warna Primer</label>
                    <input type="color" name="tema_primary" class="form-control form-control-color"
                           style="width:100%;height:44px;"
                           value="<?= esc(app_tema('primary', '#7FB77E')) ?>">
                    <small class="text-muted">Tombol, link, aksen.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Warna Primer Gelap</label>
                    <input type="color" name="tema_primary_dark" class="form-control form-control-color"
                           style="width:100%;height:44px;"
                           value="<?= esc(app_tema('primary_dark', '#5B8A72')) ?>">
                    <small class="text-muted">Sidebar, hover.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Warna Sekunder</label>
                    <input type="color" name="tema_secondary" class="form-control form-control-color"
                           style="width:100%;height:44px;"
                           value="<?= esc(app_tema('secondary', '#D4E7C5')) ?>">
                    <small class="text-muted">Badge, highlight, background aksen.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ KREDENSIAL (OPSIONAL) ============ -->
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-key"></i> Kredensial Integrasi</span>
            <span class="badge-status" style="background:#fff6e1;color:#8a6b16;">Modul 3 & 4 (belum aktif)</span>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3" style="font-size:13px;">
                Kosongkan untuk sementara. Isi saat Modul 3 (DOKU) &amp; Modul 4 (Fonnte) siap.
            </p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">DOKU Client ID</label>
                    <input type="text" name="doku_client_id" class="form-control"
                           value="<?= esc($setting['doku_client_id'] ?? '') ?>"
                           placeholder="BRN-xxxxxxx">
                </div>
                <div class="col-md-4">
                    <label class="form-label">DOKU Secret Key</label>
                    <input type="password" name="doku_secret" class="form-control"
                           value="<?= esc($setting['doku_secret'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fonnte Token</label>
                    <input type="password" name="fonnte_token" class="form-control"
                           value="<?= esc($setting['fonnte_token'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">
            <i class="bi bi-check-lg"></i> Simpan Pengaturan
        </button>
        <a href="<?= base_url('bendahara/dashboard') ?>" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

<?= $this->endSection() ?>