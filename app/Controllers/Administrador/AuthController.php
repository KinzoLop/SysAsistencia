<?php

namespace App\Controllers\Administrador;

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
        $activeTab = $this->request->getPost('active_tab');

        $adminModel = new UsuarioAdminModel();
        $admin = $adminModel
            ->where('email', $email)->where('estado', 1)
            ->first();

        if (!$admin || !password_verify($password, $admin['pssword'])) {
            return redirect()->to(empresa_url('login'))->with('errorAdministrador', 'Credenciales incorrectas')->with('active_tab', $activeTab);
        }

        // Cargar empresa asociada
        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaActiva($admin['empresas_ruc']);
        if (!$empresa) {
            return redirect()->to(empresa_url('login'))->with('error', 'Empresa inactiva');
        }

        $session = session();
        $session->set('auth', [
            'user_id'      => $admin['id'],
            'nickname'     => $admin['nickname'],
            'razon_social' => $empresa['razon_social'],
            'rol'          => $admin['rol'], // superadmin | admin
            'isLoggedIn'   => true
        ]);
        return redirect()->to(empresa_url('Portal/dashboard'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(empresa_url('login'));
    }
}
