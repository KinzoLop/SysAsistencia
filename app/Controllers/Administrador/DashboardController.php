<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;
use App\Services\ConexionEmpresaService;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\AsistenciaModel;

class DashboardController extends BaseController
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
    /**
     * KPI: horas trabajadas en el mes - JSON
     */
    public function getHorasTrabajadasJSON()
    {
        $db = $this->conectarDBEmpresa();
        $asistencia = new AsistenciaModel();
        $asistencia->setDBConnection($db);

        $horasTrabajadas = $asistencia->getHorasTrabajadas();
        return $this->response->setJSON([
            'data' => $horasTrabajadas
        ]);
    }
    /**
     * KPI: trabajadores activos hoy - JSON
     */
    public function getActivosHoyJSON()
    {
        $db = $this->conectarDBEmpresa();
        $asistencia = new AsistenciaModel();
        $asistencia->setDBConnection($db);

        $activosHoy = $asistencia->ActivosHoy();
        return $this->response->setJSON([
            'data' => $activosHoy
        ]);
    }
    /**
     * KPI: entradas, saldias y pendientes hoy
     */
    public function getEntradasSalidasJSON()
    {
        $db = $this->conectarDBEmpresa();
        $asistencia = new AsistenciaModel();
        $asistencia->setDBConnection($db);

        $entradasalida = $asistencia->getEntradasSalidas();
        return $this->response->setJSON([
            'data' => $entradasalida
        ]);
    }
    /**
     * Vista principal de Dashboard
     */
    public function index()
    {
        $db = $this->conectarDBEmpresa();

        $asistencia = new AsistenciaModel();
        $asistencia->setDBConnection($db);

        $activos = $asistencia->getHorasTrabajadas();
        $data['horas'] = $activos;

        return view('Administrador/dashboard', $data);
    }
}
