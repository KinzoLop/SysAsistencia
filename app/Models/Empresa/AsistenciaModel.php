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
     * Devuelve los años donde se registraron los eventos de ingreso y salida por trabajador
     */
    public function getAniosAsistencia_DNI(string $dni)
    {
        return $this->select('distinct(year(fechahora_registro)) as anio')
            ->where('empleado_dni', $dni)
            ->get()
            ->getResultArray();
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
    /**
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
     */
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
     * Historial de asistencia de acuerdo al año y mes requerido
     */
    public function historialAsistenciaDNI_AnioMes(string $dni, string $anio, string $mes)
    {
        return $this->select('asistencia.tipo_evento, date(asistencia.fechahora_registro) as fecha, time(asistencia.fechahora_registro) as hora, asistencia.firma_path')
            ->join('empleado', 'asistencia.empleado_dni = empleado.dni', 'left')
            ->where('empleado_dni', $dni)
            ->where('month(fechahora_registro)', $mes)
            ->where('year(fechahora_registro)', $anio)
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
                    a.fechahora_registro AS fecha_entrada
                FROM asistencia a
                INNER JOIN empleado e 
                    ON e.dni = a.empleado_dni
                WHERE a.tipo_evento = 'entrada'
                AND NOT EXISTS (
                    SELECT 1
                    FROM asistencia s
                    WHERE s.empleado_dni = a.empleado_dni
                    AND s.tipo_evento = 'salida'
                    AND s.fechahora_registro > a.fechahora_registro
                )
                ORDER BY a.fechahora_registro DESC";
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
                    SUM(ultimo_evento = 'entrada') AS ingresos,
                    SUM(ultimo_evento = 'salida') AS salidas,
                    SUM(ultimo_evento = 'entrada') AS pendientes
                FROM (
                    SELECT a.empleado_dni,
                        a.tipo_evento AS ultimo_evento
                    FROM asistencia a
                    WHERE NOT EXISTS (
                        SELECT 1
                        FROM asistencia x
                        WHERE x.empleado_dni = a.empleado_dni
                        AND x.fechahora_registro > a.fechahora_registro
                    )
                ) t";
        return $this->db->query($sql, [$fecha_inicio, $fecha_fin])->getRowArray();
    }
    /**
     * Horas trabajadas por empleado en el día
     */
    public function getHorasTrabajadas()
    {
        /**
         * PRIMER CÓDIGO
         * 
         * $sql = "WITH eventos AS (
         *           SELECT
         *                empleado_dni,
         *                fechahora_registro,
         *                tipo_evento,
         *                DATE(fechahora_registro) AS fecha,
         *                LEAD(fechahora_registro) OVER (
         *                    PARTITION BY empleado_dni
         *                    ORDER BY fechahora_registro
         *           ) AS siguiente_fecha,
         *           LEAD(tipo_evento) OVER (
         *               PARTITION BY empleado_dni
         *               ORDER BY fechahora_registro
         *           ) AS siguiente_evento,
         *           ROW_NUMBER() OVER (
         *                   PARTITION BY empleado_dni, DATE(fechahora_registro)
         *                   ORDER BY fechahora_registro
         *               ) AS orden_dia
         *           FROM asistencia
         *           ),
         *           intervalos AS (
         *               SELECT
         *                   empleado_dni,
         *                   fecha,
         *                   CASE
         *               WHEN tipo_evento = 'entrada'
         *                   THEN fechahora_registro
         *               WHEN tipo_evento = 'salida'
         *                       AND orden_dia = 1
         *                   THEN TIMESTAMP(fecha, '00:00:00')
         *               END AS inicio,
         *
         *               CASE
         *                   WHEN tipo_evento = 'entrada'
         *                       AND siguiente_evento = 'salida'
         *                       THEN LEAST(
         *                          siguiente_fecha,
         *                         TIMESTAMP(fecha, '23:59:59')
         *                     )
         * 
         *                  WHEN tipo_evento = 'entrada'
         *                      AND siguiente_evento IS NULL
         *                      THEN LEAST(
         *                          NOW(),
         *                          TIMESTAMP(fecha, '23:59:59')
         *                      )
         *
         *                  WHEN tipo_evento = 'salida'
         *                      THEN fechahora_registro
         *              END AS fin
         *          FROM eventos
         *          )
         *          SELECT
         *          empleado_dni,
         *          concat(empleado.nombres, ' ', empleado.apellidos) as nombre_trabajador,
         *          fecha,
         *          ROUND(SUM(TIMESTAMPDIFF(SECOND, inicio, fin)) / 3600, 2) AS horas
         *          FROM intervalos
         *          LEFT JOIN empleado ON intervalos.empleado_dni = empleado.dni
         *          WHERE inicio IS NOT NULL
         *          AND fin IS NOT NULL
         *          AND fin > inicio
         *          GROUP BY empleado_dni, fecha
         *          ORDER BY empleado_dni, fecha";
         */
        // SEGUNDO CÓDIGO
        /**
         *$sql = "WITH eventos AS (
         *                SELECT
         *                    empleado_dni,
         *                    fechahora_registro,
         *                    tipo_evento,
         *                LEAD(fechahora_registro) OVER (
         *                        PARTITION BY empleado_dni
         *                        ORDER BY fechahora_registro
         *                    ) AS siguiente_fecha,
         *                    LEAD(tipo_evento) OVER (
         *                            PARTITION BY empleado_dni
         *                            ORDER BY fechahora_registro
         *                        ) AS siguiente_evento
         *                    FROM asistencia
         *                ),
         *                intervalos AS (
         *                        SELECT
         *                            empleado_dni,
         *                            fechahora_registro AS entrada,
         *                            CASE
         *                                WHEN tipo_evento = 'entrada'
         *                                    AND siguiente_evento = 'salida'
         *                                THEN siguiente_fecha
         *            
         *                                WHEN tipo_evento = 'entrada'
         *                                    AND siguiente_evento IS NULL
         *                                THEN NOW()
         *                            END AS salida
         *                        FROM eventos
         *                        WHERE tipo_evento = 'entrada'
         *                    ),
         *                    intervalos_por_dia AS (
         *                            SELECT
         *                                empleado_dni,
         *                                DATE(dia) AS fecha,
         *                
         *                                GREATEST(entrada, dia) AS inicio,
         *                                LEAST(salida, DATE_ADD(dia, INTERVAL 1 DAY)) AS fin
         *                            FROM intervalos
         *                            JOIN (
         *                                    -- genera días desde la entrada hasta la salida
         *                                    SELECT CURDATE() - INTERVAL n DAY AS dia
         *                                    FROM (
         *                                            SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL
         *                                            SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL
         *                                            SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL
         *                                            SELECT 9 UNION ALL SELECT 10
         *                                        ) d
         *                                    ) dias
         *                                    ON dia BETWEEN DATE(entrada) AND DATE(salida)
         *                                )
         *                                SELECT
         *                                    i.empleado_dni,
         *                                    CONCAT(e.nombres, ' ', e.apellidos) AS nombre_trabajador,
         *                                    i.fecha,
         *                                    ROUND(SUM(TIMESTAMPDIFF(SECOND, inicio, fin)) / 3600, 2) AS horas
         *                                FROM intervalos_por_dia i
         *                                LEFT JOIN empleado e ON e.dni = i.empleado_dni
         *                                WHERE fin > inicio
         *                                GROUP BY i.empleado_dni, i.fecha
         *                                ORDER BY i.empleado_dni, i.fecha;";
         */

        // TERCER CÓDIGO
        $sql = "WITH RECURSIVE eventos AS (
                SELECT
                empleado_dni,
                fechahora_registro,
                tipo_evento,
                LEAD(fechahora_registro) OVER (
                    PARTITION BY empleado_dni
                    ORDER BY fechahora_registro
                    ) AS siguiente_fecha,
                    LEAD(tipo_evento) OVER (
                        PARTITION BY empleado_dni
                        ORDER BY fechahora_registro
                    ) AS siguiente_evento,
                    ROW_NUMBER() OVER (
                        PARTITION BY empleado_dni
                        ORDER BY fechahora_registro DESC
                    ) AS rn_ultimo
                FROM asistencia
            ),
            intervalos AS (
                SELECT
                    empleado_dni,
                    fechahora_registro AS entrada,
                    CASE
                        WHEN tipo_evento = 'entrada'
                            AND siguiente_evento = 'salida'
                        THEN siguiente_fecha

                        WHEN tipo_evento = 'entrada'
                            AND rn_ultimo = 1
                        THEN NOW()
                    END AS salida
                FROM eventos
                WHERE tipo_evento = 'entrada'
            ),
            dias AS (
                -- día inicial
                SELECT
                    empleado_dni,
                    DATE(entrada) AS fecha,
                    entrada,
                    salida
                FROM intervalos

                UNION ALL

                -- días siguientes hasta la salida
                SELECT
                    d.empleado_dni,
                    DATE_ADD(d.fecha, INTERVAL 1 DAY),
                    d.entrada,
                    d.salida
                FROM dias d
                WHERE DATE_ADD(d.fecha, INTERVAL 1 DAY) <= DATE(d.salida)
            ),
            intervalos_por_dia AS (
                SELECT
                    empleado_dni,
                    fecha,
                    GREATEST(entrada, fecha) AS inicio,
                    LEAST(salida, DATE_ADD(fecha, INTERVAL 1 DAY)) AS fin
                FROM dias
            )
            SELECT
                i.empleado_dni,
                CONCAT(e.nombres, ' ', e.apellidos) AS nombre_trabajador,
                i.fecha,
                ROUND(SUM(TIMESTAMPDIFF(SECOND, inicio, fin)) / 3600, 2) AS horas
            FROM intervalos_por_dia i
            LEFT JOIN empleado e ON e.dni = i.empleado_dni
            WHERE fin > inicio
            GROUP BY i.empleado_dni, i.fecha
            ORDER BY i.empleado_dni, i.fecha;";
        return $this->db->query($sql)->getResultArray();
    }
    /**
     * Función para traer todas las jornadas de un mes, incluido entrada o salidas fuera del mes
     *
     * $data = [
     *      'dni' => '78441258',
     *      'inicioMes_fechahora' => '2026-01-10 00:00:00',
     *      'finMes_fechahora => '2026-01-31 23:59:59'],
     *      'inicioMes' => '2026-01-01',
     *      'finMes' => '2026-01-31'
     */
    public function getJornadaCompleta($data)
    {
        $sql = "WITH jornadas AS (
                    SELECT 
                        e1.id AS jornada_id,
                        e1.empleado_dni,
                        e1.fechahora_registro AS entrada,
                        (
                            SELECT MIN(e2.fechahora_registro)
                            FROM asistencia e2
                            WHERE e2.empleado_dni = e1.empleado_dni
                            AND e2.tipo_evento = 'salida'
                            AND e2.fechahora_registro > e1.fechahora_registro
                        ) AS salida
                    FROM asistencia e1
                    WHERE e1.tipo_evento = 'entrada'
                    AND e1.empleado_dni = :dni:
                    AND e1.fechahora_registro BETWEEN :inicioMes_fechahora: AND :finMes_fechahora:
                ),

                primer_salida_extra AS (
                    -- Captura la entrada anterior si el primer registro del mes es salida
                    SELECT a1.id AS jornada_id,
                        a1.empleado_dni,
                        a1.fechahora_registro AS entrada,
                        a2.fechahora_registro AS salida
                    FROM asistencia a2
                    JOIN asistencia a1 ON a1.empleado_dni = a2.empleado_dni
                    WHERE a2.empleado_dni = :dni:
                    AND a2.tipo_evento = 'salida'
                    AND a2.fechahora_registro = (
                        SELECT MIN(fechahora_registro)
                        FROM asistencia
                        WHERE empleado_dni = :dni:
                            AND fechahora_registro BETWEEN :inicioMes: AND :finMes:
                    )
                    AND a1.tipo_evento = 'entrada'
                    AND a1.fechahora_registro < a2.fechahora_registro
                    ORDER BY a1.fechahora_registro DESC
                    LIMIT 1
                )

                SELECT jornada_id, empleado_dni, entrada, salida
                FROM primer_salida_extra

                UNION ALL

                SELECT 
                    j.jornada_id,
                    j.empleado_dni,
                    j.entrada,
                    j.salida
                FROM jornadas j
                ORDER BY entrada;";
        return $this->db->query($sql, $data)->getResultArray();
    }
}
