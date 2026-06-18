<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/models/AttendanceUserModel.php';

class AttendanceUserController extends BaseController
{
    public function ejecutar($action, $data)
    {
        $this->startSession();
        if (!isset($_SESSION['user_id'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'No autorizado'], 401);
        }

        $method = lcfirst($action);
        if (method_exists($this, $method)) {
            return $this->$method($data);
        }
        return $this->jsonResponse(['success' => false, 'message' => 'Acción no reconocida'], 400);
    }

    private function listar($data)
    {
        $model = new AttendanceUserModel();
        $users = $model->getAll();
        return $this->jsonResponse(['success' => true, 'data' => $users]);
    }

    private function obtener($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new AttendanceUserModel();
        $user = $model->getById($id);
        if (!$user) {
            return $this->jsonResponse(['success' => false, 'message' => 'Usuario no encontrado'], 404);
        }
        return $this->jsonResponse(['success' => true, 'data' => $user]);
    }

    private function crear($data)
    {
        $usuario = trim($data['usuario'] ?? '');
        $password = $data['password'] ?? '';
        $empleadoId = !empty($data['empleado_id']) ? (int)$data['empleado_id'] : null;

        if (empty($usuario) || empty($password)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Usuario y contraseña son requeridos'], 400);
        }

        $model = new AttendanceUserModel();

        if ($model->existsByUsuario($usuario)) {
            return $this->jsonResponse(['success' => false, 'message' => 'El nombre de usuario ya existe'], 409);
        }

        if ($empleadoId && $model->existsByEmpleadoId($empleadoId)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Este empleado ya tiene un usuario de asistencia'], 409);
        }

        $model->create($usuario, $password, $empleadoId);

        return $this->jsonResponse(['success' => true, 'message' => 'Usuario de asistencia creado correctamente']);
    }

    private function editar($data)
    {
        $id = (int)($data['id'] ?? 0);
        $usuario = trim($data['usuario'] ?? '');
        $password = $data['password'] ?? '';
        $empleadoId = !empty($data['empleado_id']) ? (int)$data['empleado_id'] : null;
        $activo = isset($data['activo']) ? (int)$data['activo'] : 1;

        if ($id <= 0 || empty($usuario)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Datos inválidos'], 400);
        }

        $model = new AttendanceUserModel();

        if ($model->existsByUsuario($usuario, $id)) {
            return $this->jsonResponse(['success' => false, 'message' => 'El nombre de usuario ya está en uso'], 409);
        }

        if ($empleadoId && $model->existsByEmpleadoId($empleadoId, $id)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Este empleado ya tiene otro usuario de asistencia'], 409);
        }

        $model->update($id, $usuario, $empleadoId, $activo);

        if (!empty($password)) {
            $model->updatePassword($id, $password);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Usuario de asistencia actualizado correctamente']);
    }

    private function eliminar($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new AttendanceUserModel();
        $model->delete($id);
        return $this->jsonResponse(['success' => true, 'message' => 'Usuario de asistencia eliminado correctamente']);
    }

    private function empleadosDisponibles($data)
    {
        $model = new AttendanceUserModel();
        $paraEditar = (int)($data['edit_id'] ?? 0);

        if ($paraEditar) {
            $empleados = $model->getAllEmpleados();
        } else {
            $empleados = $model->getEmpleadosSinUsuario();
        }

        return $this->jsonResponse(['success' => true, 'data' => $empleados]);
    }
}
