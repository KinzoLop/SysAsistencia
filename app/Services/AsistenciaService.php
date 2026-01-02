<?php

namespace App\Services;

use App\Models\Empresa\AsistenciaModel;

class AsistenciaService
{
    protected $db;
    protected $asistenciaModel;

    public function __construct($db)
    {
        $this->db = $db;
        $this->asistenciaModel = new AsistenciaModel();
        $this->asistenciaModel->setDBConnection($db);
    }

    public function registrarEntrada(string $dni)
    {
        $ultimo = $this->asistenciaModel->ultimoEventoHoy($dni);

        if ($ultimo && $ultimo['tipo_evento'] === 'entrada') {
            return [
                'ok' => false,
                'mensaje' => 'Ya registraste tu entrada hoy'
            ];
        }

        $this->asistenciaModel->registrar([
            'empleado_dni' => $dni,
            'fechahora_registro' => date('Y-m-d H:i:s'),
            'tipo_evento' => 'entrada',
            'ip_registro' => request()->getIPAddress(),
            'user_created' => $dni
        ]);

        return [
            'ok' => true,
            'hora' => date('h:i:s a')
        ];
    }
}
