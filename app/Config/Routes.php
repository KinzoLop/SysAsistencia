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
$routes->match(['GET', 'POST'], 'recovery', 'Empleado\AuthController::recovery');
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
$routes->post('admin/login', 'Administrador\AuthController::attemptLogin');
$routes->get('admin/logout', 'Administrador\AuthController::logout');
// Menú de la página principal
$routes->group('Portal', ['filter' => 'AuthAdmin'], function ($routes) {
    $routes->get('dashboard', 'Administrador\DashboardController::index');
    $routes->get('usuarios', 'Administrador\UsuariosController::index');
    $routes->get('empleados', 'Administrador\EmpleadosController::index');
    $routes->get('deshabilitar/(:any)', 'Administrador\EmpleadosController::deshabilitarEmpleado/$1');
    $routes->get('habilitar/(:any)', 'Administrador\EmpleadosController::habilitarEmpleado/$1');
    $routes->get('generarUsuario/(:any)', 'Administrador\EmpleadosController::generarUsuario/$1');
    $routes->get('eliminar/(:any)', 'Administrador\EmpleadosController::eliminarEmpleado/$1');
    $routes->get('asistencias', 'Administrador\EmpleadosController::registroAsistencia');
    $routes->get('jornadas', 'Administrador\JornadasController::index');
});
$routes->post('Empleado/registrar', 'Administrador\EmpleadosController::agregarEmpleado');
$routes->post('Empleado/editar', 'Administrador\EmpleadosController::editarEmpleado');
$routes->get('firma/(:segment)/(:any)', 'Administrador\EmpleadosController::verImg/$1/$2');

$routes->get('asistencia/data', 'Administrador\EmpleadosController::dataAsistencia');
$routes->get('asistencia/exportar', 'Administrador\ReportesController::exportarAsistenciaPorMes');
$routes->get('asistencia/exportarDNImes/(:any)', 'Administrador\ReportesController::exportarAsistenciaDNI_MesActual/$1');
$routes->get('asistencia/exportarMesActual', 'Administrador\ReportesController::exportarAsistenciaGeneralMesActual');
$routes->get('asistencia/exportarDNIAnioMes/(:any)/(:any)', 'Administrador\ReportesController::exportarAsistenciaDNI_AnioMes/$1/$2');
$routes->get('asistencia/aniosPorTrabajador/(:any)', 'Administrador\ReportesController::AniosPorTrabajador/$1');

/**
 * DashBoard KPIs - Datos en formato JSON
 **/
$routes->get('dashboard/getHorasTrabajadasJSON', 'Administrador\DashboardController::getHorasTrabajadasJSON');
$routes->get('dashboard/getActivosJSON', 'Administrador\DashboardController::getActivosHoyJSON');
$routes->get('dashboard/entradasSalidasJSON', 'Administrador\DashboardController::getEntradasSalidasJSON');
$routes->post('jornadas/getJornadasPeriodoJSON', 'Administrador\JornadasController::getJornadasJSON');
