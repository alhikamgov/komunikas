<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Libraries\MidtransService;
use App\Models\PembayaranModel;
use App\Models\TagihanModel;
use Midtrans\Transaction;

class Pembayaran extends BaseController
{
    protected PembayaranModel $pembayaranModel;
    protected TagihanModel $tagihanModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
        $this->tagihanModel    = new TagihanModel();
    }

    public function check(string $orderId)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $payment   = $this->pembayaranModel->findByOrderIdAndAnggota($orderId, $idAnggota);

        if (!$payment) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'not_found']);
        }

        if ($payment['status'] === 'pending') {
            try {
                new MidtransService();
                $status = Transaction::status($orderId);
                
                if ($status) {
                    $trxStatus = $status->transaction_status;
                    $fraudStatus = $status->fraud_status ?? 'accept';

                    if ($trxStatus == 'capture' || $trxStatus == 'settlement') {
                        if ($fraudStatus == 'accept') {
                            $this->pembayaranModel->markSuccess($orderId, [
                                'transaction_id' => $status->transaction_id,
                                'payment_type'   => $status->payment_type,
                            ]);
                            
                            // TAMBAHKAN INI: Set pesan sukses ke session
                            session()->setFlashdata('success', 'Pembayaran berhasil! Tagihan Anda telah lunas.');
                        }
                    } elseif ($trxStatus == 'cancel' || $trxStatus == 'deny' || $trxStatus == 'expire') {
                        $this->pembayaranModel->markFailed($orderId, 'failed');
                        session()->setFlashdata('error', 'Pembayaran gagal atau kedaluwarsa.');
                    }
                    
                    $payment = $this->pembayaranModel->findByOrderId($orderId);
                }
            } catch (\Throwable $e) {
                log_message('error', 'Midtrans status query error: ' . $e->getMessage());
            }
        }

        return $this->response->setJSON([
            'status'   => $payment['status'],
            'order_id' => $payment['order_id'],
        ]);
    }

    public function finish()
    {
        $idAnggota = (int) session()->get('anggota_id');
        $payment = $this->pembayaranModel->where('id_anggota', $idAnggota)
                                         ->where('status', 'pending')
                                         ->orderBy('id', 'DESC')
                                         ->first();
                                         
        if ($payment) {
            try {
                new MidtransService();
                $status = Transaction::status($payment['order_id']);
                
                if ($status) {
                    $trxStatus = $status->transaction_status;
                    $fraudStatus = $status->fraud_status ?? 'accept';

                    if ($trxStatus == 'capture' || $trxStatus == 'settlement') {
                        if ($fraudStatus == 'accept') {
                            $this->pembayaranModel->markSuccess($payment['order_id'], [
                                'transaction_id' => $status->transaction_id,
                                'payment_type'   => $status->payment_type,
                            ]);
                            session()->setFlashdata('success', 'Pembayaran berhasil! Tagihan Anda telah lunas.');
                        }
                    } elseif ($trxStatus == 'cancel' || $trxStatus == 'deny' || $trxStatus == 'expire') {
                        $this->pembayaranModel->markFailed($payment['order_id'], 'failed');
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'Midtrans finish error: ' . $e->getMessage());
            }
        }

        // Jika session flashdata belum di-set oleh pengecekan di atas, set pesan default
        if (!session()->getFlashdata('success') && !session()->getFlashdata('error')) {
            session()->flash('success', 'Terima kasih. Status pembayaran diperbarui otomatis.');
        }

        if (session()->get('bendahara_id')) {
            return redirect()->to('/bendahara/dashboard');
        }
        return redirect()->to('/anggota/dashboard');
    }
}