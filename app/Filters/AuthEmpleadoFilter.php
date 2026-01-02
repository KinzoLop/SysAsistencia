<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthEmpleadoFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $subdominio = session()->get('empresa_contexto.subdominio');
        if (!$session->get('auth.isLoggedIn') || $session->get('auth.rol') !== 'empleado') {
            // return redirect()->to('/login?empresa=' . $subdominio);
            return redirect()->to('login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
