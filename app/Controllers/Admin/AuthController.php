<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Master\UsuarioAdminModel;
use App\Models\Master\EmpresaModel;

class AuthController extends BaseController
{
    /**
     * Procesa el login ADMIN
     */
    public function attemptLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $adminModel = new UsuarioAdminModel();
        $admin = $adminModel
            ->where('email', $email)
            ->where('estado', 1)
            ->first();

        if (!$admin || !password_verify($password, $admin['pssword'])) {
            return redirect()->back()->with('error', 'Credenciales incorrectas');
        }

        // Cargar empresa asociada
        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaActiva($admin['empresas_ruc']);

        if (!$empresa) {
            return redirect()->back()->with('error', 'Empresa inactiva');
        }

        // Guardar sesión
        $session = session();
        $session->set('auth', [
            'user_id'      => $admin['id'],
            'nickname'     => $admin['nickname'],
            'razon_social' => $empresa['razon_social'],
            'rol'          => $admin['rol'], // superadmin | admin
            'isLoggedIn'   => true
        ]);

        return redirect()->to('/admin/dashboard');
    }

    public function logout()
    {
        $subdominio = session()->get('empresa_contexto.subdominio');
        session()->destroy();
        // return redirect()->to('/login?empresa=' . $subdominio);
        return redirect()->to('login');
    }
}
