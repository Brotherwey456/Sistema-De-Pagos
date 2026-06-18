<?php
/**
 * Setup script for the Timeclock module (pagos_db).
 * 
 * Verifies that pagos_db has the required tables and data.
 * 
 * USAGE: Run once from browser or CLI
 *   http://localhost/templateSoftware/tools/setup_timeclock.php
 */

require_once dirname(__DIR__) . '/config/conex.php';

echo "<pre>";
echo "=== Timeclock Setup (pagos_db) ===\n\n";

try {
    $db = Conexion::conectarPagos();
    echo "[OK] Connected to pagos_db\n";

    // Verify required tables exist
    $tables = ['usuarios_asistencia', 'asistencia', 'empleados', 'usuarios', 'cargos', 'departamentos'];
    foreach ($tables as $table) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->fetch()) {
            echo "[OK] Table '$table' exists\n";
        } else {
            echo "[WARN] Table '$table' not found\n";
        }
    }

    // Check usuarios_asistencia has data
    $count = $db->query("SELECT COUNT(*) FROM usuarios_asistencia")->fetchColumn();
    echo "[OK] {$count} user(s) in usuarios_asistencia\n";

    // Check empleados has data
    $count = $db->query("SELECT COUNT(*) FROM empleados")->fetchColumn();
    echo "[OK] {$count} employee(s) in empleados\n";

    echo "\n=== Setup complete! ===\n";
    echo "Access the timeclock at:\n";
    echo "  http://localhost/templateSoftware/marcacion\n";
    echo "\nTest credentials (asistencia):\n";
    echo "  Usuario: 001-0000001-1\n";
    echo "  Contraseña: 123456\n";
    echo "\nTest credentials (pagos):\n";
    echo "  Usuario: admin\n";
    echo "  Contraseña: Thony19*\n";

} catch (Exception $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    exit(1);
}
