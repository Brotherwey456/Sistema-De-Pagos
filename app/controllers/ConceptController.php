<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/models/ConceptModel.php';

class ConceptController extends BaseController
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
        $model = new ConceptModel();
        return $this->jsonResponse(['success' => true, 'data' => $model->getAll()]);
    }

    private function obtener($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        $model = new ConceptModel();
        $item = $model->getById($id);
        return $item
            ? $this->jsonResponse(['success' => true, 'data' => $item])
            : $this->jsonResponse(['success' => false, 'message' => 'No encontrado'], 404);
    }

    private function crear($data)
    {
        $name     = trim($data['name'] ?? '');
        $type     = $data['type'] ?? 'assignment';
        $calcType = $data['calc_type'] ?? 'fixed';
        $value    = (float)($data['value'] ?? 0);

        if (empty($name)) return $this->jsonResponse(['success' => false, 'message' => 'Nombre requerido'], 400);

        $model = new ConceptModel();
        if ($model->existsByName($name)) return $this->jsonResponse(['success' => false, 'message' => 'El concepto ya existe'], 409);

        $model->create($name, $type, $calcType, $value);
        return $this->jsonResponse(['success' => true, 'message' => 'Concepto creado']);
    }

    private function editar($data)
    {
        $id       = (int)($data['id'] ?? 0);
        $name     = trim($data['name'] ?? '');
        $type     = $data['type'] ?? 'assignment';
        $calcType = $data['calc_type'] ?? 'fixed';
        $value    = (float)($data['value'] ?? 0);
        $status   = $data['status'] ?? 'active';

        if ($id <= 0 || empty($name)) return $this->jsonResponse(['success' => false, 'message' => 'Datos inválidos'], 400);

        $model = new ConceptModel();
        if ($model->existsByName($name, $id)) return $this->jsonResponse(['success' => false, 'message' => 'El nombre ya existe'], 409);

        $model->update($id, $name, $type, $calcType, $value, $status);
        return $this->jsonResponse(['success' => true, 'message' => 'Concepto actualizado']);
    }

    private function eliminar($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);

        $model = new ConceptModel();
        $model->delete($id);
        return $this->jsonResponse(['success' => true, 'message' => 'Concepto eliminado']);
    }
}
