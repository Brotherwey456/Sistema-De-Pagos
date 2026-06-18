var _currentDetalleEmpleadoId = null;

$(document).ready(function() {
    cargarEmpleados();

    $('#btnNuevoEmpleado').click(function() {
        $('#formEmpleado')[0].reset();
        $('#empId').val('');
        $('#empDepartamento').val('');
        $('#empCargo').val('');
        $('#empFechaNac').val('');
        $('#empDirId').val('');
        $('#empCtaId').val('');
        $('#modalTitle').text('Nuevo Empleado');
        $('#statusGroup').hide();
        $('#modalEmpleado').modal('show');
    });

    $('#btnGuardarEmpleado').click(function() {
        var id = $('#empId').val();
        var action = id ? 'editar' : 'crear';
        App.api('employees', {
            action: action,
            id: id,
            cedula: $('#empCedula').val(),
            first_name: $('#empFirstName').val(),
            last_name: $('#empLastName').val(),
            email: $('#empEmail').val(),
            telefono: $('#empTelefono').val(),
            fecha_nac: $('#empFechaNac').val(),
            departamento_id: $('#empDepartamento').val(),
            cargo_id: $('#empCargo').val(),
            hire_date: $('#empHireDate').val(),
            status: $('#empStatus').val(),
            dir_id: $('#empDirId').val(),
            dir_estado: $('#empDirEstado').val(),
            dir_municipio: $('#empDirMunicipio').val(),
            dir_parroquia: $('#empDirParroquia').val(),
            dir_sector: $('#empDirSector').val(),
            dir_calle: $('#empDirCalle').val(),
            dir_avenida: $('#empDirAvenida').val(),
            dir_vivienda: $('#empDirVivienda').val(),
            cta_id: $('#empCtaId').val(),
            cta_banco: $('#empCtaBanco').val(),
            cta_titular: $('#empCtaTitular').val(),
            cta_cedula: $('#empCtaCedula').val(),
            cta_tipo: $('#empCtaTipo').val(),
            cta_numero: $('#empCtaNumero').val(),
            cta_telefono: $('#empCtaTelefono').val()
        }, function(resp) {
            $('#modalEmpleado').modal('hide');
            cargarEmpleados();
            App.toast(resp.message, 'success');
        });
    });

    var searchTimer;
    $('#searchEmpleado').keyup(function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            cargarEmpleados();
        }, 300);
    });
    $('#searchEmpleado').keydown(function(e) {
        if (e.keyCode === 13) {
            clearTimeout(searchTimer);
            cargarEmpleados();
        }
    });

    $('#filterDepartamento, #filterCargo, #filterEstado').change(function() {
        cargarEmpleados();
    });

    // --- Dirección sub-modal ---
    $('#btnGuardarDireccion').click(function() {
        App.api('employees', {
            action: 'guardarDireccion',
            id: $('#dirId').val(),
            empleado_id: $('#dirEmpleadoId').val(),
            estado: $('#dirEstado').val(),
            municipio: $('#dirMunicipio').val(),
            parroquia: $('#dirParroquia').val(),
            sector: $('#dirSector').val(),
            calle: $('#dirCalle').val(),
            avenida: $('#dirAvenida').val(),
            vivienda: $('#dirVivienda').val()
        }, function(resp) {
            $('#modalDireccion').modal('hide');
            verDetalleEmpleado(_currentDetalleEmpleadoId);
            App.toast(resp.message, 'success');
        });
    });

    // --- Cuenta bancaria sub-modal ---
    $('#btnGuardarCuenta').click(function() {
        App.api('employees', {
            action: 'guardarCuenta',
            id: $('#ctaId').val(),
            empleado_id: $('#ctaEmpleadoId').val(),
            banco: $('#ctaBanco').val(),
            nombre_titular: $('#ctaTitular').val(),
            cedula_titular: $('#ctaCedula').val(),
            tipo_cuenta: $('#ctaTipo').val(),
            numero_cuenta: $('#ctaNumero').val(),
            telefono_pago: $('#ctaTelefono').val()
        }, function(resp) {
            $('#modalCuenta').modal('hide');
            verDetalleEmpleado(_currentDetalleEmpleadoId);
            App.toast(resp.message, 'success');
        });
    });
});

