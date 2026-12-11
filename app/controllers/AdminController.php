<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\helper;
use app\models\AuditLogModel;
use app\models\ReservationModel;
use Flight;
use InvalidArgumentException;
use Throwable;

class AdminController
{
    public static function journal(): void
    {
        helper::requireRole(1);
        $query = Flight::request()->query;
        $filters = [
            'action' => (string) ($query->action ?? ''),
            'user_id' => (int) ($query->user_id ?? 0),
            'date_from' => (string) ($query->date_from ?? ''),
            'date_to' => (string) ($query->date_to ?? ''),
            'page' => (int) ($query->page ?? 1),
            'per_page' => 20,
        ];
        $result = AuditLogModel::paginate($filters);

        Flight::render('admin/journal', [
            'events' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'actions' => AuditLogModel::actions(),
        ]);
    }

    public static function reservations(): void
    {
        helper::requireRole(1, 4);
        $query = Flight::request()->query;
        $filters = [
            'status' => (string) ($query->status ?? ''),
            'user_id' => (int) ($query->user_id ?? 0),
            'date' => (string) ($query->date ?? ''),
            'page' => (int) ($query->page ?? 1),
            'per_page' => 20,
        ];
        $result = ReservationModel::paginateForAdmin($filters);

        Flight::render('admin/reservations', [
            'reservations' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function reservation(int $id): void
    {
        helper::requireRole(1, 4);
        $reservation = ReservationModel::findAdminDetail($id);
        if (!$reservation) {
            Flight::response()->status(404);
            Flight::render('404', ['uri' => Flight::request()->url]);
            return;
        }

        Flight::render('admin/reservation_detail', [
            'reservation' => $reservation,
            'history' => ReservationModel::getStatusHistory($id),
            'csrfToken' => helper::csrfToken(),
        ]);
    }

    public static function changeReservationStatus(int $id): void
    {
        helper::requireRole(1, 4);
        $request = Flight::request()->data;
        if (!helper::isValidCsrfToken((string) ($request->csrf_token ?? ''))) {
            Flight::response()->status(403);
            Flight::render('403');
            return;
        }

        try {
            ReservationModel::transitionStatus(
                $id,
                (string) ($request->statut ?? ''),
                (int) $_SESSION['user_id']
            );
            $_SESSION['admin_message'] = 'Le statut de la réservation a été modifié.';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_message'] = $exception->getMessage();
        } catch (Throwable $exception) {
            Flight::response()->status(500);
            throw $exception;
        }

        Flight::redirect('/admin/reservations/' . $id);
    }
}
