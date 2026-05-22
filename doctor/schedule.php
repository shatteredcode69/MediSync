<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('doctor');
$pdo = getDBConnection();
$doctorId = $_SESSION['doctor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $pdo->prepare('INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE start_time=VALUES(start_time), end_time=VALUES(end_time)')
            ->execute([$doctorId, $_POST['day_of_week'], $_POST['start_time'], $_POST['end_time']]);
        flash('success', 'Schedule updated.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM doctor_schedules WHERE id=? AND doctor_id=?')->execute([(int)$_POST['id'], $doctorId]);
        flash('success', 'Schedule removed.');
    }
    redirect(APP_URL . '/doctor/schedule.php');
}

$stmt = $pdo->prepare('SELECT * FROM doctor_schedules WHERE doctor_id=? ORDER BY FIELD(day_of_week,"monday","tuesday","wednesday","thursday","friday","saturday","sunday")');
$stmt->execute([$doctorId]);
$schedules = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'schedule';
$pageTitle = 'My Schedule';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h5>Add / Update Slot</h5>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="mb-3"><label class="form-label">Day</label>
                    <select name="day_of_week" class="form-select" required>
                        <?php foreach (['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $d): ?>
                        <option value="<?= $d ?>"><?= ucfirst($d) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Start</label><input type="time" name="start_time" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">End</label><input type="time" name="end_time" class="form-control" required></div>
                <button class="btn btn-primary w-100">Save</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="table-card"><table class="table mb-0"><thead><tr><th>Day</th><th>Start</th><th>End</th><th></th></tr></thead>
        <tbody><?php foreach ($schedules as $s): ?>
        <tr><td><?= ucfirst(e($s['day_of_week'])) ?></td><td><?= formatTime($s['start_time']) ?></td><td><?= formatTime($s['end_time']) ?></td>
        <td><form method="POST" class="d-inline" onsubmit="return confirm('Remove?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
        <?php endforeach; ?></tbody></table></div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
