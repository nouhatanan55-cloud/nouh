<?php
session_start();
require_once '../config.php';
require_once '../helpers.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status   = $_POST['status'];
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $order_id]);
    header("Location: manage_orders.php?updated=1");
    exit;
}

$orders = $pdo->query("SELECT o.*, u.name as user_name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
$statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes — <?= SITE_NAME ?></title>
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
                    <a href="manage_orders.php" class="list-group-item list-group-item-action active bg-dark border-dark text-white"><i class="bi bi-cart me-2"></i> Commandes</a>
                    <a href="manage_users.php" class="list-group-item list-group-item-action"><i class="bi bi-people me-2"></i> Clients</a>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-lg-10">
            <h4 class="mb-4">Gestion des Commandes</h4>
            
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success bg-white border-success text-success border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-check-circle me-2"></i>Statut mis à jour.</div>
            <?php endif; ?>

            <div class="card border-light shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 text-muted">Réf</th>
                                <th class="text-muted">Client</th>
                                <th class="text-muted">Date</th>
                                <th class="text-muted">Total</th>
                                <th class="text-muted">Statut</th>
                                <th class="px-4 text-end text-muted">Mise à jour</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td class="px-4 font-monospace fw-medium">#<?= htmlspecialchars($o['payment_ref'] ?? str_pad($o['id'],6,'0',STR_PAD_LEFT)) ?></td>
                                    <td>
                                        <div class="fw-medium text-dark"><?= htmlspecialchars($o['user_name']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($o['email']) ?></div>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                                    <td class="fw-medium"><?= price($o['total']) ?></td>
                                    <td><span class="badge <?= statusBadge($o['status']) ?>"><?= statusLabel($o['status']) ?></span></td>
                                    <td class="px-4 text-end">
                                        <form method="POST" class="d-flex gap-2 justify-content-end">
                                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                            <select name="status" class="form-select form-select-sm border-light" style="width: 140px;">
                                                <?php foreach ($statuses as $st): ?>
                                                    <option value="<?= $st ?>" <?= $st == $o['status'] ? 'selected' : '' ?>><?= statusLabel($st) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-dark btn-sm"><i class="bi bi-check2"></i></button>
                                        </form>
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
