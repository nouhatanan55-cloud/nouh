<?php
require_once 'header.php';

$catId  = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$query = "SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($catId) {
    $query .= " AND p.category_id = ?";
    $params[] = $catId;
}
if ($search) {
    $query .= " AND p.title LIKE ?";
    $params[] = "%$search%";
}

$query .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="bg-light-subtle border-bottom border-light py-5 mb-5">
    <div class="container text-center py-3">
        <h2 class="mb-2">Catalogue</h2>
        <p class="text-muted mb-0">Tous les essentiels de Nouh Store.</p>
    </div>
</div>

<div class="container mb-5 pb-5">
    <div class="row g-4 mb-5 align-items-center">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2">
                <a href="products.php<?= $search ? "?search=".urlencode($search) : "" ?>" class="btn <?= !$catId ? 'btn-dark' : 'btn-light' ?> rounded-pill px-4">Tous</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="products.php?category_id=<?= $cat['id'] ?><?= $search ? "&search=".urlencode($search) : "" ?>" class="btn <?= $catId == $cat['id'] ? 'btn-dark' : 'btn-light' ?> rounded-pill px-4">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <form method="GET" class="d-flex">
                <?php if ($catId) echo "<input type='hidden' name='category_id' value='$catId'>"; ?>
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-light" placeholder="Rechercher un produit..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-light border-light"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted mb-3" style="font-size: 3rem;"></i>
            <h4>Aucun produit trouvé</h4>
            <p class="text-muted">Essayez de modifier vos filtres.</p>
            <a href="products.php" class="btn btn-outline-primary mt-2">Réinitialiser</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $p):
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
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>