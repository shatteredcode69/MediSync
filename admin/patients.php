<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $uid = (int) $_POST['user_id'];
        $pdo->prepare('UPDATE users SET is_active=0 WHERE id=? AND role="patient"')->execute([$uid]);
        flash('success', 'Patient deactivated.');
    }
    redirect(APP_URL . '/admin/patients.php');
}

$search = trim($_GET['search'] ?? '');
$sql = "SELECT u.id as user_id, u.full_name, u.email, u.phone, u.is_active, p.id, p.blood_group, p.gender FROM users u JOIN patients p ON u.id=p.user_id WHERE u.role='patient'";
$params = [];
if ($search) { $sql .= " AND (u.full_name LIKE ? OR u.email LIKE ?)"; $params = ["%$search%","%$search%"]; }
$stmt = $pdo->prepare($sql . ' ORDER BY u.full_name');
$stmt->execute($params);
$patients = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'patients';
$pageTitle = 'Manage Patients';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<form method="GET" class="mb-3"><input type="search" name="search" class="form-control d-inline-block" style="max-width:280px" placeholder="Search..." value="<?= e($search) ?>"> <button class="btn btn-primary">Search</button></form>
<div class="table-card"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Blood</th><th>Status</th><th>Action</th></tr></thead>
<tbody><?php foreach ($patients as $p): ?>
<tr>
    <td><?= e($p['full_name']) ?></td><td><?= e($p['email']) ?></td><td><?= e($p['phone'] ?? '—') ?></td><td><?= e($p['blood_group'] ?? '—') ?></td>
    <td><?= $p['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
    <td><?php if ($p['is_active']): ?><form method="POST" class="d-inline" onsubmit="return confirm('Deactivate?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="user_id" value="<?= $p['user_id'] ?>"><button class="btn btn-sm btn-outline-danger">Deactivate</button></form><?php endif; ?></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
