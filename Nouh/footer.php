</main>

<footer class="footer">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-3"><?= SITE_NAME ?></h5>
                <p class="text-muted small pe-lg-4 lh-lg">
                    La simplicité est la sophistication suprême. Découvrez notre sélection d'articles essentiels pour un style de vie minimaliste.
                </p>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Boutique</h6>
                <a href="products.php" class="footer-link">Tout le catalogue</a>
                <a href="#" class="footer-link">Nouveautés</a>
                <a href="view_cart.php" class="footer-link">Panier</a>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Informations</h6>
                <a href="#" class="footer-link">À propos de nous</a>
                <a href="#" class="footer-link">Livraison & Retours</a>
                <a href="#" class="footer-link">Contact</a>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">Newsletter</h6>
                <p class="text-muted small mb-2">Restez informé de nos nouveautés.</p>
                <form class="d-flex gap-2">
                    <input type="email" class="form-control form-control-sm" placeholder="Email" aria-label="Email">
                    <button class="btn btn-primary btn-sm px-3" type="button"><i class="bi bi-arrow-right"></i></button>
                </form>
            </div>
        </div>
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5 pt-4 border-top border-light">
            <p class="mb-0 text-muted small">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tous droits réservés.</p>
            <div class="d-flex gap-3 mt-3 mt-md-0 text-muted">
                <a href="#" class="text-muted"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-muted"><i class="bi bi-twitter-x"></i></a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
