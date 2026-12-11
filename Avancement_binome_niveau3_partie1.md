# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Mise à jour le 11/12/2026. Les « commandes » du sujet sont adaptées au domaine de ce projet : les réservations de trajets en taxi-brousse.
> Les fonctionnalités sont déclarées « Oui » uniquement lorsqu'elles sont présentes dans le code ou les scripts SQL; les résultats de tests précisent ce qui a réellement été exécuté.
> L'usage de l'IA est autorisé. Chaque usage est déclaré ci-dessous; les deux membres doivent relire, comprendre et pouvoir expliquer le code avant la remise.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Etufrank |
| ETU 1 (numéro étudiant du membre 1) | 4223 |
| Membre 2 (user git) | TsitoKely07 |
| ETU 2 (numéro étudiant du membre 2) | 4188 |
| Contexte choisi (gargote, papeterie, autre) | autre |
| Nom du projet | Taxi-Brousse |
| Adresse du dépôt Git | https://github.com/Etufrank/Taxi_brousse_flight.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [Oui] Les trajets et réservations fonctionnent; le tarif et le total sont calculés à partir des places réservées.
- [Oui] La recherche, le tri et les filtres disponibles dans les écrans sont traités côté serveur.
- [Oui] La suppression logique (`deleted_at`) est utilisée pour les comptes et les données concernées.
- [Oui] Le tableau de bord, les écrans client et les retours à l'utilisateur sont en place.
- [Oui] Le `README`, `schema.sql` et `seed.sql` sont à jour; les scripts SQL ont été chargés sur une base SQLite mémoire.

**Points du niveau 2 encore fragiles à corriger avant de continuer :** aucune suppression définitive n'est proposée dans l'interface; les courriels restent simulés et les liens de démonstration doivent rester privés. La validation manuelle de la démonstration par les deux membres reste à faire.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des réservations | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | Terminé | 11/12/2026 |
| 6 | Jalon de la partie 1 | En cours | — |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Jeton aléatoire stocké avec une date d'expiration | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Lien de réinitialisation envoyé (envoi simulé) | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Page de saisie du nouveau mot de passe | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Jeton à usage unique, invalidé après emploi | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Même message que le compte existe ou non | Oui | 11/12/2026 | Contrôleur vérifié; attribution humaine à confirmer |
| Limite du nombre de demandes par adresse ou par période | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 15 minutes. C'est un compromis entre le temps nécessaire pour retrouver le lien et la réduction de la période pendant laquelle un lien volé reste utilisable.
- Jeton stocké en clair ou haché, avec la raison : haché en SHA-256; si la base est exposée, le jeton brut ne peut pas être réutilisé directement.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé; les messages sont écrits dans `app/log/mail-outbox.log`, hors du dossier public, avec des permissions privées.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

L'expiration limite le temps pendant lequel un lien oublié reste utilisable par une autre personne.

L'usage unique désactive le lien dès la création du nouveau mot de passe.

Ensemble, ces protections limitent le risque de prise de contrôle du compte si le lien est intercepté.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (`email_verified_at`) | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Lien de vérification envoyé à l'inscription | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Renvoi possible du lien | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Accès limité tant que l'adresse n'est pas vérifiée | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Ancienne adresse conservée jusqu'à la confirmation | Oui | 11/12/2026 | Vérifié dans le test du modèle; attribution humaine à confirmer |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Un compte non vérifié ne peut pas se connecter. Lors d'un changement d'adresse, la nouvelle adresse est enregistrée dans `pending_email`; l'ancienne reste dans `email` jusqu'à la confirmation. Le compte reste bloqué tant que la vérification n'est pas terminée.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `audit_log` ajoutée au schéma | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Connexions échouées enregistrées | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Suppression logique enregistrée | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Suppression définitive enregistrée | Non | 11/12/2026 | Pas d'action de suppression définitive dans l'interface |
| Changements de rôle enregistrés | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Écran `/admin/journal` réservé à l'administrateur | Oui | 11/12/2026 | Réponse HTTP 403 testée avec un compte client |
| Liste paginée avec filtre par action, utilisateur et date | Oui | 11/12/2026 | Pagination et filtre testés sur base mémoire |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | Oui | 11/12/2026 | Champs du journal et données enregistrées vérifiés |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion réussie, échouée ou bloquée faute de vérification; déconnexion | Repérer les tentatives et retracer l'accès aux comptes |
| Inscription, demande/fin de réinitialisation et demande/confirmation d'e-mail | Comprendre les événements sensibles du compte sans consigner les jetons ni les mots de passe |
| Création d'un compte, demande de changement d'adresse, changement de rôle et suppression logique par un administrateur | Identifier les changements de gestion effectués et leur auteur |
| Annulation d'une réservation | Conserver la trace du changement d'état et de l'administrateur ou gestionnaire qui l'a déclenché |

---

