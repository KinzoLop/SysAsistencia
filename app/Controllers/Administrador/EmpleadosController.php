<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;
use App\Services\ConexionEmpresaService;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\EmpleadoModel;
use App\Models\Empresa\AsistenciaModel;

class EmpleadosController extends BaseController
{
    protected $helpers = ['form', 'empresa_url'];
    private function conectarDBEmpresa()
    {
        $empresaRuc = session('empresa_contexto.ruc');

        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaActiva($empresaRuc);

        $conexionService = new ConexionEmpresaService();
        return $conexionService->conectar([
            'hostname' => $empresa['db_host'],
            'database' => $empresa['db_name'],
            'username' => $empresa['db_user'],
            'password' => $empresa['db_pass'],
            'port'     => $empresa['db_port'],
        ]);
    }
    public function index()
    {
        $db = $this->conectarDBEmpresa();
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);
        $listaEmpleados = $empleadoModel->listaEmpleados();
        return view('Administrador/viewEmpleados', [
            'listaEmpleados' => $listaEmpleados
        ]);
    }
    /**
     * Método para registrar un nuevo empleado
     */
    public function agregarEmpleado()
    {
        $db = $this->conectarDBEmpresa();
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        if ($this->request->getPost()) {
            $dni = $this->request->getPost('nuevoEmpleado_dni');
            $nombres = $this->request->getPost('nuevoEmpleado_nombre');
            $apellidos = $this->request->getPost('nuevoEmpleado_apellido');
            $correo = strtolower($this->request->getPost('nuevoEmpleado_email'));
            $telefono = $this->request->getPost('nuevoEmpleado_telef');
            $area = $this->request->getPost('nuevoEmpleado_area');
            $ruc = session()->get('empresa_contexto.ruc');

            $validacion = $this->validate([
                'nuevoEmpleado_dni' => [
                    'rules' => 'required|numeric|exact_length[8]',
                    'errors' => [
                        'required' => 'Campo obligatorio',
                        'numeric' => 'Solo se permite caracteres numéricos',
                        'exact_length' => 'El dni debe contener 8 dígitos'
                    ]
                ],
                'nuevoEmpleado_nombre' => [
                    'rules' => 'required|alpha_space',
                    'errors' => [
                        'required' => 'Campo obligatorio',
                        'alpha' => 'Solo se permite caracteres alfabéticos'
                    ]
                ],
                'nuevoEmpleado_apellido' => [
                    'rules' => 'required|alpha_space',
                    'errors' => [
                        'required' => 'Campo obligatorio',
                        'alpha' => 'Solo se permite caracteres alfabéticos'
                    ]
                ],
                'nuevoEmpleado_email' => [
                    'rules' => 'permit_empty|valid_email',
                    'errors' => [
                        'valid_email' => 'Correo no válido'
                    ]
                ],
                'nuevoEmpleado_telef' => [
                    'rules' => 'permit_empty|numeric|exact_length[9]',
                    'errors' => [
                        'numeric' => 'Solo se permite caracteres numéricos',
                        'exact_length' => 'El teléfono debe contener 9 dígitos'
                    ]
                ],
                'nuevoEmpleado_area' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Seleccione un área',
                    ]
                ]
            ]);
            if (!$validacion) {
                log_message('error', 'Error de validación para registrar empleado');
                return redirect()->to(empresa_url('Portal/empleados'))->with('msg_new_empleado', 'Error de validación para registrar empleado')->withInput();
            }

            $data = [
                'dni' => $dni,
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'area' => $area,
                'email' => $correo !== '' ? $correo : null,
                'telefono' => $telefono !== '' ? $telefono : null,
                'ruc' => $ruc,
                'user_created' => session()->get('auth.nickname')
            ];
            $nuevoEmpleado = $empleadoModel->insertar($data);
            if (!$nuevoEmpleado) {
                return redirect()->to(empresa_url('Portal/empleados'))->with('mensaje', 'sucedió un error al registrar empleado');
            }
            return redirect()->to(empresa_url('Portal/empleados'))->with('alerta', [
                'tipo' => 'success',
                'mensaje' => 'Se registro exitosamente el nuevo empleado'
            ]);
        }
    }
    /**
     * Método para editar un empleado
     */
    public function editarEmpleado()
    {
        $db = $this->conectarDBEmpresa();
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        if ($this->request->getPost()) {
            $dni = $this->request->getPost('editEmpleado_dni');
            $correo = strtolower($this->request->getPost('editEmpleado_email'));
            $telefono = $this->request->getPost('editEmpleado_telef');
            $area = $this->request->getPost('editEmpleado_area');
            // $ruc = session()->get('empresa_contexto.ruc');

            $validacion = $this->validate([
                'editEmpleado_email' => [
                    'rules' => 'permit_empty|valid_email',
                    'errors' => [
                        'valid_email' => 'Correo no válido'
                    ]
                ],
                'editEmpleado_telef' => [
                    'rules' => 'permit_empty|numeric|exact_length[9]',
                    'errors' => [
                        'numeric' => 'Solo se permite caracteres numéricos',
                        'exact_length' => 'El teléfono debe contener 9 dígitos'
                    ]
                ],
                'editEmpleado_area' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Seleccione un área',
                    ]
                ]
            ]);
            if (!$validacion) {
                log_message('error', 'Error de validación en editar empleado');
                return redirect()->to(empresa_url('Portal/empleados'))->with('msg_edit_empleado', 'Error de validación al editar empleado')->withInput();
            }

            $data = [
                'email' => $correo !== '' ? $correo : null,
                'telefono' => $telefono !== '' ? $telefono : null,
                'area' => $area
            ];
            $dataFiltrada = array_filter($data, fn($v) => $v !== null);

            $empleadoActual = $empleadoModel->select('email, telefono, area')->where('dni', $dni)->first();
            if (!$empleadoActual) {
                return redirect()->to(empresa_url('Portal/empleados'))->with('alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Empleado no encontrado'
                ]);
            }

            $dataCambios = array_diff_assoc(
                $dataFiltrada,
                array_intersect_key($empleadoActual, $dataFiltrada)
            );
            if (empty($dataCambios)) {
                return redirect()->to(empresa_url('Portal/empleados'))->with('alerta', [
                    'tipo' => 'info',
                    'mensaje' => 'No se detectaron cambios para actualizar'
                ]);
            }
            $dataCambios['user_update'] = session()->get('auth.nickname');
            $editEmpleado = $empleadoModel->editar($dataCambios, $dni);
            if (!$editEmpleado) {
                return redirect()->to(empresa_url('Portal/empleados'))->with('alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'sucedió un error al editar empleado'
                ]);
            }
            return redirect()->to(empresa_url('Portal/empleados'))->with('alerta', [
                'tipo' => 'success',
                'mensaje' => 'Se edito exitosamente el empleado'
            ]);
        }
    }
    /**
     * Método para deshabilitar un empleado
     */
    public function deshabilitarEmpleado($dni)
    {
        $db = $this->conectarDBEmpresa();

        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        $estado = $empleadoModel->disabled($dni);
        if (!$estado) {
            return redirect()->to(empresa_url('Portal/empleados'))->with('mensaje', 'sucedió un error');
        }
        return redirect()->to(empresa_url('Portal/empleados'));
    }
    /**
     * Método para habilitar un empleado
     */
    public function habilitarEmpleado($dni)
    {
        $db = $this->conectarDBEmpresa();

        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        $estado = $empleadoModel->enabled($dni);
        if (!$estado) {
            return redirect()->to(empresa_url('Portal/empleados'))->with('mensaje', 'sucedió un error');
        }
        return redirect()->to(empresa_url('Portal/empleados'));
    }
    /**
     * Metodo Delete soft
     */
    public function eliminarEmpleado($dni)
    {
        $db = $this->conectarDBEmpresa();

        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        $estado = $empleadoModel->deleted_soft($dni);
        if (!$estado) {
            return redirect()->to(empresa_url('Portal/empleados'))->with('mensaje', 'sucedió un error');
        }
        return redirect()->to(empresa_url('Portal/empleados'));
    }
    /**
     * Método para listar el registro de asistencia con firma
     */
    public function registroAsistencia()
    {
        $db = $this->conectarDBEmpresa();

        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);
        $listaArea = $empleadoModel->selectArea();
        $listaEmpleados = $empleadoModel->selectTrabajador();

        $asistenciaModel = new AsistenciaModel();
        $asistenciaModel->setDBConnection($db);
        $listaEmpleadosExport = $asistenciaModel->historialCabeceraTodos();
        $asistencia = $asistenciaModel->historialAsistencia(session()->get('empresa_contexto.ruc'));

        return view('Administrador/viewAsistencias', [
            'asistencia' => $asistencia,
            'areas' => $listaArea,
            'empleados' => $listaEmpleados,
            'empleadosExport' => $listaEmpleadosExport
        ]);
    }
    /**
     * Método para generar el usuario de ingreso para un empleado
     */
    public function generarUsuario($dni)
    {
        helper('username');
        $db = $this->conectarDBEmpresa();

        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        $datosEmpleado = $empleadoModel->select('nombres, apellidos')->where('dni', $dni)->where('estado', 1)->first();

        if (!$datosEmpleado) {
            log_message('error', "No se encontró empleado activo con DNI: $dni");
        }

        $username = nuevoNickname($datosEmpleado['nombres'], $datosEmpleado['apellidos']);

        $usuario = $empleadoModel->registrarUsuarioForEmpleado($dni, $username);
        if (!$usuario) {
            return redirect()->to(empresa_url('Portal/empleados'))->with('alerta', [
                'tipo' => 'error',
                'mensaje' => 'Sucedió un error al generar el usuario'
            ]);
        }
        log_message('error', 'El nickname generado es: ' . $username);
        return redirect()->to(empresa_url('Portal/empleados'))->with('alerta', [
            'tipo' => 'success',
            'mensaje' => 'Se generó el usuario correctamente'
        ]);
    }
    /**
     * Ver imagen
     */
    public function verImg($carpeta, $archivo)
    {
        $path = WRITEPATH . 'firmas/' . $carpeta . '/' . $archivo;
        if (!is_file($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $this->response
            ->setHeader('Content-Type', mime_content_type($path))
            ->setBody(file_get_contents($path));
    }
}
