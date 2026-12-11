<?php
namespace App\Libraries;

use App\Models\PengaturanModel;
use Config\Services;

class WaService
{
    protected string $token;

    public function __construct()
    {
        $this->token = (string) (new PengaturanModel())->getVal('fonnte_token', '');
    }

    public function send(string $target, string $message): array
    {
        if (empty($this->token)) {
            return ['status' => false, 'response' => 'Token Fonnte belum diisi di Pengaturan.'];
        }

        $client = Services::curlrequest(['http_errors' => false, 'timeout' => 30]);
        
        try {
            $response = $client->post('https://api.fonnte.com/send', [
                'headers' => [
                    'Authorization' => $this->token,
                ],
                // UBAH DARI 'multipart' MENJADI 'form_params'
                'form_params' => [
                    'target'      => $target,
                    'message'     => $message,
                    'countryCode' => '62',
                ],
            ]);

            $body = (string) $response->getBody();
            $data = json_decode($body, true);
            
            $isSuccess = $data['status'] ?? false;

            return [
                'status'   => $isSuccess,
                'response' => $body,
            ];

        } catch (\Throwable $e) {
            return ['status' => false, 'response' => $e->getMessage()];
        }
    }
}