<?php

require_once __DIR__ . '/../app/init.php';

use app\core\Application;
use app\controllers\HomeController;
use app\controllers\AuthController;
use app\controllers\HistoryController;


if (!session_id()) {
    session_start();
};
use app\controllers\LowonganController;

$config = [
    'db' => [
        'username' => $_ENV['MYSQL_USER'],
        'password' => $_ENV['MYSQL_PASSWORD'],
        'rootPassword' => $_ENV['MYSQL_ROOT_PASSWORD'],
        'database' => $_ENV['MYSQL_DATABASE'],
        'port' => $_ENV['MYSQL_PORT'],
        'host' => $_ENV['MYSQL_HOST'],
    ]
];

$app = new Application($config, __DIR__);
$app->router->get('/', HomeController::class, 'index');
$app->router->get('/history', HistoryController::class, 'index');
$app->router->get('/search', HomeController::class, 'search');
$app->router->get('/login', AuthController::class, 'loginPage');
$app->router->post('/login', AuthController::class, 'login');
$app->router->get('/register', AuthController::class, 'registerPage');
$app->router->get('/lowongan/:id', LowonganController::class, 'index');

$app->run();