<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('patient');
$pdo = getDBConnection();
$patientId = $_SESSION['patient_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($title && isset($_FILES['report_file'])) {
        $path = uploadFile($_FILES['report_file'], 'reports');
        if ($path) {
            $stmt = $pdo->prepare('INSERT INTO reports (patient_id, title, description, file_path) VALUES (?, ?, ?, ?)');
            $stmt->execute([$patientId, $title, $description, $path]);
            flash('success', 'Medical report uploaded successfully.');
        } else {
            flash('danger', 'Upload failed. Check file type (PDF, JPG, PNG) and size (max 5MB).');
        }
    } else {
        flash('danger', 'Title and file are required.');
    }
    redirect(APP_URL . '/patient/reports.php');
}

$stmt = $pdo->prepare('SELECT * FROM reports WHERE patient_id = ? ORDER BY created_at DESC');
$stmt->execute([$patientId]);
$reports = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'reports';
$pageTitle = 'Medical Reports';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5>Upload Report</h5>
                <form method="POST" enctype="multipart/form-data" data-validate class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File * (PDF, JPG, PNG)</label>
                        <input type="file" name="report_file" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-upload me-1"></i> Upload</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Title</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($reports as $r): ?>
                    <tr>
                        <td><?= e($r['title']) ?><br><small class="text-muted"><?= e($r['description'] ?? '') ?></small></td>
                        <td><?= formatDate($r['created_at']) ?></td>
                        <td><a href="<?= APP_URL ?>/<?= e($r['file_path']) ?>" class="btn btn-sm btn-outline-primary" download><i class="bi bi-download"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($reports)): ?>
                    <tr><td colspan="3" class="text-center text-muted py-4">No reports uploaded yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
