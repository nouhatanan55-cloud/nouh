<?php
require_once 'header.php';

if (!$isLoggedIn) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT c.*, p.title, p.offer, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();

if (empty($items)) { header("Location: view_cart.php"); exit; }

$subtotal = 0;
foreach ($items as $i) { $subtotal += $i['offer'] * $i['quantity']; }
$tax      = $subtotal * TAX_RATE;
$shipping = $subtotal >= FREE_SHIPPING ? 0 : SHIPPING_FEE;
$total    = $subtotal + $tax + $shipping;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    
    if (empty($address)) {
        $error = "Veuillez renseigner votre adresse de livraison.";
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, subtotal, tax, shipping, total, address, payment_ref) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $payment_ref = 'NOUH-' . strtoupper(uniqid());
            $stmt->execute([$_SESSION['user_id'], $subtotal, $tax, $shipping, $total, $address, $payment_ref]);
            $order_id = $pdo->lastInsertId();
            
            $item_stmt  = $pdo->prepare("INSERT INTO order_items (order_id, product_id, title, quantity, unit_price) VALUES (?, ?, ?, ?, ?)");
            $stock_stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            
            foreach ($items as $i) {
                if ($i['quantity'] > $i['stock']) throw new Exception("Le produit '{$i['title']}' n'a plus assez de stock.");
                $item_stmt->execute([$order_id, $i['product_id'], $i['title'], $i['quantity'], $i['offer']]);
                $stock_stmt->execute([$i['quantity'], $i['product_id']]);
            }
            
            $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$_SESSION['user_id']]);
            $pdo->commit();
            header("Location: success.php?order_id=$order_id");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Erreur lors de la commande : " . $e->getMessage();
        }
    }
}
?>

<div class="container py-5 mb-5">
    <h2 class="mb-5">Finaliser l'achat</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger bg-white border-danger text-danger border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-5">
        
        <div class="col-lg-7">
            <form method="POST" id="checkoutForm">
                
                <div class="card border-light shadow-sm mb-4">
                    <div class="card-body p-4 p-md-5">
                        <h5 class="mb-4 pb-3 border-bottom border-light">1. Livraison</h5>
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse complète</label>
                            <textarea id="address" name="address" class="form-control" rows="3" required placeholder="123 Rue de l'Exemple, Casablanca, Maroc"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="card border-light shadow-sm mb-4">
                    <div class="card-body p-4 p-md-5">
                        <h5 class="mb-4 pb-3 border-bottom border-light">2. Paiement</h5>
                        
                        <div class="p-3 mb-4 rounded bg-light-subtle border border-light text-muted small text-center" style="border-style: dashed !important;">
                            <strong class="d-block mb-1 text-dark">Mode Simulation</strong>
                            Saisissez n'importe quelles données de carte pour valider.
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Titulaire de la carte</label>
                            <input type="text" class="form-control" placeholder="Nom Prénom" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Numéro de carte</label>
                            <input type="text" class="form-control" placeholder="4000 1234 5678 9010" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Expiration</label>
                                <input type="text" class="form-control" placeholder="MM/YY" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">CVC</label>
                                <input type="text" class="form-control" placeholder="123" required>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-3 fs-5"><i class="bi bi-lock me-2"></i>Payer <?= price($total) ?></button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card border-light shadow-sm position-sticky" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="mb-4 pb-3 border-bottom border-light">Récapitulatif</h5>
                    
                    <div class="mb-4 pb-4 border-bottom border-light">
                        <?php foreach ($items as $i): ?>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <div class="fw-medium text-dark small"><?= htmlspecialchars($i['title']) ?></div>
                                    <div class="text-muted small mt-1">Qté : <?= $i['quantity'] ?></div>
                                </div>
                                <div class="text-dark fw-medium small"><?= price($i['offer'] * $i['quantity']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Sous-total</span><span><?= price($subtotal) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>TVA (20%)</span><span><?= price($tax) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 text-muted small">
                        <span>Livraison</span><span><?= $shipping==0 ? '<span class="text-success">Offerte</span>' : price($shipping) ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between pt-4 border-top border-light">
                        <span class="fw-bold">Total TTC</span>
                        <span class="fs-5 fw-bold text-dark"><?= price($total) ?></span>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php require_once 'footer.php'; ?>
