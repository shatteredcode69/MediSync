<?php
require_once __DIR__ . '/../includes/auth.php';
$pdo = getDBConnection();
$token = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = resetPassword($pdo, $_POST['token'] ?? '', $_POST['password'] ?? '');
    flash($result['success'] ? 'success' : 'danger', $result['message']);
    if ($result['success']) redirect(APP_URL . '/auth/login.php');
}

$pageTitle = 'Reset Password';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card p-4">
        <h3 class="text-center mb-4">Reset Password</h3>
        <?php if (!$token): ?>
            <div class="alert alert-danger">Invalid reset link.</div>
        <?php else: ?>
        <form method="POST" data-validate class="needs-validation" novalidate>
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Password</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
