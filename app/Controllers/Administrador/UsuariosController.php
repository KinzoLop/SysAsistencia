<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;

class UsuariosController extends BaseController
{
    public function index()
    {
        return view('Administrador/viewUsuarios');
    }
}
