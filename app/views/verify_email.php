<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification email - Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="auth-page">
    <main class="auth-box">
        <div class="auth-header">
            <h1>Vérification de l'adresse email</h1>
        </div>
        <p class="auth-sub"><?= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') ?></p>
        <div class="auth-footer">
            <a href="/login">Retour à la connexion</a>
        </div>
    </main>
</body>
</html>
