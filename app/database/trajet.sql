PRAGMA foreign_keys = ON;


CREATE TABLE IF NOT EXISTS lieu (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);


CREATE TABLE IF NOT EXISTS vehicule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    marque TEXT NOT NULL,
    numero_matricule TEXT NOT NULL UNIQUE,
    nombre_places INTEGER NOT NULL DEFAULT 16 CHECK (nombre_places > 0),
    actif INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);


CREATE TABLE IF NOT EXISTS ppt (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_lieu1 INTEGER NOT NULL,
    id_lieu2 INTEGER NOT NULL,
    distance_km INTEGER NOT NULL CHECK (distance_km > 0),
    prix_personne INTEGER NOT NULL CHECK (prix_personne >= 0),
    FOREIGN KEY (id_lieu1) REFERENCES lieu(id),
    FOREIGN KEY (id_lieu2) REFERENCES lieu(id),
    CHECK (id_lieu1 < id_lieu2),
    UNIQUE (id_lieu1, id_lieu2)
);


CREATE TABLE IF NOT EXISTS trajet (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_ppt INTEGER NOT NULL,
    id_lieu_depart INTEGER NOT NULL,
    id_lieu_arrivee INTEGER NOT NULL,
    id_vehicule INTEGER NOT NULL,
    date_depart TEXT NOT NULL,
    heure_depart TEXT NOT NULL, 
    statut TEXT NOT NULL DEFAULT 'programme' CHECK (statut IN ('programme', 'en_route', 'termine', 'annule')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (id_ppt) REFERENCES ppt(id),
    FOREIGN KEY (id_lieu_depart) REFERENCES lieu(id),
    FOREIGN KEY (id_lieu_arrivee) REFERENCES lieu(id),
    FOREIGN KEY (id_vehicule) REFERENCES vehicule(id),
    CHECK (id_lieu_depart <> id_lieu_arrivee)
);

INSERT OR IGNORE INTO lieu (id, libelle) VALUES
    (1, 'Antananarivo'),
    (2, 'Antsiranana'),
    (3, 'Fianarantsoa'),
    (4, 'Mahajanga'),
    (5, 'Toamasina'),
    (6, 'Toliara');

INSERT OR IGNORE INTO vehicule (id, marque, numero_matricule, nombre_places, actif) VALUES
    (1, 'Mercedes Sprinter', '1234 TBA', 16, 1),
    (2, 'Toyota HiAce',      '5678 TBB', 14, 1),
    (3, 'Volkswagen Crafter','9012 TBC', 18, 1),
    (4, 'Mazda Bongo',       '3456 TBD', 12, 1),
    (5, 'Mercedes Sprinter', '7890 TBE', 16, 1);


INSERT OR REPLACE INTO ppt (id, id_lieu1, id_lieu2, distance_km, prix_personne) VALUES
    (1,  1, 2, 1080, 110000), 
    (2,  1, 3,  410,  35000),
    (3,  1, 4,  570,  50000),
    (4,  1, 5,  350,  35000), 
    (5,  1, 6,  935,  85000), 

    (6,  2, 3, 1490, 140000), 
    (7,  2, 4,  840,  85000), 
    (8,  2, 5, 1430, 135000), 
    (9,  2, 6, 2015, 185000), 

    (10, 3, 4,  980,  85000),
    (11, 3, 5,  760,  70000),
    (12, 3, 6,  525,  48000), 

    
    (13, 4, 5,  920,  85000),
    (14, 4, 6, 1505, 135000),

    
    (15, 5, 6, 1285, 115000);


INSERT OR IGNORE INTO vehicule (id, marque, numero_matricule, nombre_places, actif) VALUES
    (1, 'Mercedes Sprinter', '1234 TBA', 16, 1),
    (2, 'Toyota HiAce',      '5678 TBB', 14, 1),
    (3, 'Volkswagen Crafter','9012 TBC', 18, 1),
    (4, 'Mazda Bongo',       '3456 TBD', 12, 1),
    (5, 'Mercedes Sprinter', '7890 TBE', 16, 1);

INSERT OR IGNORE INTO trajet (id, id_ppt, id_lieu_depart, id_lieu_arrivee, id_vehicule, date_depart, heure_depart, statut) VALUES
    (1,  4, 1, 5, 1, '2026-12-10', '06:30', 'programme'), -- Antananarivo -> Toamasina
    (2,  4, 5, 1, 1, '2026-12-11', '07:00', 'programme'), -- Toamasina -> Antananarivo
    (3,  2, 1, 3, 2, '2026-12-10', '07:30', 'en_route'),  -- Antananarivo -> Fianarantsoa
    (4,  3, 1, 4, 3, '2026-12-10', '16:00', 'programme'), -- Antananarivo -> Mahajanga
    (5,  5, 1, 6, 5, '2026-12-12', '05:30', 'programme'), -- Antananarivo -> Toliara
    (6, 12, 3, 6, 4, '2026-12-12', '08:00', 'programme'), -- Fianarantsoa -> Toliara
    (7,  7, 4, 2, 3, '2026-12-13', '06:00', 'programme'), -- Mahajanga -> Antsiranana
    (8,  1, 2, 1, 5, '2026-12-14', '05:00', 'annule');    -- Antsiranana -> Antananarivo