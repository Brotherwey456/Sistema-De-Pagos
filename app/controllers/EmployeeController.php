<?php

require_once dirname(__DIR__) . '/core/BaseController.php';
require_once dirname(__DIR__) . '/models/EmployeeModel.php';

class EmployeeController extends BaseController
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
        $model = new EmployeeModel();
        $search = trim($data['search'] ?? '');
        $estado = $data['estado'] ?? 'active';
        $departamentoId = !empty($data['departamento_id']) ? (int)$data['departamento_id'] : null;
        $cargoId = !empty($data['cargo_id']) ? (int)$data['cargo_id'] : null;
        $employees = $model->getAll($search, $estado, $departamentoId, $cargoId);
        return $this->jsonResponse(['success' => true, 'data' => $employees]);
    }

    private function obtener($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }
        $model = new EmployeeModel();
        $emp = $model->getById($id);
        if (!$emp) {
            return $this->jsonResponse(['success' => false, 'message' => 'Empleado no encontrado'], 404);
        }
        return $this->jsonResponse(['success' => true, 'data' => $emp]);
    }

    private function crear($data)
    {
        $cedula    = trim($data['cedula'] ?? '');
        $firstName = trim($data['first_name'] ?? '');
        $lastName  = trim($data['last_name'] ?? '');
        $salaryBase = (float)($data['salary_base'] ?? 0);
        $hireDate  = $data['hire_date'] ?? '';
        $email     = trim($data['email'] ?? '');
        $telefono  = trim($data['telefono'] ?? '');
        $departamentoId = !empty($data['departamento_id']) ? (int)$data['departamento_id'] : null;
        $cargoId   = !empty($data['cargo_id']) ? (int)$data['cargo_id'] : null;
        $fechaNac  = $data['fecha_nac'] ?? null;

        if (empty($cedula) || empty($firstName) || empty($lastName) || empty($hireDate)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Todos los campos son requeridos'], 400);
        }

        $model = new EmployeeModel();
        if ($model->existsByCedula($cedula)) {
            return $this->jsonResponse(['success' => false, 'message' => 'La cédula ya existe'], 409);
        }

        try {
            $model->beginTransaction();

            $model->create($cedula, $firstName, $lastName, $salaryBase, $hireDate, $email, $telefono, $departamentoId, $cargoId, $fechaNac);
            $empleadoId = $model->lastInsertId();

            // Crear registro temporal en usuarios_asistencia con la cédula como usuario y contraseña
            $model->createUsuarioAsistencia($empleadoId, $cedula, $cedula);

            $model->commit();
            return $this->jsonResponse(['success' => true, 'message' => 'Empleado creado correctamente. Su usuario de asistencia es su cédula y la contraseña temporal es su cédula.']);
        } catch (Exception $e) {
            $model->rollback();
            return $this->jsonResponse(['success' => false, 'message' => 'Error al crear el empleado: ' . $e->getMessage()], 500);
        }
    }

    private function editar($data)
    {
        $id        = (int)($data['id'] ?? 0);
        $cedula    = trim($data['cedula'] ?? '');
        $firstName = trim($data['first_name'] ?? '');
        $lastName  = trim($data['last_name'] ?? '');
        $salaryBase = (float)($data['salary_base'] ?? 0);
        $hireDate  = $data['hire_date'] ?? '';
        $status    = $data['status'] ?? 'active';
        $email     = trim($data['email'] ?? '');
        $telefono  = trim($data['telefono'] ?? '');
        $departamentoId = !empty($data['departamento_id']) ? (int)$data['departamento_id'] : null;
        $cargoId   = !empty($data['cargo_id']) ? (int)$data['cargo_id'] : null;
        $fechaNac  = $data['fecha_nac'] ?? null;

        if ($id <= 0 || empty($cedula) || empty($firstName) || empty($lastName) || empty($hireDate)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Datos inválidos'], 400);
        }

        $model = new EmployeeModel();
        if ($model->existsByCedula($cedula, $id)) {
            return $this->jsonResponse(['success' => false, 'message' => 'La cédula ya está registrada en otro empleado'], 409);
        }

        $model->update($id, $cedula, $firstName, $lastName, $salaryBase, $hireDate, $status, $email, $telefono, $departamentoId, $cargoId, $fechaNac);

        // Save first address
        $model->guardarDireccion([
            'id' => $data['dir_id'] ?? null,
            'empleado_id' => $id,
            'estado' => $data['dir_estado'] ?? null,
            'municipio' => $data['dir_municipio'] ?? null,
            'parroquia' => $data['dir_parroquia'] ?? null,
            'sector' => $data['dir_sector'] ?? null,
            'calle' => $data['dir_calle'] ?? null,
            'avenida' => $data['dir_avenida'] ?? null,
            'vivienda' => $data['dir_vivienda'] ?? null,
        ]);

        // Save first bank account
        $model->guardarCuentaBancaria([
            'id' => $data['cta_id'] ?? null,
            'empleado_id' => $id,
            'banco' => $data['cta_banco'] ?? null,
            'nombre_titular' => $data['cta_titular'] ?? null,
            'cedula_titular' => $data['cta_cedula'] ?? null,
            'tipo_cuenta' => $data['cta_tipo'] ?? 'ahorros',
            'numero_cuenta' => $data['cta_numero'] ?? null,
            'telefono_pago' => $data['cta_telefono'] ?? null,
        ]);

        return $this->jsonResponse(['success' => true, 'message' => 'Empleado actualizado correctamente']);
    }

    private function eliminar($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new EmployeeModel();
        $model->delete($id);
        return $this->jsonResponse(['success' => true, 'message' => 'Empleado eliminado correctamente']);
    }

    private function detalle($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            return $this->jsonResponse(['success' => false, 'message' => 'ID inválido'], 400);
        }

        $model = new EmployeeModel();
        $data = $model->getFullData($id);
        if (!$data) {
            return $this->jsonResponse(['success' => false, 'message' => 'Empleado no encontrado'], 404);
        }
        return $this->jsonResponse(['success' => true, 'data' => $data]);
    }

    // --- Direcciones ---

    private function obtenerDireccion($data)
    {
        $id = (int)($data['id'] ?? 0);
        $model = new EmployeeModel();
        $dir = $model->getDireccion($id);
        return $dir
            ? $this->jsonResponse(['success' => true, 'data' => $dir])
            : $this->jsonResponse(['success' => false, 'message' => 'No encontrada'], 404);
    }

    private function guardarDireccion($data)
    {
        $model = new EmployeeModel();
        $model->guardarDireccion($data);
        return $this->jsonResponse(['success' => true, 'message' => 'Dirección guardada correctamente']);
    }

    private function eliminarDireccion($data)
    {
        $id = (int)($data['id'] ?? 0);
        $model = new EmployeeModel();
        $model->eliminarDireccion($id);
        return $this->jsonResponse(['success' => true, 'message' => 'Dirección eliminada correctamente']);
    }

    // --- Cuentas Bancarias ---

    private function obtenerCuenta($data)
    {
        $id = (int)($data['id'] ?? 0);
        $model = new EmployeeModel();
        $cta = $model->getCuentaBancaria($id);
        return $cta
            ? $this->jsonResponse(['success' => true, 'data' => $cta])
            : $this->jsonResponse(['success' => false, 'message' => 'No encontrada'], 404);
    }

    private function guardarCuenta($data)
    {
        $model = new EmployeeModel();
        $model->guardarCuentaBancaria($data);
        return $this->jsonResponse(['success' => true, 'message' => 'Cuenta bancaria guardada correctamente']);
    }

    private function eliminarCuenta($data)
    {
        $id = (int)($data['id'] ?? 0);
        $model = new EmployeeModel();
        $model->eliminarCuentaBancaria($id);
        return $this->jsonResponse(['success' => true, 'message' => 'Cuenta bancaria eliminada correctamente']);
    }
}
