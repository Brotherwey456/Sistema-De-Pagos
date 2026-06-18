$(document).ready(function() {
    switch (TC_MODE) {
        case 'pagos':
            initPagosLogin();
            break;
        case 'registro':
            initRegistro();
            break;
        default:
            initAsistenciaLogin();
    }
});

/* ===== LOGIN ASISTENCIA ===== */
function initAsistenciaLogin() {
    $('#btnTcLogin').click(function() { tcLogin(); });
    $('#tcCedula, #tcPassword').keyup(function(e) {
        if (e.keyCode == 13) tcLogin();
    });
    $('#tcCedula').focus();
}

function tcLogin() {
    var usuario = $('#tcCedula').val().trim();
    var password = $('#tcPassword').val();
    mostrarError('tcLoginError', '', false);

    if (!usuario || !password) {
        mostrarError('tcLoginError', 'Llene todos los campos');
        return;
    }
    var $btn = $('#btnTcLogin');
    $btn.text('Ingresando...').prop('disabled', true);
    App.api('timeclock', { action: 'loginAsistencia', usuario: usuario, password: password },
        function(r) {
            if (r.bloqueado) {
                mostrarError('tcLoginError', r.message, false);
                App.toast(r.message, 'warning', 20000);
                $btn.text('Ingresar').prop('disabled', false);
                $('#tcPassword').val('').focus();
                return;
            }
            mostrarError('tcLoginError', r.message, true);
            if (r.done) {
                $btn.text('Completado').prop('disabled', true);
                $('#tcCedula').prop('disabled', true);
                $('#tcPassword').prop('disabled', true).val('');
            } else {
                $btn.text('Ingresar').prop('disabled', false);
                $('#tcPassword').val('').focus();
            }
            App.toast(r.message, 'success', 20000);
        },
        function(r) {
            mostrarError('tcLoginError', r.message || 'Error al iniciar sesión');
            App.toast(r.message || 'Error', 'error');
            $btn.text('Ingresar').prop('disabled', false);
            $('#tcPassword').val('').focus();
        }
    );
}

/* ===== LOGIN PAGOS ===== */
function initPagosLogin() {
    $('#btnPagosLogin').click(function() { pagosLogin(); });
    $('#tcPagosUser, #tcPagosPass').keyup(function(e) {
        if (e.keyCode == 13) pagosLogin();
    });
    $('#tcPagosUser').focus();
}

function pagosLogin() {
    var usuario = $('#tcPagosUser').val().trim();
    var password = $('#tcPagosPass').val();
    mostrarError('tcLoginError', '', false);

    if (!usuario || !password) {
        mostrarError('tcLoginError', 'Llene todos los campos');
        return;
    }
    var $btn = $('#btnPagosLogin');
    $btn.text('Ingresando...').prop('disabled', true);
    App.api('timeclock', { action: 'loginPagos', usuario: usuario, password: password },
        function(r) {
            App.toast('Bienvenido', 'success');
            setTimeout(function() { window.location.href = r.url || 'home'; }, 500);
        },
        function(r) {
            mostrarError('tcLoginError', r.message || 'Error al iniciar sesión');
            App.toast(r.message || 'Error', 'error');
            $btn.text('Ingresar').prop('disabled', false);
            $('#tcPagosPass').val('').focus();
        }
    );
}

/* ===== REGISTRO (2 pasos) ===== */
function initRegistro() {
    $('#btnValidarCedula').click(function() { validarCedula(); });
    $('#regCedula').keyup(function(e) {
        if (e.keyCode == 13) validarCedula();
    });
    $('#btnGuardarCredenciales').click(function() { guardarCredenciales(); });
    $('#regPasswordConfirm').keyup(function(e) {
        if (e.keyCode == 13) guardarCredenciales();
    });
    $('#btnVolverPaso1').click(function(e) {
        e.preventDefault();
        mostrarPaso1();
    });
    $('#regCedula').focus();
}

function validarCedula() {
    var cedula = $('#regCedula').val().trim();
    mostrarError('tcRegError', '', false);

    if (!cedula) {
        mostrarError('tcRegError', 'Ingrese su número de cédula');
        return;
    }

    var $btn = $('#btnValidarCedula');
    $btn.text('Validando...').prop('disabled', true);

    App.api('timeclock', { action: 'validarCedula', cedula: cedula },
        function(r) {
            $btn.text('Validar Cédula').prop('disabled', false);
            if (r.data) {
                mostrarPaso2(r.data);
            } else {
                mostrarError('tcRegError', r.message || 'Error');
            }
        },
        function(r) {
            mostrarError('tcRegError', r.message || 'Error al validar');
            $btn.text('Validar Cédula').prop('disabled', false);
        }
    );
}

function mostrarPaso2(data) {
    $('#paso1').hide();
    $('#tcRegError2').hide().text('');
    $('#tcRegSuccess').hide().text('');
    $('#regCedulaConfirm').val(data.cedula);
    $('#regNombreConfirm').val(data.nombre + ' ' + data.apellido);
    $('#regUsuario').val('').focus();
    $('#regPassword').val('');
    $('#regPasswordConfirm').val('');
    $('#paso2').show().data('empleado_id', data.empleado_id);
}

function mostrarPaso1() {
    $('#paso2').hide();
    $('#tcRegError').hide().text('');
    $('#paso1').show();
    $('#regCedula').val('').focus();
}

function guardarCredenciales() {
    var empleadoId = $('#paso2').data('empleado_id');
    var usuario = $('#regUsuario').val().trim();
    var password = $('#regPassword').val();
    var passwordConfirm = $('#regPasswordConfirm').val();
    $('#tcRegSuccess').hide().text('');
    mostrarError('tcRegError2', '', false);

    if (!usuario) {
        mostrarError('tcRegError2', 'Ingrese un nombre de usuario');
        return;
    }
    if (!password || password.length < 4) {
        mostrarError('tcRegError2', 'La contraseña debe tener al menos 4 caracteres');
        return;
    }
    if (password !== passwordConfirm) {
        mostrarError('tcRegError2', 'Las contraseñas no coinciden');
        return;
    }

    var $btn = $('#btnGuardarCredenciales');
    $btn.text('Guardando...').prop('disabled', true);

    App.api('timeclock', {
        action: 'guardarCredenciales',
        empleado_id: empleadoId,
        usuario: usuario,
        password: password,
        password_confirm: passwordConfirm
    },
        function(r) {
            $('#tcRegSuccess').text(r.message).show();
            $btn.text('Guardar Credenciales').prop('disabled', false);
            $('#regUsuario').val('');
            $('#regPassword').val('');
            $('#regPasswordConfirm').val('');
            App.toast(r.message, 'success');
        },
        function(r) {
            mostrarError('tcRegError2', r.message || 'Error al guardar');
            App.toast(r.message || 'Error', 'error');
            $btn.text('Guardar Credenciales').prop('disabled', false);
        }
    );
}

/* ===== UTILS ===== */
function mostrarError(containerId, msg, isSuccess) {
    var $el = $('#' + containerId);
    if (!msg) { $el.hide().text(''); return; }
    $el.removeClass('alert-success alert-danger');
    if (isSuccess) {
        $el.addClass('alert-success').text(msg).show();
    } else {
        $el.addClass('alert-danger').text(msg).show();
    }
}
