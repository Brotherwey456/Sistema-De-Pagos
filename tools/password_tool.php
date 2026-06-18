<?php
/**
 * Generador de hashes bcrypt para insertar directamente en la BD.
 * 
 * USO:
 *   http://localhost/templateSoftware/tools/password_tool.php?pass=MiPass123!
 * 
 * O sin parámetro, muestra un formulario simple.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Generar Hash de Contraseña</title>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<style>
body { font-family: monospace; margin: 40px; background: #f5f5f5; }
.card { background: #fff; padding: 30px; border-radius: 8px; max-width: 700px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
h2 { margin-top: 0; }
label { display: block; margin: 15px 0 5px; font-weight: bold; }
input[type=text], input[type=password] { width: 100%; padding: 10px; font-size: 16px; box-sizing: border-box; }
button { margin-top: 15px; padding: 10px 25px; font-size: 16px; cursor: pointer; background: #007bff; color: #fff; border: none; border-radius: 4px; }
button:hover { background: #0056b3; }
.output { margin-top: 20px; }
.output pre { background: #eee; padding: 15px; border-radius: 4px; overflow-x: auto; white-space: pre-wrap; word-break: break-all; }
.output .sql { background: #272822; color: #a6e22e; }
</style>
</head>
<body>
<div class="card">
    <h2><i class="material-icons" style="vertical-align:middle">lock</i> Generar Hash bcrypt</h2>
    <p>Genera el hash para copiar directo a la columna <code>password_hash</code> en phpMyAdmin.</p>
    <form method="get">
        <label>Contraseña:</label>
        <input type="text" name="pass" id="pass" placeholder="Ej: Admin123!" required autofocus>
        <button type="submit">Generar Hash</button>
    </form>

    <div class="output">
<?php
if (!empty($_GET['pass'])) {
    $pass = $_GET['pass'];
    // Sanitizar solo para display
    $pass_display = htmlspecialchars($pass, ENT_QUOTES, 'UTF-8');
    
    // Generar hash bcrypt
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $hash_escaped = htmlspecialchars($hash, ENT_QUOTES, 'UTF-8');
    
    echo "<h3>Resultado para: <strong>{$pass_display}</strong></h3>";
    
    echo "<p><strong>Hash generado:</strong></p>";
    echo "<pre>{$hash_escaped}</pre>";
    
    echo "<p><strong>SQL para phpMyAdmin (cambia el WHERE segun el usuario):</strong></p>";
    echo "<pre class=\"sql\">UPDATE users SET password_hash = '{$hash_escaped}' WHERE id = 1;</pre>";
    
    echo "<p><strong>O por username:</strong></p>";
    echo "<pre class=\"sql\">UPDATE users SET password_hash = '{$hash_escaped}' WHERE username = 'admin';</pre>";
    
    echo "<p style='color:#888;font-size:13px;'><em>Copia el SQL y pégalo en phpMyAdmin. La contraseña funcionará inmediatamente.</em></p>";
}
?>
    </div>
</div>
</body>
</html>
