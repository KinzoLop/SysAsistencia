<?php

namespace App\Controllers\Empleado;

use App\Controllers\BaseController;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\EmpleadoModel;
use App\Models\Empresa\AsistenciaModel;
use App\Models\Empresa\OtpModel;
use App\Services\ConexionEmpresaService;

use App\Libraries\Mailer;

class AuthController extends BaseController
{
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
    protected $helpers = ['form', 'empresa_url'];
    /**
     * Generador de código de acceso
     */
    private function codeOTP(int $longitud): string
    {
        $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // sin O, I, 1, 0
        $codigo_generado = '';
        for ($i = 0; $i < $longitud; $i++) {
            $codigo_generado .= $caracteres[random_int(0, strlen($caracteres) - 1)];
        }
        return $codigo_generado;
    }
    /**
     * Metodo de autenticación OTP
     * Función para enviar el correo con el código de acceso
     */
    public function sendCode()
    {
        if ($this->request->getPost()) {
            $validacion = $this->validate([
                'otp_email' => [
                    'rules' => 'required|valid_email',
                    'errors' => [
                        'required' => 'Correo destino obligatorio',
                        'valid_email' => 'El correo ingresaso es inválido'
                    ]
                ]
            ]);
            if (!$validacion) {
                log_message('error', 'Error de validación para enviar código OTP');
                return redirect()->to(empresa_url('login'))->withInput();
            }
            $ruc   = session()->get('empresa_contexto.ruc');
            $email = $this->request->getPost('otp_email');

            // 1️⃣ Buscar empresa en MASTER
            $empresaModel = new EmpresaModel();
            $empresa = $empresaModel->getEmpresaActiva($ruc);
            if (!$empresa) {
                return redirect()->to(empresa_url('login'))->with('error', 'Empresa no existe');
            }

            // 2️⃣ Conectar a DB de la empresa
            $conexionService = new ConexionEmpresaService();

            try {
                $dbEmpresa = $conexionService->conectar([
                    'hostname' => $empresa['db_host'],
                    'database' => $empresa['db_name'],
                    'username' => $empresa['db_user'],
                    'password' => $empresa['db_pass'],
                    'port'     => $empresa['db_port']
                ]);
            } catch (\Throwable $e) {
                log_message('error', 'Ocurrió un error al conectarse a la base de datos: ' . $e->getMessage());
            }

            // 3️⃣ Buscar empleado
            $empleadoModel = new EmpleadoModel();
            $empleadoModel->setDBConnection($dbEmpresa);

            $empleado = $empleadoModel->where('email', $email)->where('estado', 1)->first();

            if (!$empleado) {
                return redirect()->to(empresa_url('login'))->with('validacion', 'El correo ingresado no existe');
            }

            // 4️⃣ OTP
            // $codigo_generado = random_int(10000, 99999);
            $codigo_generado = $this->codeOTP(6);

            $otpModel = new OtpModel();
            $otpModel->setDBConnection($dbEmpresa);

            // buscar otp relacionados
            $otpModel->where('empleado_dni', $empleado['dni'])->where('usado', 0)->set(['usado' => 1])->update();

            // Registrar nuevo otp
            $otpModel->insert([
                'empleado_dni' => $empleado['dni'],
                'codigo_hash' => $codigo_generado,
                'expires_at' => date('Y-m-d H:i:s', strtotime('+5 minutes'))
            ]);

            // 5️⃣ Enviar correo
            $mailer = new Mailer();
            $subject = 'Código de acceso';
            $body = "
                <p>Código: {$codigo_generado}</p>
                <p>Importante: Válido por 5 minutos</p>";
            $enviado = $mailer->sendEmailNoReply($email, $subject, $body);
            if (!$enviado) {
                return redirect()->to(empresa_url('login'))->with('validacion', 'Error al enviar el código');
            }
            return redirect()->to(empresa_url('login'))->with('correo', 'Código enviado');
        }
    }
    private function loginEmail()
    {
        if ($this->request->getPost()) {
            $ruc = session()->get('empresa_contexto.ruc');
            $codigo = $this->request->getPost('otp_codigo');

            // 1️⃣ Buscar empresa en MASTER
            $empresaModel = new EmpresaModel();
            $empresa = $empresaModel->getEmpresaActiva($ruc);
            if (!$empresa) {
                return redirect()->to('/login');
            }

            // 2️⃣ Conectar a DB de la empresa
            $conexionService = new ConexionEmpresaService();
            try {
                $dbEmpresa = $conexionService->conectar([
                    'hostname' => $empresa['db_host'],
                    'database' => $empresa['db_name'],
                    'username' => $empresa['db_user'],
                    'password' => $empresa['db_pass'],
                    'port'     => $empresa['db_port']
                ]);
            } catch (\Throwable $e) {
                return redirect()->to(empresa_url('login'))->with('error', 'Error de conexión con la empresa: ' . $e->getMessage());
            }

            // 3️⃣ Buscar valides del código
            $otpModel = new OtpModel();
            $otpModel->setDBConnection($dbEmpresa);

            $otp = $otpModel->select('empleado.dni, empleado.nickname, otp.usado, otp.expires_at')
                ->join('empleado', 'otp.empleado_dni = otp.empleado_dni', 'left')
                ->where('otp.codigo_hash', $codigo)
                ->first();

            // validar si el código es correcto
            if (!$otp || empty($otp)) {
                return redirect()->to(empresa_url('login'))->with('error', 'El código no es válido');
            }
            $expiracion = strtotime($otp['expires_at']);
            // validar si el código ya fue usado
            if ($otp['usado'] == 1) {
                return redirect()->to(empresa_url('login'))->with('error', 'El código ya fue usado');
            }
            // validar si el código aun no ha expirado
            if ($expiracion <= time()) {
                return redirect()->to(empresa_url('login'))->with('error', 'El código ya expiró');
            }

            $AsistenciaModel = new AsistenciaModel();
            $AsistenciaModel->setDBConnection($dbEmpresa);
            $asistencia = $AsistenciaModel->procesoAsistencia($otp['nickname']);

            $cantidadEventos = count($asistencia);
            $registroFirma = $cantidadEventos > 0 ? $asistencia[0]['firma_path'] : null;
            $proceso = 'incompleto';
            if ($cantidadEventos > 1 && $registroFirma != null) {
                $proceso = 'completo';
                return redirect()->to(empresa_url('login'))->with('procesoAsistencia', $proceso);
            }

            // 4️⃣ Guardar sesión
            session()->set('auth', [
                'user_id'     => $otp['dni'],
                'nickname'    => $otp['nickname'],
                'rol'         => 'empleado',
                'proceso_asistencia' => $proceso,
                'isLoggedIn'  => true
            ]);
            return redirect()->to('/empleado/dashboard');
        }
    }
    private function loginCredenciales()
    {
        $ruc = session()->get('empresa_contexto.ruc');
        $nickname = $this->request->getPost('nickname');
        $password = $this->request->getPost('Cre_password');
        $activeTab = $this->request->getPost('active_tab');

        // 1️⃣ Buscar empresa en MASTER
        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaActiva($ruc);
        if (!$empresa) {
            return redirect()->to(empresa_url('/login'));
        }

        // 2️⃣ Conectar a DB de la empresa
        $conexionService = new ConexionEmpresaService();
        try {
            $dbEmpresa = $conexionService->conectar([
                'hostname' => $empresa['db_host'],
                'database' => $empresa['db_name'],
                'username' => $empresa['db_user'],
                'password' => $empresa['db_pass'],
                'port'     => $empresa['db_port']
            ]);
        } catch (\Throwable $e) {
            return redirect()->to(empresa_url('login'))->with('error', 'Error de conexión con la empresa: ' . $e->getMessage());
        }

        // 3️⃣ Buscar empleado
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($dbEmpresa);
        $empleado = $empleadoModel
            ->where('nickname', $nickname)
            ->where('estado', 1)
            ->first();

        if (!$empleado || !password_verify($password, $empleado['pssword'])) {
            return redirect()->to(empresa_url('login'))->with('errorEmpleado', 'Credenciales incorrectas')->with('active_tab', $activeTab);
        }

        $AsistenciaModel = new AsistenciaModel();
        $AsistenciaModel->setDBConnection($dbEmpresa);
        $asistencia = $AsistenciaModel->procesoAsistencia($nickname);

        $cantidadEventos = count($asistencia);
        $registroFirma = $cantidadEventos > 0 ? $asistencia[0]['firma_path'] : null;
        $proceso = 'incompleto';
        if ($cantidadEventos > 1 && $registroFirma != null) {
            $proceso = 'completo';
            // return redirect()->to(empresa_url('login'))->with('procesoAsistencia', $proceso);
        }

        // 4️⃣ Guardar sesión
        session()->set('auth', [
            'user_id'     => $empleado['dni'],
            'nickname'    => $empleado['nickname'],
            'rol'         => 'empleado',
            'proceso_asistencia' => $proceso,
            'isLoggedIn'  => true
        ]);
        return redirect()->to(empresa_url('/empleado/dashboard'));
    }
    /**
     * Procesa el login EMPLEADO
     */
    public function attemptLogin(string $metodo)
    {
        // 'qr'           => $this->loginQR(),
        return match ($metodo) {
            'credenciales' => $this->loginCredenciales(),
            'email'        => $this->loginEmail(),
            default        => redirect()->to(empresa_url('login'))->with('error', 'Método no válido')
        };
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(empresa_url('login'));
    }

