<?php
namespace App\Models;
use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'id_tagihan', 'id_anggota', 'order_id', 'nominal',
        'metode', 'gateway_ref',
        'payment_url', 'doku_invoice_number', 'payment_type', 'fraud_status',
        'qr_string', 'qr_url',
        'status', 'paid_at',
    ];
    protected $useTimestamps = true;

    public function generateOrderId(int $idTagihan): string
    {
        $tagihan = (new TagihanModel())->find($idTagihan);
        $base    = $tagihan['order_id'] ?? ('PAY-' . date('Ymd'));
        $count   = $this->where('order_id LIKE', $base . '-P%')->countAllResults();
        return $base . '-P' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    }

    public function findByOrderId(string $orderId): ?array
    {
        return $this->where('order_id', $orderId)->first();
    }

    public function findByOrderIdAndAnggota(string $orderId, int $idAnggota): ?array
    {
        return $this->where('order_id', $orderId)->where('id_anggota', $idAnggota)->first();
    }

    public function hasPending(int $idTagihan): ?array
    {
        return $this->where('id_tagihan', $idTagihan)->where('status', 'pending')
                    ->orderBy('id', 'DESC')->first();
    }

    public function hasPayment(int $idTagihan): bool
    {
        return $this->where('id_tagihan', $idTagihan)
                    ->whereIn('status', ['pending', 'success'])->countAllResults() > 0;
    }

    public function getByTagihan(int $idTagihan): array
    {
        return $this->where('id_tagihan', $idTagihan)->orderBy('created_at', 'DESC')->findAll();
    }

    public function createPending(int $idTagihan, int $idAnggota, float $nominal, string $orderId): int
    {
        return (int) $this->insert([
            'id_tagihan' => $idTagihan,
            'id_anggota' => $idAnggota,
            'order_id'   => $orderId,
            'nominal'    => $nominal,
            'metode'     => 'qris',
            'status'     => 'pending',
        ], true);
    }

    public function attachDoku(int $id, string $paymentUrl, string $invoiceNumber, ?string $qrString = null): void
    {
        $this->update($id, [
            'payment_url'         => $paymentUrl,
            'doku_invoice_number' => $invoiceNumber,
            'qr_string'           => $qrString,
        ]);
    }

    public function markSuccess(string $orderId, array $data): void
    {
        $this->db->transStart();

        $payment = $this->where('order_id', $orderId)->first();
        if (!$payment || $payment['status'] === 'success') {
            $this->db->transComplete();
            return;
        }

        $this->db->table('pembayaran')
            ->where('id', $payment['id'])
            ->where('status !=', 'success')
            ->update([
                'status'       => 'success',
                'gateway_ref'  => $data['transaction_id'] ?? null,
                'payment_type' => $data['payment_type'] ?? 'QRIS',
                'fraud_status' => $data['fraud_status'] ?? null,
                'paid_at'      => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);

        if ($this->db->affectedRows() > 0) {
            (new TagihanModel())->tambahTerbayar((int) $payment['id_tagihan'], (float) $payment['nominal']);
        }

        $this->db->transComplete();
        $this->kirimNotifikasiWa($orderId);
    }

    public function markFailed(string $orderId, string $status, array $data = []): void
    {
        $this->db->table('pembayaran')
            ->where('order_id', $orderId)->where('status !=', 'success')
            ->update([
                'status'       => $status,
                'payment_type' => $data['payment_type'] ?? null,
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);
    }

    public function updateStatus(string $orderId, string $status, array $data = []): void
    {
        $this->db->table('pembayaran')
            ->where('order_id', $orderId)->where('status !=', 'success')
            ->update([
                'status'       => $status,
                'payment_type' => $data['payment_type'] ?? null,
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);
    }

    public function listPaginate(string $keyword = '', string $status = '', int $perPage = 15)
    {
        $this->select('pembayaran.*, anggota.nama as nama_anggota, anggota.id_anggota as kode_anggota, tagihan.judul as judul_tagihan')
             ->join('anggota', 'anggota.id = pembayaran.id_anggota')
             ->join('tagihan', 'tagihan.id = pembayaran.id_tagihan');

        if ($keyword !== '') {
            $this->groupStart()
                 ->like('pembayaran.order_id', $keyword)
                 ->orLike('anggota.nama', $keyword)
                 ->orLike('anggota.id_anggota', $keyword)
                 ->orLike('tagihan.judul', $keyword)
                 ->groupEnd();
        }
        if ($status !== '') $this->where('pembayaran.status', $status);
        $this->orderBy('pembayaran.created_at', 'DESC')->orderBy('pembayaran.id', 'DESC');
        return $this->paginate($perPage);
    }

    public function kirimNotifikasiWa(string $orderId): void
    {
        $payment = $this->where('order_id', $orderId)->first();
        if (!$payment) return;

        $anggota = (new AnggotaModel())->find($payment['id_anggota']);
        $tagihan = (new TagihanModel())->find($payment['id_tagihan']);

        if (!$anggota || !$tagihan) return;

        $waService = new \App\Libraries\WaService();
        $settingModel = new \App\Models\PengaturanModel();
        $notifModel = new \App\Models\NotifikasiModel();

        $statusTeks = ($tagihan['status'] === 'paid' ? 'Lunas' : 'Sebagian');

        // ==========================================
        // 1. Notifikasi untuk Anggota
        // ==========================================
        if (!empty($anggota['no_wa'])) {
            $pesanAnggota = "Halo *{$anggota['nama']}*,\n\n"
                          . "Pembayaran Anda telah *BERHASIL*.\n"
                          . "Tagihan: {$tagihan['judul']}\n"
                          . "Nominal: " . rupiah($payment['nominal']) . "\n"
                          . "Status Tagihan: {$statusTeks}\n\n"
                          . "Terima kasih atas pembayaran Anda.";

            $result = $waService->send($anggota['no_wa'], $pesanAnggota);

            $notifModel->insert([
                'id_anggota'   => $payment['id_anggota'],
                'tipe'         => 'pembayaran_sukses_anggota',
                'no_tujuan'    => $anggota['no_wa'],
                'pesan'        => $pesanAnggota,
                'status_kirim' => $result['status'] ? 'sent' : 'failed',
                'response'     => $result['response'],
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }

        // ==========================================
        // 2. Notifikasi untuk Bendahara & Ketua
        // ==========================================
        $waBendahara = $settingModel->getVal('wa_bendahara');
        $waKetua     = $settingModel->getVal('wa_ketua');

        $pesanAdmin = "Halo Pengurus,\n\n"
                    . "Telah masuk pembayaran kas:\n"
                    . "Anggota: *{$anggota['nama']}* ({$anggota['id_anggota']})\n"
                    . "Tagihan: {$tagihan['judul']}\n"
                    . "Nominal: *" . rupiah($payment['nominal']) . "*\n"
                    . "Status Tagihan: {$statusTeks}\n"
                    . "Waktu: " . date('d/m/Y H:i') . "\n\n"
                    . "Pesan otomatis dari KomuniKas.";

        // Gabungkan target, lalu saring yang kosong
        $targets = array_filter([
            'bendahara' => $waBendahara,
            'ketua'     => $waKetua
        ]);

        foreach ($targets as $role => $target) {
            $result = $waService->send($target, $pesanAdmin);
            
            $notifModel->insert([
                'id_anggota'   => null, // Null karena ini log untuk admin
                'tipe'         => 'pembayaran_sukses_admin',
                'no_tujuan'    => $target,
                'pesan'        => $pesanAdmin,
                'status_kirim' => $result['status'] ? 'sent' : 'failed',
                'response'     => $result['response'],
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }
    }
}