function cargarEmpleados() {
    App.api('employees', {
        action: 'listar',
        search: $('#searchEmpleado').val(),
        estado: $('#filterEstado').val(),
        departamento_id: $('#filterDepartamento').val(),
        cargo_id: $('#filterCargo').val()
    }, function(resp) {
        var html = '';
        $.each(resp.data, function(i, e) {
            var statusLabel = e.deleted_at ? App.statusBadge('deleted', { 'deleted': { text: 'Eliminado', class: 'label-default' } })
                : App.statusBadge(e.status);
            html += '<tr>' +
                '<td>' + App.escapeHtml(e.cedula) + '</td>' +
                '<td>' + App.escapeHtml(e.first_name) + '</td>' +
                '<td>' + App.escapeHtml(e.last_name) + '</td>' +
                '<td>' + App.escapeHtml(e.departamento || '') + '</td>' +
                '<td>' + App.escapeHtml(e.cargo || '') + '</td>' +
                '<td>' + App.formatDate(e.hire_date) + '</td>' +
                '<td>' + statusLabel + '</td>' +
                '<td>' +
                '<button class="btn btn-sm btn-info" onclick="verDetalleEmpleado(' + e.id + ')"><i class="material-icons" style="font-size:14px">visibility</i> Ver</button> ' +
                '<button class="btn btn-sm btn-warning" onclick="editarEmpleado(' + e.id + ')"><i class="material-icons" style="font-size:14px">edit</i> Editar</button> ' +
                '<button class="btn btn-sm btn-danger" onclick="eliminarEmpleado(' + e.id + ')"><i class="material-icons" style="font-size:14px">delete</i> Eliminar</button>' +
                '</td></tr>';
        });
        $('#tbodyEmpleados').html(html || '<tr><td colspan="8" class="text-center">Sin registros</td></tr>');
    });
}

function editarEmpleado(id) {
    App.api('employees', { action: 'obtener', id: id }, function(resp) {
        var e = resp.data;
        $('#empId').val(e.id);
        $('#empCedula').val(e.cedula);
        $('#empFirstName').val(e.first_name);
        $('#empLastName').val(e.last_name);
        $('#empEmail').val(e.email || '');
        $('#empTelefono').val(e.telefono || '');
        $('#empFechaNac').val(e.fecha_nac || '');
        $('#empDepartamento').val(e.departamento_id || '');
        $('#empCargo').val(e.cargo_id || '');
        $('#empHireDate').val(e.hire_date);
        $('#empStatus').val(e.status);
        // Dirección
        $('#empDirId').val(e.dir_id || '');
        $('#empDirEstado').val(e.dir_estado || '');
        $('#empDirMunicipio').val(e.dir_municipio || '');
        $('#empDirParroquia').val(e.dir_parroquia || '');
        $('#empDirSector').val(e.dir_sector || '');
        $('#empDirCalle').val(e.dir_calle || '');
        $('#empDirAvenida').val(e.dir_avenida || '');
        $('#empDirVivienda').val(e.dir_vivienda || '');
        // Cuenta Bancaria
        $('#empCtaId').val(e.cta_id || '');
        $('#empCtaBanco').val(e.cta_banco || '');
        $('#empCtaTitular').val(e.cta_titular || '');
        $('#empCtaCedula').val(e.cta_cedula || '');
        $('#empCtaTipo').val(e.cta_tipo || 'ahorros');
        $('#empCtaNumero').val(e.cta_numero || '');
        $('#empCtaTelefono').val(e.cta_telefono || '');
        $('#modalTitle').text('Editar Empleado');
        $('#statusGroup').show();
        $('#modalEmpleado').modal('show');
    });
}

function eliminarEmpleado(id) {
    App.confirm('¿Eliminar este empleado?', function() {
        App.api('employees', { action: 'eliminar', id: id }, function(resp) {
            cargarEmpleados();
            App.toast(resp.message, 'success');
        });
    });
}

