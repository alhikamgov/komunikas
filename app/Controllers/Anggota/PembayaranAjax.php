<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Libraries\MidtransService;
use App\Models\AnggotaModel;
use App\Models\PembayaranModel;
use App\Models\TagihanModel;

class PembayaranAjax extends BaseController
{
    public function create(int $idTagihan)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $tagihan   = (new TagihanModel())->find($idTagihan);

        if (!$tagihan || (int) $tagihan['id_anggota'] !== $idAnggota || $tagihan['status'] === 'paid') {
            return $this->response->setJSON(['error' => 'Tagihan tidak valid atau sudah lunas.']);
        }

        $sisa = (float) $tagihan['nominal'] - (float) $tagihan['nominal_terbayar'];
        if ($sisa <= 0) {
            return $this->response->setJSON(['error' => 'Tagihan sudah lunas.']);
        }

        $pembayaranModel = new PembayaranModel();
        $pending = $pembayaranModel->hasPending($idTagihan);
        
        // Jika sudah ada transaksi pending, kembalikan token DAN order_id-nya
        if ($pending && !empty($pending['snap_token'])) {
            return $this->response->setJSON([
                'snap_token' => $pending['snap_token'],
                'order_id'   => $pending['order_id'] // <-- WAJIB ADA
            ]);
        }

        $nominal = round($sisa);
        $orderId = $pembayaranModel->generateOrderId($idTagihan);
        $idPembayaran = $pembayaranModel->createPending($idTagihan, $idAnggota, $nominal, $orderId);
        $anggota = (new AnggotaModel())->find($idAnggota);

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $nominal,
            ],
            'customer_details' => [
                'first_name' => mb_substr(trim((string) ($anggota['nama'] ?? 'Anggota')), 0, 50),
                'phone'      => $anggota['no_wa'] ?? '',
                'email'      => $anggota['email'] ?? '',
            ],
            'callbacks' => [
                'finish' => base_url('anggota/pembayaran/finish'),
            ],
        ];

        try {
            $service = new MidtransService();
            $snapToken = $service->createTransaction($payload);

            $pembayaranModel->update($idPembayaran, [
                'snap_token' => $snapToken,
                'status'     => 'pending',
            ]);

            return $this->response->setJSON([
                'snap_token' => $snapToken,
                'order_id'   => $orderId
            ]);

        } catch (\Throwable $e) {
            $pembayaranModel->markFailed($orderId, 'failed');
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }
}