<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Forum') ?> - Forum Maisonneuve</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="header-top">
            <h1><a href="index.php">Forum Collège Maisonneuve</a></h1>
            <nav class="user-menu">
                <?php if (isset($_SESSION['id'])): ?>
                    <span class="user-name">👤 <?= htmlspecialchars($_SESSION['nom']) ?></span>
                    <a href="logout.php" class="btn-logout">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Connexion</a>
                <?php endif; ?>
            </nav>
        </div>
        <nav class="nav-main">
            <a href="index.php">Accueil</a>
            <?php if (isset($_SESSION['id'])): ?>
                <a href="article-create.php">Nouvel article</a>
            <?php else: ?>
                <a href="user-store.php">Inscription</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>