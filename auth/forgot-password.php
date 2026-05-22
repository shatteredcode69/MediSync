<?php
require_once __DIR__ . '/../includes/auth.php';
$pdo = getDBConnection();
$resetLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = requestPasswordReset($pdo, trim($_POST['email'] ?? ''));
    flash('info', $result['message']);
    $resetLink = $result['reset_link'] ?? null;
}

$pageTitle = 'Forgot Password';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card p-4 fade-in">
        <h3 class="text-center mb-4">Forgot Password</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        </form>
        <?php if ($resetLink): ?>
        <div class="alert alert-warning mt-3 small">
            <strong>Demo reset link:</strong><br>
            <a href="<?= e($resetLink) ?>"><?= e($resetLink) ?></a>
        </div>
        <?php endif; ?>
        <p class="text-center mt-3"><a href="<?= APP_URL ?>/auth/login.php">Back to Login</a></p>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
