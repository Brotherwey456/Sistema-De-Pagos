<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/models/UserModel.php';

class UserController extends BaseController
{
    public function ejecutar($action, $data)
    {
        $method = lcfirst($action);

        if (method_exists($this, $method)) {
            return $this->$method($data);
        }

        return $this->jsonResponse(['success' => false, 'message' => 'Acción no reconocida'], 400);
    }

    private function listar($data)
    {
        $model = new UserModel();
        $users = $model->getAllUsers();
        return $this->jsonResponse(['success' => true, 'data' => $users]);
    }

    private function crear($data)
    {
        $username  = trim($data['username'] ?? '');
        $email     = trim($data['email'] ?? '');
        $password  = $data['password'] ?? '';
        $role      = $data['role'] ?? 'analyst';

        if (empty($username) || empty($email) || empty($password)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Todos los campos son requeridos'], 400);
        }

        $model = new UserModel();

        if ($model->getUserByUsername($username)) {
            return $this->jsonResponse(['success' => false, 'message' => 'El usuario ya existe'], 409);
        }

        $model->createUser($username, $email, $password, $role);
        return $this->jsonResponse(['success' => true, 'message' => 'Usuario creado correctamente']);
    }

    private function editar($data)
    {
        $id       = (int)($data['id'] ?? 0);
        $username = trim($data['username'] ?? '');
        $email    = trim($data['email'] ?? '');
        $role     = $data['role'] ?? 'analyst';
        $status   = $data['status'] ?? 'active';

        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new UserModel();
        $model->updateUser($id, $username, $email, $role, $status);

        if (!empty($data['password'])) {
            $model->updatePassword($id, $data['password']);
        }

        return $this->jsonResponse(['success' => true, 'message' => 'Usuario actualizado correctamente']);
    }

    private function obtener($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new UserModel();
        $user = $model->getUserById($id);
        return $user
            ? $this->jsonResponse(['success' => true, 'data' => $user])
            : $this->jsonResponse(['success' => false, 'message' => 'Usuario no encontrado'], 404);
    }

    private function eliminar($data)
    {
        $id = (int)($data['id'] ?? 0);

        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new UserModel();
        $model->deleteUser($id);
        return $this->jsonResponse(['success' => true, 'message' => 'Usuario desactivado correctamente']);
    }
}
