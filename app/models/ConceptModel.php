<?php

require_once dirname(__DIR__, 2) . '/config/conex.php';

class ConceptModel
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::conectar();
    }

    public function getAll()
    {
        return $this->db->query("SELECT id, name, type, calc_type, value, status FROM payroll_concepts ORDER BY type DESC, name ASC")->fetchAll();
    }

    public function getActive()
    {
        return $this->db->query("SELECT id, name, type, calc_type, value FROM payroll_concepts WHERE status='active' ORDER BY type DESC, name ASC")->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM payroll_concepts WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function existsByName($name, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM payroll_concepts WHERE name = :name";
        $params = [':name' => $name];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function create($name, $type, $calcType, $value)
    {
        $stmt = $this->db->prepare("INSERT INTO payroll_concepts (name, type, calc_type, value, status) VALUES (:n, :t, :ct, :v, 'active')");
        return $stmt->execute([':n' => $name, ':t' => $type, ':ct' => $calcType, ':v' => $value]);
    }

    public function update($id, $name, $type, $calcType, $value, $status)
    {
        $stmt = $this->db->prepare("UPDATE payroll_concepts SET name=:n, type=:t, calc_type=:ct, value=:v, status=:s WHERE id=:id");
        return $stmt->execute([':id' => $id, ':n' => $name, ':t' => $type, ':ct' => $calcType, ':v' => $value, ':s' => $status]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM payroll_concepts WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
