<?php
$role = $_SESSION['role'] ?? '';
$base = APP_URL;
$menu = match ($role) {
    'admin' => [
        ['icon' => 'speedometer2', 'label' => 'Dashboard', 'url' => "$base/admin/index.php", 'page' => 'dashboard'],
        ['icon' => 'people', 'label' => 'Patients', 'url' => "$base/admin/patients.php", 'page' => 'patients'],
        ['icon' => 'person-badge', 'label' => 'Doctors', 'url' => "$base/admin/doctors.php", 'page' => 'doctors'],
        ['icon' => 'calendar-check', 'label' => 'Appointments', 'url' => "$base/admin/appointments.php", 'page' => 'appointments'],
        ['icon' => 'cash-stack', 'label' => 'Payments', 'url' => "$base/admin/payments.php", 'page' => 'payments'],
        ['icon' => 'bar-chart', 'label' => 'Analytics', 'url' => "$base/admin/analytics.php", 'page' => 'analytics'],
    ],
    'doctor' => [
        ['icon' => 'speedometer2', 'label' => 'Dashboard', 'url' => "$base/doctor/index.php", 'page' => 'dashboard'],
        ['icon' => 'calendar-check', 'label' => 'Appointments', 'url' => "$base/doctor/appointments.php", 'page' => 'appointments'],
        ['icon' => 'clock', 'label' => 'Schedule', 'url' => "$base/doctor/schedule.php", 'page' => 'schedule'],
        ['icon' => 'file-earmark-medical', 'label' => 'Prescriptions', 'url' => "$base/doctor/prescriptions.php", 'page' => 'prescriptions'],
        ['icon' => 'people', 'label' => 'Patients', 'url' => "$base/doctor/patients.php", 'page' => 'patients'],
        ['icon' => 'bar-chart', 'label' => 'Analytics', 'url' => "$base/doctor/analytics.php", 'page' => 'analytics'],
        ['icon' => 'person', 'label' => 'Profile', 'url' => "$base/doctor/profile.php", 'page' => 'profile'],
    ],
    default => [
        ['icon' => 'speedometer2', 'label' => 'Dashboard', 'url' => "$base/patient/index.php", 'page' => 'dashboard'],
        ['icon' => 'search', 'label' => 'Find Doctors', 'url' => "$base/patient/doctors.php", 'page' => 'doctors'],
        ['icon' => 'calendar-plus', 'label' => 'Book Appointment', 'url' => "$base/patient/book.php", 'page' => 'book'],
        ['icon' => 'calendar-check', 'label' => 'My Appointments', 'url' => "$base/patient/appointments.php", 'page' => 'appointments'],
        ['icon' => 'file-earmark-medical', 'label' => 'Medical Reports', 'url' => "$base/patient/reports.php", 'page' => 'reports'],
        ['icon' => 'capsule', 'label' => 'Prescriptions', 'url' => "$base/patient/prescriptions.php", 'page' => 'prescriptions'],
        ['icon' => 'person', 'label' => 'Profile', 'url' => "$base/patient/profile.php", 'page' => 'profile'],
    ],
};
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="<?= APP_URL ?>/index.php" class="text-decoration-none">
            <i class="bi bi-heart-pulse-fill text-primary"></i>
            <span>MediSync</span>
        </a>
    </div>
    <div class="sidebar-user">
        <?php if (!empty($_SESSION['profile_image'])): ?>
            <img src="<?= APP_URL ?>/<?= e($_SESSION['profile_image']) ?>" alt="Profile" class="sidebar-avatar">
        <?php else: ?>
            <div class="sidebar-avatar-placeholder"><i class="bi bi-person-fill"></i></div>
        <?php endif; ?>
        <div>
            <strong><?= e($_SESSION['full_name'] ?? 'User') ?></strong>
            <small class="text-capitalize d-block"><?= e($role) ?></small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <?php foreach ($menu as $item): ?>
            <a href="<?= $item['url'] ?>" class="sidebar-link <?= ($currentPage ?? '') === $item['page'] ? 'active' : '' ?>">
                <i class="bi bi-<?= $item['icon'] ?>"></i>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <button class="btn btn-sm btn-outline-secondary w-100 theme-toggle mb-2" type="button">
            <i class="bi bi-moon-fill me-1"></i> Dark Mode
        </button>
        <a href="<?= APP_URL ?>/auth/logout.php" class="btn btn-sm btn-outline-danger w-100">
            <i class="bi bi-box-arrow-left me-1"></i> Logout
        </a>
    </div>
</aside>
