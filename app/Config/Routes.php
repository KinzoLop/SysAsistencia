<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', function () {
    return redirect()->to('login');
});
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');

// ADMIN protegidas
$routes->group('admin', ['filter' => 'AuthAdmin'], function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('usuarios', 'Admin\UsuariosController::index');
    $routes->get('empleados', 'Admin\EmpleadosController::index');
});

// EMPLEADO protegidas
$routes->group('empleado', ['filter' => 'AuthEmpleado'], function ($routes) {
    $routes->get('dashboard', 'Empleado\DashboardController::index');
});

// ADMIN
$routes->post('admin/login', 'Admin\AuthController::attemptLogin');
$routes->get('admin/logout', 'Admin\AuthController::logout');

// EMPLEADO
$routes->post('login/(:segment)', 'Empleado\AuthController::attemptLogin/$1');
$routes->get('empleado/logout', 'Empleado\AuthController::logout');

// Login OTP - envío de código
$routes->post('otp/sendCode', 'Empleado\AuthController::sendCode');

$routes->group('empleado', function ($routes) {
    $routes->post('registrar', 'Empleado\AsistenciaController::registrar');
    // $routes->post('registrar-salida', 'Empleado\AsistenciaController::registrarFirma');
});
