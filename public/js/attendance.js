$(document).ready(function() {
    $('#filtroStart').val(App.firstOfMonth());
    $('#filtroEnd').val(App.today());

    $('#btnFiltrar').click(function() {
        cargarAsistencia();
        cargarResumen();
    });

    cargarBloqueados();
    cargarAsistencia();
    cargarResumen();
});

/* ===== BLOQUEADOS ===== */
function cargarBloqueados() {
    App.api('attendance', { action: 'listarBloqueados' }, function(r) {
        var data = r.data || [];
        var h = '';
        $.each(data, function(i, item) {
            h += '<tr>';
            h += '<td>' + App.escapeHtml(item.cedula) + '</td>';
            h += '<td>' + App.escapeHtml(item.nombre + ' ' + item.apellido) + '</td>';
            h += '<td>' + App.escapeHtml(item.usuario) + '</td>';
            h += '<td><button class="btn btn-success btn-sm" onclick="desbloquear(' + item.asistencia_id + ')"><i class="material-icons" style="font-size:16px;vertical-align:middle">lock_open</i> Desbloquear</button></td>';
            h += '</tr>';
        });
        $('#tbodyBloqueados').html(h || '<tr><td colspan="4" class="text-center text-muted">Sin usuarios bloqueados</td></tr>');
    });
}

function desbloquear(asistenciaId) {
    App.api('attendance', { action: 'desbloquear', asistencia_id: asistenciaId },
        function(r) {
            App.toast(r.message, 'success');
            $('#bloqueadosMsg').removeClass('alert-danger alert-success').addClass('alert-success').text(r.message).show();
            cargarBloqueados();
        },
        function(r) {
            App.toast(r.message || 'Error', 'error');
            $('#bloqueadosMsg').removeClass('alert-danger alert-success').addClass('alert-danger').text(r.message || 'Error').show();
        }
    );
}

/* ===== ASISTENCIA ===== */
function cargarAsistencia() {
    App.api('attendance', {
        action: 'listar',
        start: $('#filtroStart').val(),
        end: $('#filtroEnd').val()
    }, function(r) {
        var h = '';
        $.each(r.data, function(i, a) {
            var lbl = App.statusBadge(mapEstado(a.estado));
            h += '<tr><td>' + App.escapeHtml(a.nombre + ' ' + a.apellido) + '</td>' +
                '<td>' + App.escapeHtml(a.cedula) + '</td>' +
                '<td>' + App.formatDate(a.fecha) + '</td>' +
                '<td>' + (a.hora_entrada || '-') + '</td>' +
                '<td>' + (a.hora_entrada_almuerzo || '-') + '</td>' +
                '<td>' + (a.hora_salida_almuerzo || '-') + '</td>' +
                '<td>' + (a.hora_salida || '-') + '</td>' +
                '<td>' + lbl + '</td></tr>';
        });
        $('#tbodyAsistencia').html(h || '<tr><td colspan="8" class="text-center">Sin registros</td></tr>');
    });
}

function cargarResumen() {
    App.api('attendance', {
        action: 'resumen',
        start: $('#filtroStart').val(),
        end: $('#filtroEnd').val()
    }, function(r) {
        var h = '';
        $.each(r.data, function(i, s) {
            h += '<tr><td>' + App.escapeHtml(s.nombre + ' ' + s.apellido) + '</td>' +
                '<td>' + s.total_dias + '</td>' +
                '<td>' + s.presentes + '</td>' +
                '<td>' + s.tardanzas + '</td>' +
                '<td>' + s.ausencias + '</td>' +
                '<td>' + s.justificados + '</td></tr>';
        });
        $('#tbodyResumen').html(h || '<tr><td colspan="6" class="text-center">Sin datos</td></tr>');
    });
}

function mapEstado(estado) {
    var map = { 'presente': 'present', 'tarde': 'late', 'ausente': 'absent', 'permiso': 'justified', 'vacaciones': 'justified' };
    return map[estado] || estado;
}
