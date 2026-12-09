<?php

namespace app\controllers;

use app\helpers\helper;
use app\models\ReservationModel;
use Flight;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ReservationController
{
    private static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    private static function ensureCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf_token'];
    }

    public static function show(int $tripId): void
    {
        self::startSession();

        if (empty($_SESSION['user_id'])) {
            $_SESSION['trajet_en_attente'] = $tripId;
            Flight::redirect('/login');
            return;
        }

        helper::requireRole(2);
        self::renderSelection($tripId);
    }

    public static function store(): void
    {
        self::startSession();
        helper::requireRole(2);

        $request = Flight::request()->data;
        $tripId = (int) ($request->trajet_id ?? 0);
        $token = (string) ($request->csrf_token ?? '');
        $seatIds = $request->places ?? [];

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals((string) $_SESSION['csrf_token'], $token)
        ) {
            self::renderSelection($tripId, 'Le formulaire a expiré. Vérifie les places et réessaie.');
            return;
        }

        if (!is_array($seatIds)) {
            $seatIds = [];
        }

        try {
            ReservationModel::createForUser((int) $_SESSION['user_id'], $tripId, $seatIds);
            $_SESSION['reservation_message'] = 'Votre réservation a été confirmée.';
            unset($_SESSION['trajet_en_attente']);
            Flight::redirect('/clients/accueil');
            return;
        } catch (InvalidArgumentException | RuntimeException $exception) {
            self::renderSelection($tripId, $exception->getMessage());
            return;
        } catch (Throwable $exception) {
            self::renderSelection($tripId, 'La réservation n’a pas pu être enregistrée. Recharge le plan et réessaie.');
        }
    }

    private static function renderSelection(int $tripId, ?string $error = null): void
    {
        $trip = ReservationModel::findBookableTrip($tripId);
        $seats = $trip ? ReservationModel::getSeatsForTrip($tripId) : [];

        if (!$trip && $error === null) {
            $error = 'Ce trajet n’est plus disponible à la réservation.';
        } elseif ($trip && $seats === [] && $error === null) {
            $error = 'Aucun siège n’est configuré pour le véhicule de ce trajet.';
        }

        Flight::render('clients/reservation', [
            'trip' => $trip,
            'seats' => $seats,
            'csrfToken' => self::ensureCsrfToken(),
            'error' => $error,
        ]);
    }
}
