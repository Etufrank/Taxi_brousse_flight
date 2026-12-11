# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Etufrank |
| ETU 1 (numéro étudiant du membre 1) | ETU004223 |
| Membre 2 (user git) | TsitoKely07 |
| ETU 2 (numéro étudiant du membre 2) | ETU004188 |
| Contexte choisi (gargote, papeterie, autre) | Taxi-Brousse |
| Nom du projet | Taxi_brousse_flight |
| Adresse du dépôt Git | https://github.com/Etufrank/Taxi_brousse_flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [oui] Inscription, connexion et déconnexion sont implémentées (mot de passe haché); routes publiques `/` et `/login` testées en HTTP le 11/12/2026
- [non] Les rôles et la protection des routes fonctionnent partout : les routes d'administration et de réservation sont contrôlées, mais des routes API de démonstration restent sans contrôle de rôle
- [non] Les clients : liste, détail, création, modification et suppression avec confirmation
- [oui] La base SQLite se recrée à partir de `schema.sql` et `seed.sql` (exécution en mémoire vérifiée le 11/12/2026)
- [non] Le `README` permet de lancer le projet

**Note de périmètre :** Le modèle initial parlait de produits et de commandes; les étapes 1 et 2 ci-dessous ont été adaptées aux trajets et réservations du projet taxi-brousse.

**Points du niveau 1 encore fragiles à corriger avant de continuer :** Gestion dédiée des clients, contrôle des droits sur toutes les routes, README adapté au projet et tests manuels des parcours.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Trajets et véhicules (équivalent taxi) | Terminé (lecture; gestion incomplète) | 11/12/2026 |
| 2 | Réservations et places (équivalent taxi) | En cours | 11/12/2026 |
| 3 | Tri, recherche et filtres | En cours | 11/12/2026 |
| 4 | Formulaires complets | En cours | 11/12/2026 |
| 5 | Suppression logique et suppression définitive | En cours | 11/12/2026 |
| 6 | Tableau de bord | En cours (indicateurs partiels) | 11/12/2026 |
| 7 | Profil et paramètres | À faire | — |
| 8 | Navigation et retours à l'utilisateur | En cours | 11/12/2026 |
| 9 | Design finalisé | À faire | — |
| 10 | Jalon final et démonstration | En cours | 11/12/2026 |

---

## Étape 1 : Trajets, véhicules et lieux (équivalent taxi)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `lieu`, `vehicule`, `ppt` et `trajet` ajoutées au schéma | [oui] | 08/12/2026 | ETU 1 |
| Liste des trajets avec lieux, véhicule et prix | [oui] | 08/12/2026 | ETU 1 |
| Détail d'un trajet avant réservation | [oui] | 09/12/2026 | ETU 2 |
| Création et modification d'un trajet par interface | [non] | — | — |
| Droits : lecture publique, gestion des trajets réservée au gestionnaire | [non] | — | — |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :** `trajet` référence un tarif (`ppt`), deux lieux et un véhicule par clés étrangères. Le tarif et la capacité ont des contraintes positives/non négatives; le véhicule possède des places uniques par numéro.

---

## Étape 2 : Réservations et places (équivalent taxi)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `reservation` et `reservation_place` ajoutées au schéma | [oui] | 09/12/2026 | ETU 2 |
| Création d'une réservation avec plusieurs places | [oui] | 09/12/2026 | ETU 2 |
| Prix unitaire copié dans la réservation et chaque place | [oui] | 09/12/2026 | ETU 2 |
| Total calculé pour les places réservées | [oui] | 11/12/2026 | ETU 2 (modèle); affichage à revérifier avec les cas prix nul |
| Statuts et changements d'état de réservation | [non] | — | — |
| Liste des réservations avec trajet et places | [oui] | 09/12/2026 | ETU 2 |
| Un utilisateur ne consulte que ses propres réservations | [oui] | 11/12/2026 | Vérifié dans le filtre du modèle |
| Annulation d'une réservation par le gestionnaire | [non] | — | — |

**Explication en 3 lignes : comment le total d'une réservation est calculé et pourquoi le prix unitaire est copié :**

Le prix du trajet est copié au moment de la réservation dans `prix_unitaire` et `prix_place`. Le modèle calcule le montant total depuis le prix sauvegardé de chaque place. Cela conserve le prix payé même si le tarif du trajet change ensuite.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la réservation d'un autre) et résultat :**

