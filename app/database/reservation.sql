PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS vehicule_place (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vehicule_id INTEGER NOT NULL,
    numero INTEGER NOT NULL CHECK (numero > 0),
    rangee INTEGER,
    colonne INTEGER,
    FOREIGN KEY (vehicule_id) REFERENCES vehicule(id) ON DELETE CASCADE,
    UNIQUE (vehicule_id, numero)
);

CREATE TABLE IF NOT EXISTS reservation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    trajet_id INTEGER NOT NULL,
    prix_unitaire INTEGER NOT NULL DEFAULT 0 CHECK (prix_unitaire >= 0),
    statut TEXT NOT NULL DEFAULT 'confirmee' CHECK (statut IN ('confirmee', 'annulee')),
    deleted_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id),
    FOREIGN KEY (trajet_id) REFERENCES trajet(id)
);

CREATE TABLE IF NOT EXISTS reservation_place (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reservation_id INTEGER NOT NULL,
    trajet_id INTEGER NOT NULL,
    vehicule_place_id INTEGER NOT NULL,
    prix_place INTEGER NOT NULL DEFAULT 0 CHECK (prix_place >= 0),
    statut TEXT NOT NULL DEFAULT 'confirmee' CHECK (statut IN ('confirmee', 'annulee')),
    FOREIGN KEY (reservation_id) REFERENCES reservation(id) ON DELETE CASCADE,
    FOREIGN KEY (trajet_id) REFERENCES trajet(id),
    FOREIGN KEY (vehicule_place_id) REFERENCES vehicule_place(id),
    UNIQUE (reservation_id, vehicule_place_id)
);

CREATE UNIQUE INDEX IF NOT EXISTS uq_reservation_place_active
    ON reservation_place (trajet_id, vehicule_place_id)
    WHERE statut = 'confirmee';

CREATE INDEX IF NOT EXISTS idx_reservation_utilisateur
    ON reservation (utilisateur_id, created_at);

CREATE TABLE IF NOT EXISTS reservation_status_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reservation_id INTEGER NOT NULL,
    old_status TEXT NOT NULL CHECK (old_status IN ('confirmee', 'annulee')),
    new_status TEXT NOT NULL CHECK (new_status IN ('confirmee', 'annulee')),
    changed_by INTEGER DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (reservation_id) REFERENCES reservation(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES utilisateur(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_reservation_status_history
    ON reservation_status_history (reservation_id, created_at, id);

-- Crée une place numérotée pour chaque place déclarée sur les véhicules existants.
WITH RECURSIVE numeros(numero) AS (
    SELECT 1
    UNION ALL
    SELECT numero + 1 FROM numeros WHERE numero < 100
)
INSERT OR IGNORE INTO vehicule_place (vehicule_id, numero)
SELECT v.id, n.numero
FROM vehicule v
JOIN numeros n ON n.numero <= v.nombre_places;
