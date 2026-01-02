<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class UsuariosController extends BaseController
{
    public function index()
    {
        return view('Admin/viewUsuarios');
    }
}
