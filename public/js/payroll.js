$(document).ready(function() {
    listarPagos();
    
    $('#btnNuevoPago').click(function() {
        $('#formPago')[0].reset();
        
        var d = new Date();
        var m = d.getMonth() + 1;
        var y = d.getFullYear();
        var start = y + '-' + String(m).padStart(2, '0') + '-01';
        var end = new Date(y, m, 0).toISOString().split('T')[0];
        
        $('#nomStart').val(start);
        $('#nomEnd').val(end);
        $('#nomPayment').val(end);
        
        $('#modalPago').modal('show');
    });

    $('#btnGuardarPago').click(function() {
        var $btn = $(this);
        var originalText = $btn.text();
        $btn.text('Generando...').prop('disabled', true);
        
        App.api('payroll', {
            action: 'crear',
            period_start: $('#nomStart').val(),
            period_end: $('#nomEnd').val(),
            payment_date: $('#nomPayment').val()
        }, function(r) {
            $('#modalPago').modal('hide'); 
            listarPagos(); 
            App.toast(r.message, 'success');
            $btn.text(originalText).prop('disabled', false);
        }, function(r) {
            App.toast(r.message, 'error');
            $btn.text(originalText).prop('disabled', false);
        });
    });
});

function listarPagos() {
    App.api('payroll', { action: 'listar' }, function(r) {
        var h = '';
        $.each(r.data, function(i, n) {
            var lbl = App.statusBadge(n.status);
            h += '<tr><td>'+n.id+'</td><td>'+App.formatDate(n.period_start)+' al '+App.formatDate(n.period_end)+'</td><td>'+App.formatDate(n.payment_date)+'</td>' +
                '<td><strong>'+App.formatCurrency(n.total_amount)+'</strong></td><td>'+lbl+'</td>' +
                '<td>'+App.escapeHtml(n.processed_by_name||'-')+'</td>' +
                '<td>'+
                (n.status=='draft' ? '<button class="btn btn-sm btn-info" onclick="procesarPago('+n.id+')"><i class="material-icons" style="font-size:14px">check_circle</i> Procesar</button> ' : '') +
                '<button class="btn btn-sm btn-default" onclick="verReporte('+n.id+')"><i class="material-icons" style="font-size:14px">assignment</i> Reporte</button> ' +
                '<button class="btn btn-sm btn-danger" onclick="eliminarPago('+n.id+')"><i class="material-icons" style="font-size:14px">delete</i></button></td></tr>';
        });
        $('#tbodyPagos').html(h || '<tr><td colspan="7" class="text-center">Sin pagos</td></tr>');
    });
}

function procesarPago(id) {
    App.confirm('¿Procesar este pago? Ya no se podrá modificar ni recalcular.', function() {
        App.api('payroll', { action: 'procesar', id: id }, function(r) {
            listarPagos(); 
            App.toast(r.message, 'success');
        });
    });
}

function eliminarPago(id) {
    App.confirm('¿Eliminar este pago y todos sus detalles?', function() {
        App.api('payroll', { action: 'eliminar', id: id }, function(r) {
            listarPagos(); 
            App.toast(r.message, 'success');
        });
    });
}

function verReporte(id) {
    window.location.href = 'index.php?action=reportes&pago_id=' + id;
}
