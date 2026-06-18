<section class="content">
    <div class="container-fluid">
        <div class="block-header"><h2>Inicio</h2></div>

        <?php
        require_once 'config/conex.php';
        $db = Conexion::conectar();

        $totalEmp = $db->query("SELECT COUNT(*) FROM employees WHERE deleted_at IS NULL")->fetchColumn();
        $totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE status='active'")->fetchColumn();
        $totalConcepts = $db->query("SELECT COUNT(*) FROM payroll_concepts WHERE status='active'")->fetchColumn();
        $ultPago = $db->query("SELECT period_start, period_end, total_amount FROM payrolls ORDER BY id DESC LIMIT 1")->fetch();
        $asisHoy = $db->query("SELECT COUNT(*) FROM attendance WHERE date = CURDATE() AND status='present'")->fetchColumn();
        ?>

        <div class="row clearfix">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="card"><div class="body" style="text-align:center;padding:25px">
                    <h3><?= $totalEmp ?></h3>
                    <span>Empleados Activos</span>
                </div></div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="card"><div class="body" style="text-align:center;padding:25px">
                    <h3><?= $totalConcepts ?></h3>
                    <span>Conceptos Activos</span>
                </div></div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="card"><div class="body" style="text-align:center;padding:25px">
                    <h3><?= $totalUsers ?></h3>
                    <span>Usuarios Activos</span>
                </div></div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="card"><div class="body" style="text-align:center;padding:25px">
                    <h3><?= $asisHoy ?></h3>
                    <span>Presentes Hoy</span>
                </div></div>
            </div>
        </div>

        <?php if ($ultPago): ?>
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header"><h2>Último Pago Procesado</h2></div>
                    <div class="body">
                        <p><strong>Período:</strong> <?= $ultPago['period_start'] ?> al <?= $ultPago['period_end'] ?></p>
                        <p><strong>Total:</strong> $ <?= number_format($ultPago['total_amount'], 2) ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header"><h2>Bienvenido, <?= htmlspecialchars($_SESSION['username'] ?? '') ?></h2></div>
                    <div class="body">
                        <p>Rol: <strong><?= htmlspecialchars($_SESSION['role'] ?? '') ?></strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
