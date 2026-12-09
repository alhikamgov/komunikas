<?php
namespace App\Controllers\Webhook;

use App\Controllers\BaseController;
use App\Libraries\DokuService;
use App\Models\PembayaranModel;
use App\Models\WebhookLogModel;

class Doku extends BaseController
{
    public function index()
    {
        $raw = file_get_contents('php://input');
        
        // 1. Simpan ke database
        try {
            (new WebhookLogModel())->insert([
                'sumber'     => 'doku',
                'payload'    => $raw ?: '(empty)',
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', '[WEBHOOK DOKU DB ERROR] ' . $e->getMessage());
        }

        $data = json_decode($raw, true);
        if (!is_array($data)) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Invalid JSON']);
        }

        // 2. Ambil Header dengan BENAR (hanya nilainya, bukan "Nama: Nilai")
        $clientId  = $this->request->getHeaderLine('Client-Id');
        $requestId = $this->request->getHeaderLine('Request-Id');
        $timestamp = $this->request->getHeaderLine('Request-Timestamp');
        $signature = $this->request->getHeaderLine('Signature');
        $target    = '/webhook/doku';

        $digest = base64_encode(hash('sha256', $raw, true));

        $service = new DokuService();
        $valid = $service->verifyNotificationSignature(
            $clientId, $requestId, $timestamp, $target, $digest, $signature
        );

        if (!$valid) {
            log_message('error', '[WEBHOOK DOKU] Invalid signature. ClientId=' . $clientId);
            // Tetap balas 200 agar DOKU tidak spam retry
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Invalid signature']);
        }

        // 3. Proses Transaksi
        $orderId = $data['order']['invoice_number'] ?? null;

        if (!$orderId) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Missing invoice']);
        }

        $paymentModel = new PembayaranModel();
        $payment = $paymentModel->findByOrderId($orderId);

        if (!$payment) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Payment not found']);
        }

        $status = strtoupper((string) ($data['transaction']['status'] ?? ''));

        log_message('info', "[WEBHOOK DOKU] Order={$orderId} Status={$status}");

        if (in_array($status, ['SUCCESS', 'SETTLEMENT', 'CAPTURE', 'PAID'], true)) {
            $paymentModel->markSuccess($orderId, [
                'transaction_id' => $data['emoney_payment']['approval_code'] ?? null,
                'payment_type'   => 'QRIS',
            ]);
        } elseif (in_array($status, ['FAILED', 'CANCEL', 'CANCELLED', 'DENY'], true)) {
            $paymentModel->markFailed($orderId, 'failed');
        } elseif ($status === 'EXPIRED') {
            $paymentModel->markFailed($orderId, 'expired');
        }

        return $this->response->setStatusCode(200)->setJSON(['message' => 'OK']);
    }
}