Le code filtre les réservations sur l'identifiant utilisateur de la session. Aucun test manuel avec deux comptes n'a été exécuté le 11/12/2026; résultat fonctionnel à confirmer en test utilisateur.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri des trajets par date, prix, départ, arrivée ou statut (côté serveur) | [oui] | 11/12/2026 | ETU 1 |
| Recherche textuelle dans les trajets (sans délai de déclenchement) | [oui] | 11/12/2026 | ETU 1 |
| Filtres trajet (statut et date) | [oui] | 11/12/2026 | ETU 1 |
| Paramètres GET de tri, recherche et filtre lus par le contrôleur | [oui] | 11/12/2026 | ETU 1 |
| Message clair quand aucun trajet ne correspond | [oui] | 11/12/2026 | Vues d'accueil |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le contrôleur lit les paramètres GET et les transmet à `TrajetModel::getAll()`. Le modèle valide les colonnes de tri, construit les clauses SQL et lie les valeurs par paramètres préparés. Le résultat est envoyé à la vue d'accueil; aucun formulaire visible ne permet actuellement de modifier ces filtres.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** Non réalisé. Le test SQLite en mémoire le 11/12/2026 utilise les 8 trajets de démonstration; il vérifie une recherche mais ne mesure pas la performance sur un grand volume.

---

## Étape 4 : Formulaires complets

- [non] Message d'erreur affiché près du champ concerné sur tous les formulaires
- [non] Saisie conservée après une erreur
- [oui] Jeton CSRF sur réservation et administration; unicité en base protège aussi contre la double réservation d'une place
- [oui] Validation serveur présente pour inscription, administration des comptes et réservations
- [oui] Règles principales documentées ci-dessous; tous les formulaires ne sont pas couverts

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | Nom/prénom requis, email valide, mot de passe de 6 caractères minimum | Erreur générale; les valeurs ne sont pas conservées |
| Réservation | Jeton CSRF valide, au moins une place valide et appartenant au véhicule du trajet | Message d'erreur dans la page de réservation |
| Administration des comptes | Rôle autorisé, nom/prénom requis, email valide et unique; jeton CSRF | Échec de validation redirige sans explication; à améliorer |

---

## Étape 5 : Suppression logique et suppression définitive

- [oui] Champ `deleted_at` présent sur les tables concernées (`utilisateur`, `vehicule`, `trajet`, `reservation`)
- [oui] Suppression normale remplit `deleted_at` dans les modèles utilisateur et trajet
- [oui] Listes et réservations ignorent les trajets/utilisateurs supprimés; vérification incomplète pour tous les liens
- [non] Suppression définitive réservée à l'administrateur (méthode de suppression physique existe dans le modèle sans parcours ni garde dédiée)
- [oui] Règle des clés étrangères documentée ci-dessous

**Règle choisie pour les données liées et justification :**

Les clés étrangères empêchent par défaut la suppression physique d'une ligne encore référencée; les lignes de réservation associées sont supprimées en cascade avec leur réservation. La suppression logique conserve les trajets et comptes pour l'historique. Il n'existe pas encore d'interface de suppression définitive.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Réservations confirmées du jour | [oui] | 11/12/2026 | Attribution non vérifiable pour le changement local |
| Chiffre d'affaires | [non] | — | — |
| Réservations en attente | [non] | — | — |
| Choix de la période | [non] | — | — |
| Graphique d'évolution adapté à la donnée | [non] | — | — |
| Totaux comparés aux listes | [non] | — | — |

**Type de graphique choisi et justification :** Aucun graphique n'est implémenté.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT COUNT(*)
FROM reservation
WHERE date(created_at) = date('now')
  AND statut = 'confirmee'
  AND deleted_at IS NULL;
