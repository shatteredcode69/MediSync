<?php
$isDashboard = true;
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/sidebar.php';
?>
<div class="dashboard-wrapper">
    <button class="btn btn-primary sidebar-toggle d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">
        <i class="bi bi-list"></i>
    </button>
    <main class="dashboard-main">
        <div class="dashboard-topbar">
            <h1 class="h4 mb-0"><?= e($pageTitle ?? 'Dashboard') ?></h1>
            <div class="d-flex align-items-center gap-2">
                <?php if (!empty($notifications)): ?>
                <div class="dropdown">
                    <button class="btn btn-light position-relative" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                        <?php if (count($notifications) > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= count($notifications) ?></span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:280px">
                        <?php foreach ($notifications as $n): ?>
                        <li><a class="dropdown-item small" href="#"><strong><?= e($n['title']) ?></strong><br><?= e($n['message']) ?></a></li>
                        <?php endforeach; ?>
                        <?php if (empty($notifications)): ?>
                        <li><span class="dropdown-item text-muted">No new notifications</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="dashboard-content">
