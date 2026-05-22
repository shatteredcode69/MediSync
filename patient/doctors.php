<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('patient');
$pdo = getDBConnection();

$search = trim($_GET['search'] ?? '');
$spec = trim($_GET['specialization'] ?? '');

$sql = "SELECT d.*, u.full_name, u.phone, u.profile_image FROM doctors d 
    JOIN users u ON d.user_id = u.id WHERE d.is_available = 1";
$params = [];
if ($search) {
    $sql .= " AND (u.full_name LIKE ? OR d.specialization LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($spec) {
    $sql .= " AND d.specialization = ?";
    $params[] = $spec;
}
$sql .= " ORDER BY u.full_name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll();

$specs = $pdo->query('SELECT DISTINCT specialization FROM doctors ORDER BY specialization')->fetchAll(PDO::FETCH_COLUMN);

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'doctors';
$pageTitle = 'Find Doctors';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search by name or specialization..." value="<?= e($search) ?>">
    </div>
    <div class="col-md-4">
        <select name="specialization" class="form-select">
            <option value="">All Specializations</option>
            <?php foreach ($specs as $s): ?>
            <option value="<?= e($s) ?>" <?= $spec === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Search</button>
    </div>
</form>
<div class="row g-4">
<?php foreach ($doctors as $doc): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card doctor-card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex gap-3 mb-3">
                    <?php if ($doc['profile_image']): ?>
                    <img src="<?= APP_URL ?>/<?= e($doc['profile_image']) ?>" class="rounded-circle" width="56" height="56" alt="">
                    <?php else: ?>
                    <div class="sidebar-avatar-placeholder"><i class="bi bi-person-badge"></i></div>
                    <?php endif; ?>
                    <div>
                        <h5 class="mb-0"><?= e($doc['full_name']) ?></h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary"><?= e($doc['specialization']) ?></span>
                    </div>
                </div>
                <p class="small text-muted mb-2"><?= e(substr($doc['bio'] ?? '', 0, 100)) ?>...</p>
                <p class="small mb-2"><i class="bi bi-award me-1"></i><?= e($doc['qualification']) ?> · <?= (int)$doc['experience_years'] ?> yrs</p>
                <p class="fw-bold text-primary mb-3">Rs. <?= number_format($doc['consultation_fee']) ?></p>
                <a href="<?= APP_URL ?>/patient/book.php?doctor_id=<?= $doc['id'] ?>" class="btn btn-primary btn-sm w-100">Book Appointment</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (empty($doctors)): ?>
    <div class="col-12 text-center text-muted py-5">No doctors found.</div>
<?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
