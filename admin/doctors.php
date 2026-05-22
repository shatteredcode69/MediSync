<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $email = trim($_POST['email'] ?? '');
        if (!validateEmail($email)) { flash('danger', 'Invalid email'); redirect(APP_URL . '/admin/doctors.php'); }
        $check = $pdo->prepare('SELECT id FROM users WHERE email=?');
        $check->execute([$email]);
        if ($check->fetch()) { flash('danger', 'Email exists'); redirect(APP_URL . '/admin/doctors.php'); }
        $hash = password_hash($_POST['password'] ?? 'password123', PASSWORD_BCRYPT);
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO users (email,password,role,full_name,phone) VALUES (?,?,?,?,?)')->execute([$email,$hash,'doctor',$_POST['full_name'],$_POST['phone']]);
        $uid = $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO doctors (user_id,specialization,qualification,consultation_fee) VALUES (?,?,?,?)')->execute([$uid,$_POST['specialization'],$_POST['qualification'],$_POST['consultation_fee']]);
        $pdo->commit();
        flash('success', 'Doctor added.');
    } elseif ($action === 'toggle') {
        $pdo->prepare('UPDATE doctors SET is_available = NOT is_available WHERE id=?')->execute([(int)$_POST['id']]);
        flash('success', 'Availability updated.');
    } elseif ($action === 'delete') {
        $pdo->prepare('UPDATE users SET is_active=0 WHERE id=?')->execute([(int)$_POST['user_id']]);
        flash('success', 'Doctor deactivated.');
    }
    redirect(APP_URL . '/admin/doctors.php');
}

$search = trim($_GET['search'] ?? '');
$sql = "SELECT u.id as user_id, u.full_name, u.email, u.is_active, d.* FROM users u JOIN doctors d ON u.id=d.user_id WHERE u.role='doctor'";
$params = [];
if ($search) { $sql .= " AND (u.full_name LIKE ? OR d.specialization LIKE ?)"; $params = ["%$search%","%$search%"]; }
$stmt = $pdo->prepare($sql . ' ORDER BY u.full_name');
$stmt->execute($params);
$doctors = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'doctors';
$pageTitle = 'Manage Doctors';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-3"><h6>Add Doctor</h6>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="mb-2"><input type="text" name="full_name" class="form-control form-control-sm" placeholder="Full Name" required></div>
            <div class="mb-2"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required></div>
            <div class="mb-2"><input type="password" name="password" class="form-control form-control-sm" placeholder="Password" value="password123"></div>
            <div class="mb-2"><input type="text" name="specialization" class="form-control form-control-sm" placeholder="Specialization" required></div>
            <div class="mb-2"><input type="text" name="qualification" class="form-control form-control-sm" placeholder="Qualification"></div>
            <div class="mb-2"><input type="number" name="consultation_fee" class="form-control form-control-sm" placeholder="Fee" value="1500"></div>
            <button class="btn btn-primary btn-sm w-100">Add Doctor</button>
        </form></div>
    </div>
    <div class="col-lg-8">
        <form method="GET" class="mb-2"><input type="search" name="search" class="form-control form-control-sm d-inline-block w-auto" placeholder="Search..." value="<?= e($search) ?>"></form>
        <div class="table-card"><table class="table table-sm table-hover mb-0"><thead><tr><th>Name</th><th>Specialization</th><th>Fee</th><th>Available</th><th>Actions</th></tr></thead>
        <tbody><?php foreach ($doctors as $d): ?>
        <tr>
            <td><?= e($d['full_name']) ?></td><td><?= e($d['specialization']) ?></td><td>Rs. <?= number_format($d['consultation_fee']) ?></td>
            <td><?= $d['is_available'] ? 'Yes' : 'No' ?></td>
            <td>
                <form method="POST" class="d-inline"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $d['id'] ?>"><button class="btn btn-sm btn-outline-secondary">Toggle</button></form>
                <form method="POST" class="d-inline" onsubmit="return confirm('Deactivate?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="user_id" value="<?= $d['user_id'] ?>"><button class="btn btn-sm btn-outline-danger">×</button></form>
            </td>
        </tr><?php endforeach; ?></tbody></table></div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
