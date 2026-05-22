<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('patient');
$pdo = getDBConnection();
$patientId = $_SESSION['patient_id'];

$stats = [];
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ?");
$stmt->execute([$patientId]);
$stats['appointments'] = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ? AND status IN ('pending','confirmed')");
$stmt->execute([$patientId]);
$stats['upcoming'] = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM prescriptions WHERE patient_id = ?");
$stmt->execute([$patientId]);
$stats['prescriptions'] = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM reports WHERE patient_id = ?");
$stmt->execute([$patientId]);
$stats['reports'] = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT a.*, u.full_name as doctor_name, d.specialization 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id JOIN users u ON d.user_id = u.id 
    WHERE a.patient_id = ? ORDER BY a.appointment_date DESC LIMIT 5");
$stmt->execute([$patientId]);
$recentAppointments = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'dashboard';
$pageTitle = 'Patient Dashboard';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4 mb-4 fade-in">
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="d-flex justify-content-between"><div><p class="text-muted small mb-1">Appointments</p><h3 class="mb-0"><?= $stats['appointments'] ?></h3></div><div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar-check"></i></div></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="d-flex justify-content-between"><div><p class="text-muted small mb-1">Upcoming</p><h3 class="mb-0"><?= $stats['upcoming'] ?></h3></div><div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock"></i></div></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="d-flex justify-content-between"><div><p class="text-muted small mb-1">Prescriptions</p><h3 class="mb-0"><?= $stats['prescriptions'] ?></h3></div><div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-capsule"></i></div></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="d-flex justify-content-between"><div><p class="text-muted small mb-1">Reports</p><h3 class="mb-0"><?= $stats['reports'] ?></h3></div><div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-file-earmark-medical"></i></div></div></div>
    </div>
</div>
<div class="table-card">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Appointments</h5>
        <a href="<?= APP_URL ?>/patient/book.php" class="btn btn-sm btn-primary">Book New</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($recentAppointments as $a): ?>
            <tr>
                <td><?= e($a['doctor_name']) ?> <small class="text-muted">(<?= e($a['specialization']) ?>)</small></td>
                <td><?= formatDate($a['appointment_date']) ?></td>
                <td><?= formatTime($a['appointment_time']) ?></td>
                <td><?= statusBadge($a['status']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($recentAppointments)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No appointments yet. <a href="<?= APP_URL ?>/patient/book.php">Book your first appointment</a></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
