<?php
$events = $events ?? [];
$actions = $actions ?? [];
$pagination = $pagination ?? ['page' => 1, 'total_pages' => 1, 'total' => 0];
$filters = $filters ?? [];
$query = array_filter($filters, static fn($value) => $value !== '' && $value !== 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal d'audit — Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="header">
        <a href="/admin/dashboard" class="logo">TAXI-BROUSSE</a>
        <nav class="nav"><a href="/admin/reservations">Réservations</a><a href="/logout">Déconnexion</a></nav>
    </header>
    <main class="main">
        <h1>Journal des actions sensibles</h1>
        <p>Les mots de passe et les jetons ne sont jamais enregistrés dans ce journal.</p>
        <form method="get" action="/admin/journal" class="card form-grid">
            <label>Action
                <select name="action">
                    <option value="">Toutes</option>
                    <?php foreach ($actions as $action): ?>
                        <option value="<?= htmlspecialchars((string) $action, ENT_QUOTES, 'UTF-8') ?>" <?= ($filters['action'] ?? '') === $action ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) $action, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>ID utilisateur <input type="number" min="1" name="user_id" value="<?= (int) ($filters['user_id'] ?? 0) ?>"></label>
            <label>Depuis <input type="date" name="date_from" value="<?= htmlspecialchars((string) ($filters['date_from'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
            <label>Jusqu'au <input type="date" name="date_to" value="<?= htmlspecialchars((string) ($filters['date_to'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
            <button type="submit">Filtrer</button>
        </form>

        <section class="panel">
            <?php if ($events === []): ?>
                <p>Aucune action ne correspond aux filtres.</p>
            <?php else: ?>
                <table>
                    <thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Cible</th><th>Détails</th></tr></thead>
                    <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $event['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if ($event['actor_user_id'] === null): ?>
                                    Non authentifié
                                <?php else: ?>
                                    <?= htmlspecialchars(trim((string) $event['prenom'] . ' ' . (string) $event['nom']), ENT_QUOTES, 'UTF-8') ?>
                                    (#<?= (int) $event['actor_user_id'] ?>)
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars((string) $event['action'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($event['target_type'] ?? ''), ENT_QUOTES, 'UTF-8') ?> <?= $event['target_id'] !== null ? '#' . (int) $event['target_id'] : '' ?></td>
                            <td><code><?= htmlspecialchars((string) ($event['details'] ?? ''), ENT_QUOTES, 'UTF-8') ?></code></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            <nav aria-label="Pagination">
                <?php if ($pagination['page'] > 1): ?>
                    <a href="/admin/journal?<?= http_build_query(array_merge($query, ['page' => $pagination['page'] - 1])) ?>">Précédent</a>
                <?php endif; ?>
                Page <?= (int) $pagination['page'] ?> / <?= (int) $pagination['total_pages'] ?>
                <?php if ($pagination['page'] < $pagination['total_pages']): ?>
                    <a href="/admin/journal?<?= http_build_query(array_merge($query, ['page' => $pagination['page'] + 1])) ?>">Suivant</a>
                <?php endif; ?>
            </nav>
        </section>
    </main>
</body>
</html>
