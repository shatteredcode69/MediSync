<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$pdo = getDBConnection();

$stats = [
    'patients' => $pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn(),
    'doctors' => $pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn(),
    'appointments' => $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
    'revenue' => $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetchColumn(),
    'pending' => $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn(),
];

$recent = $pdo->query("SELECT a.*, pu.full_name as patient_name, du.full_name as doctor_name 
    FROM appointments a 
    JOIN patients p ON a.patient_id=p.id JOIN users pu ON p.user_id=pu.id
    JOIN doctors d ON a.doctor_id=d.id JOIN users du ON d.user_id=du.id
    ORDER BY a.created_at DESC LIMIT 6")->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'dashboard';
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4 mb-4 fade-in">
    <?php foreach ([['Patients',$stats['patients'],'primary','people'],['Doctors',$stats['doctors'],'success','person-badge'],['Appointments',$stats['appointments'],'info','calendar-check'],['Revenue','Rs. '.number_format($stats['revenue']),'warning','cash-stack']] as [$l,$v,$c,$i]): ?>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="d-flex justify-content-between"><div><p class="text-muted small"><?= $l ?></p><h4 class="mb-0"><?= $v ?></h4></div><div class="stat-icon bg-<?= $c ?> bg-opacity-10 text-<?= $c ?>"><i class="bi bi-<?= $i ?>"></i></div></div></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="chart-card mb-4"><h6>Monthly Visits</h6><canvas id="visitsChart" height="120"></canvas></div>
        <div class="table-card"><div class="p-3 border-bottom d-flex justify-content-between"><h6 class="mb-0">Recent Appointments</h6><span class="badge bg-warning"><?= $stats['pending'] ?> pending</span></div>
        <table class="table table-hover mb-0"><thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
        <tbody><?php foreach ($recent as $a): ?><tr><td><?= e($a['patient_name']) ?></td><td><?= e($a['doctor_name']) ?></td><td><?= formatDate($a['appointment_date']) ?></td><td><?= statusBadge($a['status']) ?></td></tr><?php endforeach; ?></tbody></table></div>
    </div>
    <div class="col-lg-4"><div class="chart-card"><h6>Appointment Status</h6><canvas id="statusChart"></canvas></div></div>
</div>
<script>window.APP_URL='<?= APP_URL ?>';</script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const res = await fetch('<?= APP_URL ?>/api/analytics.php');
    const { data: d } = await res.json();
    if (d?.monthly_visits?.length) initChart('visitsChart', { type: 'bar', data: { labels: d.monthly_visits.map(x=>x.month), datasets: [{ label: 'Visits', data: d.monthly_visits.map(x=>x.count), backgroundColor: '#0d6efd' }] }, options: { scales: { y: { beginAtZero: true } } } });
    if (d?.appointment_status?.length) initChart('statusChart', { type: 'pie', data: { labels: d.appointment_status.map(x=>x.status), datasets: [{ data: d.appointment_status.map(x=>x.count), backgroundColor: ['#ffc107','#0dcaf0','#198754','#6c757d','#dc3545'] }] } });
});
</script>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
