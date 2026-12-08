<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\ClientController;
use app\helpers\helper;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) {

    $router->get('/', function () {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $role = $_SESSION['role'] ?? 'visiteur';
        if ($role === 'visiteur') {
            Flight::render('accueil');
            return;
        }
        Flight::render('accueil');
    });

    $router->get('/clients/accueil', [ClientController::class, 'accueil']);

    $router->get('/admin/dashboard', function () {
		helper::requireRole(1);
        Flight::render('admin/dashboard');
    });

    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);

    $router->get('/register', [AuthController::class, 'showRegister']);
    $router->post('/register', [AuthController::class, 'register']);

    $router->group('/api', function () use ($router) {
        $router->get('/users', [ApiExampleController::class, 'getUsers']);
        $router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
        $router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
    });

    $router->get('/test-db', function () {
        $db = Flight::db();
        $roles = $db->fetchAll('SELECT * FROM role');
        Flight::json($roles);
    });

    $router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
    $router->post('/forgot-password', [AuthController::class, 'sendResetLink']);
    $router->get('/reset-password', [AuthController::class, 'showResetPassword']);
    $router->post('/reset-password', [AuthController::class, 'resetPassword']);


	$router->get('/logout', [AuthController::class, 'logout']);
    $router->get('/test-user', function () {
        $db = Flight::db();
        $roles = $db->fetchAll('SELECT * FROM utilisateur');
        Flight::json($roles);
    });

    Flight::map('notFound', function () {
        Flight::response()->status(404);
        Flight::render('404', [
            'uri' => Flight::request()->url,
        ]);
    });

}, [SecurityHeadersMiddleware::class]);