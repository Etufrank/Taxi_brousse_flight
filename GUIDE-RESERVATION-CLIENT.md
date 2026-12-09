# Guide : connexion obligatoire et réservation d’une place

Ce guide décrit les changements à faire dans le projet FlightPHP pour qu’un client doive se connecter avant de réserver un trajet, puis voie son compte dans `/clients/accueil`.

## État actuel du projet

- La connexion existe dans `app/controllers/AuthController.php`. Elle vérifie le mot de passe et place `user_id`, `role_id` et `nom` en session.
- Un client (rôle `2`) est redirigé vers `/clients/accueil` après la connexion.
- La route `/clients/accueil` existe, mais `app/controllers/ClientController.php` ne vérifie pas la connexion et `app/views/clients/accueil.php` est vide.
- `app/helpers/helper.php` contient déjà `helper::requireRole(2)`, qui redirige un visiteur vers `/login` et refuse l’accès aux autres rôles.
- Les trajets et les places des véhicules sont définis, mais il n’existe pas encore de table, modèle ou contrôleur de réservation.

## Parcours attendu

1. Un visiteur choisit **Réserver** sur un trajet.
2. Si sa session n’existe pas, l’application mémorise l’identifiant du trajet, puis l’envoie sur `/login`.
3. Après une connexion client valide, l’application va sur `/clients/accueil`.
4. L’accueil affiche le nom du client et le trajet choisi, avec un bouton pour confirmer la réservation.
5. La réservation est créée côté serveur avec l’identifiant du client lu depuis la session. Le serveur vérifie aussi que le trajet est réservable et qu’il reste assez de places.
6. Si le client est déjà connecté, le bouton **Réserver** l’amène directement à la confirmation du trajet.

## Étapes d’implémentation

### 1. Compléter les informations gardées en session

Dans `AuthController::login()`, après la vérification réussie des identifiants :

- appeler `session_regenerate_id(true)` avant d’écrire les données de connexion dans la session ;
- garder `user_id` et `role_id` ;
- garder aussi `nom`, `prenom` et éventuellement `email` pour afficher l’identité du client ;
- utiliser `role_id` pour déterminer la destination. Le code enregistre `role_id`, pas `role` : ne pas utiliser `$_SESSION['role']` pour cette vérification.

Par exemple, les données de session peuvent être :

```php
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['role_id'] = (int) $user['role_id'];
$_SESSION['nom'] = $user['nom'];
$_SESSION['prenom'] = $user['prenom'];
$_SESSION['email'] = $user['email'];
```

Lors de la déconnexion, continuer à vider et détruire la session comme le fait déjà `AuthController::logout()`.

### 2. Protéger et préparer l’accueil client

Dans `app/controllers/ClientController.php`, appeler `helper::requireRole(2)` au début de `accueil()`. Ainsi, taper directement `/clients/accueil` sans être connecté ne donne pas accès à la page.

Ensuite, récupérer le profil avec `UserModel::findById((int) $_SESSION['user_id'])` et transmettre ce profil à la vue. La vue peut afficher « Bonjour, Prénom Nom » et proposer **Se déconnecter** (`/logout`). Si le profil n’est plus disponible, vider la session et renvoyer vers `/login`.

Dans `app/views/clients/accueil.php` :

- mettre `lang="fr"` ;
- afficher le prénom et le nom échappés avec `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` ;
- afficher les trajets disponibles et un bouton **Réserver** pour chaque trajet ;
- si un trajet en attente est transmis par le contrôleur, afficher son résumé et un formulaire **Confirmer la réservation**.

Ne jamais afficher un nom ou un email reçu directement depuis un champ de formulaire ; le profil doit venir de la session ou de la base de données.

### 3. Mémoriser le trajet si le visiteur doit se connecter

Ajouter une route de consultation/confirmation d’un trajet, par exemple `GET /reservation/@id:[0-9]`, reliée à un contrôleur de réservation.

Au début de cette action :

1. démarrer la session si nécessaire ;
2. vérifier si `user_id` existe ;
3. si le visiteur n’est pas connecté, stocker l’identifiant validé du trajet dans `$_SESSION['trajet_en_attente']`, puis rediriger vers `/login` ;
4. si le client est connecté, afficher la confirmation de ce trajet.

Après une connexion réussie avec le rôle client, rediriger vers `/clients/accueil`. Le contrôleur de l’accueil lit `trajet_en_attente`, récupère les détails du trajet en base, puis les transmet à la vue. Le visiteur retrouve donc le trajet choisi et doit confirmer avant que la réservation soit enregistrée.

