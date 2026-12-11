<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Libraries\DokuService;
use App\Models\AnggotaModel;
use App\Models\PembayaranModel;
use App\Models\TagihanModel;

class Pembayaran extends BaseController
{
    protected PembayaranModel $pembayaranModel;
    protected TagihanModel $tagihanModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
        $this->tagihanModel    = new TagihanModel();
    }

    public function create(int $idTagihan)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $tagihan   = $this->tagihanModel->find($idTagihan);

        if (!$tagihan || (int) $tagihan['id_anggota'] !== $idAnggota) {
            return redirect()->to('/anggota/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }
        if ($tagihan['status'] === 'paid') {
            return redirect()->to('/anggota/tagihan/detail/' . $idTagihan)->with('error', 'Tagihan sudah lunas.');
        }

        $sisa = (float) $tagihan['nominal'] - (float) $tagihan['nominal_terbayar'];
        if ($sisa <= 0) {
            return redirect()->to('/anggota/tagihan/detail/' . $idTagihan)->with('error', 'Tidak ada sisa.');
        }

        $pending = $this->pembayaranModel->hasPending($idTagihan);
        if ($pending) {
            return redirect()->to('/anggota/pembayaran/status/' . $pending['order_id']);
        }

        $nominal = round((float) $this->request->getPost('nominal'));
        if ($nominal <= 0) {
            return redirect()->back()->with('error', 'Nominal harus lebih dari 0.');
        }
        if ($nominal > $sisa) {
            return redirect()->back()->with('error', 'Nominal melebihi sisa (' . rupiah($sisa) . ').');
        }

        $orderId      = $this->pembayaranModel->generateOrderId($idTagihan);
        $idPembayaran = $this->pembayaranModel->createPending($idTagihan, $idAnggota, $nominal, $orderId);
        $anggota      = (new AnggotaModel())->find($idAnggota);

        $customer = ['name' => mb_substr(trim((string) ($anggota['nama'] ?? 'Anggota')), 0, 50)];
        $phone    = $this->normalizePhoneE164((string) ($anggota['no_wa'] ?? ''));
        if ($phone !== null) $customer['phone'] = $phone;
        $email = trim((string) ($anggota['email'] ?? ''));
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $customer['email'] = $email;
        }

        $payload = [
            'order' => [
                'amount'         => (int) $nominal,
                'invoice_number' => $orderId,
                'currency'       => 'IDR',
                'callback_url'   => base_url('anggota/pembayaran/finish'),
                'line_items'     => [[
                    'id'       => substr((string) $tagihan['order_id'], 0, 40),
                    'name'     => mb_substr('Bayar ' . $tagihan['judul'], 0, 50),
                    'quantity' => 1,
                    'price'    => (int) $nominal,
                ]],
            ],
            'payment' => [
                'payment_due_date'     => 1440,
                'payment_method_types' => ['QRIS'],
            ],
            'customer' => $customer,
        ];

        try {
            $service = new DokuService();
            $result  = $service->createCheckout($payload);

            $this->pembayaranModel->attachDoku(
                $idPembayaran,
                (string) ($result['payment_url'] ?? ''),
                (string) ($result['invoice_number'] ?? $orderId),
                $result['qr_string'] ?? null
            );

            return redirect()->to('/anggota/pembayaran/status/' . $orderId);

        } catch (\Throwable $e) {
            $this->pembayaranModel->markFailed($orderId, 'failed');
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function status(string $orderId)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $payment   = $this->pembayaranModel->findByOrderIdAndAnggota($orderId, $idAnggota);

        if (!$payment) {
            return redirect()->to('/anggota/tagihan')->with('error', 'Pembayaran tidak ditemukan.');
        }

        return view('anggota/pembayaran/status', [
            'title'   => 'Pembayaran QRIS',
            'payment' => $payment,
            'tagihan' => $this->tagihanModel->find($payment['id_tagihan']),
        ]);
    }

    /**
     * Endpoint polling: cek ulang status terbaru dari DB.
     * Jika masih pending, tanyakan ke DOKU secara langsung (fallback webhook).
     */
    public function check(string $orderId)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $payment   = $this->pembayaranModel->findByOrderIdAndAnggota($orderId, $idAnggota);

        if (!$payment) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'not_found']);
        }

        // LOGIKA POLLING FALLBACK KE DOKU
        if ($payment['status'] === 'pending') {
            try {
                $service = new DokuService();
                $res = $service->queryStatus($payment['doku_invoice_number'] ?: $orderId);

                $st = strtoupper((string) (
                    $res['transaction']['status']
                    ?? $res['order']['status']
                    ?? $res['status']
                    ?? $res['response']['transaction']['status']
                    ?? ''
                ));

                if (in_array($st, ['SUCCESS', 'SETTLEMENT', 'CAPTURE', 'PAID'], true)) {
                    // Memanggil markSuccess akan otomatis mengirim WA (jika di-set di model)
                    $this->pembayaranModel->markSuccess($orderId, [
                        'transaction_id' => $res['transaction']['id'] ?? null,
                        'payment_type'   => 'QRIS',
                    ]);
                } elseif (in_array($st, ['FAILED', 'CANCEL', 'CANCELLED', 'DENY'], true)) {
                    $this->pembayaranModel->markFailed($orderId, 'failed');
                } elseif ($st === 'EXPIRED') {
                    $this->pembayaranModel->markFailed($orderId, 'expired');
                }

                // Ambil ulang data setelah update
                $payment = $this->pembayaranModel->findByOrderId($orderId);
            } catch (\Throwable $e) {
                log_message('error', 'DOKU query error: ' . $e->getMessage());
            }
        }

        return $this->response->setJSON([
            'status'   => $payment['status'],
            'order_id' => $payment['order_id'],
        ]);
    }

    public function finish()
    {
        return redirect()->to('/anggota/tagihan')
            ->with('success', 'Terima kasih. Status pembayaran diperbarui otomatis.');
    }

    protected function normalizePhoneE164(string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', $phone);
        if ($digits === '') return null;
        if (str_starts_with($digits, '0')) $digits = substr($digits, 1);
        if (!str_starts_with($digits, '62')) $digits = '62' . $digits;
        if (!preg_match('/^62\d{8,13}$/', $digits)) return null;
        return '+' . $digits;
    }
}