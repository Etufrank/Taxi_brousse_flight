PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO role (id, code, libelle) VALUES
    (1, 'admin', 'Administrateur'),
    (2, 'user', 'Utilisateur'),
    (3, 'visiteur', 'Visiteur'),
    (4, 'gestionnaire', 'Gestionnaire');

INSERT OR IGNORE INTO utilisateur (id, role_id, nom, prenom, email, mot_de_passe_hash, actif, email_verified_at) VALUES
    (1, 1, 'Admin', 'User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, datetime('now')),
    (2, 4, 'Gestionnaire', 'Gare', 'gestionnaire@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, datetime('now')),
    (3, 2, 'Rakoto', 'Jean', 'client@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, datetime('now'));

INSERT OR IGNORE INTO lieu (id, libelle) VALUES
    (1, 'Antananarivo'),
    (2, 'Antsiranana'),
    (3, 'Fianarantsoa'),
    (4, 'Mahajanga'),
    (5, 'Toamasina'),
    (6, 'Toliara');

INSERT OR IGNORE INTO vehicule (id, marque, numero_matricule, nombre_places, actif) VALUES
    (1, 'Mercedes Sprinter', '1234 TBA', 16, 1),
    (2, 'Toyota HiAce', '5678 TBB', 14, 1),
    (3, 'Volkswagen Crafter', '9012 TBC', 18, 1),
    (4, 'Mazda Bongo', '3456 TBD', 12, 1),
    (5, 'Mercedes Sprinter', '7890 TBE', 16, 1);

WITH RECURSIVE numeros(numero) AS (
    SELECT 1
    UNION ALL
    SELECT numero + 1 FROM numeros WHERE numero < 100
)
INSERT OR IGNORE INTO vehicule_place (vehicule_id, numero)
SELECT v.id, n.numero
FROM vehicule v
JOIN numeros n ON n.numero <= v.nombre_places;

INSERT OR REPLACE INTO ppt (id, id_lieu1, id_lieu2, distance_km, prix_personne) VALUES
    (1, 1, 2, 1080, 110000),
    (2, 1, 3, 410, 35000),
    (3, 1, 4, 570, 50000),
    (4, 1, 5, 350, 35000),
    (5, 1, 6, 935, 85000),
    (6, 2, 3, 1490, 140000),
    (7, 2, 4, 840, 85000),
    (8, 2, 5, 1430, 135000),
    (9, 2, 6, 2015, 185000),
    (10, 3, 4, 980, 85000),
    (11, 3, 5, 760, 70000),
    (12, 3, 6, 525, 48000),
    (13, 4, 5, 920, 85000),
    (14, 4, 6, 1505, 135000),
    (15, 5, 6, 1285, 115000);

INSERT OR IGNORE INTO trajet (id, id_ppt, id_lieu_depart, id_lieu_arrivee, id_vehicule, date_depart, heure_depart, statut) VALUES
    (1, 4, 1, 5, 1, '2026-12-15', '06:30', 'programme'),
    (2, 4, 5, 1, 1, '2026-12-16', '07:00', 'programme'),
    (3, 2, 1, 3, 2, '2026-12-15', '07:30', 'en_route'),
    (4, 3, 1, 4, 3, '2026-12-15', '16:00', 'programme'),
    (5, 5, 1, 6, 5, '2026-12-17', '05:30', 'programme'),
    (6, 12, 3, 6, 4, '2026-12-17', '08:00', 'programme'),
    (7, 7, 4, 2, 3, '2026-12-18', '06:00', 'programme'),
    (8, 1, 2, 1, 5, '2026-12-19', '05:00', 'annule');