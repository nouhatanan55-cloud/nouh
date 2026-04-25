<?php
require_once 'header.php';

if (!$isLoggedIn) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name    = trim($_POST['name']);
        $email   = trim($_POST['email']);
        $phone   = trim($_POST['phone']);
        $address = trim($_POST['address']);
        
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $chk->execute([$email, $_SESSION['user_id']]);
        if ($chk->fetch()) {
            $error = "Cet email est déjà utilisé par un autre compte.";
        } else {
            $pdo->prepare("UPDATE users SET name=?, email=?, phone=?, address=? WHERE id=?")->execute([$name, $email, $phone, $address, $_SESSION['user_id']]);
            $_SESSION['name'] = $name;
            $success = "Profil mis à jour avec succès.";
            $user['name'] = $name; $user['email'] = $email; $user['phone'] = $phone; $user['address'] = $address;
        }
    } elseif (isset($_POST['update_password'])) {
        $curr = $_POST['current_password'];
        $new  = $_POST['new_password'];
        $conf = $_POST['confirm_password'];
        
        if (!($curr === $user['password'] || password_verify($curr, $user['password']))) {
            $error = "Mot de passe actuel incorrect.";
        } elseif (strlen($new) < 6) {
            $error = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        } elseif ($new !== $conf) {
            $error = "Les mots de passe ne correspondent pas.";
        } else {
            $hash = password_hash($new, PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $_SESSION['user_id']]);
            $success = "Mot de passe modifié avec succès.";
            $user['password'] = $hash;
        }
    }
}
?>

<div class="container py-5">
    <div class="row g-5">
        
        <div class="col-lg-4">
            <div class="card border-light shadow-sm text-center h-100">
                <div class="card-body p-4">
                    <div class="rounded-circle bg-light-subtle border border-light d-flex align-items-center justify-content-center mx-auto mb-4 text-dark fs-1" style="width:100px; height:100px;">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                    <p class="text-muted small mb-4">
                        <?= $user['role'] === 'admin' ? 'Administrateur' : 'Client' ?>
                    </p>
                    
                    <p class="text-muted small mb-4">Inscrit le <?= date('d/m/Y', strtotime($user['created_at'])) ?></p>
                    
                    <div class="d-grid gap-2">
                        <?php if ($user['role'] === 'admin'): ?>
                            <a href="admin/index.php" class="btn btn-outline-dark"><i class="bi bi-shield-lock me-2"></i>Administration</a>
                        <?php endif; ?>
                        <a href="orders.php" class="btn btn-light"><i class="bi bi-box-seam me-2"></i>Mes Commandes</a>
                        <a href="logout.php" class="btn btn-outline-danger mt-3"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <?php if ($success): ?><div class="alert alert-success bg-white border-success text-success border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-check-circle me-2"></i><?= $success ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger bg-white border-danger text-danger border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-exclamation-triangle me-2"></i><?= $error ?></div><?php endif; ?>
            
            <div class="card border-light shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="mb-4 pb-3 border-bottom border-light">Informations Personnelles</h5>
                    <form method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom complet</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Adresse e-mail</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Adresse de livraison</label>
                            <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-dark px-4">Enregistrer</button>
                    </form>
                </div>
            </div>

            <div class="card border-light shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h5 class="mb-4 pb-3 border-bottom border-light">Sécurité</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Mot de passe actuel</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nouveau mot de passe</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirmer le nouveau</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-outline-dark px-4">Modifier</button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php require_once 'footer.php'; ?>
