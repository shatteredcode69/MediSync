<?php
require_once __DIR__ . '/../includes/auth.php';
$pdo = getDBConnection();

if (isLoggedIn()) {
    redirect(match ($_SESSION['role']) {
        'admin' => APP_URL . '/admin/index.php',
        'doctor' => APP_URL . '/doctor/index.php',
        default => APP_URL . '/patient/index.php',
    });
}

$role = $_GET['role'] ?? $_POST['role'] ?? 'patient';
if (!in_array($role, ['patient', 'doctor', 'admin'], true)) {
    $role = 'patient';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $base = [
        'email' => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'full_name' => trim($_POST['full_name'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
    ];

    $result = match ($_POST['role'] ?? 'patient') {
        'doctor' => registerDoctor($pdo, array_merge($base, [
            'specialization' => $_POST['specialization'] ?? '',
            'qualification' => $_POST['qualification'] ?? '',
            'experience_years' => $_POST['experience_years'] ?? 0,
            'consultation_fee' => $_POST['consultation_fee'] ?? 1500,
            'bio' => $_POST['bio'] ?? '',
        ])),
        'admin' => registerAdmin($pdo, array_merge($base, [
            'admin_code' => $_POST['admin_code'] ?? '',
        ])),
        default => registerPatient($pdo, array_merge($base, [
            'date_of_birth' => $_POST['date_of_birth'] ?? null,
            'gender' => $_POST['gender'] ?? 'other',
            'blood_group' => $_POST['blood_group'] ?? null,
            'address' => trim($_POST['address'] ?? ''),
        ])),
    };

    flash($result['success'] ? 'success' : 'danger', $result['message']);
    if ($result['success']) {
        redirect(APP_URL . '/auth/login.php?role=' . urlencode($_POST['role'] ?? 'patient'));
    }
    $role = $_POST['role'] ?? 'patient';
}

$pageTitle = 'Register';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
    <div class="auth-card p-4 fade-in" style="max-width:560px">
        <div class="text-center mb-4">
            <h3>Create Account</h3>
            <p class="text-muted small">Register as Patient, Doctor, or Admin</p>
        </div>

        <ul class="nav nav-pills nav-fill mb-4" id="roleTabs">
            <li class="nav-item">
                <a class="nav-link <?= $role === 'patient' ? 'active' : '' ?>" href="?role=patient" data-role="patient">
                    <i class="bi bi-person me-1"></i> Patient
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $role === 'doctor' ? 'active' : '' ?>" href="?role=doctor" data-role="doctor">
                    <i class="bi bi-person-badge me-1"></i> Doctor
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $role === 'admin' ? 'active' : '' ?>" href="?role=admin" data-role="admin">
                    <i class="bi bi-shield-lock me-1"></i> Admin
                </a>
            </li>
        </ul>

        <form method="POST" id="registerForm" data-validate class="needs-validation" novalidate>
            <input type="hidden" name="role" id="roleInput" value="<?= e($role) ?>">

            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <!-- Patient-only fields -->
            <div class="role-fields role-patient" style="<?= $role !== 'patient' ? 'display:none' : '' ?>">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select">
                            <option value="">—</option>
                            <?php foreach (['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                            <option value="<?= $bg ?>"><?= $bg ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                </div>
            </div>

            <!-- Doctor-only fields -->
            <div class="role-fields role-doctor" style="<?= $role !== 'doctor' ? 'display:none' : '' ?>">
                <div class="mb-3">
                    <label class="form-label">Specialization *</label>
                    <input type="text" name="specialization" class="form-control" placeholder="e.g. Cardiology, Pediatrics" <?= $role === 'doctor' ? 'required' : '' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Qualification</label>
                    <input type="text" name="qualification" class="form-control" placeholder="e.g. MBBS, FCPS">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Experience (years)</label>
                        <input type="number" name="experience_years" class="form-control" min="0" value="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Consultation Fee (Rs.)</label>
                        <input type="number" name="consultation_fee" class="form-control" min="0" step="0.01" value="1500">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" class="form-control" rows="2" placeholder="Short professional bio"></textarea>
                </div>
            </div>

            <!-- Admin-only fields -->
            <div class="role-fields role-admin" style="<?= $role !== 'admin' ? 'display:none' : '' ?>">
                <div class="alert alert-warning small py-2">
                    Admin signup requires the registration code from <code>config/database.php</code>
                    (<code>ADMIN_REGISTER_CODE</code>).
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Registration Code *</label>
                    <input type="password" name="admin_code" class="form-control" placeholder="Enter admin code" <?= $role === 'admin' ? 'required' : '' ?>>
                    <div class="form-text">Default for this project: <code>medisync2026</code></div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password *</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Register</button>
        </form>

        <div class="alert alert-info mt-4 small mb-0">
            <strong>Or use demo accounts:</strong><br>
            Admin: <code>admin@medisync.com</code> · Doctor: <code>dr.sarah@medisync.com</code> · Patient: <code>patient@medisync.com</code><br>
            Password: <code>password123</code>
        </div>
        <p class="text-center mt-3 small">Already have an account? <a href="<?= APP_URL ?>/auth/login.php">Login</a></p>
    </div>
</div>
<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const p = this.password.value, c = this.confirm_password.value;
    if (p !== c) { e.preventDefault(); showToast('Passwords do not match', 'danger'); }
});

document.querySelectorAll('#roleTabs .nav-link').forEach(tab => {
    tab.addEventListener('click', function(e) {
        if (this.getAttribute('href')?.startsWith('?')) return;
    });
});

function setRoleFields(role) {
    document.getElementById('roleInput').value = role;
    document.querySelectorAll('.role-fields').forEach(el => el.style.display = 'none');
    const block = document.querySelector('.role-' + role);
    if (block) block.style.display = '';
    const spec = document.querySelector('[name="specialization"]');
    const code = document.querySelector('[name="admin_code"]');
    if (spec) spec.required = role === 'doctor';
    if (code) code.required = role === 'admin';
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
