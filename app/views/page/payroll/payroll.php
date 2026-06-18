<section class="content">
    <div class="container-fluid">
        <div class="block-header"><h2>Pagos</h2></div>
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Listado de Pagos</h2>
                        <button class="btn btn-success pull-right" id="btnNuevoPago">Nuevo Pago</button>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr><th>ID</th><th>Período</th><th>Pago</th><th>Total</th><th>Estado</th><th>Procesó</th><th>Acciones</th></tr>
                            </thead>
                            <tbody id="tbodyPagos"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalPago" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h4 class="modal-title">Nuevo Pago</h4></div>
            <div class="modal-body">
                <form id="formPago">
                    <div class="form-group">
                        <label>Inicio del Período</label>
                        <input type="date" class="form-control" name="period_start" id="nomStart" required>
                    </div>
                    <div class="form-group">
                        <label>Fin del Período</label>
                        <input type="date" class="form-control" name="period_end" id="nomEnd" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Pago</label>
                        <input type="date" class="form-control" name="payment_date" id="nomPayment" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarPago">Generar Pago</button>
            </div>
        </div>
    </div>
</div>

<script src="public/js/payroll.js"></script>
