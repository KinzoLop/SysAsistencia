<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;
use App\Services\ConexionEmpresaService;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\EmpleadoModel;
use App\Models\Empresa\AsistenciaModel;

class JornadasController extends BaseController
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

        $asistencia = new AsistenciaModel();
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);
        $listaEmpleados = $empleadoModel->selectTrabajador();

        // $asistencia->setDBConnection($db);

        // $data = [
        //     'dni' => '74088433',
        //     'inicioMes_fechahora' => '2026-01-01 00:00:00',
        //     'finMes_fechahora' => '2026-01-31 23:59:59',
        //     'inicioMes' => '2026-01-01',
        //     'finMes' => '2026-01-31'
        // ];
        // $alljornadas = $asistencia->getJornadaCompleta($data);
        // $data['jornadas'] = $alljornadas;
        // return view('Administrador/viewJornadas', $data);
        return view('Administrador/viewJornadas', [
            'listaEmpleados' => $listaEmpleados
        ]);
    }
    /**
     * 
     */
    public function getJornadasJSON()
    {
        $db = $this->conectarDBEmpresa();
        $asistencia = new AsistenciaModel();
        $asistencia->setDBConnection($db);

        // 🔍 DEBUG: ver todo lo que llega
        log_message('debug', 'POST: ' . json_encode($this->request->getPost()));
        log_message('debug', 'RAW: ' . $this->request->getBody());

        $dni = $this->request->getPost('dni');
        $periodo = $this->request->getPost('periodo');

        if (!$dni || !$periodo) {
            return $this->response->setJSON(['data' => []]);
        }

        [$anio, $mes] = explode('-', $periodo);

        $inicioMes = "$anio-$mes-01";
        $finMes = date('Y-m-t', strtotime($inicioMes));

        $data = [
            'dni' => $dni,
            'inicioMes_fechahora' => "$inicioMes 00:00:00",
            'finMes_fechahora' => "$finMes 23:59:59",
            'inicioMes' => $inicioMes,
            'finMes' => $finMes
        ];

        log_message('debug', 'DATA QUERY: ' . json_encode($data));

        $jornadas = $asistencia->getJornadaCompleta($data);

        return $this->response->setJSON([
            'data' => $jornadas
        ]);
    }
}
