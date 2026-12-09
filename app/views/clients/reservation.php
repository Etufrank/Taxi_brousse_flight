<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir mes places - Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="page">
        <header class="header">
            <a href="/clients/accueil" class="logo">TAXI-BROUSSE</a>
            <nav class="nav" aria-label="Navigation principale">
                <a href="/clients/accueil">Mon accueil</a>
                <a href="/logout" class="btn-primary">Se déconnecter</a>
            </nav>
        </header>

        <main class="main">
            <section class="hero">
                <p class="greeting">Réservation</p>
                <h1>Choisis tes places</h1>

                <?php if ($trip): ?>
                    <p class="lead">
                        <?= htmlspecialchars((string) $trip['lieu_depart'], ENT_QUOTES, 'UTF-8') ?>
                        &rarr;
                        <?= htmlspecialchars((string) $trip['lieu_arrivee'], ENT_QUOTES, 'UTF-8') ?>
                        — <?= htmlspecialchars((string) $trip['date_depart'], ENT_QUOTES, 'UTF-8') ?>
                        à <?= htmlspecialchars((string) $trip['heure_depart'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <p class="lead">
                        <?= htmlspecialchars((string) $trip['vehicule_marque'], ENT_QUOTES, 'UTF-8') ?>
                        · <?= number_format((int) $trip['prix_personne'], 0, ',', ' ') ?> Ar par place
                    </p>
                <?php endif; ?>
            </section>

            <?php if (!empty($error)): ?>
                <article class="card reservation-error" role="alert">
                    <p><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endif; ?>

            <?php if ($trip && !empty($seats)): ?>
                <section class="card seat-card">
                    <div class="seat-legend" aria-label="Légende des places">
                        <span><i class="seat-legend-free"></i> Libre</span>
                        <span><i class="seat-legend-taken"></i> Réservée</span>
                    </div>

                    <form method="post" action="/reservations">
                        <input type="hidden" name="trajet_id" value="<?= (int) $trip['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                        <div class="seat-grid">
                            <?php foreach ($seats as $seat): ?>
                                <?php $isTaken = (int) $seat['reserve'] === 1; ?>
                                <label class="seat-option<?= $isTaken ? ' seat-option-taken' : '' ?>">
                                    <input
                                        type="checkbox"
                                        name="places[]"
                                        value="<?= (int) $seat['id'] ?>"
                                        <?= $isTaken ? 'disabled' : '' ?>
                                    >
                                    <span>Place <?= (int) $seat['numero'] ?></span>
                                    <small><?= $isTaken ? 'Réservée' : 'Libre' ?></small>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="actions seat-actions">
                            <button type="submit" class="btn-primary">Confirmer ma réservation</button>
                            <a href="/clients/accueil" class="btn-ghost">Retour aux trajets</a>
                        </div>
                    </form>
                </section>
            <?php elseif ($trip && empty($seats)): ?>
                <article class="card">
                    <h2>Plan des places indisponible</h2>
                    <p>Les places de ce véhicule doivent être configurées avant de prendre une réservation.</p>
                    <p><a href="/clients/accueil" class="btn-ghost">Retour aux trajets</a></p>
                </article>
            <?php else: ?>
                <a href="/clients/accueil" class="btn-ghost">Retour à l’accueil client</a>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
