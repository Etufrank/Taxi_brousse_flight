-- 1. Ouvrir la base de donnees SQLite depuis le terminal (en dehors de sqlite>)
sqlite3 app/database/database.sqlite

-- 2. Activer les cles etrangeres pour la session courante
PRAGMA foreign_keys = ON;

-- 3. Verifier si les cles etrangeres sont activees (1 = oui, 0 = non)
PRAGMA foreign_keys;

-- 4. Lister toutes les tables existantes dans la base
.tables

-- 5. Afficher la structure SQL exacte de creation des tables
.schema

-- 6. Afficher uniquement le schema d'une table precise
.schema utilisateur

-- 7. Afficher les colonnes, types et contraintes d'une table
PRAGMA table_info(utilisateur);

-- 8. Afficher les noms des colonnes dans les resultats SELECT
.headers on

-- 9. Formater l'affichage des resultats en colonnes alignees
.mode column

-- 10. Creer la table des roles si elle n'existe pas encore
CREATE TABLE IF NOT EXISTS role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- 11. Creer la table des utilisateurs avec cle etrangere vers role
CREATE TABLE IF NOT EXISTS utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    role_id INTEGER NOT NULL DEFAULT 2,
    actif INTEGER NOT NULL DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES role(id)
);

-- 12. Ajouter une nouvelle colonne a une table existante
ALTER TABLE utilisateur ADD COLUMN telephone VARCHAR(30);

-- 13. Inserer les roles de base sans erreur s'ils existent deja
INSERT OR IGNORE INTO role (id, nom) VALUES (1, 'admin'), (2, 'membre');

-- 14. Inserer un nouvel utilisateur dans la table utilisateur
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe_hash, role_id, actif)
VALUES ('Rakoto', 'Jean', 'jean@lalanabe.mg', '$2y$10$exempleHash', 2, 1);

-- 15. Lire tous les enregistrements de la table utilisateur
SELECT id, nom, prenom, email, role_id, actif, date_creation FROM utilisateur;

-- 16. Filtrer et trier les utilisateurs actifs par ordre alphabetique
SELECT id, nom, prenom, email FROM utilisateur WHERE actif = 1 ORDER BY nom ASC;

-- 17. Lire les utilisateurs avec le nom de leur role via une jointure
SELECT u.id, u.nom, u.prenom, u.email, r.nom AS role
FROM utilisateur u
JOIN role r ON u.role_id = r.id;

-- 18. Compter le nombre d'utilisateurs par role
SELECT role_id, COUNT(*) AS total FROM utilisateur GROUP BY role_id;

-- 19. Mettre a jour le role et le statut d'un utilisateur precis
UPDATE utilisateur SET role_id = 1, actif = 1 WHERE email = 'jean@lalanabe.mg';

-- 20. Supprimer un utilisateur specifique par son identifiant
DELETE FROM utilisateur WHERE id = 1;

-- 21. Vider completement une table et reinitialiser son compteur AUTOINCREMENT
DELETE FROM utilisateur;
DELETE FROM sqlite_sequence WHERE name = 'utilisateur';

-- 22. Executer un fichier contenant des requetes SQL dans la base
.read app/database/schema.sql

-- 23. Exporter toute la base de donnees vers un fichier texte SQL
.output app/database/dump.sql
.dump
.output stdout

-- 24. Creer une sauvegarde binaire propre de la base SQLite
.backup app/database/backup.sqlite

-- 25. Quitter proprement l'invite de commande SQLite
.quit