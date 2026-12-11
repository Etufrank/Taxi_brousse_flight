<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class TrajetModel
{
    public static function getAll(): array
    {
        $sql = '
            SELECT
                t.id,
                t.id_ppt,
                t.id_lieu_depart,
                t.id_lieu_arrivee,
                t.id_vehicule,
                ld.libelle AS lieu_depart,
                la.libelle AS lieu_arrivee,
                p.distance_km,
                p.prix_personne,
                v.marque AS vehicule_marque,
                v.numero_matricule,
                v.nombre_places,
                t.date_depart,
                t.heure_depart,
                t.statut,
                CASE
                    WHEN t.statut = \'programme\'
                     AND datetime(t.date_depart || \' \' || t.heure_depart) >= datetime(\'now\')
                    THEN 1 ELSE 0
                END AS reservable
            FROM trajet t
            INNER JOIN ppt p ON t.id_ppt = p.id
            INNER JOIN lieu ld ON t.id_lieu_depart = ld.id
            INNER JOIN lieu la ON t.id_lieu_arrivee = la.id
            INNER JOIN vehicule v ON t.id_vehicule = v.id
            WHERE t.deleted_at IS NULL AND v.deleted_at IS NULL
            ORDER BY t.date_depart ASC, t.heure_depart ASC, t.id ASC';

        $stmt = Flight::db()->runQuery($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(array $data): int
    {
        Flight::db()->runQuery(
            'INSERT INTO trajet (id_ppt, id_lieu_depart, id_lieu_arrivee, id_vehicule, date_depart, heure_depart, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $data['id_ppt'],
                $data['id_lieu_depart'],
                $data['id_lieu_arrivee'],
                $data['id_vehicule'],
                $data['date_depart'],
                $data['heure_depart'],
                $data['statut'] ?? 'programme',
            ]
        );

        return (int) Flight::db()->lastInsertId();
    }

    public static function terminer_course(int $id, string $statut = 'termine'): bool
    {
        $stmt = Flight::db()->runQuery(
            'UPDATE trajet SET statut = ? WHERE id = ? AND deleted_at IS NULL',
            [$statut, $id]
        );

        return $stmt->rowCount() > 0;
    }

    public static function softDelete(int $id): bool
    {
        $stmt = Flight::db()->runQuery(
            'UPDATE trajet SET deleted_at = datetime(\'now\') WHERE id = ? AND deleted_at IS NULL',
            [$id]
        );

        return $stmt->rowCount() > 0;
    }
}