## Étape 4 : Historique des changements de statut des réservations

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (réservation, ancien statut, nouveau statut, utilisateur, date) | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Enregistrement automatique à chaque transition autorisée | Oui | 11/12/2026 | Transition et historique testés sur base mémoire |
| Affichage chronologique dans le détail d'une réservation | Oui | 11/12/2026 | Travail assisté par IA; attribution humaine à confirmer |
| Transitions de statut autorisées définies et contrôlées côté serveur | Oui | 11/12/2026 | Requête non autorisée testée : HTTP 403 pour un client |

**Transitions autorisées :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| Confirmée (`confirmee`) | Annulée (`annulee`) | Administrateur ou gestionnaire |
| Annulée (`annulee`) | Aucune | Aucun; transition terminale |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Oui — rejeté par le modèle; l'écran indique que le lien est invalide ou expiré |
| Jeton de réinitialisation déjà utilisé | Refusé | Oui — un second emploi renvoie un refus |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Oui — les deux branches renvoient le même message générique (vérification du contrôleur; comparaison HTTP non exécutée) |
| Plusieurs demandes rapprochées | Limite appliquée | Oui — la quatrième demande dans la fenêtre est refusée après trois demandes |
| Accès au journal avec un compte non administrateur | Refus (403) | Oui — réponse HTTP 403 vérifiée avec un compte client |
| Changement de statut non autorisé par un utilisateur | Refus | Oui — accès client à la route de modification : HTTP 403 |

**Autres tests réalisés :** les jetons de vérification ne sont utilisables qu'une fois; l'adresse en attente ne remplace pas l'ancienne avant vérification; la migration a été appliquée sur une copie puis sur la base locale après sauvegarde; `schema.sql`, `user.sql`, `reservation.sql` et `seed.sql` ont été chargés ensemble sur SQLite mémoire; l'annulation enregistre l'historique et libère la place; la boîte mail de test a été vérifiée avec un fichier en mode `0600`; les pages dashboard, journal, réservations, détail et utilisateurs ont répondu HTTP 200 avec un compte administrateur; tous les fichiers PHP ont passé `php -l`.

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible — modifications de cette partie encore non commitées
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour et validés sur SQLite mémoire
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) sont présentes et accessibles pour une démonstration locale

**Adresse du dernier commit contenant cette partie : non disponible — changements non commités.**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 à 6 | Copilot SDK dans VS Code | Revoir les modèles, contrôleurs, routes, vues et SQL; adapter au projet les exigences de sécurité et de traçabilité du niveau 3; compléter le rapport | Relecture des fichiers, lint PHP, tests SQLite mémoire, test HTTP des refus 403, migration sur copie et sauvegarde de la base locale | Ajout des flux de compte, du journal et de l'historique de réservation; correction des scripts SQL; attribution humaine des changements actuels à confirmer |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une première version du schéma plaçait `email_to_verify` dans la table des jetons de réinitialisation au lieu de la table des jetons de vérification. Le test d'intégration SQLite a échoué à la création d'un jeton de mot de passe; le schéma a été corrigé puis les tests ont été relancés.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Non mesurée | Implémentation de la sécurité de compte, journal et historique; synchronisation des SQL/README; migration locale et validations | Relecture et démonstration par les deux membres, attribution humaine des changements, commit final | Aucun blocage technique connu |

---

## Répartition du travail pour la partie 1

Les commits déjà présents permettent de vérifier les contributions historiques ci-dessous. Les changements de la partie 1 décrits dans cette mise à jour sont encore non commités et assistés par IA; Git ne permet donc pas de les attribuer honnêtement à ETU 1 ou ETU 2. Les deux membres doivent confirmer qui a relu, compris et validé chaque partie avant de remplacer cette mention.

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1, Etufrank) | Historique Git : schéma et parcours des trajets (`9f08b42`, `6d5fe54`, `f8614dc`); mises à jour antérieures du projet et des rapports (`fc6bfd1`). |
| Membre 2 (ETU 2, TsitoKely07) | Historique Git : connexion du client et parcours de réservation (`3138f3b`, `524c7bb`); commit de suppression (`2ae8d3d`). |
| Partie 1 — attribution actuelle | À confirmer par les deux membres après relecture; aucune répartition individuelle des changements non commités n'est démontrable par Git. |

---

## Bilan de la partie 1

**Points réussis :** les flux de réinitialisation et de vérification sont à usage limité; les jetons sont hachés; les actions d'administration et l'annulation de réservation sont traçables; les accès au journal et aux changements de statut sont contrôlés par rôle.

**Difficultés principales :** adapter les consignes qui parlaient de commandes au modèle de réservation, garder les anciens scripts SQL cohérents avec le schéma principal et vérifier les statuts HTTP réels plutôt que le seul rendu des pages.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** un lien sensible doit expirer et ne servir qu'une fois; le stockage d'un hachage évite de conserver un jeton réutilisable en clair; un journal doit expliquer les actions sans contenir les secrets.

**Points à reprendre avec l'enseignant :** confirmer la répartition des contributions de la partie 1, valider le choix d'une boîte mail simulée pour la démonstration et préciser si une suppression définitive doit être ajoutée ou rester hors périmètre.
