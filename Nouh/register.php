<?php
require_once 'header.php';

if ($isLoggedIn) { header("Location: index.php"); exit; }

$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $conf  = $_POST['confirm'];

    if (empty($name) || empty($email) || empty($pass)) {
        $error = "Veuillez remplir tous les champs.";
    } elseif ($pass !== $conf) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($pass) < 6) {
        $error = "Le mot de passe doit faire au moins 6 caractères.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cet e-mail est déjà utilisé.";
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')")->execute([$name, $email, $hash]);
            $success = "Compte créé avec succès. Vous pouvez maintenant vous connecter.";
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="text-center mb-5">
                <h2 class="mb-2">Inscription</h2>
                <p class="text-muted">Créez votre espace personnel.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger bg-white border-danger text-danger border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success bg-white border-success text-success border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0 text-center">
                    <i class="bi bi-check-circle fs-3 d-block mb-3"></i>
                    <?= htmlspecialchars($success) ?><br><br>
                    <a href="login.php" class="btn btn-primary w-100">Aller à la connexion</a>
                </div>
            <?php else: ?>
                <div class="card border-light shadow-sm mb-4">
                    <div class="card-body p-4 p-md-5">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nom complet</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Adresse e-mail</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label">Mot de passe</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Confirmer</label>
                                    <input type="password" name="confirm" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Créer mon compte</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="text-center text-muted small">
                Vous avez déjà un compte ? <a href="login.php" class="text-dark fw-medium ms-1">Se connecter</a>
            </div>
            
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
