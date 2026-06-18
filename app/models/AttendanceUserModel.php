<?php

require_once dirname(__DIR__, 2) . '/config/conex.php';
require_once dirname(__DIR__) . '/core/CryptoHelper.php';

class AttendanceUserModel
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::conectarPagos();
    }

    public function getAll()
    {
        $sql = "SELECT ua.id, ua.usuario, ua.contrasena, ua.activo, ua.creado_en,
                       e.cedula, e.nombre, e.apellido, e.id AS empleado_id
                FROM usuarios_asistencia ua
                LEFT JOIN empleados e ON ua.empleado_id = e.id
                ORDER BY e.nombre ASC, ua.usuario ASC";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            if (!empty($row['contrasena'])) {
                $decrypted = CryptoHelper::decrypt($row['contrasena']);
                if ($decrypted) {
                    $row['contrasena'] = $decrypted;
                }
            }
        }
        return $rows;
    }

    public function getById($id)
    {
        $sql = "SELECT ua.id, ua.usuario, ua.contrasena, ua.activo, ua.empleado_id,
                       e.cedula, e.nombre, e.apellido
                FROM usuarios_asistencia ua
                LEFT JOIN empleados e ON ua.empleado_id = e.id
                WHERE ua.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['contrasena'])) {
            $decrypted = CryptoHelper::decrypt($row['contrasena']);
            if ($decrypted) {
                $row['contrasena'] = $decrypted;
            }
        }
        return $row;
    }

    public function existsByUsuario($usuario, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM usuarios_asistencia WHERE usuario = :u";
        $params = [':u' => $usuario];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function existsByEmpleadoId($empleadoId, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM usuarios_asistencia WHERE empleado_id = :eid";
        $params = [':eid' => $empleadoId];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function create($usuario, $contrasenaHash, $empleadoId)
    {
        $encrypted = CryptoHelper::encrypt($contrasenaHash);
        $stmt = $this->db->prepare("
            INSERT INTO usuarios_asistencia (usuario, contrasena, empleado_id, activo)
            VALUES (:u, :c, :eid, 1)
        ");
        return $stmt->execute([':u' => $usuario, ':c' => $encrypted, ':eid' => $empleadoId]);
    }

    public function update($id, $usuario, $empleadoId, $activo)
    {
        $sql = "UPDATE usuarios_asistencia SET usuario = :u, empleado_id = :eid, activo = :a WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':u' => $usuario, ':eid' => $empleadoId, ':a' => $activo, ':id' => $id]);
    }

    public function updatePassword($id, $contrasenaHash)
    {
        $encrypted = CryptoHelper::encrypt($contrasenaHash);
        $stmt = $this->db->prepare("UPDATE usuarios_asistencia SET contrasena = :c WHERE id = :id");
        return $stmt->execute([':c' => $encrypted, ':id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM usuarios_asistencia WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getEmpleadosSinUsuario()
    {
        $sql = "SELECT e.id, e.cedula, e.nombre, e.apellido
                FROM empleados e
                WHERE e.estado = 'activo' AND e.eliminado_en IS NULL
                AND e.id NOT IN (SELECT empleado_id FROM usuarios_asistencia WHERE empleado_id IS NOT NULL)
                ORDER BY e.nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllEmpleados()
    {
        $sql = "SELECT e.id, e.cedula, e.nombre, e.apellido
                FROM empleados e
                WHERE e.estado = 'activo' AND e.eliminado_en IS NULL
                ORDER BY e.nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
