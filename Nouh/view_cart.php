<?php
require_once 'header.php';

if (!$isLoggedIn) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT c.*, p.title, p.offer, p.image, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

$subtotal = 0;
foreach ($items as $i) { $subtotal += $i['offer'] * $i['quantity']; }
$tax      = $subtotal * TAX_RATE;
$shipping = $subtotal >= FREE_SHIPPING || $subtotal == 0 ? 0 : SHIPPING_FEE;
$total    = $subtotal + $tax + $shipping;
?>

<div class="container py-5 mb-5">
    <h2 class="mb-5">Panier</h2>

    <?php if (empty($items)): ?>
        <div class="text-center py-5 bg-light-subtle rounded border-light border border-dashed">
            <i class="bi bi-cart2 text-muted mb-3" style="font-size: 3rem;"></i>
            <h4 class="mb-2">Votre panier est vide</h4>
            <p class="text-muted mb-4">Découvrez nos essentiels pour trouver l'inspiration.</p>
            <a href="products.php" class="btn btn-dark px-4">Continuer mes achats</a>
        </div>
    <?php else: ?>
        <div class="row g-5">
            
            <div class="col-lg-8">
                <div class="card border-light shadow-sm">
                    <div class="card-body p-4">
                        <?php foreach ($items as $index => $i): ?>
                            <div class="d-flex gap-4 align-items-center py-4 <?= $index > 0 ? 'border-top border-light' : '' ?>">
                                <img src="<?= htmlspecialchars($i['image']) ?>" class="rounded bg-light-subtle" style="width: 80px; height: 80px; object-fit: contain;">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1"><a href="product_details.php?id=<?= $i['product_id'] ?>" class="text-dark"><?= htmlspecialchars($i['title']) ?></a></h6>
                                    <div class="text-dark mb-3"><?= price($i['offer']) ?></div>
                                    <div class="d-flex align-items-center gap-3">
                                        <form action="cart.php" method="GET" class="d-flex gap-2">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="cart_id" value="<?= $i['id'] ?>">
                                            <input type="number" name="qty" value="<?= $i['quantity'] ?>" min="1" max="<?= $i['stock'] ?>" class="form-control form-control-sm text-center border-light" style="width: 70px;" onchange="this.form.submit()">
                                        </form>
                                        <a href="cart.php?action=remove&cart_id=<?= $i['id'] ?>" class="text-muted small hover-primary"><i class="bi bi-trash"></i> Retirer</a>
                                    </div>
                                </div>
                                <div class="fs-6 fw-bold text-dark d-none d-sm-block">
                                    <?= price($i['offer'] * $i['quantity']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-light shadow-sm position-sticky" style="top: 100px;">
                    <div class="card-body p-4">
                        <h5 class="mb-4">Résumé</h5>
                        
                        <div class="d-flex justify-content-between mb-3 text-muted small">
                            <span>Sous-total</span>
                            <span class="text-dark"><?= price($subtotal) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-muted small">
                            <span>TVA (20%)</span>
                            <span class="text-dark"><?= price($tax) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 text-muted small">
                            <span>Livraison</span>
                            <?php if ($shipping == 0): ?>
                                <span class="text-success fw-medium">Offerte</span>
                            <?php else: ?>
                                <span class="text-dark"><?= price($shipping) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="d-flex justify-content-between pt-4 border-top border-light mb-4">
                            <span class="fw-bold">Total TTC</span>
                            <span class="fs-5 fw-bold text-dark"><?= price($total) ?></span>
                        </div>
                        
                        <a href="checkout.php" class="btn btn-dark w-100 py-2"><i class="bi bi-lock me-2"></i>Commander</a>
                    </div>
                </div>
            </div>
            
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>