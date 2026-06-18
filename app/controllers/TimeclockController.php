<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/core/CryptoHelper.php';
require_once dirname(__DIR__) . '/models/TimeclockModel.php';

class TimeclockController extends BaseController
{
    public function ejecutar($action, $data)
    {
        $this->startSession();
        $method = lcfirst($action);
        if (method_exists($this, $method)) {
            return $this->$method($data);
        }
        return $this->jsonResponse(['success' => false, 'message' => 'Acción no reconocida'], 400);
    }

    private function loginAsistencia($data)
    {
        $usuario = trim($data['usuario'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($usuario) || empty($password)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Ingrese usuario y contraseña']);
        }

        $model = new TimeclockModel();
        $user = $model->getUsuarioAsistencia($usuario);

        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
        }

        // Verify password: try AES decrypt first, then bcrypt, then plain text (legacy)
        $stored = $user['contrasena'];
        $passwordOk = false;

        // Try AES decryption
        if (CryptoHelper::isEncrypted($stored)) {
            $decrypted = CryptoHelper::decrypt($stored);
            $passwordOk = ($password === $decrypted);
        } elseif (password_verify($password, $stored)) {
            $passwordOk = true;
        } elseif ($password === $stored) {
            $passwordOk = true;
        }

        if (!$passwordOk) {
            return $this->jsonResponse(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
        }

        // Check if the user account is globally blocked
        if ((int)$user['activo'] === 0) {
            return $this->jsonResponse([
                'success' => false, 'bloqueado' => true,
                'message' => 'Tu cuenta de asistencia está desactivada. Solicita al administrador que la reactive.'
            ]);
        }

        $nombre = $user['nombre'] . ' ' . $user['apellido'];
        $uaId = $user['id'];
        $today = date('Y-m-d');
        $now = date('H:i:s');
        $record = $model->getTodayRecord($uaId, $today);
        if (!$record) {
            $record = [];
        }

        // If already blocked today, don't let them mark anything
        if (!empty($record['bloqueado'])) {
            return $this->jsonResponse([
                'success' => false, 'bloqueado' => true,
                'message' => 'Estás bloqueado. Solicita al administrador que desbloquee tu marcación.'
            ]);
        }

        // Determine next step based on what's already recorded
        $steps = [
            'hora_entrada',
            'hora_entrada_almuerzo',
            'hora_salida_almuerzo',
            'hora_salida'
        ];

        $column = null;
        foreach ($steps as $col) {
            if (empty($record[$col])) {
                $column = $col;
                break;
            }
        }

        $acciones = [
            'hora_entrada' => 'entró',
            'hora_entrada_almuerzo' => 'inició almuerzo',
            'hora_salida_almuerzo' => 'finalizó almuerzo',
            'hora_salida' => 'salió'
        ];

        if ($column === null) {
            return $this->jsonResponse(['success' => true, 'message' => 'Ya completaste todas las marcaciones de hoy. Vuelve mañana.', 'done' => true]);
        }

        // --- Blocking rules ---

        // Entry after 8:40 → block
        if ($column === 'hora_entrada' && $now > '08:40:00') {
            $model->upsert($uaId, $today, null, null, null, null, 'tarde', 1);
            $model->setActivo($uaId, 0);
            return $this->jsonResponse([
                'success' => false, 'bloqueado' => true,
                'message' => "Llegaste tarde (después de las 8:40). Solicita al administrador que desbloquee tu marcación."
            ]);
        }

        // Lunch end more than 1 hour after lunch start → block
        if ($column === 'hora_salida_almuerzo' && !empty($record['hora_entrada_almuerzo'])) {
            $lunchStart = strtotime($record['hora_entrada_almuerzo']);
            $lunchEnd = strtotime($now);
            if (($lunchEnd - $lunchStart) > 3600) {
                $model->upsert($uaId, $today,
                    $record['hora_entrada'] ?? null,
                    null,
                    $record['hora_entrada_almuerzo'] ?? null,
                    null,
                    'presente', 1
                );
                $model->setActivo($uaId, 0);
                return $this->jsonResponse([
                    'success' => false, 'bloqueado' => true,
                    'message' => "Tu hora de almuerzo excedió el límite de 1 hora. Solicita al administrador que desbloquee tu marcación."
                ]);
            }
        }

        // --- Normal registration ---
        $estado = 'presente';
        $model->upsert(
            $uaId, $today,
            $column === 'hora_entrada' ? $now : ($record['hora_entrada'] ?? null),
            $column === 'hora_salida' ? $now : ($record['hora_salida'] ?? null),
            $column === 'hora_entrada_almuerzo' ? $now : ($record['hora_entrada_almuerzo'] ?? null),
            $column === 'hora_salida_almuerzo' ? $now : ($record['hora_salida_almuerzo'] ?? null),
            $estado
        );

        $horaCorta = substr($now, 0, 5);
        return $this->jsonResponse([
            'success' => true,
            'message' => "El trabajador $nombre $acciones[$column] a las $horaCorta"
        ]);
    }

    private function getBloqueados($data)
    {
        $this->requireAuth();
        $model = new TimeclockModel();
        $lista = $model->getBloqueadosHoy();
        // Añadir info de qué paso está pendiente
        foreach ($lista as &$item) {
            if (empty($item['hora_entrada'])) {
                $item['paso'] = 'Entrada';
            } elseif (empty($item['hora_salida_almuerzo'])) {
                $item['paso'] = 'Fin almuerzo';
            } else {
                $item['paso'] = 'Desconocido';
            }
        }
        return $this->jsonResponse(['success' => true, 'data' => $lista]);
    }

    private function aprobarBloqueo($data)
    {
        $this->requireAuth();
        $uaId = (int)($data['usuario_asistencia_id'] ?? 0);
        if ($uaId <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido']);
        }

        $model = new TimeclockModel();
        $today = date('Y-m-d');
        $record = $model->getTodayRecord($uaId, $today);

        if (!$record || empty($record['bloqueado'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'Este empleado no está bloqueado hoy']);
        }

        // Determinar qué columna desbloquear
        if (empty($record['hora_entrada'])) {
            $columna = 'hora_entrada';
        } elseif (empty($record['hora_salida_almuerzo'])) {
            $columna = 'hora_salida_almuerzo';
        } else {
            return $this->jsonResponse(['success' => false, 'message' => 'No hay pasos pendientes por desbloquear']);
        }

        $allowed = ['hora_entrada', 'hora_salida_almuerzo'];
        if (!in_array($columna, $allowed)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Columna inválida']);
        }

        $model->desbloquear($uaId, $today, $columna);
        $model->setActivo($uaId, 1);
        return $this->jsonResponse(['success' => true, 'message' => 'Marcación aprobada. El empleado ya puede continuar.']);
    }

    private function loginPagos($data)
    {
        $usuario = trim($data['usuario'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($usuario) || empty($password)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Ingrese usuario y contraseña']);
        }

        $model = new TimeclockModel();
        $user = $model->getUsuarioPagos($usuario);

        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
        }

        if (!in_array($user['rol'], ['admin', 'gerente'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'No tiene permisos para acceder a pagos'], 403);
        }

        // Try AES decryption first (new-style), then bcrypt, then plain text
        $passwordOk = false;
        $stored = $user['clave_hash'];

        if (CryptoHelper::isEncrypted($stored)) {
            $decrypted = CryptoHelper::decrypt($stored);
            $passwordOk = ($password === $decrypted);
        } elseif (password_verify($password, $stored)) {
            $passwordOk = true;
        } elseif ($password === $stored) {
            $passwordOk = true;
            // Upgrade legacy plain text to AES on successful login
            $encrypted = CryptoHelper::encrypt($password);
            $model->actualizarClaveHash($user['id'], $encrypted);
        }

        if (!$passwordOk) {
            return $this->jsonResponse(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
        }

        // Map roles for the main system: gerente → manager, empleado → analyst
        $roleMap = ['admin' => 'admin', 'gerente' => 'manager', 'empleado' => 'analyst'];
        $sysRole = $roleMap[$user['rol']] ?? 'analyst';

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['usuario'];
        $_SESSION['role'] = $sysRole;

        return $this->jsonResponse(['success' => true, 'url' => 'home', 'data' => [
            'nombre' => $user['nombre_completo'],
            'rol' => $user['rol']
        ]]);
    }

    private function registrar($data)
    {
        $cedula = trim($data['cedula'] ?? '');
        $nombre = trim($data['nombre'] ?? '');
        $apellido = trim($data['apellido'] ?? '');
        $password = $data['password'] ?? '';
        $departamentoId = !empty($data['departamento_id']) ? (int)$data['departamento_id'] : null;

        if (empty($cedula) || empty($nombre) || empty($apellido) || empty($password)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Complete todos los campos obligatorios']);
        }

        $model = new TimeclockModel();

        if ($model->usuarioAsistenciaExists($cedula)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Ya existe un usuario con esta cédula']);
        }

        $empleadoId = $model->createEmpleado($nombre, $apellido, $cedula, 'sin@correo.com', '0000000000', date('Y-m-d'), null, $departamentoId);

        $model->createUsuarioAsistencia($cedula, $password, $empleadoId);

        return $this->jsonResponse(['success' => true, 'message' => 'Registro exitoso. Ya puede iniciar sesión.']);
    }

    private function validarCedula($data)
    {
        $cedula = trim($data['cedula'] ?? '');

        if (empty($cedula)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Ingrese un número de cédula']);
        }

        $model = new TimeclockModel();
        $empleado = $model->getEmpleadoByCedula($cedula);

        if (!$empleado) {
            return $this->jsonResponse(['success' => false, 'message' => 'La cédula no está registrada en el sistema. Contacta al departamento de RRHH.']);
        }

        if ($model->empleadoTieneUsuarioAsistencia($empleado['id'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'Ya tienes un usuario de asistencia creado. Inicia sesión directamente.']);
        }

        return $this->jsonResponse([
            'success' => true,
            'data' => [
                'empleado_id' => $empleado['id'],
                'cedula' => $empleado['cedula'],
                'nombre' => $empleado['nombre'],
                'apellido' => $empleado['apellido']
            ],
            'message' => 'Cédula validada correctamente. Ahora crea tus credenciales.'
        ]);
    }

    private function guardarCredenciales($data)
    {
        $empleadoId = (int)($data['empleado_id'] ?? 0);
        $usuario = trim($data['usuario'] ?? '');
        $password = $data['password'] ?? '';
        $passwordConfirm = $data['password_confirm'] ?? '';

        if ($empleadoId <= 0 || empty($usuario) || empty($password)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Complete todos los campos']);
        }

        if (strlen($password) < 4) {
            return $this->jsonResponse(['success' => false, 'message' => 'La contraseña debe tener al menos 4 caracteres']);
        }

        if ($password !== $passwordConfirm) {
            return $this->jsonResponse(['success' => false, 'message' => 'Las contraseñas no coinciden']);
        }

        $model = new TimeclockModel();

        if ($model->usuarioAsistenciaExists($usuario)) {
            return $this->jsonResponse(['success' => false, 'message' => 'El nombre de usuario ya está en uso']);
        }

        if ($model->empleadoTieneUsuarioAsistencia($empleadoId)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Este empleado ya tiene un usuario de asistencia']);
        }

        $model->createUsuarioAsistencia($usuario, $password, $empleadoId);

        return $this->jsonResponse(['success' => true, 'message' => 'Credenciales guardadas exitosamente. Ya puedes iniciar sesión.']);
    }

    private function getDepartamentos($data)
    {
        $model = new TimeclockModel();
        return $this->jsonResponse(['success' => true, 'data' => $model->getAllDepartamentos()]);
    }
}
