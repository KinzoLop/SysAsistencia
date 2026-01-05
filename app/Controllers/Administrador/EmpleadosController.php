<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;
use App\Services\ConexionEmpresaService;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\EmpleadoModel;

class EmpleadosController extends BaseController
{
    private function conectarDBEmpresa()
    {
        $empresaRuc = session('empresa_contexto.ruc');

        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaActiva($empresaRuc);

        $conexionService = new ConexionEmpresaService();
        return $conexionService->conectar([
            'hostname' => $empresa['db_host'],
            'database' => $empresa['db_name'],
            'username' => $empresa['db_user'],
            'password' => $empresa['db_pass'],
            'port'     => $empresa['db_port'],
        ]);
    }
    public function index()
    {
        $db = $this->conectarDBEmpresa();
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);
        $listado = $empleadoModel->listado();
        return view('Administrador/viewEmpleados', [
            'listaEmpleados' => $listado
        ]);
    }
    public function registroAsistencia()
    {
        return view('Administrador/viewAsistencias');
    }
}