function verDetalleEmpleado(id) {
    _currentDetalleEmpleadoId = id;
    App.api('employees', { action: 'detalle', id: id }, function(resp) {
        var e = resp.data;
        var html = '';

        // Datos Personales
        html += '<h5 class="text-primary">Datos Personales</h5>';
        html += '<div class="row">';
        html += '<div class="col-md-4"><strong>Cédula:</strong> ' + App.escapeHtml(e.cedula) + '</div>';
        html += '<div class="col-md-4"><strong>Nombres:</strong> ' + App.escapeHtml(e.nombre) + '</div>';
        html += '<div class="col-md-4"><strong>Apellidos:</strong> ' + App.escapeHtml(e.apellido) + '</div>';
        html += '<div class="col-md-4"><strong>Correo:</strong> ' + App.escapeHtml(e.email || '') + '</div>';
        html += '<div class="col-md-4"><strong>Teléfono:</strong> ' + App.escapeHtml(e.telefono || '') + '</div>';
        html += '<div class="col-md-4"><strong>Fecha Nac.:</strong> ' + (e.fecha_nac ? App.formatDate(e.fecha_nac) : '') + '</div>';
        html += '</div><hr>';

        // Departamento y Cargo
        html += '<h5 class="text-primary">Departamento y Cargo</h5>';
        html += '<div class="row">';
        html += '<div class="col-md-4"><strong>Departamento:</strong> ' + App.escapeHtml(e.departamento || '') + '</div>';
        html += '<div class="col-md-4"><strong>Cargo:</strong> ' + App.escapeHtml(e.cargo || '') + '</div>';

        html += '</div><hr>';

        // Direcciones
        html += '<h5 class="text-primary">Direcciones <button class="btn btn-xs btn-success" onclick="agregarDireccion(' + e.id + ')">+ Agregar</button></h5>';
        if (e.direcciones && e.direcciones.length) {
            html += '<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr>' +
                '<th>Estado</th><th>Municipio</th><th>Parroquia</th><th>Sector</th><th>Calle</th><th>Avenida</th><th>Vivienda</th><th>Acción</th>' +
                '</tr></thead><tbody>';
            $.each(e.direcciones, function(i, d) {
                html += '<tr>' +
                    '<td>' + App.escapeHtml(d.estado || '') + '</td>' +
                    '<td>' + App.escapeHtml(d.municipio || '') + '</td>' +
                    '<td>' + App.escapeHtml(d.parroquia || '') + '</td>' +
                    '<td>' + App.escapeHtml(d.sector || '') + '</td>' +
                    '<td>' + App.escapeHtml(d.calle || '') + '</td>' +
                    '<td>' + App.escapeHtml(d.avenida || '') + '</td>' +
                    '<td>' + App.escapeHtml(d.vivienda || '') + '</td>' +
                    '<td><button class="btn btn-xs btn-warning" onclick="editarDireccion(' + d.id + ')">Editar</button> ' +
                    '<button class="btn btn-xs btn-danger" onclick="eliminarDireccion(' + d.id + ')">Eliminar</button></td>' +
                    '</tr>';
            });
            html += '</tbody></table></div>';
        } else {
            html += '<p class="text-muted">Sin direcciones registradas</p>';
        }
        html += '<hr>';

        // Cuentas Bancarias
        html += '<h5 class="text-primary">Cuentas Bancarias <button class="btn btn-xs btn-success" onclick="agregarCuenta(' + e.id + ')">+ Agregar</button></h5>';
        if (e.cuentas_bancarias && e.cuentas_bancarias.length) {
            html += '<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr>' +
                '<th>Banco</th><th>Titular</th><th>Cédula Titular</th><th>Tipo</th><th>Número</th><th>Teléfono Pago</th><th>Principal</th><th>Acción</th>' +
                '</tr></thead><tbody>';
            $.each(e.cuentas_bancarias, function(i, cb) {
                html += '<tr>' +
                    '<td>' + App.escapeHtml(cb.banco || '') + '</td>' +
                    '<td>' + App.escapeHtml(cb.nombre_titular || '') + '</td>' +
                    '<td>' + App.escapeHtml(cb.cedula_titular || '') + '</td>' +
                    '<td>' + App.escapeHtml(cb.tipo_cuenta || '') + '</td>' +
                    '<td>' + App.escapeHtml(cb.numero_cuenta || '') + '</td>' +
                    '<td>' + App.escapeHtml(cb.telefono_pago || '') + '</td>' +
                    '<td>' + (cb.principal ? 'Sí' : 'No') + '</td>' +
                    '<td><button class="btn btn-xs btn-warning" onclick="editarCuenta(' + cb.id + ')">Editar</button> ' +
                    '<button class="btn btn-xs btn-danger" onclick="eliminarCuenta(' + cb.id + ')">Eliminar</button></td>' +
                    '</tr>';
            });
            html += '</tbody></table></div>';
        } else {
            html += '<p class="text-muted">Sin cuentas bancarias registradas</p>';
        }
        html += '<hr>';

        // Fechas
        html += '<h5 class="text-primary">Registro</h5>';
        html += '<div class="row">';
        html += '<div class="col-md-4"><strong>Fecha de Ingreso:</strong> ' + App.formatDate(e.fecha_contratacion) + '</div>';
        html += '<div class="col-md-4"><strong>Estado:</strong> ' + (e.estado === 'activo' ? 'Activo' : 'Inactivo') + '</div>';
        html += '<div class="col-md-4"><strong>Creado:</strong> ' + App.formatDate(e.creado_en) + '</div>';
        html += '</div>';

        $('#detalleBody').html(html);
        $('#modalDetalleEmpleado').modal('show');
    });
}

