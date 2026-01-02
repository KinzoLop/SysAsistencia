<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class EmpresaModel extends Model
{
    protected $table = 'empresas';
    protected $primaryKey = 'ruc';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields    = [
        'razon_social',
        'subdominio',
        'logo',
        'db_host',
        'db_port',
        'db_name',
        'db_user',
        'db_pass',
        'estado',
        'user_created',
        'user_update',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'update_at';
    protected $deletedField = 'deleted_at';

    /**
     * Obtiene una empresa activa por RUC
     */
    public function getEmpresaActiva(string $ruc): ?array
    {
        return $this->where([
            'ruc'    => $ruc,
            'estado' => 1
        ])->first();
    }

    /**
     * Obtiene empresa por subdominio (multi-tenant por URL)
     */
    public function getEmpresaPorSubdominio(string $subdominio): ?array
    {
        return $this->select('ruc, razon_social, subdominio, logo')
            ->where([
                'subdominio' => $subdominio,
                'estado'     => 1
            ])->first();
    }
}
