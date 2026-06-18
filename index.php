<?php

date_default_timezone_set('America/Caracas');

require_once 'app/core/BaseController.php';
require_once 'app/core/Router.php';

// API requests — centralized dispatcher
if (isset($_GET['api'])) {
    require_once 'app/core/ApiDispatcher.php';
    ApiDispatcher::dispatch($_GET['api'], $_POST);
    exit;
}

// View requests — original MVC flow
require_once 'app/controllers/LinkController.php';
$mvc = new LinkController();
$mvc->run();
