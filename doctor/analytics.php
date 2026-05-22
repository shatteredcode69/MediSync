<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('doctor');
$notifications = getUnreadNotifications(getDBConnection(), $_SESSION['user_id']);
$currentPage = 'analytics';
$pageTitle = 'Analytics';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4">
    <div class="col-md-6"><div class="chart-card"><h6>Appointment Status</h6><canvas id="statusChart" height="200"></canvas></div></div>
    <div class="col-md-6"><div class="chart-card"><h6>30-Day Trend</h6><canvas id="trendChart" height="200"></canvas></div></div>
</div>
<script>window.APP_URL='<?= APP_URL ?>';</script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const res = await fetch('<?= APP_URL ?>/api/analytics.php');
    const json = await res.json();
    if (!json.success) return;
    const d = json.data;
    if (d.appointment_status?.length) {
        initChart('statusChart', { type: 'doughnut', data: {
            labels: d.appointment_status.map(x => x.status),
            datasets: [{ data: d.appointment_status.map(x => x.count), backgroundColor: ['#ffc107','#0dcaf0','#198754','#6c757d','#dc3545'] }]
        }});
    }
    if (d.recent_trend?.length) {
        initChart('trendChart', { type: 'line', data: {
            labels: d.recent_trend.map(x => x.label),
            datasets: [{ label: 'Appointments', data: d.recent_trend.map(x => x.count), borderColor: '#0d6efd', tension: 0.4, fill: true, backgroundColor: 'rgba(13,110,253,.1)' }]
        }, options: { scales: { y: { beginAtZero: true } } }});
    }
});
</script>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
