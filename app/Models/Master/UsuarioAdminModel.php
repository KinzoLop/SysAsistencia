<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class UsuarioAdminModel extends Model
{
    protected $table = 'usuarios_admin';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nickname',
        'email',
        'pssword',
        'nombre',
        'rol',
        'empresas_ruc',
        'estado',
        'user_created',
        'user_update'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'update_at';
}
