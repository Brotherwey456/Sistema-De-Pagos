<?php

require_once dirname(__DIR__, 2) . '/config/conex.php';

class AttendanceModel
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::conectarPagos();
    }

    public function getByDateRange($start, $end, $uaId = null)
    {
        $sql = "SELECT a.id, a.usuario_asistencia_id, a.fecha,
                       a.hora_entrada, a.hora_salida,
                       a.hora_entrada_almuerzo, a.hora_salida_almuerzo,
                       a.estado, a.bloqueado,
                       ua.usuario as cedula,
                       e.nombre, e.apellido
                FROM asistencia a
                JOIN usuarios_asistencia ua ON a.usuario_asistencia_id = ua.id
                JOIN empleados e ON ua.empleado_id = e.id
                WHERE a.fecha BETWEEN :start AND :end";
        $params = [':start' => $start, ':end' => $end];
        if ($uaId) {
            $sql .= " AND a.usuario_asistencia_id = :uaid";
            $params[':uaid'] = $uaId;
        }
        $sql .= " ORDER BY a.fecha ASC, e.nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getSummaryByEmployee($start, $end)
    {
        $sql = "SELECT a.usuario_asistencia_id, e.nombre, e.apellido, ua.usuario as cedula,
                       COUNT(*) as total_dias,
                       SUM(CASE WHEN a.estado = 'presente' THEN 1 ELSE 0 END) as presentes,
                       SUM(CASE WHEN a.estado = 'tarde' THEN 1 ELSE 0 END) as tardanzas,
                       SUM(CASE WHEN a.estado = 'ausente' THEN 1 ELSE 0 END) as ausencias,
                       SUM(CASE WHEN a.estado = 'permiso' THEN 1 ELSE 0 END) as justificados
                FROM asistencia a
                JOIN usuarios_asistencia ua ON a.usuario_asistencia_id = ua.id
                JOIN empleados e ON ua.empleado_id = e.id
                WHERE a.fecha BETWEEN :start AND :end
                GROUP BY a.usuario_asistencia_id, e.nombre, e.apellido, ua.usuario
                ORDER BY e.nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':start' => $start, ':end' => $end]);
        return $stmt->fetchAll();
    }

    public function getBloqueados()
    {
        $stmt = $this->db->prepare("
            SELECT ua.id AS asistencia_id, e.cedula, e.nombre, e.apellido, ua.usuario
            FROM usuarios_asistencia ua
            INNER JOIN empleados e ON ua.empleado_id = e.id
            WHERE ua.activo = 0
            ORDER BY e.nombre ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function desbloquearUa($asistenciaId)
    {
        $stmt = $this->db->prepare("UPDATE usuarios_asistencia SET activo = 1 WHERE id = :id");
        return $stmt->execute([':id' => $asistenciaId]);
    }
}
