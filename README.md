# Taxi-Brousse FlightPHP

Application de réservation de trajets en taxi-brousse avec FlightPHP, PHP et SQLite.

## Prérequis

- PHP 8.2 ou supérieur avec `pdo_sqlite`
- Composer 2

## Installation et lancement

```bash
composer install
php -S 127.0.0.1:8000 -t public
```

Ouvrir `http://127.0.0.1:8000`.

La configuration locale se trouve dans `app/config/config.php`. Elle indique l'emplacement de la base SQLite. Ne pas publier de secrets ni de configuration locale.

## Initialiser une nouvelle base

Depuis la racine du dépôt, sur une base neuve :

```bash
sqlite3 app/database/database.sqlite < app/database/schema.sql
sqlite3 app/database/database.sqlite < app/database/seed.sql
```

Pour une base existante déjà utilisée, appliquer **une seule fois** la migration additive :

```bash
sqlite3 app/database/database.sqlite < app/database/migration_niveau3.sql
```

Cette migration conserve les lignes existantes et marque comme vérifiées les adresses des comptes actifs déjà présents. Faire une sauvegarde de la base avant toute migration de production.

## Comptes de démonstration

`seed.sql` crée les rôles administrateur, gestionnaire et client ainsi que des trajets. Les comptes fournis sont `admin@example.com`, `gestionnaire@example.com` et `client@example.com`; le mot de passe de démonstration est `password`. Ils sont vérifiés pour permettre la démonstration; changer immédiatement ce mot de passe hors environnement local.

## Vérification d'adresse et récupération du mot de passe

L'envoi est simulé en développement : les liens sont écrits dans `app/log/mail-outbox.log`, hors du dossier public, avec des permissions privées. Ce fichier est ignoré par Git. Il contient les liens actifs, donc ne pas le partager. L'application n'envoie pas de vrais emails.

Définir `APP_BASE_URL` si l'application n'est pas servie sur l'adresse locale par défaut, par exemple `APP_BASE_URL=https://exemple.test`. Les jetons sont aléatoires, hachés en base, expirent et ne peuvent être utilisés qu'une fois. L'envoi de production nécessite un transport email configuré et sécurisé.

## Fonctions sensibles

- La vérification de l'adresse est requise avant la connexion; une adresse modifiée reste en attente jusqu'à confirmation.
- Les demandes de renvoi et de réinitialisation sont limitées à trois par adresse sur quinze minutes.
- Le journal d'audit est réservé à l'administrateur : `/admin/journal`.
- Les réservations peuvent être annulées par l'administrateur ou le gestionnaire depuis `/admin/reservations`. Les transitions sont enregistrées dans l'historique et le journal d'audit.
