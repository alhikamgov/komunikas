<?php
namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthBendahara implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('bendahara_id')) {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai bendahara.');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}