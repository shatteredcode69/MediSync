<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    if (($_POST['action'] ?? '') === 'update') {
        $pdo->prepare('UPDATE appointments SET status=?, notes=? WHERE id=?')->execute([$_POST['status'], $_POST['notes'] ?? '', $id]);
        flash('success', 'Appointment updated.');
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM appointments WHERE id=?')->execute([$id]);
        flash('success', 'Appointment deleted.');
    }
    redirect(APP_URL . '/admin/appointments.php');
}

$filter = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');
$sql = "SELECT a.*, pu.full_name as patient_name, du.full_name as doctor_name FROM appointments a 
    JOIN patients p ON a.patient_id=p.id JOIN users pu ON p.user_id=pu.id
    JOIN doctors d ON a.doctor_id=d.id JOIN users du ON d.user_id=du.id WHERE 1=1";
$params = [];
if ($filter) { $sql .= " AND a.status=?"; $params[] = $filter; }
if ($search) { $sql .= " AND (pu.full_name LIKE ? OR du.full_name LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$stmt = $pdo->prepare($sql . ' ORDER BY a.appointment_date DESC');
$stmt->execute($params);
$appointments = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'appointments';
$pageTitle = 'Manage Appointments';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<form method="GET" class="row g-2 mb-3">
    <div class="col-auto"><input type="search" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?= e($search) ?>"></div>
    <div class="col-auto">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All Status</option>
            <?php foreach (['pending','confirmed','completed','cancelled','rejected'] as $s): ?>
            <option value="<?= $s ?>" <?= $filter === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</form>
<div class="table-card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Fee</th><th>Status</th><th>Actions</th></tr></thead>
<tbody><?php foreach ($appointments as $a): ?>
<tr>
    <td><?= e($a['patient_name']) ?></td><td><?= e($a['doctor_name']) ?></td>
    <td><?= formatDate($a['appointment_date']) ?> <?= formatTime($a['appointment_time']) ?></td>
    <td>Rs. <?= number_format($a['fee']) ?></td><td><?= statusBadge($a['status']) ?></td>
    <td>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit<?= $a['id'] ?>">Edit</button>
        <form method="POST" class="d-inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $a['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
    </td>
</tr>
<div class="modal fade" id="edit<?= $a['id'] ?>" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content">
<input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $a['id'] ?>">
<div class="modal-header"><h5 class="modal-title">Edit Appointment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
    <select name="status" class="form-select mb-2"><?php foreach (['pending','confirmed','completed','cancelled','rejected'] as $s): ?><option value="<?= $s ?>" <?= $a['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
    <textarea name="notes" class="form-control" placeholder="Notes"><?= e($a['notes'] ?? '') ?></textarea>
</div>
<div class="modal-footer"><button class="btn btn-primary">Save</button></div>
</form></div></div>
<?php endforeach; ?></tbody></table></div></div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
