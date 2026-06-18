<?php

return [
    'home' => [
        'vista' => 'home.php',
        'menu'  => true,
        'roles' => ['*']
    ],
    'usuarios' => [
        'vista' => 'usuarios/usuarios.php',
        'menu'  => true,
        'roles' => ['admin', 'manager']
    ],
    'empleados' => [
        'vista' => 'employees/employees.php',
        'menu'  => true,
        'roles' => ['admin', 'manager']
    ],
    'conceptos' => [
        'vista' => 'concepts/concepts.php',
        'menu'  => true,
        'roles' => ['admin', 'manager']
    ],
    'asistencia' => [
        'vista' => 'attendance/attendance.php',
        'menu'  => true,
        'roles' => ['admin', 'manager']
    ],
    'pagos' => [
        'vista' => 'payroll/payroll.php',
        'menu'  => true,
        'roles' => ['admin', 'manager']
    ],
    'reportes' => [
        'vista' => 'reportes/reportes.php',
        'menu'  => true,
        'roles' => ['admin', 'manager', 'analyst']
    ],
    'marcacion' => [
        'vista' => 'timeclock/timeclock.php',
        'menu'  => false,
        'roles' => ['*']
    ],
];
