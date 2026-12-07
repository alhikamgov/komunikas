<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthKetua implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('ketua_id')) {
            return redirect()->to('/ketua/login')->with('error', 'Silakan login sebagai ketua.');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}