<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

class ReservationModel
{
    private static function database(): PDO
    {
        $db = Flight::db();
        $db->exec('PRAGMA foreign_keys = ON');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $db;
    }

    public static function findBookableTrip(int $tripId): ?array
    {
        $stmt = self::database()->runQuery(
            "SELECT
                t.id,
                t.id_vehicule,
                t.date_depart,
                t.heure_depart,
                t.statut,
                ld.libelle AS lieu_depart,
                la.libelle AS lieu_arrivee,
                p.prix_personne,
                v.marque AS vehicule_marque,
                v.numero_matricule,
                v.nombre_places
            FROM trajet t
            INNER JOIN lieu ld ON ld.id = t.id_lieu_depart
            INNER JOIN lieu la ON la.id = t.id_lieu_arrivee
            INNER JOIN ppt p ON p.id = t.id_ppt
            INNER JOIN vehicule v ON v.id = t.id_vehicule
            WHERE t.id = ?
              AND t.deleted_at IS NULL
              AND v.deleted_at IS NULL
              AND t.statut = 'programme'
              AND datetime(t.date_depart || ' ' || t.heure_depart) >= datetime('now')",
            [$tripId]
        );
        $trip = $stmt->fetch(PDO::FETCH_ASSOC);

        return $trip ?: null;
    }

