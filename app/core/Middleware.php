<?php

/**
 * Centralized middleware for authentication and authorization.
 * Used by all API controllers to verify session and role access.
 */
class Middleware
{
    /**
     * Ensure user is authenticated. Returns user session data or sends 401.
     */
    public static function requireAuth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }

        return [
            'user_id'  => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? '',
            'role'     => $_SESSION['role'] ?? ''
        ];
    }

    /**
     * Ensure user has one of the allowed roles. Sends 403 if not.
     */
    public static function requireRole(array $allowedRoles)
    {
        $user = self::requireAuth();

        if (!in_array($user['role'], $allowedRoles)) {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'No tiene permisos para esta acción']);
            exit;
        }

        return $user;
    }
}
