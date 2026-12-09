<?php

namespace app\controllers;

use app\helpers\helper;
use app\models\TrajetModel;
use app\models\UserModel;
use Flight;

class ClientController
{
    public static function accueil(): void
    {
        helper::requireRole(2);

        $user = UserModel::findById((int) $_SESSION['user_id']);
        if (!$user || !(int) $user['actif'] || (int) $user['role_id'] !== 2) {
            $_SESSION = [];
            session_destroy();
            Flight::redirect('/login');
            return;
        }

        Flight::render('clients/accueil', [
            'user' => $user,
            'trajets' => TrajetModel::getAll(),
        ]);
    }
}
