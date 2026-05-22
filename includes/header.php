<?php
$isDashboard = $isDashboard ?? false;
$currentPage = $currentPage ?? '';
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= $isDashboard ? 'dashboard-body' : '' ?>">
<?php if (!$isDashboard): ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="<?= APP_URL ?>/index.php">
            <i class="bi bi-heart-pulse-fill me-2"></i>MediSync
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= APP_URL ?>/about.php">About</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" href="<?= APP_URL ?>/contact.php">Contact</a></li>
                <li class="nav-item">
                    <button class="btn btn-sm btn-outline-secondary theme-toggle" type="button" title="Toggle theme">
                        <i class="bi bi-moon-fill"></i>
                    </button>
                </li>
                <?php if (isLoggedIn()): ?>
                    <?php
                    $dashUrl = match ($_SESSION['role']) {
                        'admin' => APP_URL . '/admin/index.php',
                        'doctor' => APP_URL . '/doctor/index.php',
                        default => APP_URL . '/patient/index.php',
                    };
                    ?>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="<?= $dashUrl ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-outline-primary btn-sm" href="<?= APP_URL ?>/auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/auth/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3"></div>

<?php $flash = getFlash(); if ($flash): ?>
<script>document.addEventListener('DOMContentLoaded', () => showToast('<?= e($flash['message']) ?>', '<?= e($flash['type']) ?>'));</script>
<?php endif; ?>
