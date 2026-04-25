<?php
require_once 'header.php';

$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $success = "Si cet email existe, un lien de réinitialisation vous a été envoyé (Simulation).";
    } else {
        $error = "Aucun compte associé à cet email.";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="text-center mb-5">
                <h2 class="mb-2">Récupération</h2>
                <p class="text-muted">Réinitialisez votre mot de passe.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger bg-white border-danger text-danger border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success bg-white border-success text-success border-start border-4 border-end-0 border-top-0 border-bottom-0 rounded-0 text-center">
                    <i class="bi bi-check-circle fs-3 d-block mb-3"></i>
                    <?= htmlspecialchars($success) ?><br><br>
                    <a href="login.php" class="btn btn-primary w-100">Retour à la connexion</a>
                </div>
            <?php else: ?>
                <div class="card border-light shadow-sm mb-4">
                    <div class="card-body p-4 p-md-5">
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label">Adresse e-mail</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Envoyer le lien</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="text-center text-muted small">
                <a href="login.php" class="text-dark fw-medium"><i class="bi bi-arrow-left me-1"></i> Retour</a>
            </div>
            
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
