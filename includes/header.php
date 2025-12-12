<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Voitures d\'occasion' ?></title>
    <link rel="stylesheet" href="/voitures-occasion/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/voitures-occasion/index.php" class="logo">🚗 VoituresOccasion</a>
            <ul class="nav-menu">
                <li><a href="/voitures-occasion/index.php">Accueil</a></li>
<?php if (isLoggedIn()): ?>
    <li><a href="/voitures-occasion/favoris.php">Mes Favoris</a></li>
    <?php if (isAdmin()): ?>
        <li><a href="/voitures-occasion/ajouter_voiture.php" style="background-color: #e74c3c; padding: 0.5rem 1rem; border-radius: 4px;">➕ Ajouter une annonce</a></li>
    <?php endif; ?>
    <li class="user-info">
        <?php if (isAdmin()): ?>
            <span style="background-color: #f39c12; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem;">👑 ADMIN</span>
        <?php endif; ?>
        Bonjour, <?= sanitize(getUserName()) ?>
                        <a href="/voitures-occasion/logout.php" class="btn-logout">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <li><a href="/voitures-occasion/login.php">Connexion</a></li>
                    <li><a href="/voitures-occasion/register.php">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="container">