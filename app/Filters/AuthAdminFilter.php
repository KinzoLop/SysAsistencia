<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthAdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('auth.isLoggedIn') || !in_array($session->get('auth.rol'), ['superadmin', 'admin'])) {
            // return redirect()->to(empresa_url('login'));
            $host = $request->getServer('HTTP_HOST');
            $scheme = $request->isSecure() ? 'https' : 'http';
            return redirect()->to($scheme . '://' . $host . '/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
