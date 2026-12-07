<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page introuvable · Lalana Be</title>
    <link rel="stylesheet" href="/css/login.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-header">
            <h1>Erreur 404</h1>
            <span class="auth-badge">Lalana Be</span>
        </div>
        <p class="auth-sub">Cette route n'existe pas ou n'est pas encore ouverte.</p>

        <?php if (!empty($uri)): ?>
            <p class="auth-error">URL demandée : <?= htmlspecialchars((string) $uri, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <div class="auth-actions">
            <a class="btn sun" href="/">Retour à l'accueil</a>
            <a class="btn" href="/login">Connexion</a>
        </div>
    </div>
</body>
</html>