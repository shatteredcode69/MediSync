<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('doctor');
$pdo = getDBConnection();
$doctorId = $_SESSION['doctor_id'];
$search = trim($_GET['search'] ?? '');

$sql = "SELECT a.*, u.full_name as patient_name FROM appointments a 
    JOIN patients p ON a.patient_id=p.id JOIN users u ON p.user_id=u.id WHERE a.doctor_id=?";
$params = [$doctorId];
if ($search) { $sql .= " AND u.full_name LIKE ?"; $params[] = "%$search%"; }
$sql .= " ORDER BY a.appointment_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'appointments';
$pageTitle = 'Appointments';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<form method="GET" class="mb-3"><div class="input-group" style="max-width:320px"><input type="text" name="search" class="form-control" placeholder="Search patient..." value="<?= e($search) ?>"><button class="btn btn-primary"><i class="bi bi-search"></i></button></div></form>
<div class="table-card"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($appointments as $a): ?>
<tr>
    <td><?= e($a['patient_name']) ?></td>
    <td><?= formatDate($a['appointment_date']) ?></td>
    <td><?= formatTime($a['appointment_time']) ?></td>
    <td class="small"><?= e($a['reason'] ?? '—') ?></td>
    <td><?= statusBadge($a['status']) ?></td>
    <td>
        <?php if ($a['status']==='pending'): ?>
        <button class="btn btn-sm btn-success" data-update-status="confirmed" data-appointment-id="<?= $a['id'] ?>">Accept</button>
        <button class="btn btn-sm btn-danger" data-update-status="rejected" data-appointment-id="<?= $a['id'] ?>">Reject</button>
        <?php elseif ($a['status']==='confirmed'): ?>
        <button class="btn btn-sm btn-primary" data-update-status="completed" data-appointment-id="<?= $a['id'] ?>">Complete</button>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
<script>window.APP_URL='<?= APP_URL ?>';</script>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
