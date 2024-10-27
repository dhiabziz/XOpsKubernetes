<?php

require_once __DIR__ . '/../app/init.php';

use app\core\Application;
use app\controllers\HomeController;
use app\controllers\AuthController;
use app\controllers\LowonganController;
use app\controllers\HistoryController;
use app\controllers\ProfileController;
use app\controllers\LamaranController;

if (!session_id()) {
    session_start();
};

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
$app->router->get('/search', HomeController::class, 'search');
$app->router->get('/login', AuthController::class, 'loginPage');
$app->router->post('/login', AuthController::class, 'login');
$app->router->get('/register', AuthController::class, 'registerPage');
$app->router->post('/register', AuthController::class, 'register');
$app->router->get('/logout', AuthController::class, 'logout');
$app->router->get('/lowongan/:id', LowonganController::class, 'index');
$app->router->get('/lowongan/:id/edit', LowonganController::class, 'editPage');
$app->router->post('/lowongan/:id/edit', LowonganController::class, 'edit');
$app->router->get('/lowongan/:id/delete', LowonganController::class, 'delete');
$app->router->get('/lowongan/create', LowonganController::class, 'createPage');
$app->router->post('/lowongan/create', LowonganController::class, 'create');
$app->router->get('/history', HistoryController::class, 'index');
$app->router->get('/profile', ProfileController::class, 'index');
$app->router->post('/profile', ProfileController::class, 'edit');
$app->router->get('/lowongan/:id/apply',  LamaranController::class, 'applyPage');
$app->router->post('/lowongan/:id/apply',  LamaranController::class, 'apply');
$app->router->get('/lowongan/:id/lamaran/:lamaranId',  LamaranController::class, 'index');
$app->router->get('/lowongan/:id/lamaran/:lamaranId/edit',  LamaranController::class, 'editPage');
$app->router->post('/lowongan/:id/lamaran/:lamaranId/edit',  LamaranController::class, 'edit');

$app->run();