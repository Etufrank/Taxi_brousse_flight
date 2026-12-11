<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe - Lalana Be</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-header">
            <h1>Nouveau mot de passe</h1>
        </div>
        <p class="auth-sub">Choisissez un nouveau mot de passe d'au moins 6 caractères.</p>

        <?php if (!empty($error)): ?>
            <p class="auth-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (!empty($valid)): ?>
            <form class="auth-form" method="post" action="/reset-password">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <div class="field full">
                    <label for="mot_de_passe">Nouveau mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="6" required>
                </div>

                <div class="field full">
                    <label for="confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="confirmation" name="confirmation" minlength="6" required>
                </div>

                <div class="auth-actions">
                    <button class="btn sun" type="submit">Enregistrer</button>
                </div>
            </form>
        <?php else: ?>
            <div class="auth-actions">
                <a class="btn sun" href="/forgot-password">Faire une nouvelle demande</a>
            </div>
        <?php endif; ?>

        <div class="auth-footer">
            <span>Accès compte</span>
            <a href="/login">Retour à la connexion</a>
        </div>
    </div>
</body>
</html>