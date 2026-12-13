<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $sisa = $tagihan['nominal'] - $tagihan['nominal_terbayar']; ?>

<!-- Load Midtrans Snap JS -->
<?php $clientKey = (new \App\Models\PengaturanModel())->getVal('midtrans_client_key'); ?>
<script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="<?= esc($clientKey) ?>"></script>

<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt"></i> Detail Tagihan</span>
                <?= status_badge($tagihan['status']) ?>
            </div>
            <div class="card-body">
                <h4 class="mb-1"><?= esc($tagihan['judul']) ?></h4>
                <p class="text-muted mb-4" style="font-size:13px;">
                    <?= esc($tagihan['periode'] ?: '-') ?> · JT: <?= date('d F Y', strtotime($tagihan['jatuh_tempo'])) ?>
                </p>

                <!-- Tampilan Nominal -->
                <?php if ($sisa > 0): ?>
                    <div class="row g-3 mb-4 text-center">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-3">
                                <div class="text-muted mb-1" style="font-size:12px;">Total Tagihan</div>
                                <div class="fw-bold" style="font-size:15px;"><?= rupiah($tagihan['nominal']) ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:#fdecea;">
                                <div class="text-danger mb-1" style="font-size:12px;">Sisa Tagihan</div>
                                <div class="fw-bold text-danger" style="font-size:15px;"><?= rupiah($sisa) ?></div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row g-3 mb-4 text-center">
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3">
                                <div class="text-muted mb-1" style="font-size:12px;">Total Tagihan</div>
                                <div class="fw-bold" style="font-size:18px;"><?= rupiah($tagihan['nominal']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($tagihan['deskripsi'])): ?>
                    <div class="alert alert-secondary py-2" style="font-size:13px;">
                        <strong>Catatan:</strong> <?= nl2br(esc($tagihan['deskripsi'])) ?>
                    </div>
                <?php endif; ?>

                <?php if ($sisa > 0): ?>
                    <!-- Tombol Bayar & Loading -->
                    <div class="mt-4 border-top pt-4">
                        <div class="alert alert-info py-2" style="font-size:13px;">
                            <i class="bi bi-info-circle"></i> Pembayaran harus lunas sebesar <strong><?= rupiah($sisa) ?></strong>.
                        </div>
                        
                        <button id="btnBayar" class="btn btn-primary btn-lg w-100" data-id="<?= $tagihan['id'] ?>">
                            <i class="bi bi-credit-card"></i> Bayar Sekarang
                        </button>
                        
                        <div id="loading" class="text-center mt-3 d-none">
                            <div class="spinner-border text-primary" role="status"></div>
                            <div class="mt-2 text-muted" id="loadingText">Menyiapkan pembayaran...</div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success text-center mb-0 mt-4">
                        <i class="bi bi-check-circle" style="font-size:24px;"></i>
                        <div class="mt-2 fw-semibold">Tagihan sudah lunas. Terima kasih!</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Riwayat Pembayaran -->
        <?php if (!empty($pembayaran)): ?>
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-clock-history"></i> Riwayat Pembayaran</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-end">Nominal</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pembayaran as $p): ?>
                            <tr>
                                <td><?= $p['paid_at'] ? date('d M Y H:i', strtotime($p['paid_at'])) : date('d M Y H:i', strtotime($p['created_at'])) ?></td>
                                <td class="text-end"><?= rupiah($p['nominal']) ?></td>
                                <td class="text-center">
                                    <?php
                                    $w = ['success' => '#4CAF7D', 'pending' => '#F2B134', 'failed' => '#E5766E', 'expired' => '#999'][$p['status']] ?? '#999';
                                    $l = ['success' => 'Sukses', 'pending' => 'Menunggu', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'][$p['status']] ?? $p['status'];
                                    ?>
                                    <span class="badge-status" style="background:<?= $w ?>20;color:<?= $w ?>;"><?= $l ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnBayar = document.getElementById('btnBayar');
    const loading = document.getElementById('loading');
    const loadingText = document.getElementById('loadingText');
    const dashboardUrl = '<?= base_url(session()->get('bendahara_id') ? 'bendahara/dashboard' : 'anggota/dashboard') ?>';

    // Fungsi Polling Cek Status
    function cekStatusMidtrans(orderId, attempt = 1) {
        fetch('<?= base_url('anggota/pembayaran/check/') ?>' + orderId, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                loadingText.innerText = 'Pembayaran Berhasil! Mengalihkan...';
                setTimeout(() => window.location.href = dashboardUrl, 1000);
            } else if (attempt < 3) {
                // Coba 3 kali dengan jeda 2 detik jika masih pending
                loadingText.innerText = `Memverifikasi pembayaran... (${attempt}/3)`;
                setTimeout(() => cekStatusMidtrans(orderId, attempt + 1), 2000);
            } else {
                // Jika tetap pending, arahkan ke dashboard
                window.location.href = dashboardUrl;
            }
        })
        .catch(() => {
            window.location.href = dashboardUrl;
        });
    }

    if (btnBayar) {
        btnBayar.addEventListener('click', function() {
            const idTagihan = this.dataset.id;
            loading.classList.remove('d-none');
            loadingText.innerText = 'Menyiapkan pembayaran...';
            this.disabled = true;

            fetch('<?= base_url('anggota/pembayaran/ajax/') ?>' + idTagihan, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': '<?= csrf_hash() ?>' }
            })
            .then(res => res.json())
            .then(data => {
                loading.classList.add('d-none');
                if (data.error) {
                    alert(data.error);
                    btnBayar.disabled = false;
                    return;
                }

                // Tampilkan Pop-up Midtrans
                snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        // JIKA MIDTRANS MENGIRIM SINYAL SUKSES
                        loading.classList.remove('d-none');
                        loadingText.innerText = 'Pembayaran diterima! Memverifikasi status...';
                        cekStatusMidtrans(data.order_id);
                    },
                    onPending: function(result) {
                        // JIKA MIDTRANS MENGIRIM SINYAL PENDING
                        loading.classList.remove('d-none');
                        loadingText.innerText = 'Menunggu pembayaran...';
                        cekStatusMidtrans(data.order_id);
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        btnBayar.disabled = false;
                        loading.classList.add('d-none');
                    },
                    onClose: function() {
                        // JIKA USER MENUTUP POP-UP (INI KUNCINYA)
                        // Apapun yang terjadi, kita paksa cek status ke backend
                        if (loading.classList.contains('d-none')) {
                            loading.classList.remove('d-none');
                            loadingText.innerText = 'Memeriksa status pembayaran...';
                            
                            // Beri jeda 1 detik sebelum cek agar Midtrans sempat update datanya
                            setTimeout(() => {
                                cekStatusMidtrans(data.order_id);
                            }, 1000);
                        }
                    }
                });
            })
            .catch(err => {
                loading.classList.add('d-none');
                alert('Terjadi kesalahan sistem.');
                btnBayar.disabled = false;
            });
        });
    }
});
</script>
<?= $this->endSection() ?>