<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace client - Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="page">
        <header class="header">
            <a href="/clients/accueil" class="logo">TAXI-BROUSSE</a>
            <nav class="nav" aria-label="Navigation principale">
                <a href="#presentation">Accueil</a>
                <a href="#trajets">Trajets</a>
                <a href="#contact">Contact</a>
                <span>
                    Bonjour,
                    <?= htmlspecialchars(trim((string) ($user['prenom'] ?? '') . ' ' . (string) ($user['nom'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                </span>
                <a href="/logout" class="btn-primary">Se déconnecter</a>
            </nav>
        </header>

        <main class="main">
            <section class="hero" id="presentation">
                <p class="greeting">Espace client</p>
                <h1>Bienvenue dans votre espace, <?= htmlspecialchars((string) ($user['prenom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>.</h1>
                <p class="lead">
                    Retrouvez ici les prochains départs et les informations utiles pour préparer
                    vos déplacements en taxi-brousse.
                </p>
                <div class="actions">
                    <a href="#trajets" class="btn-primary">Voir les prochains trajets</a>
                    <a href="/logout" class="btn-ghost">Se déconnecter</a>
                </div>
            </section>

            <?php if (!empty($reservationMessage)): ?>
                <article class="card reservation-success" role="status" style="margin-bottom: 36px;">
                    <p><?= htmlspecialchars((string) $reservationMessage, ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endif; ?>

            <section id="trajets" style="margin-bottom: 36px;">
                <p class="greeting">Prochains départs</p>
                <?php if (empty($trajets)): ?>
                    <article class="card">
                        <h2>Aucun trajet disponible</h2>
                        <p>Aucun départ n'est programmé pour le moment. Revenez consulter les prochains départs.</p>
                    </article>
                <?php else: ?>
                    <div class="info-grid">
                        <?php foreach ($trajets as $trajet): ?>
                            <article class="card">
                                <h2>
                                    <?= htmlspecialchars((string) ($trajet['lieu_depart'] ?? 'Départ #' . $trajet['id_lieu_depart']), ENT_QUOTES, 'UTF-8') ?>
                                    &rarr;
                                    <?= htmlspecialchars((string) ($trajet['lieu_arrivee'] ?? 'Arrivée #' . $trajet['id_lieu_arrivee']), ENT_QUOTES, 'UTF-8') ?>
                                </h2>
                                <p>
                                    Départ : <?= htmlspecialchars((string) ($trajet['date_depart'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                    à <?= htmlspecialchars((string) ($trajet['heure_depart'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <?php if (isset($trajet['distance_km'], $trajet['prix_personne'])): ?>
                                    <p>
                                        <?= (int) $trajet['distance_km'] ?> km &middot;
                                        <?= number_format((int) $trajet['prix_personne'], 0, ',', ' ') ?> Ar par personne
                                    </p>
                                <?php endif; ?>
                                <?php if (isset($trajet['vehicule_marque'], $trajet['numero_matricule'])): ?>
                                    <p>
                                        Véhicule : <?= htmlspecialchars((string) $trajet['vehicule_marque'], ENT_QUOTES, 'UTF-8') ?>
                                        (<?= htmlspecialchars((string) $trajet['numero_matricule'], ENT_QUOTES, 'UTF-8') ?>)
                                    </p>
                                <?php endif; ?>
                                <?php if (isset($trajet['nombre_places'])): ?>
                                    <p>Capacité du véhicule : <?= (int) $trajet['nombre_places'] ?> places</p>
                                <?php endif; ?>
                                <p>
                                    Statut : <?= htmlspecialchars((string) ($trajet['statut'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <?php if (!empty($trajet['reservable'])): ?>
                                    <p class="card-action">
                                        <a class="btn-primary" href="/reservation/<?= (int) $trajet['id'] ?>">Choisir mes places</a>
                                    </p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <section id="mes-reservations" style="margin-bottom: 36px;">
                <p class="greeting">Mes réservations</p>
                <?php if (empty($reservations)): ?>
                    <article class="card">
                        <h2>Aucune réservation</h2>
                        <p>Les réservations que tu confirmeras apparaîtront ici.</p>
                    </article>
                <?php else: ?>
                    <div class="info-grid">
                        <?php foreach ($reservations as $reservation): ?>
                            <article class="card">
                                <h2>
                                    <?= htmlspecialchars((string) $reservation['lieu_depart'], ENT_QUOTES, 'UTF-8') ?>
                                    &rarr;
                                    <?= htmlspecialchars((string) $reservation['lieu_arrivee'], ENT_QUOTES, 'UTF-8') ?>
                                </h2>
                                <p>
                                    Départ : <?= htmlspecialchars((string) $reservation['date_depart'], ENT_QUOTES, 'UTF-8') ?>
                                    à <?= htmlspecialchars((string) $reservation['heure_depart'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p>Places : <?= htmlspecialchars((string) ($reservation['places'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                                <p>Nombre de places : <?= (int) $reservation['nombre_places'] ?></p>
                                <p>Total : <?= number_format((int) $reservation['montant_total'], 0, ',', ' ') ?> Ar</p>
                                <p>État : <?= htmlspecialchars((string) $reservation['statut'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php if (!empty($reservation['historique_statuts'])): ?>
                                    <details>
                                        <summary>Historique des changements</summary>
                                        <ol>
                                            <?php foreach ($reservation['historique_statuts'] as $entry): ?>
                                                <li>
                                                    <?= htmlspecialchars((string) $entry['old_status'], ENT_QUOTES, 'UTF-8') ?>
                                                    &rarr;
                                                    <?= htmlspecialchars((string) $entry['new_status'], ENT_QUOTES, 'UTF-8') ?>
                                                    (<?= htmlspecialchars((string) $entry['created_at'], ENT_QUOTES, 'UTF-8') ?>)
                                                </li>
                                            <?php endforeach; ?>
                                        </ol>
                                    </details>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="info-grid" id="contact">
                <article class="card">
                    <h2>À propos du service</h2>
                    <p>
                        Une plateforme pensée pour centraliser l'organisation des départs, des véhicules
                        et des passagers autour du transport en taxi-brousse.
                    </p>
                </article>

                <article class="card">
                    <h2>Contact</h2>
                    <p>Email : contact@taxibrousse.mg</p>
                    <p>Téléphone : +261 34 00 000 00</p>
                    <p>Lieu : Antananarivo</p>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
