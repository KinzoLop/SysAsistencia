<?php

namespace App\Services;

use Config\Database;
use CodeIgniter\Database\Exceptions\DatabaseException;

class ConexionEmpresaService
{
    protected $db;

    /**
     * Conectar a la base de datos de la empresa usando un array de configuración
     *
     * @param array $config
     *      - hostname
     *      - database
     *      - username
     *      - password
     *      - port (opcional)
     * @return \CodeIgniter\Database\BaseConnection
     * @throws DatabaseException
     */
    public function conectar(array $config)
    {
        try {
            $this->db = Database::connect([
                'DSN'      => '',
                'hostname' => $config['hostname'] ?? 'localhost',
                'username' => $config['username'] ?? '',
                'password' => $config['password'] ?? '',
                'database' => $config['database'] ?? '',
                'DBDriver' => 'MySQLi',
                'DBPrefix' => '',
                'pConnect' => false,
                'DBDebug'  => (ENVIRONMENT !== 'production'),
                'charset'  => 'utf8mb4',
                'DBCollat' => 'utf8mb4_0900_ai_ci',
                'swapPre'  => '',
                'encrypt'  => false,
                'compress' => false,
                'strictOn' => false,
                'failover' => [],
                'port'     => 3306,
            ]);

            return $this->db;
        } catch (\Exception $e) {
            throw new DatabaseException('Error al conectar con la base de datos de la empresa: ' . $e->getMessage());
        }
    }
}
