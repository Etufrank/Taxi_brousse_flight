# Guide : connexion obligatoire et réservation d’une place

Ce guide décrit les changements à faire dans le projet FlightPHP pour qu’un client doive se connecter avant de réserver un trajet, puis voie son compte dans `/clients/accueil`.

## État actuel du projet

- La connexion existe dans `app/controllers/AuthController.php`. Elle vérifie le mot de passe et place `user_id`, `role_id` et `nom` en session.
- Un client (rôle `2`) est redirigé vers `/clients/accueil` après la connexion.
- L’accueil client est protégé par `helper::requireRole(2)`, reprend le style de l’accueil visiteur et affiche le profil, les trajets et les réservations du client.
- Les cartes de trajet affichent **Choisir mes places** pour les départs programmés à venir. Un visiteur est redirigé vers la connexion puis revient au trajet choisi.
- `app/database/reservation.sql` crée les tables `vehicule_place`, `reservation` et `reservation_place`. Le script a été appliqué à `app/database/database.sqlite`.
- Les places existantes ont été initialisées avec des numéros séquentiels selon la capacité de chaque véhicule. Le plan n’imite pas encore la disposition réelle des sièges ; les colonnes `rangee` et `colonne` permettent de la définir plus tard.
- `GET /reservation/{id}` affiche les places libres ou déjà réservées. `POST /reservations` vérifie la sélection et l’enregistre pour le client connecté.

## Parcours attendu

1. Un visiteur choisit **Réserver** sur un trajet.
2. Si sa session n’existe pas, l’application mémorise l’identifiant du trajet, puis l’envoie sur `/login`.
3. Après une connexion client valide, l’application va sur `/clients/accueil`.
4. L’accueil affiche le nom du client et le trajet choisi, avec un bouton pour confirmer la réservation.
5. La réservation est créée côté serveur avec l’identifiant du client lu depuis la session. Le serveur vérifie aussi que le trajet est réservable et qu’il reste assez de places.
6. Si le client est déjà connecté, le bouton **Réserver** l’amène directement à la confirmation du trajet.

## Détails de l’implémentation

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
| `app/controllers/AuthController.php` | Créer la session après validation et reprendre le trajet demandé après connexion. |
| `app/controllers/ClientController.php` | Protéger l’accueil et charger le profil, les trajets et les réservations du client. |
| `app/views/clients/accueil.php` | Afficher l’espace client, les trajets, les liens de réservation et l’historique. |
| `app/views/accueil.php` | Proposer le choix des places sur les trajets réservables. |
| `app/config/routes.php` | Déclarer les routes GET et POST de réservation. |
| `app/controllers/ReservationController.php` | Afficher le plan, valider le formulaire et confirmer la réservation. |
| `app/models/ReservationModel.php` | Charger les sièges et enregistrer les réservations de façon atomique. |
| `app/database/reservation.sql` | Créer les tables des sièges et réservations, puis numéroter les places des véhicules existants. |
| `app/views/clients/reservation.php` | Afficher les sièges libres et pris et permettre d’en choisir plusieurs. |

## Ajouter le choix des sièges numérotés

La capacité (`vehicule.nombre_places`) indique combien de personnes peuvent monter, mais elle ne décrit pas les sièges. Pour laisser un client choisir « siège 4 » ou « siège 7 », il faut enregistrer les sièges de chaque véhicule et ceux déjà pris sur chaque trajet.

### 1. Décrire les sièges de chaque véhicule

Créer une table `vehicule_place` contenant au minimum :

- `id` : identifiant du siège ;
- `vehicule_id` : véhicule auquel il appartient ;
- `numero` : numéro visible par le client ;
- éventuellement `rangee` et `colonne` pour dessiner le plan du véhicule.

Ajouter une contrainte unique sur `(vehicule_id, numero)`. Ajouter dans cette table une ligne pour chaque vrai siège de chaque véhicule. `nombre_places` doit correspondre au nombre de sièges enregistrés. Si l’emplacement exact des sièges n’est pas encore connu, commencer par les numéroter de 1 à `nombre_places`, puis ajuster le plan quand la disposition réelle est connue.

