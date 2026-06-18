<?php
$showPagosLogin = isset($_GET['pagos']);
$showRegistro = isset($_GET['registro']);
?>
<style>
section.content.timeclock-page {
    background: #0f172a !important;
    min-height: 100vh !important;
    margin-left: 0 !important;
    margin-top: 0 !important;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px !important;
}
.timeclock-page .container-fluid {
    max-width: 800px;
    width: 100%;
}
.timeclock-page .limiter {
    width: 100%;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.timeclock-page .login-box {
    width: 100%;
    max-width: 600px;
    padding: 20px;
}
.timeclock-page .login-box .card {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(20px);
    border: 2px solid rgba(255,255,255,0.2) !important;
    border-radius: var(--radius-xl) !important;
    box-shadow: 0 25px 50px rgba(0,0,0,0.25), 0 0 100px rgba(99,102,241,0.1) !important;
    overflow: visible;
}
.timeclock-page .login-box .card .body {
    padding: 50px 44px !important;
}
.timeclock-page .login-box .msg {
    font-size: var(--font-size-3xl);
    font-weight: 700;
    color: var(--slate-800);
    text-align: center;
    margin-bottom: 36px;
    letter-spacing: -0.02em;
    position: relative;
    padding-bottom: 20px;
}
.timeclock-page .login-box .msg::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-500), var(--accent-500));
    border-radius: var(--radius-full);
}
.timeclock-page .login-box .input-group {
    margin-bottom: 28px;
    width: 100%;
}
.timeclock-page .login-box .btn-block {
    width: 100%;
    padding: 16px 22px !important;
    font-size: var(--font-size-lg);
    font-weight: 700;
    letter-spacing: 0.02em;
    border-radius: var(--radius-md) !important;
    margin-top: 12px;
}
.timeclock-page .login-box .input-group-addon {
    background: var(--primary-50) !important;
    border: 2px solid var(--slate-200) !important;
    border-right: none !important;
    border-radius: var(--radius-sm) 0 0 var(--radius-sm) !important;
    color: var(--primary-500) !important;
    padding: 14px 18px !important;
}
.timeclock-page .login-box .input-group-addon i.material-icons {
    font-size: 28px !important;
}
.timeclock-page .login-box .form-line {
    border: none !important;
    padding: 0 !important;
    flex: 1;
}
.timeclock-page .login-box .form-line .form-control {
    border: 2px solid var(--slate-200) !important;
    border-radius: 0 var(--radius-sm) var(--radius-sm) 0 !important;
    border-left: none !important;
}
#tcLoginError, #tcRegError {
    display: none;
    margin-bottom: 16px;
    border-radius: var(--radius-sm);
}
.tc-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 24px 0;
    color: var(--slate-400);
    font-size: var(--font-size-sm);
}
.tc-divider::before, .tc-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--slate-200);
}
.tc-btn-row {
    display: flex;
    gap: 12px;
    justify-content: center;
}
.tc-btn-row .btn {
    flex: 1;
    justify-content: center;
    padding: 16px 20px !important;
    font-size: var(--font-size-base) !important;
}
/* Dashboard */
.timeclock-dashboard {
    text-align: center;
    width: 100%;
}
.tc-header {
    margin-bottom: 32px;
}
.tc-header h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 12px;
}
.tc-date {
    color: #94a3b8;
    font-size: 1.5rem;
    margin: 0 0 24px;
}
.tc-clock {
    font-size: 6rem;
    font-weight: 800;
    color: #818cf8;
    font-family: 'Inter', monospace;
    letter-spacing: 0.05em;
    text-shadow: 0 0 40px rgba(129,140,248,0.3);
}
.tc-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 40px;
}
.tc-card {
    background: rgba(255,255,255,0.08);
    border: 2px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 32px 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    user-select: none;
}
.tc-card:hover:not(.tc-done) {
    background: rgba(255,255,255,0.15);
    transform: translateY(-2px);
    border-color: rgba(129,140,248,0.4);
}
.tc-card.tc-done {
    background: rgba(16,185,129,0.1);
    border-color: rgba(16,185,129,0.3);
    cursor: default;
    opacity: 0.85;
}
.tc-card.tc-pending {
    animation: tcPulse 2s ease-in-out infinite;
}
@keyframes tcPulse {
    0%, 100% { border-color: rgba(251,191,36,0.2); }
    50% { border-color: rgba(251,191,36,0.6); }
}
.tc-card-icon {
    font-size: 48px;
    margin-bottom: 12px;
}
.tc-card-label {
    color: #fff;
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 12px;
}
.tc-card-time {
    color: #e2e8f0;
    font-size: 2rem;
    font-weight: 700;
    font-family: 'Inter', monospace;
    margin-bottom: 12px;
}
.tc-card.tc-done .tc-card-time {
    color: #34d399;
}
.tc-footer {
    text-align: center;
}
.tc-card .label {
    font-size: 0.75rem !important;
    padding: 3px 8px !important;
}
.tc-back-link {
    text-align: center;
    margin-top: 16px;
}
.tc-back-link a {
    color: var(--slate-400);
    text-decoration: none;
    font-size: var(--font-size-sm);
}
.tc-back-link a:hover {
    color: var(--slate-200);
}
/* Botón Pagos en esquina superior izquierda */
.btn-pagos-top {
    position: fixed !important;
    top: 16px;
    left: 16px;
    z-index: 9999;
    background: rgba(255,255,255,0.1) !important;
    color: rgba(255,255,255,0.6) !important;
    border: 1px solid rgba(255,255,255,0.15) !important;
    padding: 8px 14px !important;
    font-size: 0.9rem !important;
    border-radius: var(--radius-md) !important;
    text-decoration: none !important;
    backdrop-filter: blur(8px);
    transition: all var(--transition-base) !important;
}
.btn-pagos-top:hover {
    background: rgba(255,255,255,0.2) !important;
    color: #fff !important;
    border-color: rgba(255,255,255,0.3) !important;
}
/* Fondo cubre toda la pantalla */
section.content.timeclock-page {
    min-height: 100vh !important;
    height: auto !important;
}
.timeclock-page .limiter {
    min-height: 100vh !important;
    height: auto !important;
}
</style>

