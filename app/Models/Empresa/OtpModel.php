<?php

namespace App\Models\Empresa;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseConnection;

class OtpModel extends Model
{
    protected $table = 'otp';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'empleado_dni',
        'codigo_hash',
        'expires_at',
        'usado',
        'created_at'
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
}
