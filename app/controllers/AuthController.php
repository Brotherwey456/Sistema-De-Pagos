<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/models/UserModel.php';

class AuthController extends BaseController
{
    public function ejecutar($action, $data)
    {
        switch ($action) {
            case 'login':
                return $this->login($data);
            case 'logout':
                return $this->logout();
            default:
                return $this->jsonResponse(['success' => false, 'message' => 'Acción no reconocida'], 400);
        }
    }

    private function login($data)
    {
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($username) || empty($password)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Ingrese usuario y contraseña'], 400);
        }

        $model = new UserModel();
        $user = $model->validateCredentials($username, $password);

        if ($user) {
            $this->startSession();
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            // Buscar el empleado asociado a esta cédula
            $employeeName = $username;
            $db = \Conexion::conectar();
            $stmt = $db->prepare("SELECT first_name, last_name FROM employees WHERE cedula = :cedula AND deleted_at IS NULL");
            $stmt->execute([':cedula' => $username]);
            $employee = $stmt->fetch();

            if ($employee) {
                $employeeName = trim($employee['first_name'] . ' ' . $employee['last_name']);
                $_SESSION['employee_name'] = $employeeName;
            }

            $loginTime = date('Y-m-d H:i:s');

            return $this->jsonResponse([
                'success'       => true,
                'url'           => 'home',
                'employee_name' => $employeeName,
                'login_time'    => $loginTime
            ]);
        }

        return $this->jsonResponse(['success' => false, 'message' => 'Usuario o contraseña incorrectos'], 401);
    }

    private function logout()
    {
        $this->startSession();
        session_destroy();
        return $this->jsonResponse(['success' => true, 'url' => 'marcacion']);
    }
}

