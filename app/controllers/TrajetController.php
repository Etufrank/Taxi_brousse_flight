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

        $query = Flight::request()->query;
        $filters = [
            'q' => (string) ($query->q ?? ''),
            'statut' => (string) ($query->statut ?? ''),
            'date' => (string) ($query->date ?? ''),
            'sort' => (string) ($query->sort ?? 'date_depart'),
            'dir' => (string) ($query->dir ?? 'ASC'),
            'page' => (int) ($query->page ?? 1),
            'per_page' => 6,
        ];

        $result = TrajetModel::getAll($filters);

        Flight::render('accueil', [
            'trajets' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'role_id' => $_SESSION['role_id'] ?? null,
        ]);
    }
}