<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Master\EmpresaModel;
use App\Models\Master\MetodoAuthModel;

class AuthController extends BaseController
{
    /**
     * Vista de login unificado
     */
    public function index()
    {
        $empresaModel = new EmpresaModel();
        $metodoModel = new MetodoAuthModel();

        $host = $this->request->getServer('HTTP_HOST');

        // Modo Producción
        // if ($host !== 'localhost') {
        $subdominio = explode('.', $host)[0];
        $empresa = $empresaModel->getEmpresaPorSubdominio($subdominio);
        // } else {
        // Modo Desarrollo
        // $slug = $this->request->getGet('empresa');
        // $empresa = $slug ? $empresaModel->getEmpresaPorSubdominio($slug) : null;
        // }

        if (!$empresa) {
            return response()->setStatusCode(404)->setBody(view('errors/empresa_no_existe'));
        }

        session()->set('empresa_contexto', [
            'ruc' => $empresa['ruc'],
            'subdominio' => $empresa['subdominio'],
            'logo' => $empresa['logo']
        ]);

        $metodos = $metodoModel->getMetodosActivos($empresa['ruc']);
        return view('Auth/login', [
            'nombre_empresa' => $empresa['razon_social'],
            'logo' => $empresa['logo'],
            'metodos_auth'   => $metodos
        ]);
    }
}
