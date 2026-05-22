<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('patient');
$pdo = getDBConnection();
$patientId = $_SESSION['patient_id'];

$stmt = $pdo->prepare("SELECT a.*, u.full_name as doctor_name, d.specialization 
    FROM appointments a JOIN doctors d ON a.doctor_id=d.id JOIN users u ON d.user_id=u.id 
    WHERE a.patient_id = ? ORDER BY a.appointment_date DESC, a.appointment_time DESC");
$stmt->execute([$patientId]);
$appointments = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'appointments';
$pageTitle = 'My Appointments';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Doctor</th><th>Date</th><th>Time</th><th>Fee</th><th>Status</th><th>Reason</th></tr></thead>
            <tbody>
            <?php foreach ($appointments as $a): ?>
            <tr>
                <td><?= e($a['doctor_name']) ?><br><small class="text-muted"><?= e($a['specialization']) ?></small></td>
                <td><?= formatDate($a['appointment_date']) ?></td>
                <td><?= formatTime($a['appointment_time']) ?></td>
                <td>Rs. <?= number_format($a['fee']) ?></td>
                <td><?= statusBadge($a['status']) ?></td>
                <td class="small"><?= e($a['reason'] ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
