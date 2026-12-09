<?php
namespace App\Libraries;

use App\Models\PengaturanModel;
use Config\Services;

class DokuService
{
    protected string $clientId;
    protected string $secretKey;
    protected string $baseUrl;

    public function __construct()
    {
        $s = new PengaturanModel();
        $this->clientId  = (string) $s->getVal('doku_client_id', '');
        $this->secretKey = (string) $s->getVal('doku_secret', '');

        $isProd = filter_var(env('doku.isProduction', false), FILTER_VALIDATE_BOOLEAN);
        $this->baseUrl = $isProd ? 'https://api.doku.com' : 'https://api-sandbox.doku.com';
    }

    public function createCheckout(array $payload): array
    {
        if ($this->clientId === '' || $this->secretKey === '') {
            throw new \RuntimeException('DOKU Client ID / Secret Key belum diisi di Pengaturan.');
        }

        $payload = $this->sanitizePayload($payload);
        $path      = '/checkout/v1/payment';
        $body      = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $reqId     = $this->generateRequestId();
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');
        $digest    = base64_encode(hash('sha256', $body, true));
        $signature = $this->generateSignature($reqId, $timestamp, $path, $digest);

        log_message('debug', 'DOKU Req: ' . $body);

        $client = Services::curlrequest(['http_errors' => false, 'timeout' => 30]);
        $response = $client->post($this->baseUrl . $path, [
            'headers' => [
                'Client-Id'         => $this->clientId,
                'Request-Id'        => $reqId,
                'Request-Timestamp' => $timestamp,
                'Request-Target'    => $path,
                'Digest'            => 'SHA-256=' . $digest,
                'Signature'         => $signature,
                'Content-Type'      => 'application/json',
                'Accept'            => 'application/json',
            ],
            'body' => $body,
        ]);

        $status = $response->getStatusCode();
        $raw    = (string) $response->getBody();
        $data   = json_decode($raw, true);

        log_message('debug', 'DOKU Res (' . $status . '): ' . $raw);

        if ($status >= 400 || !is_array($data)) {
            $msg = $this->extractError($data) ?: $raw;
            throw new \RuntimeException('DOKU Checkout error (' . $status . '): ' . $msg);
        }

        $paymentUrl    = $data['response']['payment']['url'] ?? null;
        $invoiceNumber = $data['response']['order']['invoice_number'] ?? null;
        $qrString      = $data['response']['payment']['qr_content']
                      ?? $data['response']['qr_content']
                      ?? null;

        if (!$paymentUrl && !$qrString) {
            throw new \RuntimeException('DOKU tidak mengembalikan payment URL / qr_content.');
        }

        return [
            'payment_url'    => $paymentUrl,
            'invoice_number' => $invoiceNumber,
            'qr_string'      => $qrString,
        ];
    }

    public function generateSignature(string $requestId, string $timestamp, string $target, string $digest): string
    {
        $component = "Client-Id:{$this->clientId}\n"
                   . "Request-Id:{$requestId}\n"
                   . "Request-Timestamp:{$timestamp}\n"
                   . "Request-Target:{$target}\n"
                   . "Digest:{$digest}";
        $hash = hash_hmac('sha256', $component, $this->secretKey, true);
        return 'HMACSHA256=' . base64_encode($hash);
    }

    public function verifyNotificationSignature(
        string $clientId, string $requestId, string $timestamp,
        string $target, string $digest, string $signature
    ): bool {
        if ($clientId !== $this->clientId) return false;
        $expected = $this->generateSignature($requestId, $timestamp, $target, $digest);
        return hash_equals($expected, $signature);
    }

    protected function sanitizePayload(array $p): array
    {
        // Pastikan amount integer
        if (isset($p['order']['amount'])) {
            $p['order']['amount'] = (int) $p['order']['amount'];
        }
        // invoice_number: alfanumerik + -._ max 64
        if (isset($p['order']['invoice_number'])) {
            $inv = preg_replace('/[^A-Za-z0-9\-._]/', '', $p['order']['invoice_number']);
            $p['order']['invoice_number'] = substr($inv, 0, 64);
        }
        // line_items price → integer, name max 50
        if (!empty($p['order']['line_items']) && is_array($p['order']['line_items'])) {
            foreach ($p['order']['line_items'] as &$li) {
                if (isset($li['price'])) $li['price'] = (int) $li['price'];
                if (isset($li['name']))  $li['name']  = mb_substr(trim($li['name']), 0, 50);
            }
            unset($li);
        }
        // customer name max 255
        if (!empty($p['customer']['name'])) {
            $p['customer']['name'] = mb_substr(trim($p['customer']['name']), 0, 255);
        }
        // Hapus key kosong pada customer
        if (isset($p['customer']) && is_array($p['customer'])) {
            $p['customer'] = array_filter($p['customer'], fn($v) => $v !== '' && $v !== null);
        }
        return $p;
    }

    protected function extractError(?array $data): ?string
    {
        if (!is_array($data)) return null;
        if (isset($data['error']['message'])) return (string) $data['error']['message'];
        if (isset($data['message'])) {
            return is_array($data['message']) ? implode('; ', $data['message']) : (string) $data['message'];
        }
        return null;
    }

    protected function generateRequestId(): string
    {
        return sprintf('%s-%s', date('YmdHis'), bin2hex(random_bytes(8)));
    }
}