<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $pdo->prepare('INSERT INTO payments (appointment_id, patient_id, amount, payment_method, status, transaction_id) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([(int)$_POST['appointment_id'], (int)$_POST['patient_id'], $_POST['amount'], $_POST['payment_method'], $_POST['status'], $_POST['transaction_id'] ?? null]);
    flash('success', 'Payment recorded.');
    redirect(APP_URL . '/admin/payments.php');
}

$payments = $pdo->query("SELECT py.*, pu.full_name as patient_name FROM payments py 
    JOIN patients p ON py.patient_id=p.id JOIN users pu ON p.user_id=pu.id ORDER BY py.created_at DESC")->fetchAll();

$totalRevenue = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetchColumn();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'payments';
$pageTitle = 'Payments & Revenue';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="stat-card mb-4"><h4 class="text-primary mb-0">Total Revenue: Rs. <?= number_format($totalRevenue) ?></h4></div>
<div class="table-card"><table class="table table-hover mb-0"><thead><tr><th>Patient</th><th>Amount</th><th>Method</th><th>Status</th><th>Transaction</th><th>Date</th></tr></thead>
<tbody><?php foreach ($payments as $py): ?>
<tr>
    <td><?= e($py['patient_name']) ?></td>
    <td>Rs. <?= number_format($py['amount']) ?></td>
    <td><?= e($py['payment_method']) ?></td>
    <td><?= statusBadge($py['status']) ?></td>
    <td><?= e($py['transaction_id'] ?? '—') ?></td>
    <td><?= formatDate($py['created_at']) ?></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
