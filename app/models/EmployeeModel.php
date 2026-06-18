<?php

require_once dirname(__DIR__, 2) . '/config/conex.php';
require_once dirname(__DIR__) . '/core/CryptoHelper.php';

class EmployeeModel
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::conectarPagos();
    }

    public function beginTransaction()
    {
        $this->db->beginTransaction();
    }

    public function commit()
    {
        $this->db->commit();
    }

    public function rollback()
    {
        $this->db->rollBack();
    }

    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }

    public function createUsuarioAsistencia($empleadoId, $usuario, $contrasena)
    {
        $encrypted = CryptoHelper::encrypt($contrasena);
        $stmt = $this->db->prepare("
            INSERT INTO usuarios_asistencia (usuario, contrasena, empleado_id, activo)
            VALUES (:u, :c, :eid, 1)
        ");
        return $stmt->execute([':u' => $usuario, ':c' => $encrypted, ':eid' => $empleadoId]);
    }

    public function getAll($search = '', $estado = 'active', $departamentoId = null, $cargoId = null)
    {
        $sql = "SELECT e.id, e.cedula,
                       e.nombre AS first_name, e.apellido AS last_name,
                       e.email, e.telefono,
                       d.nombre AS departamento,
                       e.departamento_id,
                       c.nombre AS cargo,
                       e.cargo_id,
                       0 AS salary_base,
                       e.fecha_contratacion AS hire_date,
                       e.fecha_nac,
                       CASE WHEN e.estado = 'activo' THEN 'active' ELSE 'inactive' END AS status,
                       e.eliminado_en AS deleted_at
                FROM empleados e
                LEFT JOIN departamentos d ON e.departamento_id = d.id
                LEFT JOIN cargos c ON e.cargo_id = c.id
                WHERE e.eliminado_en IS NULL";
        $params = [];

        if ($estado === 'active') {
            $sql .= " AND e.estado = 'activo'";
        } elseif ($estado === 'inactive') {
            $sql .= " AND e.estado = 'inactivo'";
        }

        if ($search) {
            $sql .= " AND (e.cedula LIKE :search OR e.nombre LIKE :search2 OR e.apellido LIKE :search3)";
            $params[':search'] = "%$search%";
            $params[':search2'] = "%$search%";
            $params[':search3'] = "%$search%";
        }

        if ($departamentoId) {
            $sql .= " AND e.departamento_id = :dep";
            $params[':dep'] = $departamentoId;
        }

        if ($cargoId) {
            $sql .= " AND e.cargo_id = :cargo";
            $params[':cargo'] = $cargoId;
        }

        $sql .= " ORDER BY e.nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getActiveForPayroll()
    {
        $sql = "SELECT e.id, e.cedula, e.nombre AS first_name, e.apellido AS last_name, 0 AS salary_base
                FROM empleados e
                WHERE e.eliminado_en IS NULL AND e.estado = 'activo'
                ORDER BY e.nombre ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT e.id, e.cedula,
                       e.nombre AS first_name, e.apellido AS last_name,
                       e.email, e.telefono,
                       d.nombre AS departamento,
                       e.departamento_id,
                       c.nombre AS cargo,
                       e.cargo_id,
                       0 AS salary_base,
                       e.fecha_contratacion AS hire_date,
                       e.fecha_nac,
                       CASE WHEN e.estado = 'activo' THEN 'active' ELSE 'inactive' END AS status,
                       e.eliminado_en AS deleted_at
                FROM empleados e
                LEFT JOIN departamentos d ON e.departamento_id = d.id
                LEFT JOIN cargos c ON e.cargo_id = c.id
                WHERE e.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $emp = $stmt->fetch();
        if (!$emp) return null;

        // First address
        $st = $this->db->prepare("SELECT * FROM direcciones WHERE empleado_id = :id LIMIT 1");
        $st->execute([':id' => $id]);
        $dir = $st->fetch();
        $emp['dir_id'] = $dir['id'] ?? null;
        $emp['dir_estado'] = $dir['estado'] ?? null;
        $emp['dir_municipio'] = $dir['municipio'] ?? null;
        $emp['dir_parroquia'] = $dir['parroquia'] ?? null;
        $emp['dir_sector'] = $dir['sector'] ?? null;
        $emp['dir_calle'] = $dir['calle'] ?? null;
        $emp['dir_avenida'] = $dir['avenida'] ?? null;
        $emp['dir_vivienda'] = $dir['vivienda'] ?? null;

        // First bank account
        $st = $this->db->prepare("SELECT * FROM cuentas_bancarias WHERE empleado_id = :id AND activo = 1 LIMIT 1");
        $st->execute([':id' => $id]);
        $cta = $st->fetch();
        $emp['cta_id'] = $cta['id'] ?? null;
        $emp['cta_banco'] = $cta['banco'] ?? null;
        $emp['cta_titular'] = $cta['nombre_titular'] ?? null;
        $emp['cta_cedula'] = $cta['cedula_titular'] ?? null;
        $emp['cta_tipo'] = $cta['tipo_cuenta'] ?? null;
        $emp['cta_numero'] = $cta['numero_cuenta'] ?? null;
        $emp['cta_telefono'] = $cta['telefono_pago'] ?? null;

        return $emp;
    }

    public function existsByCedula($cedula, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM empleados WHERE cedula = :cedula";
        $params = [':cedula' => $cedula];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function create($cedula, $firstName, $lastName, $salaryBase, $hireDate, $email = null, $telefono = null, $departamentoId = null, $cargoId = null, $fechaNac = null)
    {
        $sql = "INSERT INTO empleados (cedula, nombre, apellido, email, telefono, fecha_contratacion, fecha_nac, departamento_id, cargo_id, estado)
                VALUES (:cedula, :fn, :ln, :email, :tel, :hd, :fnac, :dep, :cargo, 'activo')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':cedula' => $cedula,
            ':fn'     => $firstName,
            ':ln'     => $lastName,
            ':email'  => $email ?? 'sin@correo.com',
            ':tel'    => $telefono ?? '0000000000',
            ':hd'     => $hireDate,
            ':fnac'   => $fechaNac,
            ':dep'    => $departamentoId,
            ':cargo'  => $cargoId,
        ]);
    }

    public function update($id, $cedula, $firstName, $lastName, $salaryBase, $hireDate, $status, $email = null, $telefono = null, $departamentoId = null, $cargoId = null, $fechaNac = null)
    {
        $estado = $status === 'active' ? 'activo' : 'inactivo';
        $sql = "UPDATE empleados SET cedula = :cedula, nombre = :fn, apellido = :ln,
                email = :email, telefono = :tel, fecha_contratacion = :hd, fecha_nac = :fnac,
                departamento_id = :dep, cargo_id = :cargo, estado = :estado WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'     => $id,
            ':cedula' => $cedula,
            ':fn'     => $firstName,
            ':ln'     => $lastName,
            ':email'  => $email ?? 'sin@correo.com',
            ':tel'    => $telefono ?? '0000000000',
            ':hd'     => $hireDate,
            ':fnac'   => $fechaNac,
            ':dep'    => $departamentoId,
            ':cargo'  => $cargoId,
            ':estado' => $estado,
        ]);
    }

    public function delete($id)
    {
        $sql = "UPDATE empleados SET eliminado_en = NOW(), estado = 'inactivo' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function getDepartamentos()
    {
        $sql = "SELECT id, nombre FROM departamentos WHERE activo = 1 ORDER BY nombre ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getCargos()
    {
        $sql = "SELECT id, nombre, salario_base FROM cargos WHERE activo = 1 ORDER BY nombre ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getFullData($id)
    {
        $sql = "SELECT e.*,
                       d.nombre AS departamento, d.descripcion AS departamento_desc,
                       c.nombre AS cargo, c.descripcion AS cargo_desc, c.salario_base AS cargo_salario
                FROM empleados e
                LEFT JOIN departamentos d ON e.departamento_id = d.id
                LEFT JOIN cargos c ON e.cargo_id = c.id
                WHERE e.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $employee = $stmt->fetch();

        if (!$employee) return null;

        // Fetch addresses
        $stmtAddr = $this->db->prepare("SELECT * FROM direcciones WHERE empleado_id = :id");
        $stmtAddr->execute([':id' => $id]);
        $employee['direcciones'] = $stmtAddr->fetchAll();

        // Fetch bank accounts
        $stmtBank = $this->db->prepare("SELECT * FROM cuentas_bancarias WHERE empleado_id = :id AND activo = 1");
        $stmtBank->execute([':id' => $id]);
        $employee['cuentas_bancarias'] = $stmtBank->fetchAll();

        return $employee;
    }

    // --- Direcciones CRUD ---

    public function getDireccion($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM direcciones WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function guardarDireccion($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id) {
            $sql = "UPDATE direcciones SET estado = :estado, municipio = :municipio, parroquia = :parroquia,
                    sector = :sector, calle = :calle, avenida = :avenida, vivienda = :vivienda WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $id, ':estado' => $data['estado'] ?? null, ':municipio' => $data['municipio'] ?? null,
                ':parroquia' => $data['parroquia'] ?? null, ':sector' => $data['sector'] ?? null,
                ':calle' => $data['calle'] ?? null, ':avenida' => $data['avenida'] ?? null,
                ':vivienda' => $data['vivienda'] ?? null,
            ]);
        } else {
            $sql = "INSERT INTO direcciones (empleado_id, estado, municipio, parroquia, sector, calle, avenida, vivienda)
                    VALUES (:eid, :estado, :municipio, :parroquia, :sector, :calle, :avenida, :vivienda)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':eid' => (int)$data['empleado_id'], ':estado' => $data['estado'] ?? null,
                ':municipio' => $data['municipio'] ?? null, ':parroquia' => $data['parroquia'] ?? null,
                ':sector' => $data['sector'] ?? null, ':calle' => $data['calle'] ?? null,
                ':avenida' => $data['avenida'] ?? null, ':vivienda' => $data['vivienda'] ?? null,
            ]);
        }
    }

    public function eliminarDireccion($id)
    {
        $stmt = $this->db->prepare("DELETE FROM direcciones WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // --- Cuentas Bancarias CRUD ---

    public function getCuentaBancaria($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM cuentas_bancarias WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function guardarCuentaBancaria($data)
    {
        $id = (int)($data['id'] ?? 0);
        if ($id) {
            $sql = "UPDATE cuentas_bancarias SET banco = :banco, nombre_titular = :titular, cedula_titular = :cedula,
                    tipo_cuenta = :tipo, numero_cuenta = :numero, telefono_pago = :tel WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $id, ':banco' => $data['banco'] ?? null, ':titular' => $data['nombre_titular'] ?? null,
                ':cedula' => $data['cedula_titular'] ?? null, ':tipo' => $data['tipo_cuenta'] ?? 'ahorros',
                ':numero' => $data['numero_cuenta'] ?? null, ':tel' => $data['telefono_pago'] ?? null,
            ]);
        } else {
            $sql = "INSERT INTO cuentas_bancarias (empleado_id, banco, nombre_titular, cedula_titular, tipo_cuenta, numero_cuenta, telefono_pago)
                    VALUES (:eid, :banco, :titular, :cedula, :tipo, :numero, :tel)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':eid' => (int)$data['empleado_id'], ':banco' => $data['banco'] ?? null,
                ':titular' => $data['nombre_titular'] ?? null, ':cedula' => $data['cedula_titular'] ?? null,
                ':tipo' => $data['tipo_cuenta'] ?? 'ahorros', ':numero' => $data['numero_cuenta'] ?? null,
                ':tel' => $data['telefono_pago'] ?? null,
            ]);
        }
    }

    public function eliminarCuentaBancaria($id)
    {
        $stmt = $this->db->prepare("UPDATE cuentas_bancarias SET activo = 0 WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