    public static function getSeatsForTrip(int $tripId): array
    {
        $stmt = self::database()->runQuery(
            "SELECT
                vp.id,
                vp.numero,
                vp.rangee,
                vp.colonne,
                CASE WHEN rp.id IS NULL THEN 0 ELSE 1 END AS reserve
            FROM trajet t
            INNER JOIN vehicule_place vp ON vp.vehicule_id = t.id_vehicule
            LEFT JOIN reservation_place rp
                ON rp.trajet_id = t.id
                AND rp.vehicule_place_id = vp.id
                AND rp.statut = 'confirmee'
            WHERE t.id = ? AND t.deleted_at IS NULL
            ORDER BY vp.numero ASC",
            [$tripId]
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function createForUser(int $userId, int $tripId, array $seatIds): int
    {
        $seatIds = array_values(array_unique(array_filter(
            array_map('intval', $seatIds),
            static function (int $seatId): bool {
                return $seatId > 0;
            }
        )));

        if ($seatIds === []) {
            throw new InvalidArgumentException('Choisis au moins une place.');
        }

        $db = self::database();
        $db->beginTransaction();

        try {
            $tripStmt = $db->runQuery(
                "SELECT t.id, t.id_vehicule, p.prix_personne
                FROM trajet t
                INNER JOIN ppt p ON p.id = t.id_ppt
                WHERE t.id = ?
                  AND t.deleted_at IS NULL
                  AND t.statut = 'programme'
                  AND datetime(t.date_depart || ' ' || t.heure_depart) >= datetime('now')",
                [$tripId]
            );
            $trip = $tripStmt->fetch(PDO::FETCH_ASSOC);

            if (!$trip) {
                throw new RuntimeException('Ce trajet n’est plus disponible à la réservation.');
            }

            $prixUnitaire = (int) $trip['prix_personne'];

            $placeholders = implode(',', array_fill(0, count($seatIds), '?'));
            $params = array_merge([(int) $trip['id_vehicule']], $seatIds);
            $seatsStmt = $db->runQuery(
                "SELECT id
                FROM vehicule_place
                WHERE vehicule_id = ? AND id IN ($placeholders)",
                $params
            );
            $validSeatIds = array_map('intval', $seatsStmt->fetchAll(PDO::FETCH_COLUMN));

            if (count($validSeatIds) !== count($seatIds)) {
                throw new InvalidArgumentException('Une des places sélectionnées ne correspond pas à ce véhicule.');
            }

            $db->runQuery(
                'INSERT INTO reservation (utilisateur_id, trajet_id, prix_unitaire, statut) VALUES (?, ?, ?, ?)',
                [$userId, $tripId, $prixUnitaire, 'confirmee']
            );
            $reservationId = (int) $db->lastInsertId();

            foreach ($validSeatIds as $seatId) {
                $db->runQuery(
                    'INSERT INTO reservation_place (reservation_id, trajet_id, vehicule_place_id, prix_place, statut) VALUES (?, ?, ?, ?, ?)',
                    [$reservationId, $tripId, $seatId, $prixUnitaire, 'confirmee']
                );
            }

            $db->commit();

            return $reservationId;
        } catch (PDOException $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            if (strpos($exception->getMessage(), 'UNIQUE constraint failed') !== false) {
                throw new RuntimeException('Une place vient d’être réservée par un autre client. Actualise le plan et choisis une autre place.', 0, $exception);
            }

            throw $exception;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $exception;
        }
    }

    public static function getByUserId(int $userId): array
    {
        $stmt = self::database()->runQuery(
            "SELECT
                r.id,
                r.statut,
                r.prix_unitaire,
                r.created_at,
                t.date_depart,
                t.heure_depart,
                ld.libelle AS lieu_depart,
                la.libelle AS lieu_arrivee,
                COALESCE(NULLIF(r.prix_unitaire, 0), p.prix_personne) AS prix_personne,
                COUNT(rp.id) AS nombre_places,
                COALESCE(SUM(COALESCE(NULLIF(rp.prix_place, 0), r.prix_unitaire, p.prix_personne)), 0) AS montant_total,
                GROUP_CONCAT(vp.numero, ', ') AS places
            FROM reservation r
            INNER JOIN trajet t ON t.id = r.trajet_id
            INNER JOIN lieu ld ON ld.id = t.id_lieu_depart
            INNER JOIN lieu la ON la.id = t.id_lieu_arrivee
            INNER JOIN ppt p ON p.id = t.id_ppt
            LEFT JOIN reservation_place rp ON rp.reservation_id = r.id
            LEFT JOIN vehicule_place vp ON vp.id = rp.vehicule_place_id
            WHERE r.utilisateur_id = ? AND r.deleted_at IS NULL
            GROUP BY r.id
            ORDER BY r.created_at DESC, r.id DESC",
            [$userId]
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function transitionStatus(int $reservationId, string $newStatus, int $actorId): void
    {
        if ($newStatus !== 'annulee') {
            throw new InvalidArgumentException('Transition de réservation non autorisée.');
        }

        $db = self::database();
        $db->beginTransaction();

        try {
            $stmt = $db->runQuery(
                'SELECT statut FROM reservation WHERE id = ? AND deleted_at IS NULL',
                [$reservationId]
            );
            $oldStatus = $stmt->fetchColumn();
            if ($oldStatus !== 'confirmee') {
                throw new InvalidArgumentException('Seule une réservation confirmée peut être annulée.');
            }

            $updated = $db->runQuery(
                "UPDATE reservation SET statut = 'annulee' WHERE id = ? AND statut = 'confirmee'",
                [$reservationId]
            );
            if ($updated->rowCount() !== 1) {
                throw new RuntimeException('La réservation a changé entre-temps. Rechargez la page.');
            }

            $db->runQuery(
                "UPDATE reservation_place SET statut = 'annulee'
                 WHERE reservation_id = ? AND statut = 'confirmee'",
                [$reservationId]
            );
            $db->runQuery(
                'INSERT INTO reservation_status_history
                    (reservation_id, old_status, new_status, changed_by)
                 VALUES (?, ?, ?, ?)',
                [$reservationId, $oldStatus, $newStatus, $actorId]
            );
            AuditLogModel::record($actorId, 'reservation.status_changed', 'reservation', $reservationId, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]);
            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $exception;
        }
    }

    public static function getStatusHistory(int $reservationId): array
    {
        $stmt = self::database()->runQuery(
            'SELECT h.old_status, h.new_status, h.created_at, u.nom, u.prenom
             FROM reservation_status_history h
             LEFT JOIN utilisateur u ON u.id = h.changed_by
             WHERE h.reservation_id = ?
             ORDER BY h.created_at ASC, h.id ASC',
            [$reservationId]
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function paginateForAdmin(array $filters = []): array
    {
        $status = (string) ($filters['status'] ?? '');
        $userId = max(0, (int) ($filters['user_id'] ?? 0));
        $date = trim((string) ($filters['date'] ?? ''));
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = max(1, min(50, (int) ($filters['per_page'] ?? 20)));

        $where = ['r.deleted_at IS NULL'];
        $params = [];
        if (in_array($status, ['confirmee', 'annulee'], true)) {
            $where[] = 'r.statut = ?';
            $params[] = $status;
        }
        if ($userId > 0) {
            $where[] = 'r.utilisateur_id = ?';
            $params[] = $userId;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1) {
            $where[] = 'date(r.created_at) = date(?)';
            $params[] = $date;
        }

        $whereSql = implode(' AND ', $where);
        $total = (int) Flight::db()->fetchField(
            "SELECT COUNT(*) FROM reservation r WHERE $whereSql",
            $params
        );
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;
        $stmt = Flight::db()->runQuery(
            "SELECT r.id, r.statut, r.created_at, u.id AS utilisateur_id,
                    u.nom, u.prenom, u.email, t.date_depart, t.heure_depart,
                    ld.libelle AS lieu_depart, la.libelle AS lieu_arrivee
             FROM reservation r
             INNER JOIN utilisateur u ON u.id = r.utilisateur_id
             INNER JOIN trajet t ON t.id = r.trajet_id
             INNER JOIN lieu ld ON ld.id = t.id_lieu_depart
             INNER JOIN lieu la ON la.id = t.id_lieu_arrivee
             WHERE $whereSql
             ORDER BY r.created_at DESC, r.id DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    public static function findAdminDetail(int $reservationId): ?array
    {
        $stmt = self::database()->runQuery(
            "SELECT r.id, r.statut, r.prix_unitaire, r.created_at,
                    u.nom, u.prenom, u.email, t.date_depart, t.heure_depart,
                    ld.libelle AS lieu_depart, la.libelle AS lieu_arrivee,
                    COUNT(rp.id) AS nombre_places,
                    COALESCE(SUM(rp.prix_place), r.prix_unitaire) AS montant_total,
                    GROUP_CONCAT(vp.numero, ', ') AS places
             FROM reservation r
             INNER JOIN utilisateur u ON u.id = r.utilisateur_id
             INNER JOIN trajet t ON t.id = r.trajet_id
             INNER JOIN lieu ld ON ld.id = t.id_lieu_depart
             INNER JOIN lieu la ON la.id = t.id_lieu_arrivee
             LEFT JOIN reservation_place rp ON rp.reservation_id = r.id
             LEFT JOIN vehicule_place vp ON vp.id = rp.vehicule_place_id
             WHERE r.id = ? AND r.deleted_at IS NULL
             GROUP BY r.id",
            [$reservationId]
        );
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $reservation ?: null;
    }
}