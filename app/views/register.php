<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Lalana Be</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-header">
            <h1>Créer un compte</h1>
        </div>
        <p class="auth-sub">Rejoignez la coopérative pour gérer vos trajets et réservations.</p>

        <?php if (!empty($error)): ?>
            <p class="auth-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <p class="auth-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="/register">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="field">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>

            <div class="field full">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="field full">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="6" required>
            </div>

            <div class="auth-actions">
                <button class="btn sun" type="submit">S'inscrire</button>
            </div>
        </form>

        <div class="auth-footer">
            <span>Déjà un compte ?</span>
            <a href="/login">Se connecter</a>
        </div>
    </div>
</body>
</html>