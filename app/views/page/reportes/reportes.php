<section class="content">
    <div class="container-fluid">
        <div class="block-header"><h2>Reporte Completo de Pagos</h2></div>
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Reporte: 6 Tablas Relacionadas</h2>
                        <div class="pull-right">
                            <select id="filtroPago" class="form-control" style="width:250px;display:inline-block">
                                <option value="">-- Todos los pagos --</option>
                                <?php
                                require_once 'config/conex.php';
                                $db = Conexion::conectar();
                                $pagos = $db->query("SELECT id, period_start, period_end, status FROM payrolls ORDER BY id DESC");
                                while ($n = $pagos->fetch()) {
                                    echo "<option value=\"{$n['id']}\">#{$n['id']} - {$n['period_start']} al {$n['period_end']} [{$n['status']}]</option>";
                                }
                                ?>
                            </select>
                            <button class="btn btn-primary" id="btnGenerarReporte">Generar</button>
                            <button class="btn btn-success" id="btnExportarCSV">Exportar CSV</button>
                        </div>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped" id="tablaReporte">
                            <thead>
                                <tr>
                                    <th>Empleado</th>
                                    <th>Cédula</th>
                                    <th>Período</th>
                                    <th>Concepto</th>
                                    <th>Tipo</th>
                                    <th>Monto</th>
                                    <th>Procesó</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyReporte"></tbody>
                        </table>
                        <p id="totalReporte" class="text-right" style="font-size:18px;font-weight:bold;margin-top:20px;color:var(--primary-600)"></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row clearfix" id="attendanceReportContainer" style="display:none">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Resumen de Asistencia del Período</h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped" id="tablaAttendanceReport">
                            <thead>
                                <tr>
                                    <th>Empleado</th>
                                    <th>Cédula</th>
                                    <th>Días Totales</th>
                                    <th>Presentes</th>
                                    <th>Tardanzas</th>
                                    <th>Ausencias</th>
                                    <th>Justificados</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyAttendanceReport"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="public/js/reportes.js"></script>

