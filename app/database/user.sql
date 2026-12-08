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
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (role_id) REFERENCES role(id)
);


 INSERT INTO utilisateur (role_id, nom, prenom, email, mot_de_passe_hash, actif) VALUES
    (1, 'Admin', 'User', 'admin@example.com', 'tsito', 1);
INSERT OR IGNORE INTO role (id, code, libelle) VALUES
    (1, 'admin', 'Administrateur'),
    (2, 'user', 'Utilisateur');


INSERT OR IGNORE INTO role (id, code, libelle) VALUES
    (3, 'visiteur', 'Visiteur'),
    (4, 'gestionnaire', 'Gestionnaire');
    