<?php
session_start();
require_once '../config.php';
require_once '../helpers.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }

// Statistiques
$statProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$statOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$statUsers    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$statRev      = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

// Dernières commandes
$recentOrders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration — <?= SITE_NAME ?></title>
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
                    <a href="index.php" class="list-group-item list-group-item-action active bg-dark border-dark text-white"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    <a href="manage_products.php" class="list-group-item list-group-item-action"><i class="bi bi-box-seam me-2"></i> Produits</a>
                    <a href="add_product.php" class="list-group-item list-group-item-action"><i class="bi bi-plus-circle me-2"></i> Ajouter Produit</a>
                    <a href="add_category.php" class="list-group-item list-group-item-action"><i class="bi bi-tags me-2"></i> Catégories</a>
                    <a href="manage_orders.php" class="list-group-item list-group-item-action"><i class="bi bi-cart me-2"></i> Commandes</a>
                    <a href="manage_users.php" class="list-group-item list-group-item-action"><i class="bi bi-people me-2"></i> Clients</a>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-lg-10">
            <h4 class="mb-4">Tableau de bord</h4>
            
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-md-3">
                    <div class="card border-light shadow-sm text-center h-100">
                        <div class="card-body py-4">
                            <i class="bi bi-wallet2 text-muted fs-2 mb-2"></i>
                            <h3 class="fw-bold mb-1"><?= price($statRev) ?></h3>
                            <div class="text-muted small">Chiffre d'affaires</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card border-light shadow-sm text-center h-100">
                        <div class="card-body py-4">
                            <i class="bi bi-cart-check text-muted fs-2 mb-2"></i>
                            <h3 class="fw-bold mb-1"><?= $statOrders ?></h3>
                            <div class="text-muted small">Commandes</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card border-light shadow-sm text-center h-100">
                        <div class="card-body py-4">
                            <i class="bi bi-box-seam text-muted fs-2 mb-2"></i>
                            <h3 class="fw-bold mb-1"><?= $statProducts ?></h3>
                            <div class="text-muted small">Produits</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card border-light shadow-sm text-center h-100">
                        <div class="card-body py-4">
                            <i class="bi bi-people text-muted fs-2 mb-2"></i>
                            <h3 class="fw-bold mb-1"><?= $statUsers ?></h3>
                            <div class="text-muted small">Clients</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card border-light shadow-sm">
                <div class="card-body p-0">
                    <div class="p-4 border-bottom border-light">
                        <h5 class="mb-0">Dernières commandes</h5>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                        <div class="p-4 text-center text-muted">Aucune commande pour le moment.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4 text-muted font-weight-medium">Réf</th>
                                        <th class="text-muted font-weight-medium">Client</th>
                                        <th class="text-muted font-weight-medium">Date</th>
                                        <th class="text-muted font-weight-medium">Total</th>
                                        <th class="text-muted font-weight-medium">Statut</th>
                                        <th class="px-4 text-end text-muted font-weight-medium">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td class="px-4 font-monospace small">#<?= htmlspecialchars($order['payment_ref'] ?? str_pad($order['id'],6,'0',STR_PAD_LEFT)) ?></td>
                                            <td class="fw-medium text-dark"><?= htmlspecialchars($order['user_name']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                                            <td class="fw-medium text-dark"><?= price($order['total']) ?></td>
                                            <td><span class="badge <?= statusBadge($order['status']) ?>"><?= statusLabel($order['status']) ?></span></td>
                                            <td class="px-4 text-end"><a href="manage_orders.php" class="btn btn-light btn-sm">Gérer</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>