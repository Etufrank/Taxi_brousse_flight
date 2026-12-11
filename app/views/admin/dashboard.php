<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$nomAdmin = htmlspecialchars((string) ($_SESSION['nom'] ?? 'Admin'), ENT_QUOTES, 'UTF-8');
$stats = $stats ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration — Taxi-Brousse</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f5f5f5; color: #111; }
        header { background: #111; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fff; text-decoration: none; margin-left: 16px; font-size: 14px; }
        main { max-width: 1100px; margin: 28px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-top: 20px; }
        .card { background: #fff; border: 1px solid #e2e2e2; border-radius: 8px; padding: 18px; }
        .card .label { font-size: 13px; color: #555; }
        .card .value { font-size: 28px; font-weight: 700; margin-top: 8px; }
        .actions { margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 10px 16px; border-radius: 6px; background: #111; color: #fff; text-decoration: none; font-size: 14px; }
        .btn.secondary { background: #fff; color: #111; border: 1px solid #111; }
    </style>
</head>
<body>
    <header>
        <div><strong>Taxi-Brousse</strong> — Espace Admin</div>
        <nav>
            <span><?= $nomAdmin ?></span>
            <a href="/">Accueil</a>
            <a href="/users">Utilisateurs</a>
            <a href="/admin/reservations">Réservations</a>
            <a href="/admin/journal">Journal</a>
            <a href="/logout">Déconnexion</a>
        </nav>
    </header>
    <main>
        <h1>Tableau de bord</h1>
        <div class="grid">
            <div class="card">
                <div class="label">Utilisateurs actifs</div>
                <div class="value"><?= (int) ($stats['utilisateurs'] ?? 0) ?></div>
            </div>
            <div class="card">
                <div class="label">Clients actifs</div>
                <div class="value"><?= (int) ($stats['clients'] ?? 0) ?></div>
            </div>
            <div class="card">
                <div class="label">Gestionnaires actifs</div>
                <div class="value"><?= (int) ($stats['gestionnaires'] ?? 0) ?></div>
            </div>
            <div class="card">
                <div class="label">Véhicules actifs</div>
                <div class="value"><?= (int) ($stats['vehicules'] ?? 0) ?></div>
            </div>
            <div class="card">
                <div class="label">Départs programmés</div>
                <div class="value"><?= (int) ($stats['departs'] ?? 0) ?></div>
            </div>
            <div class="card">
                <div class="label">Réservations du jour</div>
                <div class="value"><?= (int) ($stats['reservations'] ?? 0) ?></div>
            </div>
        </div>
        <div class="actions">
            <a class="btn" href="/users">Gérer les utilisateurs &amp; clients</a>
            <a class="btn secondary" href="/">Voir les trajets</a>
        </div>
    </main>
</body>
</html>