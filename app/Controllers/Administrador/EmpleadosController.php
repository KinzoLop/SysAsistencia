<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;
use App\Services\ConexionEmpresaService;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\EmpleadoModel;
use App\Models\Empresa\AsistenciaModel;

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
    /**
     * Método para listar el registro de asistencia con firma
     */
    public function registroAsistencia()
    {
        $db = $this->conectarDBEmpresa();

        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);
        $listaArea = $empleadoModel->selectArea();
        $listaEmpleados = $empleadoModel->selectTrabajador();

        $asistenciaModel = new AsistenciaModel();
        $asistenciaModel->setDBConnection($db);
        $asistencia = $asistenciaModel->historialAsistencia(session()->get('empresa_contexto.ruc'));

        return view('Administrador/viewAsistencias', [
            'asistencia' => $asistencia,
            'areas' => $listaArea,
            'empleados' => $listaEmpleados
        ]);
    }
    /**
     * Ver imagen
     */
    public function verImg($carpeta, $archivo)
    {
        $path = WRITEPATH . 'firmas/' . $carpeta . '/' . $archivo;
        if (!is_file($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $this->response
            ->setHeader('Content-Type', mime_content_type($path))
            ->setBody(file_get_contents($path));
    }
}
