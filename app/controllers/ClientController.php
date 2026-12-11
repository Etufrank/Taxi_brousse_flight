<?php

namespace app\controllers;

use app\helpers\helper;
use app\models\ReservationModel;
use app\models\TrajetModel;
use app\models\UserModel;
use Flight;

class ClientController
{
    public static function accueil(): void
    {
        helper::requireRole(2, 4);

        $user = UserModel::findById((int)$_SESSION['user_id']);
        if (!$user || !(int) $user['actif'] || !in_array((int) $user['role_id'], [2, 4], true)) {
            $_SESSION = [];
            session_destroy();
            Flight::redirect('/login');
            return;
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
        $reservationMessage =$_SESSION['reservation_message'] ?? null;
        unset($_SESSION['reservation_message']);

        $reservations = ReservationModel::getByUserId((int) $user['id']);
        foreach ($reservations as &$reservation) {
            $reservation['historique_statuts'] = ReservationModel::getStatusHistory((int) $reservation['id']);
        }
        unset($reservation);

        Flight::render('clients/accueil', [
            'user' => $user,
            'trajets' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'reservations' => $reservations,
            'reservationMessage' => $reservationMessage,
        ]);
    }
}