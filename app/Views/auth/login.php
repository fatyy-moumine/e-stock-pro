<?php
$erreurs = $erreurs ?? [];
$ancienEmail = $ancienEmail ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - E-Stock Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <span class="login-badge">E-Stock Pro</span>
        <h1>Connexion</h1>
        <p class="subtitle">Connectez-vous à votre espace de gestion</p>

        <?php if (!empty($erreurs['global'])): ?>
            <div class="alert-error">
                <?= function_exists('e') ? e($erreurs['global']) : htmlspecialchars($erreurs['global'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=auth/login">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= function_exists('e') ? e($ancienEmail) : htmlspecialchars($ancienEmail, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="exemple@domaine.com"
                    required
                    autofocus
                >
                <?php if (!empty($erreurs['email'])): ?>
                    <div class="error-text">
                        <?= function_exists('e') ? e($erreurs['email']) : htmlspecialchars($erreurs['email'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    placeholder="••••••••"
                    required
                >
                <?php if (!empty($erreurs['mot_de_passe'])): ?>
                    <div class="error-text">
                        <?= function_exists('e') ? e($erreurs['mot_de_passe']) : htmlspecialchars($erreurs['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>