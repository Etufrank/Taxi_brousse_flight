<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur - Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="page">
        <header class="header">
            <a href="/admin/dashboard" class="logo">TAXI-BROUSSE <small>ADMIN</small></a>
            <nav class="nav">
                <a href="#statistiques">Statistiques</a>
                <a href="#gestion">Gestion</a>
                <a href="/logout" class="btn-primary">Se déconnecter</a>
            </nav>
        </header>

        <main class="main">
            <section class="hero" id="statistiques">
                <p class="greeting">
                    Bonjour<?= !empty($_SESSION['nom']) ? ' ' . htmlspecialchars($_SESSION['nom']) : '' ?>, espace administrateur
                </p>
                <h1>Pilotage de la plateforme Taxi-Brousse.</h1>
                <p class="lead">
                    Supervisez les utilisateurs, les rôles, les trajets et l'activité globale des gares routières depuis votre tableau de bord.
                </p>
                <div class="actions">
                    <a href="/admin/utilisateurs" class="btn-primary">Gérer les utilisateurs</a>
                    <a href="/admin/trajets" class="btn-ghost">Gérer les trajets</a>
                </div>
            </section>

            <section class="info-grid" id="gestion">
                <article class="card">
                    <h2>Utilisateurs & Rôles</h2>
                    <p>Comptes inscrits : <strong><?= (int) ($stats['utilisateurs'] ?? 0) ?></strong></p>
                    <p>Gestionnaires actifs : <strong><?= (int) ($stats['gestionnaires'] ?? 0) ?></strong></p>
                    <p>Clients actifs : <strong><?= (int) ($stats['clients'] ?? 0) ?></strong></p>
                </article>

                <article class="card">
                    <h2>Flotte & Trajets</h2>
                    <p>Véhicules enregistrés : <strong><?= (int) ($stats['vehicules'] ?? 0) ?></strong></p>
                    <p>Départs programmés : <strong><?= (int) ($stats['departs'] ?? 0) ?></strong></p>
                    <p>Réservations du jour : <strong><?= (int) ($stats['reservations'] ?? 0) ?></strong></p>
                </article>

                <article class="card">
                    <h2>Actions rapides</h2>
                    <p><a href="/admin/utilisateurs">Ajouter ou modifier un compte</a></p>
                    <p><a href="/admin/vehicules">Configurer les véhicules</a></p>
                    <p><a href="/admin/tarifs">Mettre à jour les tarifs</a></p>
                </article>
            </section>
        </main>
    </div>
</body>
</html>