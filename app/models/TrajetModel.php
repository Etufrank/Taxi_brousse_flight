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
                t.statut
            FROM trajet t
            INNER JOIN ppt p ON t.id_ppt = p.id
            INNER JOIN lieu ld ON t.id_lieu_depart = ld.id
            INNER JOIN lieu la ON t.id_lieu_arrivee = la.id
            INNER JOIN vehicule v ON t.id_vehicule = v.id
            ORDER BY t.date_depart ASC, t.heure_depart ASC, t.id ASC
        ';

        $stmt = Flight::db()->runQuery($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}