<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class MetodoAuthModel extends Model
{
    protected $table = 'metodo_auth';
    protected $allowedFields = [
        'empresas_ruc',
        'metodo',
        'config_json',
        'estado'
    ];

    /**
     * Obtiene todos los métodos activos de una empresa
     */
    public function getMetodosActivos(string $ruc): array
    {
        return $this->select('metodo, config_json')
            ->where('empresas_ruc', $ruc)
            ->where('estado', 1)
            ->findAll();
    }

    /**
     * Valida si un método específico está habilitado
     */
    public function metodoHabilitado(string $ruc, string $metodo): bool
    {
        return $this->where([
            'empresas_ruc' => $ruc,
            'metodo'       => $metodo,
            'estado'       => 1
        ])
            ->countAllResults() > 0;
    }

    /**
     * Obtiene configuración JSON de un método
     */
    public function getConfig(string $ruc, string $metodo): ?array
    {
        $row = $this->where([
            'empresas_ruc' => $ruc,
            'metodo'       => $metodo,
            'estado'       => 1
        ])
            ->first();

        return $row && $row['config_json']
            ? json_decode($row['config_json'], true)
            : null;
    }
}
