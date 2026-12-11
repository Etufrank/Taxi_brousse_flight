PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    role_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    actif INTEGER NOT NULL DEFAULT 1,
    email_verified_at TEXT DEFAULT NULL,
    pending_email TEXT DEFAULT NULL,
    deleted_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (role_id) REFERENCES role(id)
);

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
    deleted_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS vehicule_place (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vehicule_id INTEGER NOT NULL,
    numero INTEGER NOT NULL CHECK (numero > 0),
    rangee INTEGER,
    colonne INTEGER,
    FOREIGN KEY (vehicule_id) REFERENCES vehicule(id) ON DELETE CASCADE,
    UNIQUE (vehicule_id, numero)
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
    deleted_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (id_ppt) REFERENCES ppt(id),
    FOREIGN KEY (id_lieu_depart) REFERENCES lieu(id),
    FOREIGN KEY (id_lieu_arrivee) REFERENCES lieu(id),
    FOREIGN KEY (id_vehicule) REFERENCES vehicule(id),
    CHECK (id_lieu_depart <> id_lieu_arrivee)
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

CREATE TABLE IF NOT EXISTS password_reset_token (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_password_reset_user
    ON password_reset_token (utilisateur_id, expires_at);

CREATE TABLE IF NOT EXISTS email_verification_token (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    email_to_verify TEXT NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_email_verification_user
    ON email_verification_token (utilisateur_id, expires_at);

CREATE UNIQUE INDEX IF NOT EXISTS uq_utilisateur_pending_email
    ON utilisateur (LOWER(pending_email))
    WHERE pending_email IS NOT NULL;

CREATE TABLE IF NOT EXISTS auth_request_limit (
    email_hash TEXT NOT NULL,
    action TEXT NOT NULL CHECK (action IN ('password_reset', 'email_verification')),
    window_started_at TEXT NOT NULL,
    request_count INTEGER NOT NULL DEFAULT 0 CHECK (request_count >= 0),
    PRIMARY KEY (email_hash, action)
);

CREATE TABLE IF NOT EXISTS audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    actor_user_id INTEGER DEFAULT NULL,
    action TEXT NOT NULL,
    target_type TEXT DEFAULT NULL,
    target_id INTEGER DEFAULT NULL,
    details TEXT DEFAULT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (actor_user_id) REFERENCES utilisateur(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_audit_log_created
    ON audit_log (created_at DESC, id DESC);

CREATE INDEX IF NOT EXISTS idx_audit_log_action
    ON audit_log (action, created_at DESC);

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