<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Master\EmpresaModel;

class DashboardController extends BaseController
{
    public function index()
    {
        /**
         * Trae datos mostrables en un dashboard
         */
        return view('Admin/dashboard');
    }
}
