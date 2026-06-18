<?php
require_once dirname(__DIR__, 4) . '/app/models/EmployeeModel.php';
$empModel = new EmployeeModel();
$departamentos = $empModel->getDepartamentos();
$cargos = $empModel->getCargos();
?>
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>Empleados</h2>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>Listado de Empleados</h2>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                            <div style="position:relative;flex:1;min-width:200px">
                                <i class="material-icons" style="position:absolute;left:8px;top:8px;font-size:18px;color:#999">search</i>
                                <input type="text" id="searchEmpleado" placeholder="Buscar cédula o nombre..." class="form-control" style="padding-left:32px;width:100%">
                            </div>
                            <select id="filterDepartamento" class="form-control" style="width:auto;min-width:140px">
                                <option value="">Todos los deptos.</option>
                                <?php foreach ($departamentos as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select id="filterCargo" class="form-control" style="width:auto;min-width:140px">
                                <option value="">Todos los cargos</option>
                                <?php foreach ($cargos as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select id="filterEstado" class="form-control" style="width:auto;min-width:120px">
                                <option value="active">Activos</option>
                                <option value="all">Todos</option>
                                <option value="inactive">Inactivos</option>
                            </select>
                            <button class="btn btn-success" id="btnNuevoEmpleado">Nuevo Empleado</button>
                        </div>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Cédula</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Departamento</th>
                                    <th>Cargo</th>
                                    <th>F. Ingreso</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyEmpleados"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalEmpleado" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalTitle">Nuevo Empleado</h4>
            </div>
            <div class="modal-body">
                <form id="formEmpleado">
                    <input type="hidden" name="id" id="empId">

                    <h5 class="text-primary">Datos Personales</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Cédula</label>
                                <input type="text" class="form-control" name="cedula" id="empCedula" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Fecha de Nacimiento</label>
                                <input type="date" class="form-control" name="fecha_nac" id="empFechaNac">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nombres</label>
                                <input type="text" class="form-control" name="first_name" id="empFirstName" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Apellidos</label>
                                <input type="text" class="form-control" name="last_name" id="empLastName" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Correo Electrónico</label>
                                <input type="email" class="form-control" name="email" id="empEmail">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" name="telefono" id="empTelefono">
                            </div>
                        </div>
                    </div>

                    <h5 class="text-primary" style="margin-top:20px">Departamento y Cargo</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Departamento</label>
                                <select class="form-control" name="departamento_id" id="empDepartamento">
                                    <option value="">Seleccionar...</option>
                                    <?php foreach ($departamentos as $d): ?>
                                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Cargo</label>
                                <select class="form-control" name="cargo_id" id="empCargo">
                                    <option value="">Seleccionar...</option>
                                    <?php foreach ($cargos as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Fecha de Ingreso</label>
                                <input type="date" class="form-control" name="hire_date" id="empHireDate" required>
                            </div>
                        </div>
                    </div>

                    <h5 class="text-primary" style="margin-top:20px">Dirección</h5>
                    <input type="hidden" name="dir_id" id="empDirId">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Estado</label>
                                <input type="text" class="form-control" name="dir_estado" id="empDirEstado">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Municipio</label>
                                <input type="text" class="form-control" name="dir_municipio" id="empDirMunicipio">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Parroquia</label>
                                <input type="text" class="form-control" name="dir_parroquia" id="empDirParroquia">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sector</label>
                                <input type="text" class="form-control" name="dir_sector" id="empDirSector">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Calle</label>
                                <input type="text" class="form-control" name="dir_calle" id="empDirCalle">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Avenida</label>
                                <input type="text" class="form-control" name="dir_avenida" id="empDirAvenida">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Vivienda / Apartamento</label>
                                <input type="text" class="form-control" name="dir_vivienda" id="empDirVivienda">
                            </div>
                        </div>
                    </div>

                    <h5 class="text-primary" style="margin-top:20px">Cuenta Bancaria</h5>
                    <input type="hidden" name="cta_id" id="empCtaId">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Banco</label>
                                <input type="text" class="form-control" name="cta_banco" id="empCtaBanco">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nombre del Titular</label>
                                <input type="text" class="form-control" name="cta_titular" id="empCtaTitular">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Cédula del Titular</label>
                                <input type="text" class="form-control" name="cta_cedula" id="empCtaCedula">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tipo de Cuenta</label>
                                <select class="form-control" name="cta_tipo" id="empCtaTipo">
                                    <option value="ahorros">Ahorros</option>
                                    <option value="corriente">Corriente</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Número de Cuenta</label>
                                <input type="text" class="form-control" name="cta_numero" id="empCtaNumero">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Teléfono de Pago</label>
                                <input type="text" class="form-control" name="cta_telefono" id="empCtaTelefono">
                            </div>
                        </div>
                    </div>

                    <div class="form-group" id="statusGroup" style="display:none">
                        <label>Estado</label>
                        <select class="form-control" name="status" id="empStatus">
                            <option value="active">Activo</option>
                            <option value="inactive">Inactivo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarEmpleado">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetalleEmpleado" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detalle del Empleado</h4>
            </div>
            <div class="modal-body" id="detalleBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDireccion" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalDirTitle">Nueva Dirección</h4>
            </div>
            <div class="modal-body">
                <form id="formDireccion">
                    <input type="hidden" name="id" id="dirId">
                    <input type="hidden" name="empleado_id" id="dirEmpleadoId">
                    <div class="form-group">
                        <label>Estado</label>
                        <input type="text" class="form-control" name="estado" id="dirEstado">
                    </div>
                    <div class="form-group">
                        <label>Municipio</label>
                        <input type="text" class="form-control" name="municipio" id="dirMunicipio">
                    </div>
                    <div class="form-group">
                        <label>Parroquia</label>
                        <input type="text" class="form-control" name="parroquia" id="dirParroquia">
                    </div>
                    <div class="form-group">
                        <label>Sector</label>
                        <input type="text" class="form-control" name="sector" id="dirSector">
                    </div>
                    <div class="form-group">
                        <label>Calle</label>
                        <input type="text" class="form-control" name="calle" id="dirCalle">
                    </div>
                    <div class="form-group">
                        <label>Avenida</label>
                        <input type="text" class="form-control" name="avenida" id="dirAvenida">
                    </div>
                    <div class="form-group">
                        <label>Vivienda</label>
                        <input type="text" class="form-control" name="vivienda" id="dirVivienda">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarDireccion">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCuenta" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalCtaTitle">Nueva Cuenta Bancaria</h4>
            </div>
            <div class="modal-body">
                <form id="formCuenta">
                    <input type="hidden" name="id" id="ctaId">
                    <input type="hidden" name="empleado_id" id="ctaEmpleadoId">
                    <div class="form-group">
                        <label>Banco</label>
                        <input type="text" class="form-control" name="banco" id="ctaBanco">
                    </div>
                    <div class="form-group">
                        <label>Nombre del Titular</label>
                        <input type="text" class="form-control" name="nombre_titular" id="ctaTitular">
                    </div>
                    <div class="form-group">
                        <label>Cédula del Titular</label>
                        <input type="text" class="form-control" name="cedula_titular" id="ctaCedula">
                    </div>
                    <div class="form-group">
                        <label>Tipo de Cuenta</label>
                        <select class="form-control" name="tipo_cuenta" id="ctaTipo">
                            <option value="ahorros">Ahorros</option>
                            <option value="corriente">Corriente</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Número de Cuenta</label>
                        <input type="text" class="form-control" name="numero_cuenta" id="ctaNumero">
                    </div>
                    <div class="form-group">
                        <label>Teléfono de Pago</label>
                        <input type="text" class="form-control" name="telefono_pago" id="ctaTelefono">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarCuenta">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script src="public/js/employees.js"></script>
