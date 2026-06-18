<?php

/**
 * Centralized API dispatcher.
 * Routes all AJAX calls through a single entry point with auth and role checks.
 * 
 * URL pattern: index.php?api=module&action=actionName
 * Or via .htaccess: api/module (POST with action parameter)
 */

require_once __DIR__ . '/Middleware.php';
require_once __DIR__ . '/BaseController.php';

class ApiDispatcher
{
    /**
     * Module → [controller class, file path, allowed roles]
     */
    private static $modules = [
        'auth' => [
            'class' => 'AuthController',
            'file'  => 'app/controllers/AuthController.php',
            'roles' => ['*'] // Public access for login
        ],
        'users' => [
            'class' => 'UserController',
            'file'  => 'app/controllers/UserController.php',
            'roles' => ['admin']
        ],
        'employees' => [
            'class' => 'EmployeeController',
            'file'  => 'app/controllers/EmployeeController.php',
            'roles' => ['admin', 'manager']
        ],
        'concepts' => [
            'class' => 'ConceptController',
            'file'  => 'app/controllers/ConceptController.php',
            'roles' => ['admin', 'manager']
        ],
        'attendance' => [
            'class' => 'AttendanceController',
            'file'  => 'app/controllers/AttendanceController.php',
            'roles' => ['admin', 'manager']
        ],
        'attendance_users' => [
            'class' => 'AttendanceUserController',
            'file'  => 'app/controllers/AttendanceUserController.php',
            'roles' => ['admin', 'manager']
        ],
        'payroll' => [
            'class' => 'PayrollController',
            'file'  => 'app/controllers/PayrollController.php',
            'roles' => ['admin', 'manager']
        ],
        'timeclock' => [
            'class' => 'TimeclockController',
            'file'  => 'app/controllers/TimeclockController.php',
            'roles' => ['*']
        ],
    ];

    public static function dispatch($module, $data)
    {
        if (!isset(self::$modules[$module])) {
            header('Content-Type: application/json');
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Módulo no encontrado']);
            exit;
        }

        $config = self::$modules[$module];

        // Auth check (skip for public modules)
        if ($module !== 'auth' && $module !== 'timeclock') {
            Middleware::requireRole($config['roles']);
        }

        // Load and execute controller
        require_once $config['file'];
        $controller = new $config['class']();

        $action = $data['action'] ?? '';
        if (empty($action)) {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no especificada']);
            exit;
        }

        $controller->ejecutar($action, $data);
    }
}
