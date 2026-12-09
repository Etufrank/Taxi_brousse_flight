<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="page">
        <header class="header">
            <a href="/" class="logo">TAXI-BROUSSE</a>
            <nav class="nav">
                <a href="#presentation">Présentation</a>
                <a href="#trajets">Trajets</a>
                <a href="#contact">Contact</a>
                <a href="/login" class="btn-primary">Se connecter</a>
            </nav>
        </header>

        <main class="main">
            <section class="hero" id="presentation">
                <p class="greeting">Bonjour et bienvenue</p>
                <h1>Le transport interurbain en taxi-brousse, simple et organisé.</h1>
                <p class="lead">
                    Le taxi-brousse assure les liaisons régulières entre les villes et les gares routières.
                    Connectez-vous à votre compte pour accéder à votre espace et suivre vos trajets.
                </p>
                <div class="actions">
                    <a href="/login" class="btn-primary">Se connecter</a>
                    <a href="/register" class="btn-ghost">Créer un compte</a>
                </div>
            </section>

            <section id="trajets" style="margin-bottom: 36px;">
                <p class="greeting">Prochains départs</p>
                <?php if (empty($trajets)): ?>
                    <article class="card">
                        <h2>Aucun trajet disponible</h2>
                        <p>Aucun départ n'est programmé pour le moment.</p>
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
                                    Départ : <?= htmlspecialchars((string) $trajet['date_depart'], ENT_QUOTES, 'UTF-8') ?>
                                    à <?= htmlspecialchars((string) $trajet['heure_depart'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <?php if (isset($trajet['distance_km'], $trajet['prix_personne'])): ?>
                                    <p>
                                        <?= (int) $trajet['distance_km'] ?> km &middot;
                                        <?= number_format((int) $trajet['prix_personne'], 0, ',', ' ') ?> Ar
                                    </p>
                                <?php endif; ?>
                                <?php if (isset($trajet['vehicule_marque'], $trajet['numero_matricule'])): ?>
                                    <p>
                                        Véhicule : <?= htmlspecialchars((string) $trajet['vehicule_marque'], ENT_QUOTES, 'UTF-8') ?>
                                        (<?= htmlspecialchars((string) $trajet['numero_matricule'], ENT_QUOTES, 'UTF-8') ?>)
                                    </p>
                                <?php endif; ?>
                                <p>
                                    Statut : <?= htmlspecialchars((string) $trajet['statut'], ENT_QUOTES, 'UTF-8') ?>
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
