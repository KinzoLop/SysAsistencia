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

    /******************************************
     * Funciones para DashBoard Administrador *
     ******************************************/
    /**
     * Función para obtener los asistentes activos de hoy
     */
    public function ActivosHoy()
    {
        $sql = "SELECT 
                    a.empleado_dni,
                    CONCAT(e.nombres, ' ', e.apellidos) AS nombre_trabajador,
                    a.fechahora_registro
                FROM asistencia a
                INNER JOIN (
                    SELECT 
                        empleado_dni,
                        MAX(fechahora_registro) AS ultima_fecha
                    FROM asistencia
                    GROUP BY empleado_dni
                ) ult 
                    ON a.empleado_dni = ult.empleado_dni
                AND a.fechahora_registro = ult.ultima_fecha
                INNER JOIN empleado e 
                    ON e.dni = a.empleado_dni
                WHERE a.tipo_evento = 'entrada'";
        return $this->db->query($sql)->getResultArray();
    }
    /**
     * Función para obtener entradas y salidas del día
     */
    public function EntradasSalidasHoy()
    {
        return $this->select('asistencia.tipo_evento, COUNT(*) as total')
            ->where('DATE(fechahora_registro)', date('Y-m-d'))
            ->groupBy('asistencia.tipo_evento')
            ->get()
            ->getResultArray();
    }
    /**
     * Funci´´on para obtener entradas, salidas y pendientes del día
     */
    public function getEntradasSalidas($fecha_inicio = null, $fecha_fin = null)
    {
        $fecha_inicio ??= date('Y-m-d 00:00:00');
        $fecha_fin ??= date('Y-m-d 23:59:59');

        $sql = "SELECT
                SUM(tipo_evento = 'entrada') AS entradas,
                SUM(tipo_evento = 'salida') AS salidas,
                SUM(tipo_evento = 'entrada') - SUM(tipo_evento = 'salida') AS pendientes
            FROM asistencia
            WHERE fechahora_registro BETWEEN ? AND ?";

        return $this->db->query($sql, [$fecha_inicio, $fecha_fin])->getRowArray();
    }
    /**
     * Horas trabajadas por empleado en el día
     */
    public function getHorasTrabajadas($desde, $hasta)
    {
        $sql = "WITH eventos AS (
                SELECT
                    empleado_dni,
                    fechahora_registro,
                    tipo_evento,
                    DATE(fechahora_registro) AS fecha,
                    LEAD(fechahora_registro) OVER (
                        PARTITION BY empleado_dni
                        ORDER BY fechahora_registro
                    ) AS siguiente_fecha,
                    LEAD(tipo_evento) OVER (
                        PARTITION BY empleado_dni
                        ORDER BY fechahora_registro
                    ) AS siguiente_evento,
                    ROW_NUMBER() OVER (
                        PARTITION BY empleado_dni, DATE(fechahora_registro)
                        ORDER BY fechahora_registro
                    ) AS orden_dia
                FROM asistencia
                ),
                intervalos AS (
                SELECT
                    empleado_dni,
                    fecha,
                    CASE
                        WHEN tipo_evento = 'entrada'
                            THEN fechahora_registro
                        WHEN tipo_evento = 'salida'
                                AND orden_dia = 1
                            THEN TIMESTAMP(fecha, '00:00:00')
                        END AS inicio,

                    CASE
                        WHEN tipo_evento = 'entrada'
                            AND siguiente_evento = 'salida'
                            THEN LEAST(
                                siguiente_fecha,
                                TIMESTAMP(fecha, '23:59:59')
                            )

                        WHEN tipo_evento = 'entrada'
                            AND siguiente_evento IS NULL
                            THEN LEAST(
                                NOW(),
                                TIMESTAMP(fecha, '23:59:59')
                            )

                        WHEN tipo_evento = 'salida'
                            THEN fechahora_registro
                    END AS fin
                FROM eventos
                )
                SELECT
                empleado_dni,
                concat(empleado.nombres, ' ', empleado.apellidos) as nombre_trabajador,
                fecha,
                ROUND(SUM(TIMESTAMPDIFF(SECOND, inicio, fin)) / 3600, 2) AS horas
                FROM intervalos
                LEFT JOIN empleado ON intervalos.empleado_dni = empleado.dni
                WHERE inicio IS NOT NULL
                AND fin IS NOT NULL
                AND fin > inicio
                GROUP BY empleado_dni, fecha
                ORDER BY empleado_dni, fecha";
        return $this->db->query($sql, [$desde, $hasta])->getResultArray();
    }
}
