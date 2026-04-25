<?php
require_once 'header.php';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$featured   = $pdo->query("SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 4")->fetchAll();
?>

<!-- Simple Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge badge-black mb-3">Nouvelle Collection</span>
                <h1 class="hero-title">L'Essentiel, tout simplement.</h1>
                <p class="lead text-muted mb-4 mx-auto" style="max-width: 600px; font-size: 1.1rem; line-height: 1.6;">
                    Découvrez une sélection de produits conçus pour durer. Un design épuré, des matériaux de qualité, pour un quotidien sans superflu.
                </p>
                <a href="products.php" class="btn btn-primary px-5 py-3 rounded-pill fw-bold">Découvrir le catalogue</a>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <h3 class="text-center mb-5">Nos Catégories</h3>
        <div class="row justify-content-center g-4">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-3">
                    <a href="products.php?category_id=<?= $cat['id'] ?>" class="text-decoration-none">
                        <div class="text-center p-4 rounded bg-light-subtle transition-all" style="transition: background 0.2s;">
                            <i class="bi <?= htmlspecialchars($cat['icon']) ?> fs-2 text-dark mb-2"></i>
                            <h6 class="text-dark mb-0 fw-semibold"><?= htmlspecialchars($cat['name']) ?></h6>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light-subtle border-top border-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h3 class="mb-0">Sélection</h3>
            <a href="products.php" class="text-dark fw-medium small">Voir tout <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featured as $p): 
                $discount = $p['price'] > 0 ? round((1 - $p['offer']/$p['price']) * 100) : 0;
            ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="clean-card h-100 d-flex flex-column bg-white">
                        <a href="product_details.php?id=<?= $p['id'] ?>" class="position-relative d-block overflow-hidden bg-light">
                            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="product-img">
                            <?php if ($discount > 0): ?>
                                <span class="position-absolute top-0 end-0 m-2 badge badge-black">-<?= $discount ?>%</span>
                            <?php endif; ?>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="small text-muted mb-1"><?= htmlspecialchars($p['cat_name']) ?></div>
                            <h6 class="mb-2 lh-base flex-grow-1">
                                <a href="product_details.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a>
                            </h6>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <div>
                                    <span class="fw-bold text-dark"><?= price($p['offer']) ?></span>
                                    <?php if ($p['price'] > $p['offer']): ?>
                                        <span class="small text-muted text-decoration-line-through ms-1"><?= price($p['price']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= $isLoggedIn ? "cart.php?action=add&product_id={$p['id']}" : "login.php" ?>" class="text-dark hover-primary" title="Ajouter au panier">
                                    <i class="bi bi-cart-plus fs-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>