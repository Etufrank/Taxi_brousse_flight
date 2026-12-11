<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\AdminController;
use app\controllers\ClientController;
use app\controllers\ReservationController;
use app\controllers\TrajetController;
use app\helpers\helper;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

$router->group('', function (Router $router) {

    $router->get('/', [TrajetController::class, 'index']);

    $router->get('/clients/accueil', [ClientController::class, 'accueil']);
    $router->get('/reservation/@id:[0-9]+', [ReservationController::class, 'show']);
    $router->post('/reservations', [ReservationController::class, 'store']);

    $router->get('/admin/dashboard', function () {
        helper::requireRole(1);
        $db = Flight::db();

        $stats = [
            'utilisateurs' => (int) $db->fetchField('SELECT COUNT(*) FROM utilisateur WHERE actif = 1 AND deleted_at IS NULL'),
            'gestionnaires' => (int) $db->fetchField('SELECT COUNT(*) FROM utilisateur WHERE role_id = 4 AND actif = 1 AND deleted_at IS NULL'),
            'clients' => (int) $db->fetchField('SELECT COUNT(*) FROM utilisateur WHERE role_id = 2 AND actif = 1 AND deleted_at IS NULL'),
            'vehicules' => (int) $db->fetchField('SELECT COUNT(*) FROM vehicule WHERE actif = 1 AND deleted_at IS NULL'),
            'departs' => (int) $db->fetchField('SELECT COUNT(*) FROM trajet WHERE statut = \'programme\' AND deleted_at IS NULL'),
            'reservations' => (int) $db->fetchField('SELECT COUNT(*) FROM reservation WHERE date(created_at) = date(\'now\') AND statut = \'confirmee\' AND deleted_at IS NULL'),
        ];

        Flight::render('admin/dashboard', ['stats' => $stats]);
    });

    $router->get('/users', [AuthController::class, 'index']);
    $router->get('/admin/utilisateurs', [AuthController::class, 'index']);
    $router->post('/users', [AuthController::class, 'store']);
    $router->post('/users/@id:[0-9]+/update', [AuthController::class, 'update']);
    $router->post('/users/@id:[0-9]+/delete', [AuthController::class, 'destroy']);
    $router->get('/admin/journal', [AdminController::class, 'journal']);
    $router->get('/admin/reservations', [AdminController::class, 'reservations']);
    $router->get('/admin/reservations/@id:[0-9]+', [AdminController::class, 'reservation']);
    $router->post('/admin/reservations/@id:[0-9]+/status', [AdminController::class, 'changeReservationStatus']);

    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);

    $router->get('/register', [AuthController::class, 'showRegister']);
    $router->post('/register', [AuthController::class, 'register']);

    $router->group('/api', function () use ($router) {
        $router->get('/users', [ApiExampleController::class, 'getUsers']);
        $router->get('/users/@id:[0-9]+', [ApiExampleController::class, 'getUser']);
        $router->post('/users/@id:[0-9]+', [ApiExampleController::class, 'updateUser']);
    });

    $router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
    $router->post('/forgot-password', [AuthController::class, 'sendResetLink']);
    $router->get('/reset-password', [AuthController::class, 'showResetPassword']);
    $router->post('/reset-password', [AuthController::class, 'resetPassword']);
    $router->get('/verify-email', [AuthController::class, 'verifyEmail']);
    $router->post('/verify-email/resend', [AuthController::class, 'resendVerification']);

    $router->get('/logout', [AuthController::class, 'logout']);

    Flight::map('notFound', function () {
        Flight::response()->status(404);
        Flight::render('404', [
            'uri' => Flight::request()->url,
        ]);
    });

}, [SecurityHeadersMiddleware::class]);