// --- Direcciones ---

function agregarDireccion(empleadoId) {
    $('#formDireccion')[0].reset();
    $('#dirId').val('');
    $('#dirEmpleadoId').val(empleadoId);
    $('#modalDirTitle').text('Nueva Dirección');
    $('#modalDireccion').modal('show');
}

function editarDireccion(id) {
    App.api('employees', { action: 'obtenerDireccion', id: id }, function(resp) {
        var d = resp.data;
        $('#dirId').val(d.id);
        $('#dirEmpleadoId').val(d.empleado_id);
        $('#dirEstado').val(d.estado || '');
        $('#dirMunicipio').val(d.municipio || '');
        $('#dirParroquia').val(d.parroquia || '');
        $('#dirSector').val(d.sector || '');
        $('#dirCalle').val(d.calle || '');
        $('#dirAvenida').val(d.avenida || '');
        $('#dirVivienda').val(d.vivienda || '');
        $('#modalDirTitle').text('Editar Dirección');
        $('#modalDireccion').modal('show');
    });
}

function eliminarDireccion(id) {
    App.confirm('¿Eliminar esta dirección?', function() {
        App.api('employees', { action: 'eliminarDireccion', id: id }, function(resp) {
            verDetalleEmpleado(_currentDetalleEmpleadoId);
            App.toast(resp.message, 'success');
        });
    });
}

// --- Cuentas Bancarias ---

function agregarCuenta(empleadoId) {
    $('#formCuenta')[0].reset();
    $('#ctaId').val('');
    $('#ctaEmpleadoId').val(empleadoId);
    $('#modalCtaTitle').text('Nueva Cuenta Bancaria');
    $('#modalCuenta').modal('show');
}

function editarCuenta(id) {
    App.api('employees', { action: 'obtenerCuenta', id: id }, function(resp) {
        var c = resp.data;
        $('#ctaId').val(c.id);
        $('#ctaEmpleadoId').val(c.empleado_id);
        $('#ctaBanco').val(c.banco || '');
        $('#ctaTitular').val(c.nombre_titular || '');
        $('#ctaCedula').val(c.cedula_titular || '');
        $('#ctaTipo').val(c.tipo_cuenta || 'ahorros');
        $('#ctaNumero').val(c.numero_cuenta || '');
        $('#ctaTelefono').val(c.telefono_pago || '');
        $('#modalCtaTitle').text('Editar Cuenta Bancaria');
        $('#modalCuenta').modal('show');
    });
}

function eliminarCuenta(id) {
    App.confirm('¿Eliminar esta cuenta bancaria?', function() {
        App.api('employees', { action: 'eliminarCuenta', id: id }, function(resp) {
            verDetalleEmpleado(_currentDetalleEmpleadoId);
            App.toast(resp.message, 'success');
        });
    });
}
