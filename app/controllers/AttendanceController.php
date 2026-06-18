<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/models/AttendanceModel.php';

class AttendanceController extends BaseController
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
        $start = $data['start'] ?? date('Y-m-01');
        $end   = $data['end'] ?? date('Y-m-t');
        $uaId  = (int)($data['usuario_asistencia_id'] ?? 0);

        $model = new AttendanceModel();
        $rows = $model->getByDateRange($start, $end, $uaId ?: null);
        return $this->jsonResponse(['success' => true, 'data' => $rows]);
    }

    private function resumen($data)
    {
        $start = $data['start'] ?? date('Y-m-01');
        $end   = $data['end'] ?? date('Y-m-t');

        $model = new AttendanceModel();
        $rows = $model->getSummaryByEmployee($start, $end);
        return $this->jsonResponse(['success' => true, 'data' => $rows]);
    }

    private function listarBloqueados($data)
    {
        $role = $_SESSION['role'] ?? '';
        if (!in_array($role, ['admin', 'manager'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $model = new AttendanceModel();
        $lista = $model->getBloqueados();
        return $this->jsonResponse(['success' => true, 'data' => $lista]);
    }

    private function desbloquear($data)
    {
        $role = $_SESSION['role'] ?? '';
        if (!in_array($role, ['admin', 'manager'])) {
            return $this->jsonResponse(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $asistenciaId = (int)($data['asistencia_id'] ?? 0);
        if ($asistenciaId <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new AttendanceModel();
        $model->desbloquearUa($asistenciaId);
        return $this->jsonResponse(['success' => true, 'message' => 'Usuario desbloqueado correctamente']);
    }
}
