<section class="content">
    <div class="container-fluid">
        <div class="block-header"><h2>Asistencia Diaria</h2></div>

        <!-- Usuarios Bloqueados -->
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Usuarios Bloqueados <small>Pendientes de aprobación</small></h2>
                    </div>
                    <div class="body table-responsive">
                        <div id="bloqueadosMsg" class="alert" style="display:none"></div>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr><th>Cédula</th><th>Nombre</th><th>Usuario</th><th>Acción</th></tr>
                            </thead>
                            <tbody id="tbodyBloqueados"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registro de Asistencia -->
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Registro de Asistencia</h2>
                        <div class="pull-right">
                            <input type="date" id="filtroStart" class="form-control" style="width:180px;display:inline-block">
                            <input type="date" id="filtroEnd" class="form-control" style="width:180px;display:inline-block">
                            <button class="btn btn-primary" id="btnFiltrar">Filtrar</button>
                        </div>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Empleado</th>
                                    <th>Cédula</th>
                                    <th>Fecha</th>
                                    <th>Entrada</th>
                                    <th>Inicio Almuerzo</th>
                                    <th>Fin Almuerzo</th>
                                    <th>Salida</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyAsistencia"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen por Empleado -->
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header"><h2>Resumen por Empleado</h2></div>
                    <div class="body table-responsive">
                        <table class="table table-bordered">
                            <thead><tr><th>Empleado</th><th>Total</th><th>Presentes</th><th>Tardanzas</th><th>Ausencias</th><th>Justificados</th></tr></thead>
                            <tbody id="tbodyResumen"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="public/js/attendance.js"></script>
