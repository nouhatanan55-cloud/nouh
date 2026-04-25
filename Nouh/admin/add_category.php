<?php
session_start();
require_once '../config.php';
require_once '../helpers.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }

$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $icon = trim($_POST['icon']);
    
    if (empty($name)) {
        $error = "Le nom est obligatoire.";
    } else {
        $pdo->prepare("INSERT INTO categories (name, icon) VALUES (?, ?)")->execute([$name, $icon ?: 'bi-tag']);
        $success = "Catégorie ajoutée.";
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégories — <?= SITE_NAME ?></title>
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
                    <a href="add_category.php" class="list-group-item list-group-item-action active bg-dark border-dark text-white"><i class="bi bi-tags me-2"></i> Catégories</a>
                    <a href="manage_orders.php" class="list-group-item list-group-item-action"><i class="bi bi-cart me-2"></i> Commandes</a>
                    <a href="manage_users.php" class="list-group-item list-group-item-action"><i class="bi bi-people me-2"></i> Clients</a>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-lg-10">
            <h4 class="mb-4">Gestion des Catégories</h4>
            
            <div class="row g-4">
                <div class="col-md-5">
                    <div class="card border-light shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="mb-4">Ajouter une catégorie</h5>
                            <?php if ($success): ?><div class="alert alert-success py-2 small"><?= $success ?></div><?php endif; ?>
                            <?php if ($error): ?><div class="alert alert-danger py-2 small"><?= $error ?></div><?php endif; ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-medium small">Nom</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-medium small">Icône Bootstrap (ex: bi-tag)</label>
                                    <input type="text" name="icon" class="form-control" placeholder="bi-tag">
                                </div>
                                <button type="submit" class="btn btn-dark w-100">Ajouter</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-7">
                    <div class="card border-light shadow-sm">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 text-muted">ID</th>
                                    <th class="text-muted">Nom</th>
                                    <th class="text-muted">Icône</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $c): ?>
                                    <tr>
                                        <td class="px-4 text-muted">#<?= $c['id'] ?></td>
                                        <td class="fw-medium text-dark"><?= htmlspecialchars($c['name']) ?></td>
                                        <td><i class="bi <?= htmlspecialchars($c['icon']) ?> fs-5 text-muted"></i> <span class="ms-2 small text-muted"><?= htmlspecialchars($c['icon']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>