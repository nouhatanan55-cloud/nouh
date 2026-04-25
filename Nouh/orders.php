<?php
require_once 'header.php';

if (!$isLoggedIn) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<div class="container py-5 mb-5">
    <h2 class="mb-5">Mes Commandes</h2>

    <?php if (empty($orders)): ?>
        <div class="text-center py-5 bg-light-subtle rounded border-light border border-dashed">
            <i class="bi bi-box-seam text-muted mb-3" style="font-size: 3rem;"></i>
            <h4 class="mb-2">Aucune commande</h4>
            <p class="text-muted mb-4">Vous n'avez pas encore passé de commande sur notre boutique.</p>
            <a href="products.php" class="btn btn-dark px-4">Découvrir le catalogue</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
                <div class="col-12">
                    <div class="card border-light shadow-sm overflow-hidden">
                        
                        <div class="card-header bg-light-subtle py-3 border-bottom border-light d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div class="d-flex flex-wrap gap-4 gap-md-5">
                                <div>
                                    <div class="small text-muted mb-1">Date</div>
                                    <div class="fw-medium text-dark"><?= date('d/m/Y', strtotime($order['created_at'])) ?></div>
                                </div>
                                <div>
                                    <div class="small text-muted mb-1">Total TTC</div>
                                    <div class="fw-medium text-dark"><?= price($order['total']) ?></div>
                                </div>
                                <div>
                                    <div class="small text-muted mb-1">Réf. Commande</div>
                                    <div class="text-dark font-monospace">#<?= htmlspecialchars($order['payment_ref'] ?? str_pad($order['id'],6,'0',STR_PAD_LEFT)) ?></div>
                                </div>
                            </div>
                            <div>
                                <span class="badge <?= statusBadge($order['status']) ?> px-3 py-2 fw-medium"><?= statusLabel($order['status']) ?></span>
                            </div>
                        </div>
                        
                        <div class="card-body p-0">
                            <?php
                                $itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                                $itemStmt->execute([$order['id']]);
                                $items = $itemStmt->fetchAll();
                                foreach ($items as $index => $item):
                            ?>
                                <div class="d-flex justify-content-between align-items-center p-4 <?= $index > 0 ? 'border-top border-light' : '' ?>">
                                    <div>
                                        <div class="fw-medium text-dark mb-1"><?= htmlspecialchars($item['title']) ?></div>
                                        <div class="small text-muted">Qté : <?= $item['quantity'] ?> &times; <?= price($item['unit_price']) ?></div>
                                    </div>
                                    <div class="fw-medium text-dark"><?= price($item['quantity'] * $item['unit_price']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
