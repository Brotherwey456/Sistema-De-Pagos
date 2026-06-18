<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>Usuarios de Asistencia</h2>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>Listado de Usuarios de Asistencia</h2>
                        <button class="btn btn-success pull-right" id="btnNuevoAU">Nuevo Usuario</button>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped" id="tablaAU">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Usuario</th>
                                    <th>Empleado</th>
                                    <th>Cédula</th>
                                    <th>Estado</th>
                                    <th>Creado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyAU"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalAU" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalAUTitle">Nuevo Usuario de Asistencia</h4>
            </div>
            <div class="modal-body">
                <form id="formAU">
                    <input type="hidden" name="id" id="auId">
                    <div class="form-group">
                        <label>Usuario</label>
                        <input type="text" class="form-control" name="usuario" id="auUsuario" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña <small>(dejar vacío para mantener al editar)</small></label>
                        <input type="password" class="form-control" name="password" id="auPassword">
                    </div>
                    <div class="form-group">
                        <label>Empleado</label>
                        <select class="form-control" name="empleado_id" id="auEmpleado">
                            <option value="">Seleccione un empleado (opcional)</option>
                        </select>
                    </div>
                    <div class="form-group" id="auStatusGroup" style="display:none">
                        <label>Estado</label>
                        <select class="form-control" name="activo" id="auActivo">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarAU">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script src="public/js/attendance_users.js"></script>
