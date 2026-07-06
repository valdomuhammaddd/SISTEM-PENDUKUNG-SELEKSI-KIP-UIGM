<?php

declare(strict_types=1);

use App\Core\App;
use App\Core\Router;
use App\Core\Session;

require dirname(__DIR__) . '/app/Core/App.php';
require dirname(__DIR__) . '/app/Core/Database.php';
require dirname(__DIR__) . '/app/Core/Router.php';
require dirname(__DIR__) . '/app/Core/Session.php';
require dirname(__DIR__) . '/app/Core/Controller.php';

App::boot();
Session::start();

$router = new Router();
require dirname(__DIR__) . '/app/routes/web.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri    = $_SERVER['REQUEST_URI'] ?? '/';

if (isset($_GET['url']) && is_string($_GET['url'])) {
    $uri = '/' . ltrim($_GET['url'], '/');
}

$router->dispatch($method, $uri);
