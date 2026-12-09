<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$qrString   = $payment['qr_string']   ?? '';
$paymentUrl = $payment['payment_url'] ?? '';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-qr-code"></i> Pembayaran QRIS</span>
                <?php if ($payment['status'] === 'pending'): ?>
                    <span class="badge-status" style="background:#fff6e1;color:#8a6b16;">Menunggu</span>
                <?php elseif ($payment['status'] === 'success'): ?>
                    <span class="badge-status" style="background:#e4f5eb;color:#4CAF7D;">Sukses</span>
                <?php else: ?>
                    <span class="badge-status" style="background:#fdecea;color:#E5766E;"><?= esc($payment['status']) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body text-center">
                <p class="text-muted mb-1" style="font-size:13px;"><?= esc($tagihan['judul'] ?? '-') ?></p>
                <div class="fw-semibold mb-3" style="font-size:22px;"><?= rupiah($payment['nominal']) ?></div>

                <?php if ($qrString !== ''): ?>
                    <div id="qrcode" class="d-flex justify-content-center mb-3"></div>
                    <div class="text-muted mb-3" style="font-size:12px;">
                        Scan QR di atas dengan aplikasi e-wallet / m-banking yang mendukung QRIS.
                    </div>
                <?php elseif ($paymentUrl !== ''): ?>
                    <div class="alert alert-info mb-3" style="font-size:13px;">
                        <i class="bi bi-info-circle"></i>
                        Klik tombol di bawah untuk membuka halaman pembayaran DOKU, lalu scan QRIS di sana.
                    </div>
                    <a href="<?= esc($paymentUrl) ?>" target="_blank"
                       class="btn btn-primary btn-lg w-100 mb-2">
                        <i class="bi bi-box-arrow-up-right"></i> Bayar dengan QRIS
                    </a>
                <?php else: ?>
                    <div class="alert alert-danger mb-3" style="font-size:13px;">
                        <i class="bi bi-exclamation-triangle"></i> Link pembayaran tidak tersedia. Silakan buat ulang.
                    </div>
                <?php endif; ?>

                <div class="text-muted mt-2" style="font-size:12px;">
                    Order ID: <code><?= esc($payment['order_id']) ?></code>
                </div>

                <div id="statusInfo" class="alert alert-warning mt-3 mb-0" style="font-size:13px;">
                    Menunggu pembayaran...
                </div>
            </div>
        </div>

        <a href="<?= base_url('anggota/tagihan/detail/' . $payment['id_tagihan']) ?>"
           class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left"></i> Kembali ke Tagihan
        </a>
    </div>
</div>

<?php if ($qrString !== ''): ?>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('qrcode'), {
        text: <?= json_encode($qrString) ?>,
        width: 260, height: 260,
        correctLevel: QRCode.CorrectLevel.M
    });
</script>
<?php endif; ?>

<script>
    const checkUrl  = <?= json_encode(base_url('anggota/pembayaran/check/' . $payment['order_id'])) ?>;
    const detailUrl = <?= json_encode(base_url('anggota/tagihan/detail/' . $payment['id_tagihan'])) ?>;

    async function cekStatus() {
        try {
            const res  = await fetch(checkUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            if (data.status === 'success') {
                document.getElementById('statusInfo').className = 'alert alert-success mt-3 mb-0';
                document.getElementById('statusInfo').innerText = 'Pembayaran berhasil! Mengalihkan...';
                setTimeout(() => window.location.href = detailUrl, 1200);
            } else if (data.status === 'failed' || data.status === 'expired') {
                document.getElementById('statusInfo').className = 'alert alert-danger mt-3 mb-0';
                document.getElementById('statusInfo').innerText =
                    'Pembayaran ' + (data.status === 'expired' ? 'kedaluwarsa' : 'gagal') + '. Silakan buat ulang.';
            }
        } catch (e) {}
    }
    setInterval(cekStatus, 5000);
</script>
<?= $this->endSection() ?>