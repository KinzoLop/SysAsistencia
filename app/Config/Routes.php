<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
/*************************
 * AUTHENTICATION
 ************************/
$routes->get('/', 'AuthController::index');
$routes->get('/', function () {
    return redirect()->to('login');
});
$routes->get('login', 'AuthController::index');
// Login OTP - envío de código
$routes->post('otp/sendCode', 'Empleado\AuthController::sendCode');

/***********************
 *   PANEL EMPLEADO
 ************************/
// Login
$routes->post('login/(:segment)', 'Empleado\AuthController::attemptLogin/$1');
$routes->get('empleado/logout', 'Empleado\AuthController::logout');
// Página principal
$routes->group('empleado', ['filter' => 'AuthEmpleado'], function ($routes) {
    $routes->get('dashboard', 'Empleado\DashboardController::index');
});
// Procesos
$routes->group('empleado', function ($routes) {
    $routes->post('registrar', 'Empleado\AsistenciaController::registrar');
});

/************************
 * PANEL ADMINISTRADOR
 ************************/
// Login
$routes->post('admin/login', 'Admin\AuthController::attemptLogin');
$routes->get('admin/logout', 'Admin\AuthController::logout');
// Menú de la página principal
$routes->group('admin', ['filter' => 'AuthAdmin'], function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('usuarios', 'Admin\UsuariosController::index');
    $routes->get('empleados', 'Admin\EmpleadosController::index');
});
