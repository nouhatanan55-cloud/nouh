<?php
session_start();
require_once '../config.php';
require_once '../helpers.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = (int)$_GET['id'];
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    header("Location: manage_products.php?deleted=1");
    exit;
}

$products = $pdo->query("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits — <?= SITE_NAME ?></title>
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
                    <a href="manage_products.php" class="list-group-item list-group-item-action active bg-dark border-dark text-white"><i class="bi bi-box-seam me-2"></i> Produits</a>
                    <a href="add_product.php" class="list-group-item list-group-item-action"><i class="bi bi-plus-circle me-2"></i> Ajouter Produit</a>
                    <a href="add_category.php" class="list-group-item list-group-item-action"><i class="bi bi-tags me-2"></i> Catégories</a>
                    <a href="manage_orders.php" class="list-group-item list-group-item-action"><i class="bi bi-cart me-2"></i> Commandes</a>
                    <a href="manage_users.php" class="list-group-item list-group-item-action"><i class="bi bi-people me-2"></i> Clients</a>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Catalogue Produits</h4>
                <a href="add_product.php" class="btn btn-dark"><i class="bi bi-plus"></i> Nouveau</a>
            </div>
            
            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success bg-white border-success text-success border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-check-circle me-2"></i>Produit supprimé.</div>
            <?php endif; ?>

            <div class="card border-light shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 text-muted">Image</th>
                                <th class="text-muted">Nom</th>
                                <th class="text-muted">Catégorie</th>
                                <th class="text-muted">Prix</th>
                                <th class="text-muted">Stock</th>
                                <th class="px-4 text-end text-muted">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td class="px-4"><img src="<?= htmlspecialchars($p['image']) ?>" class="rounded bg-light" style="width:50px;height:50px;object-fit:contain;"></td>
                                    <td class="fw-medium text-dark"><?= htmlspecialchars($p['title']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['cat_name'] ?? 'Non classé') ?></span></td>
                                    <td class="fw-medium"><?= price($p['offer']) ?></td>
                                    <td>
                                        <?php if ($p['stock'] > 10): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success"><?= $p['stock'] ?> en stock</span>
                                        <?php elseif ($p['stock'] > 0): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning">Limité (<?= $p['stock'] ?>)</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger">Épuisé</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 text-end">
                                        <a href="manage_products.php?action=delete&id=<?= $p['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Supprimer ce produit ?');"><i class="bi bi-trash"></i></a>
                                    </td>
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