$(document).ready(function() {
    var urlParams = new URLSearchParams(window.location.search);
    var pagoId = urlParams.get('pago_id');
    if (pagoId) {
        $('#filtroPago').val(pagoId);
        generarReporte();
    }

    $('#btnGenerarReporte').click(function() { generarReporte(); });
    $('#btnExportarCSV').click(function() { exportarCSV(); });
});

function generarReporte() {
    var pagoId = $('#filtroPago').val();
    
    App.api('payroll', { action: 'reporte', pago_id: pagoId }, function(resp) {
        var html = '', total = 0;
        $.each(resp.data, function(i, r) {
            total += parseFloat(r.concept_final_amount || 0);
            var typeLabel = r.concept_type === 'assignment' ? '<span class="label label-info">Asignación</span>' : '<span class="label label-danger">Deducción</span>';
            
            html += '<tr>' +
                '<td>' + App.escapeHtml(r.employee_name) + '</td>' +
                '<td>' + App.escapeHtml(r.cedula) + '</td>' +
                '<td>' + App.formatDate(r.period_start) + ' al ' + App.formatDate(r.period_end) + '</td>' +
                '<td>' + App.escapeHtml(r.concept_name) + '</td>' +
                '<td>' + typeLabel + '</td>' +
                '<td><strong>' + App.formatCurrency(r.concept_final_amount) + '</strong></td>' +
                '<td>' + App.escapeHtml(r.processed_by_username || '-') + '</td></tr>';
        });
        $('#tbodyReporte').html(html || '<tr><td colspan="7" class="text-center">Sin datos</td></tr>');
        $('#totalReporte').text('Total del Pago: ' + App.formatCurrency(total));
    });
    
    if (pagoId) {
        App.api('payroll', { action: 'attendance_report', pago_id: pagoId }, function(resp) {
            if (resp.data && resp.data.length > 0) {
                $('#attendanceReportContainer').show();
                var h = '';
                $.each(resp.data, function(i, a) {
                    h += '<tr><td>'+App.escapeHtml(a.employee_name)+'</td><td>'+App.escapeHtml(a.cedula)+'</td>' +
                         '<td>'+a.total_days+'</td><td>'+a.present_days+'</td><td>'+a.late_days+'</td>' +
                         '<td>'+a.absent_days+'</td><td>'+a.justified_days+'</td></tr>';
                });
                $('#tbodyAttendanceReport').html(h);
            } else {
                $('#attendanceReportContainer').hide();
            }
        });
    } else {
        $('#attendanceReportContainer').hide();
    }
}

function exportarCSV() {
    var csv = [];
    $('#tablaReporte thead tr th').each(function() { csv.push('"' + $(this).text() + '"'); });
    csv = [csv.join(',')];
    
    $('#tablaReporte tbody tr').each(function() {
        var row = [];
        $(this).find('td').each(function() { row.push('"' + $(this).text().trim() + '"'); });
        csv.push(row.join(','));
    });
    
    var blob = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'reporte_pago.csv';
    link.click();
}
