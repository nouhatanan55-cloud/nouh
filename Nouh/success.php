<?php
require_once 'header.php';

if (!$isLoggedIn) { header("Location: login.php"); exit; }
if (!isset($_GET['order_id'])) { header("Location: index.php"); exit; }

$order_id = (int)$_GET['order_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) { header("Location: index.php"); exit; }
?>

<div class="container py-5 d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="card border-light shadow-sm text-center w-100" style="max-width: 500px;">
        <div class="card-body p-4 p-md-5">
            
            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px; font-size: 2.5rem;">
                <i class="bi bi-check-lg"></i>
            </div>
            
            <h3 class="mb-3">Commande Confirmée</h3>
            <p class="text-muted mb-4">Merci pour votre achat. Votre commande a été traitée avec succès.</p>
            
            <div class="bg-light-subtle border border-light rounded p-4 mb-5">
                <div class="small text-muted mb-1">Référence de la commande</div>
                <div class="fs-5 fw-bold text-dark font-monospace">#<?= htmlspecialchars($order['payment_ref'] ?? str_pad($order['id'], 6, '0', STR_PAD_LEFT)) ?></div>
            </div>
            
            <div class="d-flex gap-3 justify-content-center">
                <a href="orders.php" class="btn btn-outline-dark px-4">Suivi</a>
                <a href="products.php" class="btn btn-dark px-4">Boutique</a>
            </div>
            
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
