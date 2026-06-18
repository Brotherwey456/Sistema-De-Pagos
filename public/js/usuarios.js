$(document).ready(function() {
    cargarSysUsers();
    cargarAU();

    /* ===== SYS USERS ===== */
    $('#btnNuevoSysUser').click(function() {
        $('#formSysUser')[0].reset();
        $('#sysUserId').val('');
        $('#modalSysUserTitle').text('Nuevo Usuario del Sistema');
        $('#sysStatusGroup').hide();
        $('#modalSysUser').modal('show');
    });

    $('#btnGuardarSysUser').click(function() {
        var id = $('#sysUserId').val();
        var action = id ? 'editar' : 'crear';
        var data = {
            action: action,
            id: id,
            username: $('#sysUserUsername').val(),
            email: $('#sysUserEmail').val(),
            password: $('#sysUserPassword').val(),
            role: $('#sysUserRole').val(),
            status: $('#sysUserStatus').val()
        };

        App.api('users', data, function(resp) {
            $('#modalSysUser').modal('hide');
            cargarSysUsers();
            App.toast(resp.message, 'success');
        });
    });

    /* ===== ASISTENCIA USERS ===== */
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

/* ===== SYS USERS ===== */
function cargarSysUsers() {
    App.api('users', { action: 'listar' }, function(resp) {
        var html = '';
        $.each(resp.data, function(i, u) {
            var lblStatus = App.statusBadge(u.status);
            var roleBadge = u.role === 'admin' ? '<span class="label label-danger">Admin</span>' : 
                            (u.role === 'manager' ? '<span class="label label-info">Manager</span>' : 
                            '<span class="label label-default">Analyst</span>');

            var pass = u.password_hash || '';
            var passDisplay = pass.startsWith('$2') || pass.startsWith('$2y') || pass.startsWith('$2a')
                ? '<code style="font-size:0.7rem;word-break:break-all;max-width:180px;display:inline-block">' + App.escapeHtml(pass.substring(0, 30)) + '...</code>'
                : '<code>' + App.escapeHtml(pass) + '</code>';

            html += '<tr>' +
                '<td>' + u.id + '</td>' +
                '<td>' + App.escapeHtml(u.username) + '</td>' +
                '<td>' + App.escapeHtml(u.email || '-') + '</td>' +
                '<td>' + passDisplay + '</td>' +
                '<td>' + roleBadge + '</td>' +
                '<td>' + lblStatus + '</td>' +
                '<td>' + App.formatDate(u.last_login || 'Nunca') + '</td>' +
                '<td>' +
                '<button class="btn btn-sm btn-warning" onclick="editarSysUser(' + u.id + ')"><i class="material-icons" style="font-size:14px">edit</i> Editar</button> ' +
                '<button class="btn btn-sm btn-danger" onclick="eliminarSysUser(' + u.id + ')"><i class="material-icons" style="font-size:14px">block</i> Desactivar</button>' +
                '</td></tr>';
        });
        $('#tbodySysUsers').html(html || '<tr><td colspan="8" class="text-center">Sin usuarios del sistema</td></tr>');
    });
}

function editarSysUser(id) {
    App.api('users', { action: 'obtener', id: id }, function(resp) {
        var u = resp.data;
        $('#sysUserId').val(u.id);
        $('#sysUserUsername').val(u.username);
        $('#sysUserEmail').val(u.email);
        $('#sysUserRole').val(u.role);
        $('#sysUserStatus').val(u.status);
        $('#sysUserPassword').val('');
        $('#modalSysUserTitle').text('Editar Usuario del Sistema');
        $('#sysStatusGroup').show();
        $('#modalSysUser').modal('show');
    });
}

function eliminarSysUser(id) {
    App.confirm('¿Desactivar este usuario? No podrá iniciar sesión.', function() {
        App.api('users', { action: 'eliminar', id: id }, function(resp) {
            cargarSysUsers();
            App.toast(resp.message, 'success');
        });
    });
}

/* ===== ASISTENCIA USERS ===== */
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

            var pass2 = u.contrasena || '';
            var passDisplay2 = pass2.startsWith('$2') || pass2.startsWith('$2y') || pass2.startsWith('$2a')
                ? '<code style="font-size:0.7rem;word-break:break-all;max-width:180px;display:inline-block">' + App.escapeHtml(pass2.substring(0, 30)) + '...</code>'
                : '<code>' + App.escapeHtml(pass2) + '</code>';

            html += '<tr>' +
                '<td>' + u.id + '</td>' +
                '<td>' + App.escapeHtml(u.usuario) + '</td>' +
                '<td>' + passDisplay2 + '</td>' +
                '<td>' + empleado + '</td>' +
                '<td>' + cedula + '</td>' +
                '<td>' + lbl + '</td>' +
                '<td>' + creado + '</td>' +
                '<td>' +
                '<button class="btn btn-sm btn-warning" onclick="editarAU(' + u.id + ')"><i class="material-icons" style="font-size:14px">edit</i> Editar</button> ' +
                '<button class="btn btn-sm btn-danger" onclick="eliminarAU(' + u.id + ')"><i class="material-icons" style="font-size:14px">delete</i> Eliminar</button>' +
                '</td></tr>';
        });
        $('#tbodyAU').html(html || '<tr><td colspan="8" class="text-center">Sin usuarios de asistencia</td></tr>');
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
