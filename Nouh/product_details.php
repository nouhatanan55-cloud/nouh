<?php
require_once 'header.php';

if (!isset($_GET['id'])) { header("Location: products.php"); exit; }

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) { header("Location: products.php"); exit; }

$discount = $product['price'] > 0 ? round((1 - $product['offer']/$product['price']) * 100) : 0;
?>

<div class="container py-5 mb-5">
    <div class="row g-5">
        
        <div class="col-lg-6">
            <div class="bg-light-subtle rounded position-relative">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="img-fluid w-100 rounded mix-blend-multiply" style="object-fit: contain; max-height: 600px;">
                <?php if ($discount > 0): ?>
                    <span class="position-absolute top-0 end-0 m-3 badge badge-black fs-6 px-3 py-2">-<?= $discount ?>%</span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="ps-lg-4 py-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item"><a href="products.php" class="text-muted">Catalogue</a></li>
                        <li class="breadcrumb-item"><a href="products.php?category_id=<?= $product['category_id'] ?>" class="text-muted"><?= htmlspecialchars($product['cat_name']) ?></a></li>
                        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Produit</li>
                    </ol>
                </nav>
                
                <h1 class="fw-bold mb-3"><?= htmlspecialchars($product['title']) ?></h1>
                
                <div class="d-flex align-items-center gap-3 mb-4 pb-4 border-bottom border-light">
                    <span class="fs-2 fw-bold text-dark"><?= price($product['offer']) ?></span>
                    <?php if ($product['price'] > $product['offer']): ?>
                        <span class="fs-5 text-muted text-decoration-line-through"><?= price($product['price']) ?></span>
                    <?php endif; ?>
                </div>
                
                <p class="text-muted mb-5" style="line-height: 1.8; font-size: 1.05rem;">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>
                
                <?php if ($product['stock'] > 0): ?>
                    <div class="d-flex align-items-center text-success small fw-medium mb-4">
                        <i class="bi bi-circle-fill me-2" style="font-size: 0.5rem;"></i> En stock (<?= $product['stock'] ?> disponibles)
                    </div>
                    <form action="<?= $isLoggedIn ? 'cart.php' : 'login.php' ?>" method="GET" class="d-flex gap-3">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div style="width: 120px;">
                            <input type="number" name="qty" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control form-control-lg text-center fw-medium h-100 bg-light-subtle border-light">
                        </div>
                        <button type="submit" class="btn btn-dark btn-lg flex-grow-1"><i class="bi bi-bag me-2"></i>Ajouter au panier</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-light border-light text-muted d-flex align-items-center">
                        <i class="bi bi-dash-circle me-2"></i> Rupture de stock temporaire.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
</div>

<?php require_once 'footer.php'; ?>
