<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;
use App\Models\Master\EmpresaModel;

class DashboardController extends BaseController
{
    public function index()
    {
        return view('Administrador/dashboard');
    }
}
