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
        <p class="auth-sub">Entrez l'email associé à votre compte pour générer un lien de réinitialisation.</p>

        <?php if (!empty($error)): ?>
            <p class="auth-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (!empty($resetLink)): ?>
            <div class="auth-success">
                Lien prêt (valide 15 min) :
                <a href="<?= htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') ?>">Réinitialiser mon mot de passe</a>
            </div>
        <?php endif; ?>

        <form class="auth-form" method="post" action="/forgot-password">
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