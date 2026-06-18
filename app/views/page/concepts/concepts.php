<section class="content">
    <div class="container-fluid">
        <div class="block-header"><h2>Conceptos de Pago</h2></div>
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Listado de Conceptos</h2>
                        <button class="btn btn-success pull-right" id="btnNuevoConcepto">Nuevo Concepto</button>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Cálculo</th><th>Valor</th><th>Estado</th><th>Acciones</th></tr>
                            </thead>
                            <tbody id="tbodyConceptos"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalConcepto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h4 class="modal-title" id="modalTitle">Nuevo Concepto</h4></div>
            <div class="modal-body">
                <form id="formConcepto">
                    <input type="hidden" name="id" id="conId">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" class="form-control" name="name" id="conName" required>
                    </div>
                    <div class="form-group">
                        <label>Tipo</label>
                        <select class="form-control" name="type" id="conType">
                            <option value="assignment">Asignación</option>
                            <option value="deduction">Deducción</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Cálculo</label>
                        <select class="form-control" name="calc_type" id="conCalcType">
                            <option value="fixed">Monto Fijo</option>
                            <option value="percentage">Porcentaje</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Valor</label>
                        <input type="number" step="0.01" class="form-control" name="value" id="conValue" required>
                    </div>
                    <div class="form-group" id="conStatusGroup" style="display:none">
                        <label>Estado</label>
                        <select class="form-control" name="status" id="conStatus">
                            <option value="active">Activo</option>
                            <option value="inactive">Inactivo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarConcepto">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script src="public/js/concepts.js"></script>
