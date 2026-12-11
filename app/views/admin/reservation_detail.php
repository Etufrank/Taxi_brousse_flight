<?php
$reservation = $reservation ?? [];
$history = $history ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail réservation #<?= (int) ($reservation['id'] ?? 0) ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="header">
        <a href="/admin/reservations" class="logo">TAXI-BROUSSE</a>
        <nav class="nav"><a href="/admin/journal">Journal</a><a href="/logout">Déconnexion</a></nav>
    </header>
    <main class="main">
        <article class="card">
            <h1>Réservation #<?= (int) $reservation['id'] ?></h1>
            <p>Client : <?= htmlspecialchars(trim((string) $reservation['prenom'] . ' ' . (string) $reservation['nom']), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars((string) $reservation['email'], ENT_QUOTES, 'UTF-8') ?>)</p>
            <p>Trajet : <?= htmlspecialchars((string) $reservation['lieu_depart'] . ' → ' . (string) $reservation['lieu_arrivee'], ENT_QUOTES, 'UTF-8') ?></p>
            <p>Départ : <?= htmlspecialchars((string) $reservation['date_depart'] . ' ' . (string) $reservation['heure_depart'], ENT_QUOTES, 'UTF-8') ?></p>
            <p>Places : <?= htmlspecialchars((string) ($reservation['places'] ?? ''), ENT_QUOTES, 'UTF-8') ?> (<?= (int) $reservation['nombre_places'] ?>)</p>
            <p>Total : <?= number_format((int) $reservation['montant_total'], 0, ',', ' ') ?> Ar</p>
            <p>Statut : <?= htmlspecialchars((string) $reservation['statut'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php if ($reservation['statut'] === 'confirmee'): ?>
                <form method="post" action="/admin/reservations/<?= (int) $reservation['id'] ?>/status" onsubmit="return confirm('Annuler cette réservation et libérer ses places ?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="statut" value="annulee">
                    <button class="danger" type="submit">Annuler la réservation</button>
                </form>
            <?php endif; ?>
        </article>
        <section class="panel">
            <h2>Historique des statuts</h2>
            <?php if ($history === []): ?>
                <p>Aucun changement de statut enregistré.</p>
            <?php else: ?>
                <ol>
                    <?php foreach ($history as $entry): ?>
                        <li>
                            <?= htmlspecialchars((string) $entry['old_status'], ENT_QUOTES, 'UTF-8') ?>
                            &rarr;
                            <?= htmlspecialchars((string) $entry['new_status'], ENT_QUOTES, 'UTF-8') ?>
                            — <?= htmlspecialchars(trim((string) ($entry['prenom'] ?? '') . ' ' . (string) ($entry['nom'] ?? 'Utilisateur supprimé')), ENT_QUOTES, 'UTF-8') ?>
                            — <?= htmlspecialchars((string) $entry['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
            <a href="/admin/reservations">Retour à la liste</a>
        </section>
    </main>
</body>
</html>
