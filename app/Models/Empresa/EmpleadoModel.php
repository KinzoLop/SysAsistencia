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
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';

    protected $dbConnection;

    public function setDBConnection(BaseConnection $db)
    {
        $this->db = $db;
        return $this;
    }
    /**
     * Vista general de todos los trabajadores
     */
    public function listaEmpleados()
    {
        return $this->select('dni, CONCAT(nombres, " ", apellidos) as nombre_empleado, telefono, email, area, nickname, estado')
            ->where('deleted_at IS NULL', null, false)
            ->get()->getResultArray();
    }
    /**
     * Vista de todos los usuarios
     */
    public function listaUsuarios()
    {
        return $this->select('dni, CONCAT(nombres, " ", apellidos) as nombre_empleado, nickname, estado')
            ->where('deleted_at IS NULL', null, false)
            ->get()->getResultArray();
    }
    /**
     * Registrar un nuevo empleado
     */
    public function insertar($data): bool
    {
        $sql = "INSERT INTO empleado(dni, nombres, apellidos, email, telefono, area, ruc, user_created)
                VALUES(:dni:, :nombres:, :apellidos:, :email:, :telefono:, :area:, :ruc:, :user_created:)";
        $this->db->query($sql, $data);
        return $this->db->affectedRows() > 0;
    }
    /**
     * Editar un empleado
     */
    public function editar($data, $dni): bool
    {
        return $this->update($dni, $data);
    }
    /**
     * Deshabilitar un empleado
     */
    public function disabled($dni): bool
    {
        $this->set('estado', 0)
            ->where('dni', $dni)
            ->update();
        return $this->db->affectedRows() > 0;
    }
    /**
     * Habilitar un empleado
     */
    public function enabled($dni): bool
    {
        $this->set('estado', 1)
            ->where('dni', $dni)
            ->update();
        return $this->db->affectedRows() > 0;
    }
    /**
     * Delete soft
     */
    public function deleted_soft($dni): bool
    {
        $this->delete($dni);
        return $this->db->affectedRows() > 0;
    }
    /**
     * Reporte historial de asistencias
     * Select Área
     */
    public function selectArea()
    {
        return $this->distinct()->select('area as nombre')->get()->getResultArray();
    }
    /**
     * Reporte historial de asistencia
     * Select Nombre completo de trabajador
     */
    public function selectTrabajador()
    {
        return $this->select('dni, CONCAT(nombres, " ", apellidos) as nombre_completo')
            ->where('estado', 1)
            ->where('nickname IS NOT NULL', null, false)
            ->where('deleted_at IS NULL', null, false)
            ->get()
            ->getResultArray();
    }
    /**
     * Registrar usuario y contraseña
     */
    public function registrarUsuarioForEmpleado($dni, $nickname): bool
    {
        return $this->set('nickname', $nickname)
            ->set('pssword', password_hash($dni, PASSWORD_BCRYPT))
            ->where('dni', $dni)
            ->update();
    }
}
