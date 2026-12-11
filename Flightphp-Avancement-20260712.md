# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Etufrank |
| ETU 1 (numéro étudiant du membre 1) | 4223 |
| Membre 2 (nom, prénom) | TsitoKely07 |
| ETU 2 (numéro étudiant du membre 2) | 4188 |
| Contexte choisi (gargote, papeterie, autre) | Taxi-Brousse |
| Nom du projet | Taxi_brousse_flight |
| Adresse du dépôt Git | https://github.com/Etufrank/Taxi_brousse_flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12 |
| 2 | Environnement installé | Terminé | 07/12 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 07/12 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12 |
| 6 | Première entité de bout en bout (clients) | En cours | |
| 7 | Authentification et rôles | Terminé (partiel) | 11/12/2026 |
| 8 | Maquettes et retours visuels | À faire | |
| 9 | Jalon de fin de séance | En cours | 11/12/2026 |

---

## Étape 1 : Organisation du binôme

- [oui] Contexte et nom du projet choisis
- [oui] Dépôt Git partagé créé, les deux membres y ont accès
- [oui] `.gitignore` contient les règles pour vendor et `app/database/database.sqlite`; toutefois, la base est déjà suivie par Git et doit être retirée de l'index
- [non] Règles de travail écrites (branches, messages de commit) : aucun document de règles retrouvé

**Répartition du travail pour cette étape :** L'historique Git contient des commits des deux comptes; il ne permet pas de confirmer l'accès actuel des deux membres ni les échanges hors dépôt.

**Difficultés rencontrées :** La base SQLite demeure suivie par Git malgré la règle d'exclusion. Les changements locaux du 11/12/2026 rendent le dépôt non propre à cette date.

---

## Étape 2 : Environnement

- [oui] PHP installé (version vérifiée le 11/12/2026 : PHP 8.2.35 CLI)
- [oui] Composer installé (version : Composer version 2.7.1)
- [oui] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [non] Environnement identique ou comparable chez les deux membres (versions du second environnement non vérifiées)

**Difficultés rencontrées et solutions trouvées :** La version PHP actuellement vérifiée est 8.2.35; l'ancienne mention 8.3.6 n'est pas confirmée pour l'environnement courant.

---

## Étape 3 : Premier « Hello » avec Flight

- [oui] FlightPHP installé
- [oui] Une route répond en HTTP (test local du 11/12/2026 : `/` et `/login` répondent en 200)
- [oui] Choix de départ : squelette FlightPHP structuré
- [non] Le rôle de chaque dossier ou fichier principal est compris (non vérifiable par le dépôt)

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
Le navigateur envoie une requête HTTP (GET ou POST) vers l'application FlightPHP, qui fait correspondre l'URL à une route et appelle le contrôleur associé.
Le contrôleur exécute la logique métier et interroge la base SQLite via PDO si nécessaire, puis demande à FlightPHP de préparer la vue.
Enfin, FlightPHP renvoie la réponse HTML générée au navigateur, qui l'affiche à l'utilisateur.
---

## Étape 4 : Cahier des charges et note de recherche

- [non] Cahier des charges lu par les deux membres (le dépôt ne permet pas de le confirmer)
- [oui] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [oui] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Gerer les vehicules | interdit | interdit | Autorise | Autorise |
| se connecter/login | autorise(connexion/deconnexion) | autorise(connexion/deconnexion) | autorise(connexion/deconnexion) | autorise(connexion/deconnexion) |
| Gerer les clients et reservation | interdit | interdit | Autorise | Autorise |
| Gerer les utilisateurs et leurs roles | interdit | interdit | Interdit | Autorise |
| Reserver une place et consulter ses reservations | interdit | Autorise | Autorise | Autorise |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Sécurité des mots de passe et sessions | Les mots de passe doivent être hachés avec password_hash() (algorithme PASSWORD_DEFAULT ou PASSWORD_BCRYPT) et vérifiés via password_verify(), jamais stockés en clair. Après connexion, l'identifiant et le rôle de l'utilisateur sont stockés en session PHP ($_SESSION), en régénérant l'ID de session pour limiter le risque de fixation de session | w3School |
| Routage FlightPHP et contrôle d'accès | FlightPHP associe chaque URL et méthode HTTP (GET, POST) à une fonction ou un contrôleur. Le contrôle des droits s'effectue avant l'exécution de l'action sensible en vérifiant la session et le rôle courant, afin de bloquer ou rediriger les accès non autorisés | Gemini |
|Requêtes préparées PDO et SQLite|Avec PDO et SQLite, toutes les requêtes recevant des données utilisateur doivent utiliser des paramètres préparés (prepare + execute) afin d'éviter l'injection SQL. Il est aussi conseillé d'activer le mode d'exception (PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION) et les clés étrangères SQLite (PRAGMA foreign_keys = ON;).|Gemini|
---

## Étape 5 : Modèle de données et base SQLite

