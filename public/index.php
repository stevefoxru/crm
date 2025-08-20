<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/bootstrap.php';

use App\Core\App;
use App\Core\Router;

$app = new App();
$router = new Router($app);
$router->dispatch($_SERVER['REQUEST_URI']);
