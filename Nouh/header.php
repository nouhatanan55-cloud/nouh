<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';
require_once 'helpers.php';

$isLoggedIn = isset($_SESSION['user_id']);
$cartCount  = $isLoggedIn ? getCartCount($pdo) : 0;
$userName   = $isLoggedIn ? $_SESSION['name'] : '';
$isAdmin    = $isLoggedIn && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> — L'Essentiel Minimaliste</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand text-dark" href="index.php"><?= SITE_NAME ?></a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Catalogue</a></li>
                <li class="nav-item"><a class="nav-link" href="#">À Propos</a></li>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <a href="view_cart.php" class="text-dark position-relative text-decoration-none">
                    <i class="bi bi-bag fs-5"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-black" style="font-size: 0.6rem;">
                            <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                </a>
                
                <?php if ($isLoggedIn): ?>
                    <div class="dropdown">
                        <a href="#" class="text-dark text-decoration-none dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                            <span class="fw-medium small"><?= htmlspecialchars($userName) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-light shadow-sm">
                            <li><a class="dropdown-item small" href="profile.php">Mon Compte</a></li>
                            <li><a class="dropdown-item small" href="orders.php">Mes Commandes</a></li>
                            <?php if ($isAdmin): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item small text-primary" href="admin/index.php">Administration</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item small text-danger" href="logout.php">Déconnexion</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="text-dark text-decoration-none small fw-medium">Connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
