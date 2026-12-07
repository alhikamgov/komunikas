<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthAnggota implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('anggota_id')) {
            return redirect()->to('/anggota/login')->with('error', 'Silakan login sebagai anggota.');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}