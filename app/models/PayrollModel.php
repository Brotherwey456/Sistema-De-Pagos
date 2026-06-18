<?php

require_once dirname(__DIR__, 2) . '/config/conex.php';

class PayrollModel
{
    private $db;

    public function __construct()
    {
        $this->db = Conexion::conectar();
    }

    public function getAll()
    {
        return $this->db->query("
            SELECT p.*, u.username as processed_by_name
            FROM payrolls p
            LEFT JOIN users u ON p.processed_by_user_id = u.id
            ORDER BY p.id DESC
        ")->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username as processed_by_name
            FROM payrolls p
            LEFT JOIN users u ON p.processed_by_user_id = u.id
            WHERE p.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function periodExists($start, $end, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM payrolls WHERE period_start = :s AND period_end = :e";
        $params = [':s' => $start, ':e' => $end];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function create($start, $end, $paymentDate)
    {
        $stmt = $this->db->prepare("INSERT INTO payrolls (period_start, period_end, payment_date, total_amount, status) VALUES (:s, :e, :p, 0.00, 'draft')");
        $stmt->execute([':s' => $start, ':e' => $end, ':p' => $paymentDate]);
        return $this->db->lastInsertId();
    }

    public function generateDetails($payrollId, $employeeIds)
    {
        $concepts = $this->db->query("SELECT id, name, type, calc_type, value FROM payroll_concepts WHERE status='active'")->fetchAll();
        $total = 0;

        $this->db->beginTransaction();
        try {
            $salaryStmt = $this->db->prepare("SELECT salary_base FROM employees WHERE id = :id");
            $insertStmt = $this->db->prepare("INSERT INTO payroll_details (payroll_id, employee_id, concept_id, final_amount) VALUES (:pid, :eid, :cid, :amount)");

            foreach ($employeeIds as $empId) {
                $salaryStmt->execute([':id' => (int)$empId]);
                $sb = (float)$salaryStmt->fetchColumn();
                $empTotal = 0;

                foreach ($concepts as $c) {
                    if ($c['calc_type'] === 'fixed') {
                        $fa = ($c['name'] === 'Sueldo Base') ? $sb : (float)$c['value'];
                    } else {
                        $fa = round($sb * (float)$c['value'] / 100, 2);
                    }
                    $insertStmt->execute([
                        ':pid'    => $payrollId,
                        ':eid'    => (int)$empId,
                        ':cid'    => $c['id'],
                        ':amount' => $fa
                    ]);
                    $empTotal += ($c['type'] === 'assignment' ? $fa : -$fa);
                }
                $total += $empTotal;
            }

            $this->db->prepare("UPDATE payrolls SET total_amount = :total WHERE id = :id")
                ->execute([':total' => $total, ':id' => $payrollId]);

            $this->db->commit();
            return $total;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function process($payrollId, $userId)
    {
        $stmt = $this->db->prepare("UPDATE payrolls SET status = 'processed', processed_by_user_id = ? WHERE id = ?");
        return $stmt->execute([$userId, $payrollId]);
    }

    public function delete($id)
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare("DELETE FROM payroll_details WHERE payroll_id = :id")->execute([':id' => $id]);
            $this->db->prepare("DELETE FROM payrolls WHERE id = :id")->execute([':id' => $id]);
            $this->db->commit();
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getReport($payrollId = null)
    {
        // Concept details (without attendance JOIN to avoid cartesian product)
        $sql = "
            SELECT e.id AS employee_id, e.cedula,
                   CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                   e.salary_base,
                   p.id AS payroll_id, p.period_start, p.period_end, p.payment_date,
                   p.total_amount AS payroll_total, p.status AS payroll_status,
                   pc.id AS concept_id, pc.name AS concept_name, pc.type AS concept_type,
                   pc.calc_type AS concept_calc_type, pc.value AS concept_base_value,
                   pd.final_amount AS concept_final_amount,
                   u.username AS processed_by_username
            FROM payrolls p
            INNER JOIN payroll_details pd ON pd.payroll_id = p.id
            INNER JOIN employees e ON pd.employee_id = e.id
            LEFT JOIN payroll_concepts pc ON pd.concept_id = pc.id
            LEFT JOIN users u ON p.processed_by_user_id = u.id
            WHERE e.deleted_at IS NULL";

        $params = [];
        if ($payrollId) {
            $sql .= " AND p.id = :pid";
            $params[':pid'] = $payrollId;
        }
        $sql .= " ORDER BY e.last_name ASC, e.first_name ASC, pc.type DESC, pc.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAttendanceReport($payrollId = null)
    {
        $sql = "
            SELECT a.employee_id, e.cedula,
                   CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                   COUNT(*) AS total_days,
                   SUM(CASE WHEN a.status='present' THEN 1 ELSE 0 END) AS present_days,
                   SUM(CASE WHEN a.status='late' THEN 1 ELSE 0 END) AS late_days,
                   SUM(CASE WHEN a.status='absent' THEN 1 ELSE 0 END) AS absent_days,
                   SUM(CASE WHEN a.status='justified' THEN 1 ELSE 0 END) AS justified_days
            FROM attendance a
            INNER JOIN employees e ON a.employee_id = e.id
            INNER JOIN payrolls p ON a.date BETWEEN p.period_start AND p.period_end
            WHERE e.deleted_at IS NULL";

        $params = [];
        if ($payrollId) {
            $sql .= " AND p.id = :pid";
            $params[':pid'] = $payrollId;
        }
        $sql .= " GROUP BY a.employee_id, e.cedula, employee_name
                  ORDER BY e.last_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
