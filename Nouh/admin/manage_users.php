<?php
session_start();
require_once '../config.php';
require_once '../helpers.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients — <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light-subtle">

<nav class="navbar navbar-expand-lg bg-white border-bottom border-light sticky-top py-3">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-dark fw-bold" href="index.php">Admin <?= SITE_NAME ?></a>
        <div class="d-flex align-items-center gap-3">
            <a href="../index.php" class="btn btn-light btn-sm">Boutique</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 mb-4">
            <div class="card border-light shadow-sm">
                <div class="list-group list-group-flush rounded">
                    <a href="index.php" class="list-group-item list-group-item-action"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    <a href="manage_products.php" class="list-group-item list-group-item-action"><i class="bi bi-box-seam me-2"></i> Produits</a>
                    <a href="add_product.php" class="list-group-item list-group-item-action"><i class="bi bi-plus-circle me-2"></i> Ajouter Produit</a>
                    <a href="add_category.php" class="list-group-item list-group-item-action"><i class="bi bi-tags me-2"></i> Catégories</a>
                    <a href="manage_orders.php" class="list-group-item list-group-item-action"><i class="bi bi-cart me-2"></i> Commandes</a>
                    <a href="manage_users.php" class="list-group-item list-group-item-action active bg-dark border-dark text-white"><i class="bi bi-people me-2"></i> Clients</a>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-lg-10">
            <h4 class="mb-4">Clients</h4>
            
            <div class="card border-light shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 text-muted">ID</th>
                                <th class="text-muted">Nom</th>
                                <th class="text-muted">Email</th>
                                <th class="text-muted">Rôle</th>
                                <th class="px-4 text-end text-muted">Inscription</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td class="px-4 text-muted">#<?= $u['id'] ?></td>
                                    <td class="fw-medium text-dark"><?= htmlspecialchars($u['name']) ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($u['email']) ?></td>
                                    <td>
                                        <?php if ($u['role'] === 'admin'): ?>
                                            <span class="badge bg-dark">Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-light border text-dark">Client</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 text-end text-muted small"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
