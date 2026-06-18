<?php

class LinkController extends BaseController
{
    public function run()
    {
        $action = $_GET['action'] ?? 'marcacion';

        // Start session for all actions
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check authentication for protected views
        if ($action !== 'marcacion') {
            if (empty($_SESSION['user_id'])) {
                header('Location: marcacion');
                exit;
            }
        }

        if ($action === 'marcacion') {
            require_once "app/template/template.php";
            return;
        }

        require_once "app/template/template.php";
    }

    public function renderContent()
    {
        $action = $_GET['action'] ?? 'marcacion';
        $userRole = $_SESSION['role'] ?? null;

        if ($action === 'marcacion') {
            include 'app/views/page/timeclock/timeclock.php';
            return;
        }

        $router = new Router();
        $result = $router->resolve($action, $userRole);

        if ($result['menu']) {
            include 'app/views/page/menu.php';
        }

        include $result['file'];
    }
}
