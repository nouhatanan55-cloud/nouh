<?php
require_once 'header.php';

if ($isLoggedIn) { header("Location: index.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && ($password === $user['password'] || password_verify($password, $user['password']))) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['name'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Identifiants incorrects.";
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="text-center mb-5">
                <h2 class="mb-2">Connexion</h2>
                <p class="text-muted">Accédez à votre espace personnel.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger bg-white border-danger text-danger border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card border-light shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="bg-light-subtle border border-light rounded p-3 mb-4 text-center small">
                        <strong class="d-block mb-1">Accès Démo :</strong>
                        Admin : <strong>nouh@nouhstore.com</strong> / <strong>nouh123</strong><br>
                        Client : <strong>client@nouhstore.com</strong> / <strong>client123</strong>
                    </div>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Adresse e-mail</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label class="form-label">Mot de passe</label>
                                <a href="forgot_password.php" class="small text-muted text-decoration-none">Oublié ?</a>
                            </div>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                    </form>
                    
                </div>
            </div>
            
            <div class="text-center text-muted small">
                Vous n'avez pas de compte ? <a href="register.php" class="text-dark fw-medium ms-1">S'inscrire</a>
            </div>
            
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>