```

---

## Étape 7 : Profil et paramètres

- [non] Modification du nom et de l'e-mail par une page de profil
- [non] Changement de mot de passe avec saisie de l'ancien
- [non] Page de profil testée pour ignorer un champ « rôle » (aucune page de profil n'existe)
- [non] Test de sécurité du profil réalisé

**Résultat du test :** Non applicable; aucun profil utilisateur n'est implémenté.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [non] Fil d'Ariane sur les écrans de détail et de formulaire
- [non] Retour arrière et rafraîchissement sans perte de contexte (non vérifié)
- [non] Message de succès et d'erreur après chaque action
- [non] Indicateur de chargement
- [oui] État « liste vide » avec consigne pour trajets et réservations
- [non] Absence de traces techniques vérifiée sur tous les cas d'erreur
- [oui] Messages présents accompagnés d'un texte

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** Aucun test navigateur retour/rafraîchissement n'a été exécuté le 11/12/2026. Seuls `/` et `/login` ont été testés en HTTP (réponse 200).

---

## Étape 9 : Design finalisé

- [non] Charte d'une page formalisée (logo, couleurs, ton)
- [non] Cohérence de tous les composants vérifiée
- [non] Contraste vérifié avec un outil (aucune mesure)
- [non] Affichage sur téléphone vérifié
- [non] Parcours de réservation testé auprès d'une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

Pas de testeur extérieur ni de retour consigné.

---

## Étape 10 : Jalon final et démonstration

- [non] Dépôt Git propre, avec un historique de commits lisible (changements locaux présents le 11/12/2026)
- [non] `README` à jour (le README actuel est un squelette FlightPHP et ne documente pas ce projet)
- [oui] `schema.sql` et `seed.sql` exécutés avec succès sur une base en mémoire le 11/12/2026
- [non] Maquettes et charte ajoutées au dépôt
- [non] Note de recherche complète vérifiée (les réponses des sources ne sont pas toutes confirmées)

**Scénario de démonstration réalisé sans erreur :** Non exécuté de bout en bout le 11/12/2026. Les éléments ci-dessous restent donc à tester manuellement.

- [non] S'inscrire, puis se connecter
- [non] Créer un compte avec une erreur volontaire, puis la corriger
- [non] Réserver deux places sur un trajet
- [non] Filtrer et trier les trajets depuis une interface, puis ouvrir le détail
- [non] Tenter une action interdite avec un compte utilisateur
- [non] Supprimer un élément et vérifier le comportement des données liées
- [non] Comparer les indicateurs du tableau de bord avec les listes
- [non] Changer son mot de passe en saisissant l'ancien

**Dernier commit de projet avant les changements locaux : `fc6bfd1` (11/12/2026).**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1-10 | Copilot | Revue des couches, corrections et complétion des rapports | `php -l`, modèles sur SQLite mémoire, scripts SQL en mémoire et routes HTTP `/` + `/login` | Corrections revues avec l'état du dépôt; compréhension individuelle à confirmer par les deux membres |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

La première revue n'avait pas repéré que `AuthController` appelait `UserModel::paginate()` alors que la méthode se trouvait dans `TrajetModel`. La recherche de l'appel puis l'exécution du test du modèle a confirmé le défaut; la méthode a été replacée dans `UserModel`.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

À valider par les deux membres avant remise : une requête préparée sépare le SQL des valeurs saisies; les paramètres empêchent de confondre une entrée utilisateur avec une partie de la requête.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 08/12/2026 | Non mesurée | Routes, authentification, rôles, vues et premiers trajets (commits visibles) | Réservation, tests et finitions | Durée non consignée |
| 09/12/2026 | Non mesurée | Espace client et réservation par sièges (commits visibles) | Gestion clients, tableau de bord et tests | Durée non consignée |
| 11/12/2026 | Non mesurée | Revue de code; corrections; lint et essais SQLite/HTTP; mise à jour des deux rapports | Tests manuels, parcours complet, documentation de lancement | Second environnement non vérifié |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1, Etufrank) | D'après les commits visibles : modèle et pages d'accueil des trajets (`6d5fe54`, `f8614dc`, `6068ea3`), schéma et authentification (`9f08b42`, `28ae67f`), ajustements du 11/12 (`fc6bfd1`). |
| Membre 2 (ETU 2, TsitoKely07) | D'après les commits visibles : sécurisation des routes/rôles (`9e4b16f`, `8fa334e`), espace client (`3138f3b`) et réservation par sièges (`524c7bb`). |

---

## Bilan du binôme

Attribution fondée sur les auteurs Git, pas sur des preuves de travail hors dépôt ou de compréhension individuelle.

**Points réussis :** Affichage et recherche de trajets, authentification, réservation de plusieurs sièges, contrôle de conflits en base et rendu des réservations du client.

**Difficultés principales du projet :** Gestion de clients, formulaires de filtre, profils, tests d'intégration, documentation adaptée et contrôle d'accès homogène restent à faire. La récupération de mot de passe est désactivée tant qu'aucun envoi d'email sécurisé n'est configuré.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Un contrôleur relie la requête HTTP à la logique d'un modèle; les paramètres préparés transmettent les valeurs vers SQLite sans les concaténer au SQL.

**Points à reprendre avec l'enseignant :** Gestion complète des rôles, tests automatisés et manuels, protections des routes API et organisation du travail en binôme.
