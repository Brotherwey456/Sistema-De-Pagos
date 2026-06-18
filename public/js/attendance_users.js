$(document).ready(function() {
    cargarAU();

    $('#btnNuevoAU').click(function() {
        $('#formAU')[0].reset();
        $('#auId').val('');
        $('#modalAUTitle').text('Nuevo Usuario de Asistencia');
        $('#auStatusGroup').hide();
        cargarEmpleadosDisponibles(0);
        $('#modalAU').modal('show');
    });

    $('#btnGuardarAU').click(function() {
        var id = $('#auId').val();
        var action = id ? 'editar' : 'crear';
        var data = {
            action: action,
            id: id,
            usuario: $('#auUsuario').val(),
            password: $('#auPassword').val(),
            empleado_id: $('#auEmpleado').val(),
            activo: $('#auActivo').val()
        };

        App.api('attendance_users', data, function(resp) {
            $('#modalAU').modal('hide');
            cargarAU();
            App.toast(resp.message, 'success');
        });
    });
});

function cargarAU() {
    App.api('attendance_users', { action: 'listar' }, function(resp) {
        var html = '';
        $.each(resp.data, function(i, u) {
            var lbl = u.activo == 1
                ? '<span class="label label-success">Activo</span>'
                : '<span class="label label-danger">Inactivo</span>';
            var empleado = u.nombre
                ? App.escapeHtml(u.nombre + ' ' + (u.apellido || ''))
                : '<em class="text-muted">Sin empleado</em>';
            var cedula = u.cedula ? App.escapeHtml(u.cedula) : '<em class="text-muted">-</em>';
            var creado = u.creado_en ? App.formatDate(u.creado_en) : '-';

            html += '<tr>' +
                '<td>' + u.id + '</td>' +
                '<td>' + App.escapeHtml(u.usuario) + '</td>' +
                '<td>' + empleado + '</td>' +
                '<td>' + cedula + '</td>' +
                '<td>' + lbl + '</td>' +
                '<td>' + creado + '</td>' +
                '<td>' +
                '<button class="btn btn-sm btn-warning" onclick="editarAU(' + u.id + ')"><i class="material-icons" style="font-size:14px">edit</i> Editar</button> ' +
                '<button class="btn btn-sm btn-danger" onclick="eliminarAU(' + u.id + ')"><i class="material-icons" style="font-size:14px">delete</i> Eliminar</button>' +
                '</td></tr>';
        });
        $('#tbodyAU').html(html || '<tr><td colspan="7" class="text-center">Sin usuarios de asistencia</td></tr>');
    });
}

function editarAU(id) {
    App.api('attendance_users', { action: 'obtener', id: id }, function(resp) {
        var u = resp.data;
        $('#auId').val(u.id);
        $('#auUsuario').val(u.usuario);
        $('#auPassword').val('');
        $('#auActivo').val(u.activo);
        $('#modalAUTitle').text('Editar Usuario de Asistencia');
        $('#auStatusGroup').show();
        cargarEmpleadosDisponibles(u.id);
        $('#modalAU').modal('show');
    });
}

function eliminarAU(id) {
    App.confirm('¿Eliminar este usuario de asistencia? No podrá iniciar sesión.', function() {
        App.api('attendance_users', { action: 'eliminar', id: id }, function(resp) {
            cargarAU();
            App.toast(resp.message, 'success');
        });
    });
}

function cargarEmpleadosDisponibles(editId) {
    App.api('attendance_users', { action: 'empleadosDisponibles', edit_id: editId }, function(resp) {
        var h = '<option value="">Seleccione un empleado (opcional)</option>';
        $.each(resp.data, function(i, e) {
            h += '<option value="' + e.id + '">' + App.escapeHtml(e.nombre + ' ' + e.apellido + ' (' + e.cedula + ')') + '</option>';
        });
        $('#auEmpleado').html(h);
    });
}
