<?php
namespace App\Libraries;

use App\Models\PengaturanModel;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        $settings = (new PengaturanModel())->getMidtransKeys();
        
        Config::$serverKey    = $settings['server_key'];
        Config::$isProduction = false; // Ubah ke true saat production
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function createTransaction(array $params): string
    {
        try {
            $transaction = Snap::createTransaction($params);
            return $transaction->token;
        } catch (\Exception $e) {
            throw new \RuntimeException('Midtrans Error: ' . $e->getMessage());
        }
    }
}