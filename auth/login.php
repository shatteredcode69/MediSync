<?php
require_once __DIR__ . '/../includes/auth.php';
$pdo = getDBConnection();

if (isLoggedIn()) {
    redirect(match ($_SESSION['role']) {
        'admin' => APP_URL . '/admin/index.php',
        'doctor' => APP_URL . '/doctor/index.php',
        default => APP_URL . '/patient/index.php',
    });
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'patient';

    if (loginUser($pdo, $email, $password, $role === 'any' ? null : $role)) {
        flash('success', 'Welcome back, ' . $_SESSION['full_name'] . '!');
        redirect(match ($_SESSION['role']) {
            'admin' => APP_URL . '/admin/index.php',
            'doctor' => APP_URL . '/doctor/index.php',
            default => APP_URL . '/patient/index.php',
        });
    }
    flash('danger', 'Invalid credentials or role mismatch.');
}

$loginRole = $_GET['role'] ?? 'patient';
if (!in_array($loginRole, ['patient', 'doctor', 'admin'], true)) {
    $loginRole = 'patient';
}

$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card p-4 fade-in">
        <div class="text-center mb-4">
            <i class="bi bi-heart-pulse-fill text-primary fs-1"></i>
            <h3 class="mt-2">Login to MediSync</h3>
        </div>
        <form method="POST" data-validate class="needs-validation" novalidate>
            <div class="mb-3">
                <label class="form-label">Login As</label>
                <select name="role" class="form-select" required>
                    <option value="patient" <?= $loginRole === 'patient' ? 'selected' : '' ?>>Patient</option>
                    <option value="doctor" <?= $loginRole === 'doctor' ? 'selected' : '' ?>>Doctor</option>
                    <option value="admin" <?= $loginRole === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="you@email.com">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
        </form>
        <div class="text-center mt-3">
            <a href="<?= APP_URL ?>/auth/forgot-password.php" class="small">Forgot password?</a>
            <span class="mx-2">|</span>
            <a href="<?= APP_URL ?>/auth/register.php" class="small">Create account</a>
        </div>
        <div class="alert alert-info mt-4 small mb-0">
            <strong>Demo:</strong> admin@medisync.com / dr.sarah@medisync.com / patient@medisync.com — Password: <code>password123</code>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
