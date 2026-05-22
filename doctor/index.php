<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('doctor');
$pdo = getDBConnection();
$doctorId = $_SESSION['doctor_id'];

$pending = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND status='pending'");
$pending->execute([$doctorId]);
$stats['pending'] = $pending->fetchColumn();

$today = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND appointment_date=CURDATE()");
$today->execute([$doctorId]);
$stats['today'] = $today->fetchColumn();

$total = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=?");
$total->execute([$doctorId]);
$stats['total'] = $total->fetchColumn();

$completed = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND status='completed'");
$completed->execute([$doctorId]);
$stats['completed'] = $completed->fetchColumn();

$stmt = $pdo->prepare("SELECT a.*, u.full_name as patient_name FROM appointments a 
    JOIN patients p ON a.patient_id=p.id JOIN users u ON p.user_id=u.id 
    WHERE a.doctor_id=? ORDER BY a.appointment_date, a.appointment_time LIMIT 8");
$stmt->execute([$doctorId]);
$appointments = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'dashboard';
$pageTitle = 'Doctor Dashboard';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4 mb-4">
    <?php foreach ([['Pending',$stats['pending'],'warning','clock'],['Today',$stats['today'],'info','calendar-day'],['Total',$stats['total'],'primary','calendar-check'],['Completed',$stats['completed'],'success','check-circle']] as [$label,$val,$color,$icon]): ?>
    <div class="col-6 col-md-3">
        <div class="stat-card"><div class="d-flex justify-content-between"><div><p class="text-muted small"><?= $label ?></p><h3><?= $val ?></h3></div><div class="stat-icon bg-<?= $color ?> bg-opacity-10 text-<?= $color ?>"><i class="bi bi-<?= $icon ?>"></i></div></div></div>
    </div>
    <?php endforeach; ?>
</div>
<div class="table-card">
    <div class="p-3 border-bottom"><h5 class="mb-0">Appointments</h5></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($appointments as $a): ?>
            <tr>
                <td><?= e($a['patient_name']) ?></td>
                <td><?= formatDate($a['appointment_date']) ?></td>
                <td><?= formatTime($a['appointment_time']) ?></td>
                <td><?= statusBadge($a['status']) ?></td>
                <td>
                    <?php if ($a['status'] === 'pending'): ?>
                    <button class="btn btn-sm btn-success" data-update-status="confirmed" data-appointment-id="<?= $a['id'] ?>">Accept</button>
                    <button class="btn btn-sm btn-danger" data-update-status="rejected" data-appointment-id="<?= $a['id'] ?>">Reject</button>
                    <?php elseif ($a['status'] === 'confirmed'): ?>
                    <button class="btn btn-sm btn-primary" data-update-status="completed" data-appointment-id="<?= $a['id'] ?>">Complete</button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>window.APP_URL='<?= APP_URL ?>';</script>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
