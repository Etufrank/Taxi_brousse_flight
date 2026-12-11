<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class TrajetModel
{
    public static function getAll(array $filters = []): array
    {
        $q = trim((string) ($filters['q'] ?? ''));
        $statut = trim((string) ($filters['statut'] ?? ''));
        $date = trim((string) ($filters['date'] ?? ''));
        $sort = (string) ($filters['sort'] ?? 'date_depart');
        $dir = strtoupper((string) ($filters['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = max(1, min(50, (int) ($filters['per_page'] ?? 6)));

        $allowedSorts = [
            'date_depart' => 't.date_depart ' . $dir . ', t.heure_depart ' .$dir,
            'prix' => 'p.prix_personne ' . $dir,
            'depart' => 'ld.libelle ' . $dir,
            'arrivee' => 'la.libelle ' . $dir,
            'statut' => 't.statut ' . $dir,
        ];
        $orderBy = $allowedSorts[$sort] ?? ('t.date_depart ' . $dir . ', t.heure_depart ' .$dir);

        $where = ['t.deleted_at IS NULL', 'v.deleted_at IS NULL'];$params = [];

        if ($q !== '') {$where[] = '(LOWER(ld.libelle) LIKE ? OR LOWER(la.libelle) LIKE ? OR LOWER(v.marque) LIKE ? OR LOWER(v.numero_matricule) LIKE ?)';
            $like = '%' . strtolower($q) . '%';
            $params[] =$like;
            $params[] =$like;
            $params[] =$like;
            $params[] =$like;
        }

        if ($statut !== '' && in_array($statut, ['programme', 'en_route', 'termine', 'annule'], true)) {$where[] = 't.statut = ?';
            $params[] =$statut;
        }

        if ($date !== '') {$where[] = 't.date_depart = ?';
            $params[] =$date;
        }

        $whereSql = implode(' AND ',$where);

        $countSql = "
            SELECT COUNT(*)
            FROM trajet t
            INNER JOIN ppt p ON t.id_ppt = p.id
            INNER JOIN lieu ld ON t.id_lieu_depart = ld.id
            INNER JOIN lieu la ON t.id_lieu_arrivee = la.id
            INNER JOIN vehicule v ON t.id_vehicule = v.id
            WHERE $whereSql";
        $total = (int) Flight::db()->fetchField($countSql, $params);$totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);$offset = ($page - 1) *$perPage;

        $sql = "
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
                    WHEN t.statut = 'programme'
                     AND datetime(t.date_depart || ' ' || t.heure_depart) >= datetime('now')
                    THEN 1 ELSE 0
                END AS reservable
            FROM trajet t
            INNER JOIN ppt p ON t.id_ppt = p.id
            INNER JOIN lieu ld ON t.id_lieu_depart = ld.id
            INNER JOIN lieu la ON t.id_lieu_arrivee = la.id
            INNER JOIN vehicule v ON t.id_vehicule = v.id
            WHERE $whereSql
            ORDER BY $orderBy, t.id ASC
            LIMIT ? OFFSET ?";

        $stmt = Flight::db()->runQuery($sql, array_merge($params, [$perPage,$offset]));

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    public static function create(array $data): int
    {
        Flight::db()->runQuery(
            'INSERT INTO trajet (id_ppt, id_lieu_depart, id_lieu_arrivee, id_vehicule, date_depart, heure_depart, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $data['id_ppt'],
                $data['id_lieu_depart'],$data['id_lieu_arrivee'],
                $data['id_vehicule'],$data['date_depart'],
                $data['heure_depart'],$data['statut'] ?? 'programme',
            ]
        );

        return (int) Flight::db()->lastInsertId();
    }

    public static function terminer_course(int $id, string$statut = 'termine'): bool
    {
        $stmt = Flight::db()->runQuery(
            'UPDATE trajet SET statut = ? WHERE id = ? AND deleted_at IS NULL',
            [$statut,$id]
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