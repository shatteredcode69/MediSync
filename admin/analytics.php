<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$notifications = getUnreadNotifications(getDBConnection(), $_SESSION['user_id']);
$currentPage = 'analytics';
$pageTitle = 'Analytics';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card text-center"><p class="text-muted small">Total Patients</p><h3 id="statPatients">—</h3></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><p class="text-muted small">Total Appointments</p><h3 id="statAppointments">—</h3></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><p class="text-muted small">Total Doctors</p><h3 id="statDoctors">—</h3></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><p class="text-muted small">Total Revenue</p><h3 id="statRevenue">—</h3></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-6"><div class="chart-card"><h6>Monthly Visits</h6><canvas id="visitsChart"></canvas></div></div>
    <div class="col-lg-6"><div class="chart-card"><h6>Revenue Analytics</h6><canvas id="revenueChart"></canvas></div></div>
    <div class="col-lg-6"><div class="chart-card"><h6>Doctor Performance</h6><canvas id="doctorChart"></canvas></div></div>
    <div class="col-lg-6"><div class="chart-card"><h6>Appointment Status</h6><canvas id="statusChart"></canvas></div></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const res = await fetch('<?= APP_URL ?>/api/analytics.php');
    const { data: d } = await res.json();
    if (!d) return;
    document.getElementById('statPatients').textContent = d.total_patients;
    document.getElementById('statAppointments').textContent = d.total_appointments;
    document.getElementById('statDoctors').textContent = d.total_doctors;
    document.getElementById('statRevenue').textContent = 'Rs. ' + Number(d.total_revenue).toLocaleString();
    if (d.monthly_visits?.length) initChart('visitsChart', { type: 'line', data: { labels: d.monthly_visits.map(x=>x.month), datasets: [{ label: 'Visits', data: d.monthly_visits.map(x=>x.count), borderColor: '#0d6efd', tension: 0.4 }] }, options: { scales: { y: { beginAtZero: true } } } });
    if (d.revenue_chart?.length) initChart('revenueChart', { type: 'bar', data: { labels: d.revenue_chart.map(x=>x.month), datasets: [{ label: 'Revenue (Rs.)', data: d.revenue_chart.map(x=>x.revenue), backgroundColor: '#198754' }] } });
    if (d.doctor_performance?.length) initChart('doctorChart', { type: 'bar', data: { labels: d.doctor_performance.map(x=>x.full_name), datasets: [{ label: 'Appointments', data: d.doctor_performance.map(x=>x.appointments), backgroundColor: '#0dcaf0' }] }, options: { indexAxis: 'y' } });
    if (d.appointment_status?.length) initChart('statusChart', { type: 'doughnut', data: { labels: d.appointment_status.map(x=>x.status), datasets: [{ data: d.appointment_status.map(x=>x.count), backgroundColor: ['#ffc107','#0dcaf0','#198754','#6c757d','#dc3545'] }] } });
});
</script>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
