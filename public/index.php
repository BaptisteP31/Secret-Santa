<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Controller\PersonController;
use App\Controller\DrawController;

// minimal request parsing using native PHP globals
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// simple router
if (strpos($uri, '/persons') === 0) {
    $ctrl = new PersonController();
    if ($uri === '/persons' && $method === 'GET') {
        $ctrl->index($_REQUEST);
    } elseif ($uri === '/persons/add') {
        $ctrl->add($_REQUEST);
    } elseif ($uri === '/persons/delete' && $method === 'POST') {
        $ctrl->delete($_REQUEST);
    } else {
        http_response_code(404);
        echo 'Not found';
    }
} elseif (strpos($uri, '/draw') === 0) {
    $ctrl = new DrawController();
    if ($uri === '/draw' && $method === 'GET') {
        $ctrl->index($_REQUEST);
    } elseif ($uri === '/draw/run' && $method === 'POST') {
        $ctrl->run($_REQUEST);
    } else {
        http_response_code(404);
        echo 'Not found';
    }
} elseif (strpos($uri, '/exclusions') === 0) {
    // Manage exclusions UI
    require_once __DIR__ . '/../vendor/autoload.php';
    $ctrl = new App\Controller\ExclusionController();
    if ($uri === '/exclusions' && $method === 'GET') {
        $ctrl->index($_REQUEST);
    } elseif ($uri === '/exclusions/add' && $method === 'POST') {
        $ctrl->add($_REQUEST);
    } elseif ($uri === '/exclusions/delete' && $method === 'POST') {
        $ctrl->delete($_REQUEST);
    } else {
        http_response_code(404);
        echo 'Not found';
    }
} else {
    // home: redirect to persons
    header('Location: /persons');
}
