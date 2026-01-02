<?php

namespace App\Controllers\Empleado;

use App\Controllers\BaseController;
use App\Models\Empresa\AsistenciaModel;
use App\Services\ConexionEmpresaService;
use App\Models\Master\EmpresaModel;

class AsistenciaController extends BaseController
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
    /* Anterior función de registrar sin firma
    public function registrar()
    {
        $dni = session('auth.user_id');

        $db  = $this->conectarDBEmpresa();
        $AsistenciaModel = new AsistenciaModel();
        $AsistenciaModel->setDBConnection($db);

        $ultimoEvento = $AsistenciaModel->ultimoEventoHoy($dni);

        $evento = "entrada";
        if ($ultimoEvento && $ultimoEvento['tipo_evento'] === "entrada") {
            $evento = "salida";
        }

        $AsistenciaModel->registrar([
            'empleado_dni' => $dni,
            'fechahora_registro' => date('Y-m-d H:i:s'),
            'tipo_evento' => $evento,
            'user_created' => session()->get('auth.nickname')
        ]);

        return redirect()->to('/empleado/dashboard');
    }
    */
    public function registrar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $dni = session('auth.user_id');
        $user = session()->get('auth.nickname');
        $data = $this->request->getJSON(true);

        $db = $this->conectarDBEmpresa();
        $AsistenciaModel = new AsistenciaModel();
        $AsistenciaModel->setDBConnection($db);
        $ultimoEvento = $AsistenciaModel->ultimoEventoHoy($dni);

        $evento = 'entrada';
        if ($ultimoEvento && $ultimoEvento['tipo_evento'] === 'entrada') {
            $evento = 'salida';
        }

        $firmaPath = null;
        // 🔹 Si es SALIDA → guardar firma
        if ($evento === 'salida' && !empty($data['firma'])) {
            // 🔹 Limpiar base64 (por si viene con data:image/png;base64,)
            $firmaBase64 = preg_replace('#^data:image/\w+;base64,#i', '', $data['firma']);
            $firmaBinary = base64_decode($firmaBase64);

            // 🔹 Directorio por empleado
            $directorio = WRITEPATH . 'firmas/' . $dni;

            // if (!is_dir(WRITEPATH . 'firmas')) {
            //     mkdir(WRITEPATH . 'firmas', 0755, true);
            // }
            if (!is_dir($directorio)) {
                mkdir($directorio, 0755, true);
            }

            $nombreArchivo = 'firma_' . $dni . '_' . date('Y-m-d') . '.png';
            // $ruta = WRITEPATH . 'firmas/' . $nombreArchivo;
            $ruta = $directorio . '/' . $nombreArchivo;

            // 🔹 Guardar archivo
            file_put_contents($ruta, $firmaBinary);

            // Ruta relativa que guardas en BD
            $firmaPath = 'writable/firmas/' . $dni . '/' . $nombreArchivo;
        }

        $fechaHora = date('Y-m-d H:i:s');
        $AsistenciaModel->registrarConFirma([
            'empleado_dni'          => $dni,
            'fechahora_registro'    => $fechaHora,
            'tipo_evento'           => $evento,
            'firma_path'            => ($evento === 'entrada') ? null : $firmaPath,
            'user_created'          => $user
        ]);

        return $this->response->setJSON([
            'ok'    => true,
            'tipo'  => $evento,
            'hora'  => date('h:i a'),
            'cerrar_sesion' => ($evento === 'salida') ? true : false
        ]);
    }
}