<section class="content timeclock-page">
    <div class="container-fluid">
        <?php if ($showPagosLogin): ?>
        <!-- ===== LOGIN PAGOS ===== -->
        <div class="limiter" style="background:transparent">
            <div class="login-page">
                <div class="login-box">
                    <div class="card">
                        <div class="body">
                            <form id="formPagosLogin" method="POST">
                                <div class="msg">Acceso a Pagos</div>
                                <div id="tcLoginError" class="alert alert-danger"></div>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="material-icons">person</i></span>
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="tcPagosUser" placeholder="Usuario" required autofocus>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="material-icons">lock</i></span>
                                    <div class="form-line">
                                        <input type="password" class="form-control" id="tcPagosPass" placeholder="Contraseña" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button class="btn btn-block bg-success waves-effect" type="button" id="btnPagosLogin">Ingresar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="marcacion" class="btn-pagos-top" style="background:rgba(255,255,255,0.08)!important;color:rgba(255,255,255,0.5)!important"><i class="material-icons" style="font-size:16px;vertical-align:middle">arrow_back</i> Asistencia</a>

        <?php elseif ($showRegistro): ?>
        <!-- ===== REGISTRO EMPLEADO (2 pasos) ===== -->
        <div class="limiter" style="background:transparent">
            <div class="login-page">
                <div class="login-box">
                    <div class="card">
                        <div class="body">
                            <!-- Paso 1: Validación de cédula -->
                            <div id="paso1">
                                <form id="formValidarCedula" method="POST">
                                    <div class="msg">Validar Identidad</div>
                                    <p style="text-align:center;color:var(--slate-500);margin-bottom:24px">Ingresa tu cédula para verificar que estás registrado en el sistema.</p>
                                    <div id="tcRegError" class="alert alert-danger"></div>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="material-icons">badge</i></span>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="regCedula" placeholder="Cédula de Identidad" required autofocus>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <button class="btn btn-block bg-primary waves-effect" type="button" id="btnValidarCedula">Validar Cédula</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Paso 2: Asignación de credenciales (oculto inicialmente) -->
                            <div id="paso2" style="display:none">
                                <form id="formCredenciales" method="POST">
                                    <div class="msg">Crear Credenciales</div>
                                    <p style="text-align:center;color:var(--slate-500);margin-bottom:24px">Cédula validada. Ahora crea tu usuario y contraseña de asistencia.</p>
                                    <div id="tcRegError2" class="alert alert-danger"></div>
                                    <div id="tcRegSuccess" class="alert alert-success" style="display:none"></div>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="material-icons">badge</i></span>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="regCedulaConfirm" readonly style="background:#f1f5f9">
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="material-icons">person</i></span>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="regNombreConfirm" readonly style="background:#f1f5f9">
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="material-icons">account_circle</i></span>
                                        <div class="form-line">
                                            <input type="text" class="form-control" id="regUsuario" placeholder="Nombre de usuario para asistencia" required>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="material-icons">lock</i></span>
                                        <div class="form-line">
                                            <input type="password" class="form-control" id="regPassword" placeholder="Contraseña" required>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="material-icons">lock_outline</i></span>
                                        <div class="form-line">
                                            <input type="password" class="form-control" id="regPasswordConfirm" placeholder="Confirmar contraseña" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <button class="btn btn-block bg-success waves-effect" type="button" id="btnGuardarCredenciales">Guardar Credenciales</button>
                                        </div>
                                    </div>
                                </form>
                                <div style="text-align:center;margin-top:12px">
                                    <a href="#" id="btnVolverPaso1" style="color:var(--slate-500);font-size:0.9rem">← Volver a validar otra cédula</a>
                                </div>
                            </div>

                            <div class="tc-btn-row" style="margin-top:16px">
                                <a href="marcacion" class="btn btn-default" style="flex:1;font-size:1.2rem;padding:14px"><i class="material-icons" style="vertical-align:middle">arrow_back</i> Volver a Asistencia</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- ===== LOGIN ASISTENCIA (PRINCIPAL) ===== -->
        <div class="limiter" style="background:transparent">
            <div class="login-page">
                <div class="login-box">
                    <div class="card">
                        <div class="body">
                            <form id="formTcLogin" method="POST">
                                <div class="msg">Marcación de Asistencia</div>
                                <div id="tcLoginError" class="alert alert-danger"></div>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="material-icons">person</i></span>
                                    <div class="form-line">
                                        <input type="text" class="form-control" id="tcCedula" placeholder="Cédula de Identidad" required autofocus>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="material-icons">lock</i></span>
                                    <div class="form-line">
                                        <input type="password" class="form-control" id="tcPassword" placeholder="Contraseña" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <button class="btn btn-block bg-success waves-effect" type="button" id="btnTcLogin">Ingresar</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Botón Pagos en la esquina superior izquierda -->
        <a href="marcacion?pagos=1" class="btn btn-pagos-top"><i class="material-icons" style="font-size:16px;vertical-align:middle">payments</i> Pagos</a>
        <?php endif; ?>
    </div>
</section>

<script>
var TC_MODE = <?= json_encode($showPagosLogin ? 'pagos' : ($showRegistro ? 'registro' : 'asistencia')) ?>;
</script>
<script src="public/js/timeclock.js"></script>
