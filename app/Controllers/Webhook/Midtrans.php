<?php
namespace App\Controllers\Webhook;

use App\Controllers\BaseController;
use App\Models\PembayaranModel;
use App\Models\PengaturanModel;

class Midtrans extends BaseController
{
    public function index()
    {
        $raw = $this->request->getBody();
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Invalid JSON']);
        }

        // 1. Verifikasi Signature (Wajib)
        $serverKey = (new PengaturanModel())->getVal('midtrans_server_key');
        $signatureKey = hash('sha512', $data['order_id'] . $data['status_code'] . $data['gross_amount'] . $serverKey);

        if ($signatureKey !== $data['signature_key']) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Invalid signature']);
        }

        // 2. Proses Status
        $orderId = $data['order_id'];
        $transactionStatus = $data['transaction_status'];
        $fraudStatus = $data['fraud_status'] ?? 'accept';

        $pembayaranModel = new PembayaranModel();
        $payment = $pembayaranModel->findByOrderId($orderId);

        if (!$payment) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Payment not found']);
        }

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            if ($fraudStatus == 'accept') {
                $pembayaranModel->markSuccess($orderId, [
                    'transaction_id' => $data['transaction_id'],
                    'payment_type'   => $data['payment_type'],
                ]);
            }
        } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $pembayaranModel->markFailed($orderId, 'failed');
        } elseif ($transactionStatus == 'pending') {
            // Biarkan status pending, tidak perlu diubah
        }

        return $this->response->setStatusCode(200)->setJSON(['message' => 'OK']);
    }
}