- [oui] Attributs, types, clés et contraintes définis pour chaque entité
- [non] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [oui] Fichier `schema.sql` écrit
- [oui] Fichier `seed.sql` avec des données de démonstration
- [oui] Base SQLite recréable par les scripts (`schema.sql` puis `seed.sql`, testés en mémoire le 11/12/2026)
- [oui] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :** `role`, `utilisateur`, `lieu`, `vehicule`, `vehicule_place`, `ppt`, `trajet`, `reservation` et `reservation_place`. Les identifiants sont des clés primaires, les relations utilisent des clés étrangères, les sièges actifs sont uniques par trajet, et plusieurs tables ont un champ `deleted_at`.

**Difficultés rencontrées :** La base SQLite locale est suivie par Git; la recréation a été vérifiée sur une base en mémoire pour ne pas modifier la base de travail.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [non] | — | — |
| Pagination | [non] | — | — |
| Détail | [non] | — | — |
| Page 404 pour un identifiant inexistant | [non] | — | — |
| Formulaire de création avec validation côté serveur | [non] | — | — |
| Modification | [non] | — | — |
| Suppression avec confirmation | [non] | — | — |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Les pages sont rendues par FlightPHP, les contrôleurs vérifient les entrées et les modèles exécutent des requêtes préparées via PDO. La validation dédiée et les opérations CRUD de l'entité client restent à développer.

La page `/users` gère les comptes, pas une entité client dédiée; le parcours complet demandé (détail, création, modification et suppression de clients) n'est pas implémenté.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [oui] | 07/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [oui] | 07/12/2026 | ETU 1 |
| Déconnexion | [oui] | 08/12/2026 | ETU 1 et ETU 2 |
| Protection des pages selon le rôle | [oui] | 11/12/2026 | ETU 2 (commits de sécurisation); correction actuelle vérifiée dans le code |
| Contrôle des droits sur chaque route | [non] | — | — |
| Réinitialisation du mot de passe par email | [non] | 11/12/2026 | — |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :** Aucun test manuel de changement d'identifiant n'a été retrouvé. La protection de certaines routes existe, mais les routes API de démonstration restent sans contrôle de rôle; la couverture de toutes les routes n'est donc pas validée.

La réinitialisation est désactivée car aucun service d'envoi d'email n'est configuré; le lien de réinitialisation ne doit pas être affiché dans la réponse web.

---

## Étape 8 : Maquettes et retours visuels

- [non] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [oui] Messages de succès et d'erreur présents
- [oui] État « liste vide » présent (trajets, réservations et utilisateurs)
- [oui] Retour après réservation via messages de succès/erreur; aucun indicateur de chargement

**Décisions de design prises (couleurs, polices, composants) :** Styles centralisés dans `public/css/style.css`; quelques vues ont également des styles intégrés. Aucune maquette ni charte graphique formalisée n'a été retrouvée.

---

## Étape 9 : Jalon de fin de séance

- [non] Dépôt Git propre, avec un historique de commits lisible (historique présent, mais changements locaux non commités au 11/12/2026)
- [non] `README` expliquant comment installer et lancer le projet
- [oui] Base SQLite recréable par les scripts (`schema.sql` puis `seed.sql`, testés en mémoire le 11/12/2026)
- [non] Liste des clients affichée depuis la base

**Dernier commit de projet avant les changements locaux : `fc6bfd1` (11/12/2026, « mise a jour partie 1 et 2 »).**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | Non mesurée | Authentification initiale et pages de connexion/inscription | Contrôles de rôles et parcours client | Durées non consignées |
| 08/12/2026 | Non mesurée | Routes, pages d'accueil, rôles et premiers trajets | Réservation et tests | Durées non consignées |
| 09/12/2026 | Non mesurée | Réservation par sièges et espace client | Corrections, tests et finitions | Durées non consignées |
| 11/12/2026 | Non mesurée | Revue des couches; corrections; lint PHP; essais SQLite; rapports complétés | Tests manuels, parcours clients et finalisation de la documentation | Second environnement non vérifié |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1, Etufrank) | Selon les commits Git : modèles et routes des trajets (`6d5fe54`, `f8614dc`), schéma trajets (`9f08b42`), pages d'accueil et d'authentification (`6068ea3`, `28ae67f`), ajustements récents (`fc6bfd1`). |
| Membre 2 (ETU 2, TsitoKely07) | Selon les commits Git : protection des routes et rôles (`9e4b16f`, `8fa334e`), parcours client (`3138f3b`) et réservation par sièges (`524c7bb`). |

---

## Bilan du binôme

Les contributions sont attribuées d'après les auteurs des commits visibles; cela ne prouve pas le travail hors dépôt ni la compréhension individuelle.

**Points réussis :** Authentification avec mots de passe hachés, pages de trajets, réservation par sièges, base SQLite et séparation modèles/contrôleurs/vues.

**Difficultés principales du projet :** Gestion dédiée des clients absente; droits incomplets sur toutes les routes; tests manuels et documentation de lancement manquants; base SQLite suivie par Git.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Les routes GET affichent les pages et les routes POST traitent les formulaires. Les contrôleurs vérifient les données et les rôles; les modèles envoient des requêtes préparées via PDO et SQLite.

**Points à reprendre avec l'enseignant :** Organisation des tests automatisés, protection complète des routes, gestion des comptes clients et méthode de collaboration Git.