Supprimer `trajet_en_attente` après réservation réussie ou si le trajet n’est plus réservable. Ne pas accepter une URL de redirection libre venant du navigateur ; si un paramètre `next` est utilisé, limiter sa valeur à des chemins internes autorisés.

### 4. Ajouter les données de réservation

Créer une table `reservation` dans un fichier de migration ou dans le script SQL approprié. Elle doit au minimum contenir :

- un identifiant de réservation ;
- `trajet_id` lié à `trajet(id)` ;
- `utilisateur_id` lié à `utilisateur(id)` ;
- `nombre_places` avec une valeur minimale de 1 (mettre 1 si le client réserve toujours une seule place) ;
- un statut, par exemple `confirmee` ou `annulee` ;
- une date de création.

Prévoir une contrainte unique sur `(trajet_id, utilisateur_id)` si un client ne peut avoir qu’une réservation par trajet. Si plusieurs réservations par client et trajet sont autorisées, retirer cette contrainte et gérer leur cumul.

Créer ensuite `app/models/ReservationModel.php` pour enregistrer une réservation et calculer les places déjà réservées. La capacité vient de `vehicule.nombre_places`, jointe au trajet. Les places disponibles se calculent ainsi :

```text
places disponibles = capacité du véhicule - somme des places des réservations confirmées
```

Faire la vérification de capacité et l’insertion dans une transaction pour éviter de confirmer deux réservations pour la dernière place. Ne jamais se fier à un nombre de places disponibles calculé uniquement dans le navigateur.

### 5. Ajouter une route POST protégée pour confirmer

Ajouter une route `POST /reservations` vers le contrôleur de réservation. Elle doit :

- exiger une session client (rôle `2`) ;
- vérifier un jeton CSRF dans le formulaire ;
- lire `utilisateur_id` uniquement depuis `$_SESSION['user_id']` ;
- valider le trajet et le nombre de places côté serveur ;
- refuser un trajet annulé, passé ou complet ;
- enregistrer la réservation, puis retirer le trajet en attente de la session ;
- afficher un message de succès ou une erreur compréhensible.

Le formulaire doit envoyer le `trajet_id` et le nombre de places par `POST`. Il ne doit pas envoyer l’identifiant du client comme donnée de confiance. Un visiteur ne doit pas pouvoir créer une réservation en appelant directement l’URL POST.

### 6. Ajouter les boutons aux vues

Dans `app/views/accueil.php`, ajouter un bouton **Réserver** par trajet qui mène à `/reservation/{id}`. Cette page est publique, mais la route de confirmation décide si une connexion est nécessaire.

Dans `app/views/clients/accueil.php`, afficher le profil connecté et les trajets. Pour un trajet mémorisé lors de la connexion, afficher le formulaire de confirmation correspondant. Dans l’en-tête, remplacer le lien de connexion par le nom du client et **Se déconnecter** lorsque la session est active.

### 7. Vérifier le parcours manuellement

- Visiteur non connecté : choisir un trajet, être redirigé vers la connexion, puis retrouver le trajet après connexion.
- Connexion client : voir son prénom et son nom dans `/clients/accueil`.
- Accès direct à `/clients/accueil` sans connexion : être redirigé vers `/login`.
- Confirmation : la réservation créée appartient à l’identifiant client de la session.
- Trajet complet, annulé ou passé : la réservation est refusée avec un message clair.
- Rôle administrateur : ne pas accéder à l’espace client ; conserver son redirigement vers le tableau de bord admin.
- Déconnexion : revenir à la connexion et perdre l’accès aux routes réservées aux clients.

## Fichiers concernés

| Fichier | Changement |
| --- | --- |
| `app/controllers/AuthController.php` | Compléter les données de session, régénérer l’identifiant de session, et retourner à l’accueil client après connexion. |
| `app/controllers/ClientController.php` | Protéger l’accueil, charger le profil et le trajet en attente. |
| `app/views/clients/accueil.php` | Afficher le client connecté, les trajets et la confirmation en attente. |
| `app/views/accueil.php` | Ajouter les boutons de réservation aux trajets publics. |
| `app/config/routes.php` | Déclarer les routes de consultation/confirmation et de création de réservation. |
| `app/controllers/ReservationController.php` | Gérer la confirmation et l’enregistrement. À créer. |
| `app/models/ReservationModel.php` | Vérifier les places et enregistrer la réservation. À créer. |
| `app/database/` | Ajouter le schéma SQL de la table `reservation`. |

