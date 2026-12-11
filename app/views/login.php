<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Lalana Be</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-header">
            <h1>Connexion</h1>
        </div>
        <p class="auth-sub">Connectez-vous à votre espace.</p>

        <?php if (!empty($error)): ?>
            <p class="auth-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (!empty($showVerificationResend)): ?>
            <form class="auth-form" method="post" action="/verify-email/resend">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="field full">
                    <label for="verification_email">Renvoyer le lien à l'adresse de votre compte</label>
                    <input type="email" id="verification_email" name="email" required>
                </div>
                <button class="btn" type="submit">Renvoyer le lien</button>
            </form>
        <?php endif; ?>

        <form class="auth-form" method="post" action="/login">
            <div class="field full">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="field full">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </div>

            <div class="auth-actions">
                <button class="btn sun" type="submit">Se connecter</button>
                <a class="btn" href="/forgot-password">Mot de passe oublié ?</a>
            </div>
        </form>

        <div class="auth-footer">
            <span>Pas encore de compte ?</span>
            <a href="/register">Créer un compte</a>
        </div>
    </div>
</body>
</html>