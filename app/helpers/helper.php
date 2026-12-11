<?php

namespace app\helpers;

use Flight;

class helper
{
    public static function requireRole(int ...$allowedRoleIds): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            Flight::redirect('/login');
            exit;
        }

        if (!in_array((int) ($_SESSION['role_id'] ?? 0), $allowedRoleIds, true)) {
            Flight::response()->status(403);
            http_response_code(403);
            Flight::render('403');
            exit;
        }
    }

    public static function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf_token'];
    }

    public static function isValidCsrfToken(string $token): bool
    {
        return isset($_SESSION['csrf_token'])
            && hash_equals((string) $_SESSION['csrf_token'], $token);
    }
}