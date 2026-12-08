<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\TrajetModel;
use Flight;

class TrajetController
{
    public static function index(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $role = $_SESSION['role'] ?? 'visiteur';
        $trajets = TrajetModel::getAll();

        Flight::render('accueil', [
            'trajets' => $trajets,
            'role' => $role,
        ]);
    }
}