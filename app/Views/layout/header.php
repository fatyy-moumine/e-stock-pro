<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Stock Pro</title>
   <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php if (isset($_SESSION['user'])): ?>
        <div class="navbar">
            <div>
                <strong>E-Stock Pro</strong>
                <a href="index.php?route=produit/index">Tableau de bord</a>
                <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN'): ?>
                    <a href="index.php?route=produit/ajouter">+ Nouveau produit</a>
                <?php endif; ?>
                <a href="index.php?route=export/csv">Export CSV</a>
            </div>
            <div>
                <span>
                    <?php echo htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']); ?>
                    (<?php echo htmlspecialchars($_SESSION['user']['role']); ?>)
                </span>
                <a href="index.php?route=auth/logout">Déconnexion</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="container">