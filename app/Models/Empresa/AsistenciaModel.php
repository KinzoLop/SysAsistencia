<?php

namespace App\Models\Empresa;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseConnection;

class AsistenciaModel extends Model
{
    protected $table = 'asistencia';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'empleado_dni',
        'fechahora_registro',
        'tipo_evento',
        'ip_registro',
        'latitud',
        'longitud',
        'firma_path',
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
     * Último evento registrado
     */
    public function ultimoEvento(string $dni)
    {
        return $this->select('fechahora_registro, tipo_evento')
            ->where('empleado_dni', $dni)
            ->orderBy('fechahora_registro', 'DESC')
            ->first();
    }
    // Último evento del día
    public function ultimoEventoHoy(string $dni)
    {
        return $this->select('fechahora_registro, tipo_evento')
            ->where('empleado_dni', $dni)
            ->where('DATE(fechahora_registro)', date('Y-m-d'))
            ->orderBy('fechahora_registro', 'DESC')
            ->first();
    }
    /**
     * Proceso de asistencia (entrada/salida) con firma
     */
    public function procesoAsistencia(string $nickname)
    {
        return $this->select('asistencia.tipo_evento, asistencia.firma_path')
            ->join('empleado', 'asistencia.empleado_dni = empleado.dni', 'left')
            ->where('empleado.nickname', $nickname)
            ->where('DATE(asistencia.fechahora_registro)', date('Y-m-d'))
            ->orderBy('asistencia.fechahora_registro', 'DESC')
            ->limit(2)
            ->get()
            ->getResultArray();
    }
    /*************************************************************
     * Registros (entrada y salida) del día actual de un empleado
     */
    public function registrosEmpleadoHoy(string $dni)
    {
        return $this->select('fechahora_registro, tipo_evento')
            ->where('empleado_dni', $dni)
            ->where('DATE(fechahora_registro)', date('Y-m-d'))
            ->orderBy('fechahora_registro', 'DESC')
            ->limit(2)
            ->get()
            ->getResultArray();
    }
    /**
     * Función para registrar un nuevo evento de asistencia
     *************************************************************/

    // public function registrar(array $data)
    // {
    //     $sql = "INSERT INTO asistencia(empleado_dni, fechahora_registro, tipo_evento, user_created)
    //             VALUES(:empleado_dni:, :fechahora_registro:, :tipo_evento:, :user_created:)";
    //     $this->db->query($sql, $data);
    //     return $this->db->affectedRows() > 0;
    // }

    public function registrarConFirma(array $data)
    {
        $sql = "INSERT INTO asistencia(empleado_dni, fechahora_registro, tipo_evento, firma_path, dispositivo_origen, latitud, longitud, precision_metros, observacion, user_created)
                VALUES(:empleado_dni:, :fechahora_registro:, :tipo_evento:, :firma_path:, :dispositivo_origen:, :latitud:, :longitud:, :precision_metros:, :observacion:, :user_created:)";
        $this->db->query($sql, $data);
        return $this->db->affectedRows() > 0;
    }
    /**
     * Metodo para traer todo el registro de asistencia existente
     */
    public function historialAsistencia(string $ruc)
    {
        return $this->select('CONCAT(empleado.nombres, " ", empleado.apellidos) as nombre_completo, empleado.area, asistencia.fechahora_registro, asistencia.tipo_evento, asistencia.firma_path, dispositivo_origen, latitud, longitud, asistencia.estado')
            ->join('empleado', 'asistencia.empleado_dni = empleado.dni', 'left')
            ->where('empleado.ruc', $ruc)
            ->orderBy('empleado.nombres', 'DESC')
            ->get()
            ->getResultArray();
    }
    /**
     * Metodo para traer todo el registro de asistencia del mes actual
     */
    public function historialAsistenciaMes()
    {
        $inicioMes = date('Y-m-01 00:00:00');
        $finMes = date('Y-m-t 23:59:59');
        return $this->select('CONCAT(empleado.nombres, " ", empleado.apellidos) as nombre_completo, empleado.area, asistencia.fechahora_registro, asistencia.tipo_evento, asistencia.firma_path, dispositivo_origen, latitud, longitud, asistencia.estado')
            ->join('empleado', 'asistencia.empleado_dni = empleado.dni', 'left')
            ->where('asistencia.fechahora_registro >=', $inicioMes)
            ->where('asistencia.fechahora_registro <=', $finMes)
            ->orderBy('asistencia.fechahora_registro', 'ASC')
            ->get()
            ->getResultArray();
    }
    /**
     * Datos de cabecera para un trabajador por DNI
     */
    public function historialCabecera($dni)
    {
        return $this->select('CONCAT(empleado.nombres, " ", empleado.apellidos) as nombre_completo, empleado.area')
            ->join('empleado', 'asistencia.empleado_dni = empleado.dni', 'left')
            ->where('empleado_dni', $dni)
            ->get()
            ->getResultArray();
    }
    /**
     * Historial de asistencia de un trabajador por DNI y mes
     */
    public function historialAsistenciaDNI_Mes(string $dni, int $mes)
    {
        return $this->select('asistencia.tipo_evento, date(asistencia.fechahora_registro) as fecha, time(asistencia.fechahora_registro) as hora, asistencia.firma_path')
            ->join('empleado', 'asistencia.empleado_dni = empleado.dni', 'left')
            ->where('empleado_dni', $dni)
            ->where('month(fechahora_registro)', $mes)
            ->orderBy('asistencia.fechahora_registro', 'ASC')
            ->get()
            ->getResultArray();
    }
    /**
     * Datos de cabecera de todos los trabajadores del mes actual
     */
    public function historialCabeceraTodos()
    {
        return $this->select('DISTINCT(empleado.dni), CONCAT(empleado.nombres, " ", empleado.apellidos) as nombre_completo, empleado.area')
            ->join('empleado', 'asistencia.empleado_dni = empleado.dni', 'left')
            ->where('empleado.estado', 1)
            ->orderBy('empleado.nombres', 'ASC')
            ->get()
            ->getResultArray();
    }
}