### 2. Enregistrer les sièges choisis par réservation

Garder une table `reservation` qui relie le client au trajet, puis créer une table `reservation_place` qui relie cette réservation aux sièges sélectionnés. Chaque siège choisi devient une ligne dans `reservation_place`.

Cette table devrait contenir `reservation_id`, `trajet_id`, `vehicule_place_id` et un statut (`confirmee` ou `annulee`). Ajouter une unicité active sur `(trajet_id, vehicule_place_id)` pour qu’un siège ne puisse pas être réservé deux fois sur le même trajet. Avec SQLite, un index partiel peut appliquer cette règle uniquement aux sièges confirmés :

```sql
CREATE UNIQUE INDEX IF NOT EXISTS uq_reservation_place_active
ON reservation_place (trajet_id, vehicule_place_id)
WHERE statut = 'confirmee';
```

Lors d’une annulation, passer la réservation et ses lignes de sièges à `annulee` dans une transaction. Le siège redevient alors disponible, tandis que l’historique de la réservation est conservé.

### 3. Afficher le plan des sièges d’un trajet

Créer une page de réservation, par exemple `app/views/clients/reservation.php`. Pour un trajet donné, le contrôleur doit trouver le véhicule associé et récupérer ses sièges. Pour chaque siège, la page affiche son numéro et son état : **libre** ou **déjà réservé**.

La vue peut représenter les sièges avec des cases à cocher ou des boutons. Les sièges pris doivent être visuellement désactivés. Si les colonnes et rangées sont renseignées, utiliser ces valeurs pour reproduire le plan du véhicule ; sinon, afficher une liste simple de sièges numérotés.

### 4. Ajouter les routes de consultation et de confirmation

Dans `app/config/routes.php`, ajouter :

- une route `GET` de consultation des sièges d’un trajet, réservée aux clients connectés ;
- une route `POST` pour confirmer les sièges choisis, également réservée aux clients connectés.

Par exemple, le bouton **Réserver** sur une carte de trajet ouvre `/reservation/{id}`. Si le visiteur n’est pas connecté, mémoriser le trajet demandé en session, l’envoyer à `/login`, puis revenir à l’accueil client avec ce trajet à réserver après la connexion.

Créer les actions correspondantes dans `app/controllers/ReservationController.php`, et ajouter dans `app/models/ReservationModel.php` des méthodes pour obtenir les sièges d’un trajet et enregistrer une réservation avec ses sièges.

### 5. Contrôler les choix côté serveur

À la réception du formulaire, ne pas faire confiance à l’état affiché dans le navigateur. Le contrôleur doit vérifier que :

- le client a une session valide avec le rôle `2` ;
- le trajet existe et peut encore être réservé ;
- les sièges envoyés existent et appartiennent au véhicule affecté à ce trajet ;
- au moins un siège a été choisi ;
- aucun siège envoyé n’a déjà été réservé ;
- le nombre de sièges choisis ne dépasse pas la limite autorisée.

Enregistrer la réservation et tous ses sièges dans une transaction. L’index unique en base reste la dernière protection contre deux clients qui choisissent le même siège presque au même moment. Si l’insertion échoue parce qu’un siège vient d’être pris, afficher un message et recharger le plan à jour.

L’identifiant du client doit toujours venir de `$_SESSION['user_id']`, jamais d’un champ caché du formulaire. Ajouter également une protection CSRF au formulaire de confirmation.

### 6. Parcours à vérifier

- Un client connecté voit les sièges libres et ceux déjà pris.
- Il peut sélectionner plusieurs sièges et confirmer.
- La réservation apparaît associée au bon client et au bon trajet.
- Après confirmation, ces sièges apparaissent comme pris lors d’un nouveau chargement.
- Un second client ne peut pas confirmer un siège déjà réservé.
- Un siège appartenant à un autre véhicule ne peut pas être envoyé pour ce trajet.
- Après annulation, les sièges sont de nouveau disponibles.
- Un visiteur qui tente de réserver doit se connecter puis retrouver le trajet demandé.

