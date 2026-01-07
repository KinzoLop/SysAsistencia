<?php

namespace App\Controllers\Empleado;

use App\Controllers\BaseController;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\EmpleadoModel;
use App\Models\Empresa\AsistenciaModel;
use App\Services\ConexionEmpresaService;

class DashboardController extends BaseController
{
    public function index()
    {
        helper('fecha');

        $empresaRuc = session()->get('empresa_contexto.ruc');
        $dni        = session()->get('auth.user_id');

        // 1️⃣ Empresa
        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaActiva($empresaRuc);

        // 2️⃣ Conexión DB empresa
        $conexionService = new ConexionEmpresaService();
        $db = $conexionService->conectar([
            'hostname' => $empresa['db_host'],
            'database' => $empresa['db_name'],
            'username' => $empresa['db_user'],
            'password' => $empresa['db_pass'],
            'port'     => $empresa['db_port'],
        ]);

        // 3️⃣ Empleado
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);
        $empleado = $empleadoModel->find($dni);

        $fechaHoy = date('Y-m-d');
        $horaAhora  = date('h:i:s A');

        $entradaRegistrada = null;
        $salidaRegistrada = null;

        $Asistencia = new AsistenciaModel();
        $Asistencia->setDBConnection($db);

        /**
         * Este método puede traer:
         * - 0 registros (día nuevo)
         * - 1 registro (solo entrada o solo salida)
         * - 2 registros (entrada y salida)
         */
        /*
         * Función que permite restablecer la asistencia diariamente
        */
        /*
         * $registrosHoy = $Asistencia->registrosEmpleadoHoy($dni);
         * if (count($registrosHoy) == 2) {
         *     $entradaRegistrada = $registrosHoy[1];
         *     $salidaRegistrada = $registrosHoy[0];
         * } elseif (count($registrosHoy) == 1) {
         *     $registro = $registrosHoy[0];
         *     // Extraemos solo la fecha del registro
         *     $fechaRegistro = date('Y-m-d', strtotime($registro['fechahora_registro']));
         *     if ($registro['tipo_evento'] === 'entrada') {
         *         // ✅ Solo mostrar la entrada si es de HOY
         *         if ($fechaRegistro === $fechaHoy) {
         *             $entradaRegistrada = $registro;
         *         }
         *     } else {
         *         $salidaRegistrada = $registro;
         *     }
         * }
         * return view('Empleado/dashboard', [
         *     'empleado' => $empleado,
         *     'empresa'  => $empresa,
         *     'fechaAhora' => fecha_larga_es($fechaHoy),
         *     'horaAhora'  => str_replace(['AM', 'PM'], ['a. m.', 'p. m.'], $horaAhora),
         *     'date_entrada' => $entradaRegistrada['fechahora_registro'] ?? null,
         *     'date_salida' => $salidaRegistrada['fechahora_registro'] ?? null,
         *     'registrosHoy' => $registrosHoy
         * ]);
         */

        /**
         * Función que permite registrar ingreso y salida sin resetear debido a que los horarios son rotativos, la responsabilidad se encuentra del lado del trabajador
         */
        $ultimoEvento = $Asistencia->ultimoEvento($dni);
        if ($ultimoEvento && $ultimoEvento['tipo_evento'] === 'entrada') {
            $entradaRegistrada = $ultimoEvento;
        }
        return view('Empleado/dashboard', [
            'empleado' => $empleado,
            'empresa'  => $empresa,
            'fechaAhora' => fecha_larga_es($fechaHoy),
            'horaAhora'  => str_replace(['AM', 'PM'], ['a. m.', 'p. m.'], $horaAhora),
            'date_entrada' => $entradaRegistrada ? $entradaRegistrada['fechahora_registro'] : null,
            'date_salida' => $salidaRegistrada ? $salidaRegistrada['fechahora_registro'] : null,
            //'registrosHoy' => $registrosHoy
            'ultimo_evento' => $ultimoEvento
        ]);
    }
}
