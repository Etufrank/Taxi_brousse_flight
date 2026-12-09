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
| Contexte choisi (gargote, papeterie, autre) | Taxi_Brousse |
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
| 6 | Première entité de bout en bout (clients) |  | 07/12 |
| 7 | Authentification et rôles | En cours |  |
| 8 | Maquettes et retours visuels | À faire | |
| 9 | Jalon de fin de séance | En cours | … |

---

## Étape 1 : Organisation du binôme

- [oui] Contexte et nom du projet choisis
- [oui] Dépôt Git partagé créé, les deux membres y ont accès
- [oui] `.gitignore` en place (au minimum `vendor/ et database.sqlite`)
- [oui] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [oui] PHP installé (version : PHP 8.3.6)
- [oui] Composer installé (version : Composer version 2.7.1)
- [oui] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [oui] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [oui] FlightPHP installé
- [oui] Une première route répond dans le navigateur
- [oui] Choix de départ : minimal / squelette (barrer la mention inutile)
- [oui] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Lorsqu'un utilisateur recherche un trajet sur un site de réservation de vols, son navigateur localise le serveur de la compagnie sur Internet et lui envoie sa demande, permettant au serveur de vérifier les disponibilités et les tarifs dans sa base de données.
Le serveur renvoie ensuite les résultats correspondants à travers le réseau jusqu'au navigateur, qui les décode pour afficher la liste des vols à l'écran. 
---

## Étape 4 : Cahier des charges et note de recherche

- [oui] Cahier des charges lu par les deux membres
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
- [non] Fichier `seed.sql` avec des données de démonstration
- [non] Base SQLite créée à partir des scripts
- [oui] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [non] | … | ETU 2 |
| Pagination | [non] | … | ETU 1 |
| Détail | [non] | … | ETU 2 |
| Page 404 pour un identifiant inexistant | [non] | … | ETU 1 |
| Formulaire de création avec validation côté serveur | [non] | … | ETU 2 |
| Modification | [non] | … | ETU 1 |
| Suppression avec confirmation | [non] | … | ETU 2 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [oui] | 7/12 | ETU 1 |
| Connexion avec mot de passe haché | [oui] | 7/12 | ETU 1 |
| Déconnexion | [oui] | 8/12 | ETU 1 et 2 |
| Protection des pages selon le rôle | [oui] | 8/12 | ETU 2 |
| Contrôle des droits sur chaque route | [non] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [non] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [oui] Messages de succès et d'erreur présents
- [non] État « liste vide » présent
- [non] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [oui] Dépôt Git propre, avec un historique de commits lisible
- [non] `README` expliquant comment installer et lancer le projet
- [oui] Base SQLite créée par script
- [non] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Creation page et affichage liste/login/logout/reset-password |
| Membre 2 | Securisation route,adaptation controlleur |

---

## Bilan du binôme

**Points réussis :** Connexion et erreurs 

**Difficultés principales du projet :** Les fonctionnalites a venir  

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** acces a la base, routes

**Points à reprendre avec l'enseignant :** tout ce qui m'eviterai d'aller voir l'IA
