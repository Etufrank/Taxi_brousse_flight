<?php
$users = $users ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs — Taxi-Brousse</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <div><strong>Taxi-Brousse</strong> — Gestion des comptes</div>
        <nav>
            <a href="/admin/dashboard">Tableau de bord</a>
            <a href="/">Accueil</a>
            <a href="/logout">Déconnexion</a>
        </nav>
    </header>
    <main>
        <h1>Utilisateurs &amp; clients</h1>

        <section class="panel">
            <h2>Nouveau compte</h2>
            <form class="form-grid" method="post" action="/users">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="text" name="nom" placeholder="Nom" required>
                <input type="text" name="prenom" placeholder="Prénom" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="mot_de_passe" placeholder="Mot de passe (6 min.)" minlength="6" required>
                <select name="role_id">
                    <option value="2">Client (user)</option>
                    <option value="4">Gestionnaire</option>
                    <option value="1">Admin</option>
                </select>
                <button type="submit">Créer</button>
            </form>
        </section>

        <section class="panel">
            <h2>Liste des comptes</h2>
            <?php if ($users === []): ?>
                <p>Aucun utilisateur enregistré.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom &amp; prénom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Vérification email</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <?php
                            $id = (int) $u['id'];
                            $nom = htmlspecialchars((string) $u['nom'], ENT_QUOTES, 'UTF-8');
                            $prenom = htmlspecialchars((string) $u['prenom'], ENT_QUOTES, 'UTF-8');
                            $email = htmlspecialchars((string) $u['email'], ENT_QUOTES, 'UTF-8');
                            $roleId = (int) $u['role_id'];
                            $actif = (int) $u['actif'];
                            ?>
                            <tr>
                                <td><?= $id ?></td>
                                <td><?= $nom . ' ' . $prenom ?></td>
                                <td><?= $email ?></td>
                                <td><?= $roleId === 1 ? 'Admin' : ($roleId === 4 ? 'Gestionnaire' : 'Client') ?></td>
                                <td>
                                    <?= empty($u['email_verified_at']) ? 'À vérifier' : 'Vérifié' ?>
                                    <?php if (!empty($u['pending_email'])): ?>
                                        <br>En attente : <?= htmlspecialchars((string) $u['pending_email'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= $actif === 1 ? 'Actif' : 'Inactif' ?></td>
                                <td>
                                    <form class="inline-form" method="post" action="/users/<?= $id ?>/update">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="text" name="nom" value="<?= $nom ?>" required>
                                        <input type="text" name="prenom" value="<?= $prenom ?>" required>
                                        <input type="email" name="email" value="<?= $email ?>" required>
                                        <select name="role_id">
                                            <option value="2" <?= $roleId === 2 ? 'selected' : '' ?>>Client</option>
                                            <option value="4" <?= $roleId === 4 ? 'selected' : '' ?>>Gestionnaire</option>
                                            <option value="1" <?= $roleId === 1 ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                        <select name="actif">
                                            <option value="1" <?= $actif === 1 ? 'selected' : '' ?>>Actif</option>
                                            <option value="0" <?= $actif === 0 ? 'selected' : '' ?>>Inactif</option>
                                        </select>
                                        <button type="submit">Enregistrer</button>
                                    </form>
                                    <form class="inline-form" method="post" action="/users/<?= $id ?>/delete" onsubmit="return confirm('Confirmer la suppression de ce compte ?');" style="margin-top:6px;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>