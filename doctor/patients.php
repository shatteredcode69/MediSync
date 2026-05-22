<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('doctor');
$pdo = getDBConnection();
$doctorId = $_SESSION['doctor_id'];
$search = trim($_GET['search'] ?? '');

$sql = "SELECT DISTINCT p.id, u.full_name, u.email, u.phone, p.blood_group, p.gender 
    FROM patients p JOIN users u ON p.user_id=u.id 
    JOIN appointments a ON a.patient_id=p.id WHERE a.doctor_id=?";
$params = [$doctorId];
if ($search) { $sql .= " AND u.full_name LIKE ?"; $params[] = "%$search%"; }
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$patients = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'patients';
$pageTitle = 'My Patients';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<form method="GET" class="mb-3"><input type="text" name="search" class="form-control" style="max-width:300px" placeholder="Search patients..." value="<?= e($search) ?>"></form>
<div class="table-card"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Blood</th><th>Gender</th></tr></thead>
<tbody><?php foreach ($patients as $p): ?>
<tr><td><?= e($p['full_name']) ?></td><td><?= e($p['email']) ?></td><td><?= e($p['phone'] ?? '—') ?></td><td><?= e($p['blood_group'] ?? '—') ?></td><td><?= e($p['gender']) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
