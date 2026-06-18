$(document).ready(function() {
    listarConceptos();
    
    $('#btnNuevoConcepto').click(function() {
        $('#formConcepto')[0].reset();
        $('#conId').val(''); 
        $('#conStatusGroup').hide();
        $('#modalTitle').text('Nuevo Concepto');
        $('#modalConcepto').modal('show');
    });

    $('#btnGuardarConcepto').click(function() {
        var id = $('#conId').val();
        App.api('concepts', {
            action: id ? 'editar' : 'crear',
            id: id, 
            name: $('#conName').val(), 
            type: $('#conType').val(),
            calc_type: $('#conCalcType').val(), 
            value: $('#conValue').val(),
            status: $('#conStatus').val()
        }, function(r) {
            $('#modalConcepto').modal('hide'); 
            listarConceptos(); 
            App.toast(r.message, 'success');
        });
    });
});

function listarConceptos() {
    App.api('concepts', { action: 'listar' }, function(r) {
        var h = '';
        $.each(r.data, function(i, c) {
            var lbl = App.statusBadge(c.status);
            var typeLabel = c.type === 'assignment' ? '<span class="label label-info">Asignación</span>' : '<span class="label label-danger">Deducción</span>';
            var calcLabel = c.calc_type === 'fixed' ? 'Monto Fijo' : 'Porcentaje';
            var valFormat = c.calc_type === 'fixed' ? App.formatCurrency(c.value) : parseFloat(c.value).toFixed(2) + ' %';
            
            h += '<tr><td>'+c.id+'</td><td>'+App.escapeHtml(c.name)+'</td><td>'+typeLabel+'</td><td>'+calcLabel+'</td><td>'+valFormat+'</td><td>'+lbl+'</td>' +
                '<td><button class="btn btn-sm btn-warning" onclick="editarConcepto('+c.id+')"><i class="material-icons" style="font-size:14px">edit</i> Editar</button> ' +
                '<button class="btn btn-sm btn-danger" onclick="eliminarConcepto('+c.id+')"><i class="material-icons" style="font-size:14px">delete</i> Eliminar</button></td></tr>';
        });
        $('#tbodyConceptos').html(h || '<tr><td colspan="7" class="text-center">Sin registros</td></tr>');
    });
}

function editarConcepto(id) {
    App.api('concepts', { action: 'obtener', id: id }, function(r) {
        var c = r.data;
        $('#conId').val(c.id); 
        $('#conName').val(c.name); 
        $('#conType').val(c.type);
        $('#conCalcType').val(c.calc_type); 
        $('#conValue').val(c.value); 
        $('#conStatus').val(c.status);
        $('#modalTitle').text('Editar Concepto'); 
        $('#conStatusGroup').show();
        $('#modalConcepto').modal('show');
    });
}

function eliminarConcepto(id) {
    App.confirm('¿Eliminar este concepto?', function() {
        App.api('concepts', { action: 'eliminar', id: id }, function(r) {
            listarConceptos(); 
            App.toast(r.message, 'success');
        });
    });
}
