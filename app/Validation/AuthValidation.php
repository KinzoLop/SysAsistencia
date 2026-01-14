<?php

namespace App\Validation;

use App\Models\Empresa\EmpleadoModel;
use App\Models\Master\EmpresaModel;
use App\Services\ConexionEmpresaService;

class AuthValidation
{
    /**
     * Conectar a la base de datos de la empresa
     */
    private function conectarDBEmpresa()
    {
        $empresaRuc = session('empresa_contexto.ruc') ?? null;
        $empresaModel = new EmpresaModel();

        // Si no hay RUC en sesión, determinar por subdominio
        if (!$empresaRuc) {
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $subdominio = explode('.', $host)[0];

            $empresa = $empresaModel->getEmpresaPorSubdominio($subdominio);
            if (!$empresa) {
                log_message('error', "RecoveryValidation: No se pudo determinar la empresa desde el subdominio $subdominio");
                return null;
            }

            session()->set('empresa_contexto', [
                'ruc' => $empresa['ruc'],
                'subdominio' => $empresa['subdominio'],
                'logo' => $empresa['logo']
            ]);

            $empresaRuc = $empresa['ruc'];
        } else {
            $empresa = $empresaModel->getEmpresaActiva($empresaRuc);
            if (!$empresa) {
                log_message('error', "RecoveryValidation: No se encontró la empresa activa con RUC $empresaRuc");
                return null;
            }
        }

        $conexionService = new ConexionEmpresaService();
        return $conexionService->conectar([
            'hostname' => $empresa['db_host'],
            'database' => $empresa['db_name'],
            'username' => $empresa['db_user'],
            'password' => $empresa['db_pass'],
            'port'     => $empresa['db_port'],
        ]);
    }
    /**
     * Validar si el usuario debe tener un correo
     */
    public function usuarioTieneEmail(string $str, ?string $field, array $data = []): bool
    {
        // 1️⃣ Conectar a la base de datos de la empresa
        $db = $this->conectarDBEmpresa();
        if (!$db) {
            log_message('error', "RecoveryValidation: No se pudo conectar a la BD de la empresa.");
            return false;
        }
        log_message('debug', "RecoveryValidation: Conexión a BD exitosa.");

        // 2️⃣ Verificar que se envió el nickname
        $nickname = $str;
        if (!$nickname) {
            log_message('error', "RecoveryValidation: No se proporcionó recovery_nickname.");
            return false;
        }
        log_message('debug', "RecoveryValidation: nickname recibido -> $nickname");

        // 3️⃣ Preparar el modelo con la conexión correcta
        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        // 4️⃣ Buscar el usuario
        $empleado = $empleadoModel->select('email')
            ->where('nickname', $nickname)
            ->get()
            ->getRowArray();

        log_message('debug', "RecoveryValidation: resultado de consulta -> " . json_encode($empleado));

        // 5️⃣ Validar existencia y correo
        if (!$empleado) {
            log_message('error', "RecoveryValidation: El usuario $nickname no existe.");
            return false;
        }

        if (empty($empleado['email'])) {
            log_message('error', "RecoveryValidation: El usuario $nickname no tiene correo configurado.");
            return false;
        }

        log_message('debug', "RecoveryValidation: El usuario $nickname tiene correo -> " . $empleado['email']);
        return true;
    }
    /**
     * Validar si el usuario está habilitado y no eliminado
     */
    public function usuarioHabilitado(string $nickname, ?string $field, array $data = []): bool
    {
        $db = $this->conectarDBEmpresa();
        if (!$db) {
            log_message('error', "RecoveryValidation: No se pudo conectar a la BD para validar habilitación.");
            return false;
        }

        if (!$nickname) {
            log_message('error', "RecoveryValidation: No se proporcionó nickname para validar habilitación.");
            return false;
        }

        log_message('debug', "RecoveryValidation: Validando habilitación del usuario -> $nickname");

        $empleadoModel = new EmpleadoModel();
        $empleadoModel->setDBConnection($db);

        $empleado = $empleadoModel
            ->select('estado, deleted_at')
            ->where('nickname', $nickname)
            ->get()
            ->getRowArray();

        if (!$empleado) {
            log_message('error', "RecoveryValidation: Usuario $nickname no encontrado.");
            return false;
        }

        if ($empleado['estado'] != 1) {
            log_message('error', "RecoveryValidation: Usuario $nickname está deshabilitado.");
            return false;
        }

        if (!is_null($empleado['deleted_at'])) {
            log_message('error', "RecoveryValidation: Usuario $nickname fue eliminado (soft delete).");
            return false;
        }

        log_message('debug', "RecoveryValidation: Usuario $nickname habilitado correctamente.");
        return true;
    }
}