    public function recovery()
    {
        $host = $this->request->getServer('HTTP_HOST');
        $subdominio = explode('.', $host)[0];

        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaPorSubdominio($subdominio);

        if (!$empresa) {
            return response()->setStatusCode(404)->setBody(view('errors/empresa_no_existe'));
        }

        // Solo setear la sesión si no existe
        if (!session()->has('empresa_contexto')) {
            session()->set('empresa_contexto', [
                'ruc'        => $empresa['ruc'],
                'subdominio' => $empresa['subdominio'],
                'logo'       => $empresa['logo']
            ]);
        }

        if ($this->request->getPost()) {
            $db = $this->conectarDBEmpresa();
            $empleadoModel = new EmpleadoModel();
            $empleadoModel->setDBConnection($db);

            $nickname = $this->request->getPost('recovery_nickname');
            $email = $this->request->getPost('recovery_email');
            $pssword = $this->request->getPost('recovery_password');
            $confir_pssword = $this->request->getPost('recovery__repeat_password');

            $validacion = $this->validate([
                'recovery_nickname' => [
                    'rules' => 'required|usuarioHabilitado|usuarioTieneEmail',
                    'errors' => [
                        'required' => 'Nickname obligatorio',
                        'usuarioTieneEmail' => 'El usuario no tiene un correo asignado. <b>Comuniquese con el administrador</b>',
                        'usuarioHabilitado' => 'El usuario se encuentra <b>Deshabilitado</b>'
                    ]
                ],
                'recovery_email' => [
                    'rules' => 'required|valid_email',
                    'errors' => [
                        'required' => 'Email obligatorio',
                        'valid_email' => 'El email ingresaso es inválido',
                    ]
                ],
                'recovery_password' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nueva contraseña es obligatorio',
                    ]
                ],
                'recovery_repeat_password' => [
                    'rules' => 'matches[recovery_password]',
                    'errors' => [
                        'matches' => 'Las contraseñas no coinciden',
                    ]
                ],
            ]);
            if (!$validacion) {
                log_message('error', 'Error de validación al recuperar contraseña');
                return redirect()->to(empresa_url('recovery'))->withInput();
            }

            $empleado = $empleadoModel
                ->where('nickname', $nickname)->where('email', $email)
                ->first();

            if (!$empleado) {
                return redirect()->to(empresa_url('recovery'))->with('error', 'No se pudo identificar al trabajador con el nickname y/o email ingresados, intente nuevamente.');
            }

            $update_user = $empleadoModel
                ->where('email', $email)
                ->set(['pssword' => password_hash($pssword, PASSWORD_DEFAULT)])
                ->update();

            if (!$update_user) {
                return redirect()->to(empresa_url('recovery'))->with('error', 'No se pudo actualizar la contraseña');
            }
            return redirect()->to('recovery')->with('success', '<p>¡Listo! Tu contraseña se actualizó correctamente.</p><p style="margin: 0">Ahora puedes acceder a tu cuenta con tu nueva contraseña.</p>');
        }

        $empresaModel = new EmpresaModel();
        $host = $this->request->getServer('HTTP_HOST');
        $subdominio = explode('.', $host)[0];
        $empresa = $empresaModel->getEmpresaPorSubdominio($subdominio);
        return view('Auth/recovery', [
            'nombre_empresa' => $empresa['razon_social'],
            'logo' => $empresa['logo']
        ]);
    }
}
