<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Lalana Be</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-header">
            <h1>Mot de passe oublié</h1>
        </div>
        <p class="auth-sub">Entrez l'adresse liée au compte. Pour cette version de démonstration, le lien est écrit dans la boîte mail locale de test, hors du dossier public.</p>

        <?php if (!empty($error)): ?>
            <p class="auth-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="/forgot-password">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field full">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="auth-actions">
                <button class="btn sun" type="submit">Continuer</button>
            </div>
        </form>

        <div class="auth-footer">
            <span>Vous vous en souvenez ?</span>
            <a href="/login">Retour à la connexion</a>
        </div>
    </div>
</body>
</html>