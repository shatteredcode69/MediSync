<?php
require_once __DIR__ . '/includes/auth.php';
$currentPage = 'about';
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5 fade-in">
                <h1 class="fw-bold">About MediSync</h1>
                <p class="lead text-muted">Transforming healthcare management through technology</p>
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-5">
                    <h4>My Mission</h4>
                    <p>MediSync is a comprehensive Smart Hospital & Appointment Management System designed to bridge the gap between patients, doctors, and hospital administration. We digitize appointment booking, medical records, prescriptions, and analytics to improve healthcare delivery.</p>
                    <h4 class="mt-4">Project Overview</h4>
                    <p>Developed as a semester project for <strong>Web Design & Development</strong> at UET Mardan, MediSync demonstrates full-stack web development skills using HTML5, CSS3, JavaScript, Bootstrap 5, Core PHP, and MySQL.</p>
                    <div class="row g-3 mt-3">
                        <div class="col-md-4"><div class="p-3 bg-primary bg-opacity-10 rounded text-center"><strong>40+</strong><br><small>Features</small></div></div>
                        <div class="col-md-4"><div class="p-3 bg-success bg-opacity-10 rounded text-center"><strong>3</strong><br><small>User Roles</small></div></div>
                        <div class="col-md-4"><div class="p-3 bg-info bg-opacity-10 rounded text-center"><strong>8+</strong><br><small>Database Tables</small></div></div>
                    </div>
                </div>
            </div>
            <h4 class="mb-3">Technology Stack</h4>
            <div class="d-flex flex-wrap gap-2 mb-5">
                <?php foreach (['HTML5','CSS3','JavaScript','Bootstrap 5','PHP','MySQL','Chart.js','AJAX','Google Maps','Weather API'] as $tech): ?>
                <span class="badge bg-secondary px-3 py-2"><?= $tech ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
