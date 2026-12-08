<?php

namespace app\helpers;

use Flight;

class helper
{
    public static function requireRole(int $allowedRoleId): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            Flight::redirect('/login');
            exit;
        }

        if ((int) ($_SESSION['role_id'] ?? 0) !== $allowedRoleId) {
            Flight::response()->status(403);
            Flight::render('403');
            exit;
        }
    }
}