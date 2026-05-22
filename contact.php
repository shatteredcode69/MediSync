<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && validateEmail($email) && $message) {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $subject, $message]);
        flash('success', 'Message sent successfully! We will contact you soon.');
    } else {
        flash('danger', 'Please fill all required fields correctly.');
    }
    redirect(APP_URL . '/contact.php');
}

$currentPage = 'contact';
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-5">
            <h2 class="fw-bold mb-4">Get in Touch</h2>
            <p class="text-muted">Have questions? Reach out to our support team.</p>
            <ul class="list-unstyled">
                <li class="mb-3"><i class="bi bi-geo-alt text-primary me-2"></i> Department of CS, UET Mardan</li>
                <li class="mb-3"><i class="bi bi-envelope text-primary me-2"></i> support@medisync.com</li>
                <li class="mb-3"><i class="bi bi-telephone text-primary me-2"></i> +92 300 1234567</li>
                <li><i class="bi bi-clock text-primary me-2"></i> Mon–Sat: 8:00 AM – 8:00 PM</li>
            </ul>
            <div id="contact-map" style="height:200px;border-radius:12px;overflow:hidden">
                <iframe width="100%" height="200" style="border:0" src="https://maps.google.com/maps?q=UET+Mardan&output=embed"></iframe>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" data-validate class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" value="<?= e($_POST['subject'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-control" rows="5" required><?= e($_POST['message'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-2"></i>Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
