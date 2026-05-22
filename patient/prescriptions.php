<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('patient');
$pdo = getDBConnection();
$patientId = $_SESSION['patient_id'];

$stmt = $pdo->prepare("SELECT pr.*, u.full_name as doctor_name FROM prescriptions pr 
    JOIN doctors d ON pr.doctor_id=d.id JOIN users u ON d.user_id=u.id 
    WHERE pr.patient_id = ? ORDER BY pr.created_at DESC");
$stmt->execute([$patientId]);
$prescriptions = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'prescriptions';
$pageTitle = 'Prescriptions';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4">
<?php foreach ($prescriptions as $p): ?>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <strong>Dr. <?= e($p['doctor_name']) ?></strong>
                    <small class="text-muted"><?= formatDate($p['created_at']) ?></small>
                </div>
                <p class="small"><strong>Diagnosis:</strong> <?= e($p['diagnosis'] ?? '—') ?></p>
                <pre class="small bg-light p-2 rounded" style="white-space:pre-wrap"><?= e($p['medicines'] ?? '') ?></pre>
                <?php if ($p['file_path']): ?>
                <a href="<?= APP_URL ?>/<?= e($p['file_path']) ?>" class="btn btn-sm btn-primary" download><i class="bi bi-download me-1"></i>Download Prescription</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (empty($prescriptions)): ?>
    <div class="col-12 text-center text-muted py-5">No prescriptions available yet.</div>
<?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
