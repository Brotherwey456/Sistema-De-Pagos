<nav class="navbar">
    <div class="container-fluid">
        <div class="navbar-header">
            <a href="javascript:void(0);" class="bars"><i class="material-icons">menu</i></a>
            <a class="navbar-brand" href="home">Sistema de Pagos</a>
        </div>
    </div>
</nav>

<section>
    <aside id="leftsidebar" class="sidebar">
        <div class="user-info">
            <div class="info-container">
                <div class="name"><?= htmlspecialchars($_SESSION['username'] ?? '') ?></div>
                <div class="email"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></div>
            </div>
        </div>
        <div class="menu">
            <ul class="list">
                <li class="header">Navegación</li>
                <?php $role = $_SESSION['role'] ?? ''; ?>
                <li><a href="home"><i class="material-icons">home</i><span>Inicio</span></a></li>
                <?php if (in_array($role, ['admin', 'manager'])): ?>
                <li><a href="empleados"><i class="material-icons">badge</i><span>Empleados</span></a></li>
                <li><a href="conceptos"><i class="material-icons">list_alt</i><span>Conceptos</span></a></li>
                <?php endif; ?>
                <li><a href="asistencia"><i class="material-icons">calendar_today</i><span>Asistencia</span></a></li>
                <?php if (in_array($role, ['admin', 'manager'])): ?>
                <li><a href="pagos"><i class="material-icons">receipt</i><span>Pagos</span></a></li>
                <?php endif; ?>
                <?php if (in_array($role, ['admin', 'manager'])): ?>
                <li><a href="usuarios"><i class="material-icons">people</i><span>Usuarios</span></a></li>
                <?php endif; ?>

                <li><a href="reportes"><i class="material-icons">assessment</i><span>Reportes</span></a></li>
                <li><a href="#" id="btnSalir"><i class="material-icons">exit_to_app</i><span>Salir</span></a></li>
            </ul>
        </div>
        <div class="legal">
            <div class="copyright">&copy; Sistema de Pagos</div>
        </div>
    </aside>
</section>
<script src="public/js/menu.js"></script>
