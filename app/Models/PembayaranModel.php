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
        'payment_type', 'fraud_status', 'snap_token',
        'status', 'paid_at',
    ];
    protected $useTimestamps = true;

    public function generateOrderId(int $idTagihan): string
    {
        $tagihan = (new TagihanModel())->find($idTagihan);
        $base    = $tagihan['order_id'] ?? ('PAY-' . date('Ymd'));
        
        // Tambahkan timestamp dan angka acak agar ID dijamin unik
        // Contoh hasil: KAS-20261213-0001-P1728394023-45
        $uniqueSuffix = time() . rand(10, 99);
        
        return $base . '-P' . $uniqueSuffix;
    }

    public function findByOrderId(string $orderId): ?array
    {
        return $this->where('order_id', $orderId)->first();
    }

    public function findByOrderIdAndAnggota(string $orderId, int $idAnggota): ?array
    {
        return $this->where('order_id', $orderId)
                    ->where('id_anggota', $idAnggota)
                    ->first();
    }

    public function hasPending(int $idTagihan): ?array
    {
        return $this->where('id_tagihan', $idTagihan)
                    ->where('status', 'pending')
                    ->orderBy('id', 'DESC')
                    ->first();
    }

    public function getByTagihan(int $idTagihan): array
    {
        return $this->where('id_tagihan', $idTagihan)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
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
                'paid_at'      => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);

        if ($this->db->affectedRows() > 0) {
            (new TagihanModel())->tambahTerbayar(
                (int) $payment['id_tagihan'],
                (float) $payment['nominal']
            );
            
            // Kirim Notifikasi WA
            $this->kirimNotifikasiWa($orderId);
        }

        $this->db->transComplete();
    }

    public function markFailed(string $orderId, string $status, array $data = []): void
    {
        $this->db->table('pembayaran')
            ->where('order_id', $orderId)
            ->where('status !=', 'success')
            ->update([
                'status'       => $status,
                'payment_type' => $data['payment_type'] ?? null,
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);
    }

    public function kirimNotifikasiWa(string $orderId): void
    {
        $payment = $this->where('order_id', $orderId)->first();
        if (!$payment) return;

        $anggotaModel = new AnggotaModel();
        $tagihanModel = new TagihanModel();

        $anggota = $anggotaModel->find($payment['id_anggota']);
        $tagihan = $tagihanModel->find($payment['id_tagihan']);

        if (!$anggota || !$tagihan) return;

        $waService = new \App\Libraries\WaService();
        $notifModel = new \App\Models\NotifikasiModel();

        $statusTeks = ($tagihan['status'] === 'paid' ? 'Lunas' : 'Sebagian');

        // 1. Notifikasi untuk Anggota yang membayar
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

        // 2. Notifikasi untuk Bendahara
        $db = \Config\Database::connect();
        $bendaharas = $db->table('users')
                         ->select('anggota.no_wa, anggota.nama')
                         ->join('anggota', 'anggota.id = users.anggota_id')
                         ->where('users.role', 'bendahara')
                         ->where('anggota.no_wa !=', '')
                         ->get()->getResultArray();

        $pesanAdmin = "Halo Pengurus,\n\n"
                    . "Telah masuk pembayaran kas:\n"
                    . "Anggota: *{$anggota['nama']}* ({$anggota['id_anggota']})\n"
                    . "Tagihan: {$tagihan['judul']}\n"
                    . "Nominal: *" . rupiah($payment['nominal']) . "*\n"
                    . "Status Tagihan: {$statusTeks}\n"
                    . "Waktu: " . date('d/m/Y H:i') . "\n\n"
                    . "Pesan otomatis dari KomuniKas.";

        foreach ($bendaharas as $b) {
            if ($b['no_wa'] === $anggota['no_wa']) continue; 

            $result = $waService->send($b['no_wa'], $pesanAdmin);
            
            $notifModel->insert([
                'id_anggota'   => null,
                'tipe'         => 'pembayaran_sukses_admin',
                'no_tujuan'    => $b['no_wa'],
                'pesan'        => $pesanAdmin,
                'status_kirim' => $result['status'] ? 'sent' : 'failed',
                'response'     => $result['response'],
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }
    }
}