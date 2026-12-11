<?php
$reservations = $reservations ?? [];
$filters = $filters ?? [];
$pagination = $pagination ?? ['page' => 1, 'total_pages' => 1, 'total' => 0];
$query = array_filter($filters, static fn($value) => $value !== '' && $value !== 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations — Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="header">
        <a href="/admin/dashboard" class="logo">TAXI-BROUSSE</a>
        <nav class="nav"><a href="/admin/journal">Journal</a><a href="/logout">Déconnexion</a></nav>
    </header>
    <main class="main">
        <h1>Réservations</h1>
        <?php if (!empty($_SESSION['admin_message'])): ?>
            <p class="reservation-success" role="status"><?= htmlspecialchars((string) $_SESSION['admin_message'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php unset($_SESSION['admin_message']); ?>
        <?php endif; ?>
        <form method="get" action="/admin/reservations" class="card form-grid">
            <label>Statut
                <select name="status">
                    <option value="">Tous</option>
                    <option value="confirmee" <?= ($filters['status'] ?? '') === 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
                    <option value="annulee" <?= ($filters['status'] ?? '') === 'annulee' ? 'selected' : '' ?>>Annulée</option>
                </select>
            </label>
            <label>ID client <input type="number" min="1" name="user_id" value="<?= (int) ($filters['user_id'] ?? 0) ?>"></label>
            <label>Date de réservation <input type="date" name="date" value="<?= htmlspecialchars((string) ($filters['date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
            <button type="submit">Filtrer</button>
        </form>
        <section class="panel">
            <?php if ($reservations === []): ?>
                <p>Aucune réservation pour ces critères.</p>
            <?php else: ?>
                <table>
                    <thead><tr><th>Client</th><th>Trajet</th><th>Départ</th><th>Créée le</th><th>Statut</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= htmlspecialchars(trim((string) $reservation['prenom'] . ' ' . (string) $reservation['nom']), ENT_QUOTES, 'UTF-8') ?> (#<?= (int) $reservation['utilisateur_id'] ?>)</td>
                            <td><?= htmlspecialchars((string) $reservation['lieu_depart'] . ' → ' . (string) $reservation['lieu_arrivee'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $reservation['date_depart'] . ' ' . (string) $reservation['heure_depart'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $reservation['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $reservation['statut'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><a href="/admin/reservations/<?= (int) $reservation['id'] ?>">Détail et historique</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            <nav aria-label="Pagination">
                <?php if ($pagination['page'] > 1): ?>
                    <a href="/admin/reservations?<?= http_build_query(array_merge($query, ['page' => $pagination['page'] - 1])) ?>">Précédent</a>
                <?php endif; ?>
                Page <?= (int) $pagination['page'] ?> / <?= (int) $pagination['total_pages'] ?>
                <?php if ($pagination['page'] < $pagination['total_pages']): ?>
                    <a href="/admin/reservations?<?= http_build_query(array_merge($query, ['page' => $pagination['page'] + 1])) ?>">Suivant</a>
                <?php endif; ?>
            </nav>
        </section>
    </main>
</body>
</html>
