<?php

namespace App\Models\Empresa;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseConnection;

class EmpleadoModel extends Model
{
    protected $table = 'empleado';
    protected $primaryKey = 'dni';
    protected $allowedFields = [
        'nombres',
        'apellidos',
        'telefono',
        'email',
        'nickname',
        'pssword',
        'area',
        'ruc',
        'estado',
        'user_created',
        'user_update'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'update_at';

    protected $dbConnection;

    public function setDBConnection(BaseConnection $db)
    {
        $this->db = $db;
        return $this;
    }
    /**
     * Reporte historial de asistencias
     * Select Área
     */
    public function selectArea()
    {
        return $this->select('area as nombre')
            ->get()
            ->getResultArray();
    }
    /**
     * Reporte historial de asistencia
     * Select Nombre completo de trabajador
     */
    public function selectTrabajador()
    {
        return $this->select('CONCAT(nombres, " ", apellidos) as nombre')
            ->get()
            ->getResultArray();
    }
}
