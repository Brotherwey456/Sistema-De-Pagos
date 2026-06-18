<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/models/PayrollModel.php';
require_once dirname(__DIR__) . '/models/EmployeeModel.php';

class PayrollController extends BaseController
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
        $model = new PayrollModel();
        return $this->jsonResponse(['success' => true, 'data' => $model->getAll()]);
    }

    private function obtener($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        $model = new PayrollModel();
        $item = $model->getById($id);
        return $item
            ? $this->jsonResponse(['success' => true, 'data' => $item])
            : $this->jsonResponse(['success' => false, 'message' => 'No encontrado'], 404);
    }

    private function crear($data)
    {
        $start       = $data['period_start'] ?? '';
        $end         = $data['period_end'] ?? '';
        $paymentDate = $data['payment_date'] ?? '';

        if (empty($start) || empty($end) || empty($paymentDate)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Todos los campos son requeridos'], 400);
        }

        if ($end < $start) {
            return $this->jsonResponse(['success' => false, 'message' => 'La fecha fin debe ser mayor o igual a la fecha inicio'], 400);
        }

        $model = new PayrollModel();
        if ($model->periodExists($start, $end)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Ya existe un pago para este período'], 409);
        }

        $payrollId = $model->create($start, $end, $paymentDate);

        $empModel = new EmployeeModel();
        $employees = $empModel->getActiveForPayroll();
        $empIds = array_map(function($e) { return $e['id']; }, $employees);

        $total = $model->generateDetails($payrollId, $empIds);

        return $this->jsonResponse([
            'success' => true,
            'message' => "Pago creado y generado. Total: $$total",
            'payroll_id' => $payrollId
        ]);
    }

    private function procesar($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);

        $model = new PayrollModel();
        $model->process($id, $_SESSION['user_id']);
        return $this->jsonResponse(['success' => true, 'message' => 'Pago procesado correctamente']);
    }

    private function eliminar($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);

        $model = new PayrollModel();
        $model->delete($id);
        return $this->jsonResponse(['success' => true, 'message' => 'Pago eliminado']);
    }

    private function reporte($data)
    {
        $pagoId = (int)($data['pago_id'] ?? 0);
        $model = new PayrollModel();
        $rows = $model->getReport($pagoId ?: null);
        return $this->jsonResponse(['success' => true, 'data' => $rows]);
    }

    private function attendance_report($data)
    {
        $pagoId = (int)($data['pago_id'] ?? 0);
        $model = new PayrollModel();
        $rows = $model->getAttendanceReport($pagoId ?: null);
        return $this->jsonResponse(['success' => true, 'data' => $rows]);
    }
}
