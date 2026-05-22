<?php if (!($isDashboard ?? false)): ?>
<footer class="footer mt-auto py-5 bg-dark text-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="text-primary"><i class="bi bi-heart-pulse-fill me-2"></i>MediSync</h5>
                <p class="text-secondary">Smart Hospital & Appointment Management System for modern healthcare.</p>
            </div>
            <div class="col-md-4">
                <h6>Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="<?= APP_URL ?>/index.php" class="text-secondary text-decoration-none">Home</a></li>
                    <li><a href="<?= APP_URL ?>/about.php" class="text-secondary text-decoration-none">About Us</a></li>
                    <li><a href="<?= APP_URL ?>/auth/register.php" class="text-secondary text-decoration-none">Register</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6>Contact</h6>
                <p class="text-secondary mb-1"><i class="bi bi-geo-alt me-2"></i>UET Mardan, KPK</p>
                <p class="text-secondary mb-1"><i class="bi bi-envelope me-2"></i>info@medisync.com</p>
                <p class="text-secondary"><i class="bi bi-telephone me-2"></i>+92 300 1234567</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-secondary mb-0 small">&copy; <?= date('Y') ?> MediSync. Semester Project — Web Design & Development.</p>
    </div>
</footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
