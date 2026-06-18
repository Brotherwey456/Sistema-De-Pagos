<?php

require_once dirname(__DIR__, 2) . '/config/conex.php';
require_once dirname(__DIR__) . '/core/CryptoHelper.php';

class TimeclockModel
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::conectarPagos();
    }

    public function getUsuarioAsistencia($usuario)
    {
        $stmt = $this->db->prepare("
            SELECT ua.*, 
                   COALESCE(e.nombre, '') AS nombre,
                   COALESCE(e.apellido, '') AS apellido,
                   COALESCE(e.cedula, '') AS cedula,
                   COALESCE(e.email, '') AS email
            FROM usuarios_asistencia ua
            LEFT JOIN empleados e ON ua.empleado_id = e.id
            WHERE ua.usuario = :u AND ua.activo = 1
              AND (ua.empleado_id IS NULL OR e.estado = 'activo')
        ");
        $stmt->execute([':u' => $usuario]);
        return $stmt->fetch();
    }

    public function setActivo($usuariosAsistenciaId, $activo)
    {
        $stmt = $this->db->prepare("UPDATE usuarios_asistencia SET activo = :a WHERE id = :id");
        return $stmt->execute([':a' => $activo, ':id' => $usuariosAsistenciaId]);
    }

    public function getUsuarioPagos($usuario)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM usuarios WHERE usuario = :u AND estado = 'activo'
        ");
        $stmt->execute([':u' => $usuario]);
        return $stmt->fetch();
    }

    public function getTodayRecord($empleadoId, $fecha)
    {
        $stmt = $this->db->prepare("SELECT * FROM asistencia WHERE usuario_asistencia_id = :eid AND fecha = :d");
        $stmt->execute([':eid' => $empleadoId, ':d' => $fecha]);
        return $stmt->fetch();
    }

    public function upsert($usuarioAsistenciaId, $fecha, $horaEntrada, $horaSalida, $horaEntradaAlmuerzo, $horaSalidaAlmuerzo, $estado, $bloqueado = 0)
    {
        $existing = $this->getTodayRecord($usuarioAsistenciaId, $fecha);
        if ($existing) {
            $sql = "UPDATE asistencia SET hora_entrada=:he, hora_salida=:hs, hora_entrada_almuerzo=:hea, hora_salida_almuerzo=:hsa, estado=:e, bloqueado=:b WHERE id=:id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':he' => $horaEntrada, ':hs' => $horaSalida,
                ':hea' => $horaEntradaAlmuerzo, ':hsa' => $horaSalidaAlmuerzo,
                ':e' => $estado, ':b' => $bloqueado, ':id' => $existing['id']
            ]);
        } else {
            $sql = "INSERT INTO asistencia (usuario_asistencia_id, fecha, hora_entrada, hora_salida, hora_entrada_almuerzo, hora_salida_almuerzo, estado, bloqueado)
                    VALUES (:uaid, :f, :he, :hs, :hea, :hsa, :e, :b)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':uaid' => $usuarioAsistenciaId, ':f' => $fecha,
                ':he' => $horaEntrada, ':hs' => $horaSalida,
                ':hea' => $horaEntradaAlmuerzo, ':hsa' => $horaSalidaAlmuerzo,
                ':e' => $estado, ':b' => $bloqueado
            ]);
        }
    }

    public function getBloqueadosHoy()
    {
        $fecha = date('Y-m-d');
        $stmt = $this->db->prepare("
            SELECT a.id, a.usuario_asistencia_id, a.hora_entrada, a.hora_entrada_almuerzo, a.hora_salida_almuerzo, a.bloqueado,
                   ua.usuario, e.nombre, e.apellido, e.cedula
            FROM asistencia a
            JOIN usuarios_asistencia ua ON a.usuario_asistencia_id = ua.id
            JOIN empleados e ON ua.empleado_id = e.id
            WHERE a.fecha = :f AND a.bloqueado = 1
            ORDER BY e.nombre
        ");
        $stmt->execute([':f' => $fecha]);
        return $stmt->fetchAll();
    }

    public function desbloquear($usuarioAsistenciaId, $fecha, $columna)
    {
        $now = date('H:i:s');
        $sql = "UPDATE asistencia SET $columna = :hora, bloqueado = 0 WHERE usuario_asistencia_id = :uaid AND fecha = :f";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':hora' => $now, ':uaid' => $usuarioAsistenciaId, ':f' => $fecha]);
    }

    public function empleadoExistsByCedula($cedula)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM empleados WHERE cedula = :c");
        $stmt->execute([':c' => $cedula]);
        return $stmt->fetchColumn() > 0;
    }

    public function usuarioAsistenciaExists($usuario)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios_asistencia WHERE usuario = :u");
        $stmt->execute([':u' => $usuario]);
        return $stmt->fetchColumn() > 0;
    }

    public function createEmpleado($nombre, $apellido, $cedula, $email, $telefono, $fechaContratacion, $cargoId = null, $departamentoId = null)
    {
        $stmt = $this->db->prepare("
            INSERT INTO empleados (nombre, apellido, cedula, email, telefono, fecha_contratacion, cargo_id, departamento_id, estado)
            VALUES (:n, :a, :c, :e, :t, :fc, :ci, :di, 'activo')
        ");
        $stmt->execute([
            ':n' => $nombre, ':a' => $apellido, ':c' => $cedula,
            ':e' => $email, ':t' => $telefono, ':fc' => $fechaContratacion,
            ':ci' => $cargoId, ':di' => $departamentoId
        ]);
        return $this->db->lastInsertId();
    }

    public function createUsuarioAsistencia($usuario, $contrasena, $empleadoId)
    {
        $encrypted = CryptoHelper::encrypt($contrasena);
        $stmt = $this->db->prepare("
            INSERT INTO usuarios_asistencia (usuario, contrasena, empleado_id, activo)
            VALUES (:u, :c, :eid, 1)
        ");
        return $stmt->execute([':u' => $usuario, ':c' => $encrypted, ':eid' => $empleadoId]);
    }

    public function getEmpleadoByCedula($cedula)
    {
        $stmt = $this->db->prepare("SELECT id, cedula, nombre, apellido FROM empleados WHERE cedula = :c AND estado = 'activo' AND eliminado_en IS NULL");
        $stmt->execute([':c' => $cedula]);
        return $stmt->fetch();
    }

    public function empleadoTieneUsuarioAsistencia($empleadoId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios_asistencia WHERE empleado_id = :eid");
        $stmt->execute([':eid' => $empleadoId]);
        return $stmt->fetchColumn() > 0;
    }

    public function actualizarClaveHash($id, $hash)
    {
        $stmt = $this->db->prepare("UPDATE usuarios SET clave_hash = :hash WHERE id = :id");
        return $stmt->execute([':hash' => $hash, ':id' => $id]);
    }

    public function getAllCargos()
    {
        return $this->db->query("SELECT id, nombre FROM cargos WHERE activo = 1 ORDER BY nombre")->fetchAll();
    }

    public function getAllDepartamentos()
    {
        return $this->db->query("SELECT id, nombre FROM departamentos WHERE activo = 1 ORDER BY nombre")->fetchAll();
    }
}
