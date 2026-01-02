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
        $subdominio = session()->get('empresa_contexto.subdominio');
        if (!$session->get('auth.isLoggedIn') || !in_array($session->get('auth.rol'), ['superadmin', 'admin'])) {
            // return redirect()->to('/login?empresa=' . $subdominio);
            return redirect()->to('login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
