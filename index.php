<?php
require_once __DIR__ . '/includes/auth.php';
$currentPage = 'home';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7 fade-in">
                <span class="badge bg-white text-primary mb-3 px-3 py-2">Smart Healthcare Platform</span>
                <h1 class="display-4 fw-bold mb-4">MediSync — Your Digital Hospital Experience</h1>
                <p class="lead mb-4 opacity-90">Book appointments, manage medical records, connect with specialists, and access real-time hospital analytics — all in one secure platform.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= APP_URL ?>/auth/register.php" class="btn btn-light btn-lg px-4">Get Started</a>
                    <a href="<?= APP_URL ?>/patient/doctors.php" class="btn btn-outline-light btn-lg px-4">Find Doctors</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center fade-in">
                <i class="bi bi-hospital display-1 opacity-50"></i>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose MediSync?</h2>
            <p class="text-muted">Complete hospital management solution built for modern healthcare</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary mx-auto"><i class="bi bi-calendar-check"></i></div>
                    <h5>Easy Booking</h5>
                    <p class="text-muted small mb-0">Book appointments with specialists in seconds</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon bg-success bg-opacity-10 text-success mx-auto"><i class="bi bi-file-earmark-medical"></i></div>
                    <h5>Digital Records</h5>
                    <p class="text-muted small mb-0">Upload and access medical reports securely</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon bg-info bg-opacity-10 text-info mx-auto"><i class="bi bi-graph-up"></i></div>
                    <h5>Analytics</h5>
                    <p class="text-muted small mb-0">Real-time dashboards for doctors and admins</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon bg-warning bg-opacity-10 text-warning mx-auto"><i class="bi bi-shield-check"></i></div>
                    <h5>Secure & Private</h5>
                    <p class="text-muted small mb-0">Encrypted passwords and role-based access</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Our Specializations</h3>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (['Cardiology','General Medicine','Pediatrics','Dermatology','Orthopedics','Neurology'] as $spec): ?>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2"><?= $spec ?></span>
                    <?php endforeach; ?>
                </div>
                <a href="<?= APP_URL ?>/patient/doctors.php" class="btn btn-primary mt-4">Browse All Doctors</a>
            </div>
            <div class="col-lg-6">
                <div id="map" class="border"></div>
                <p class="text-muted small mt-2"><i class="bi bi-geo-alt"></i> UET Mardan Hospital Campus — Google Maps Integration</p>
            </div>
        </div>
    </div>
</section>


<script>window.APP_URL = '<?= APP_URL ?>';</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Google Maps (uses placeholder if no API key)
    const mapEl = document.getElementById('map');
    if (mapEl) {
        mapEl.innerHTML = '<iframe width="100%" height="300" style="border:0;border-radius:12px" loading="lazy" src="https://maps.google.com/maps?q=UET+Mardan&output=embed"></iframe>';
    }
    // Weather API integration
    fetch('<?= APP_URL ?>/api/weather.php')
        .then(r => r.json())
        .then(data => {
            const el = document.getElementById('weather-text');
            if (data.success && el) {
                el.textContent = `${data.city}: ${data.temp}°C, ${data.description}. ${data.health_tip}`;
            } else if (el) {
                el.textContent = 'Stay hydrated and avoid outdoor activities during extreme heat. Consult your doctor for seasonal allergies.';
            }
        });
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
