<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('patient');
$pdo = getDBConnection();
$patientId = $_SESSION['patient_id'];
$doctorId = (int) ($_GET['doctor_id'] ?? $_POST['doctor_id'] ?? 0);

$doctors = $pdo->query("SELECT d.id, u.full_name, d.specialization, d.consultation_fee FROM doctors d JOIN users u ON d.user_id=u.id WHERE d.is_available=1 ORDER BY u.full_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = (int) $_POST['doctor_id'];
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if ($doctorId && $date && $time) {
        $feeStmt = $pdo->prepare('SELECT consultation_fee FROM doctors WHERE id = ?');
        $feeStmt->execute([$doctorId]);
        $fee = $feeStmt->fetchColumn();

        $stmt = $pdo->prepare('INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, fee, status) VALUES (?, ?, ?, ?, ?, ?, "pending")');
        $stmt->execute([$patientId, $doctorId, $date, $time, $reason, $fee]);
        $apptId = $pdo->lastInsertId();

        $docUser = $pdo->prepare('SELECT u.id FROM doctors d JOIN users u ON d.user_id=u.id WHERE d.id=?');
        $docUser->execute([$doctorId]);
        createNotification($pdo, (int)$docUser->fetchColumn(), 'New Appointment', 'A patient has requested a new appointment.', 'appointment');

        flash('success', 'Appointment booked successfully! Awaiting doctor confirmation.');
        redirect(APP_URL . '/patient/appointments.php');
    } else {
        flash('danger', 'Please fill all required fields.');
    }
}

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'book';
$pageTitle = 'Book Appointment';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" data-validate class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Select Doctor *</label>
                        <select name="doctor_id" class="form-select" required>
                            <option value="">Choose a doctor...</option>
                            <?php foreach ($doctors as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= $doctorId == $d['id'] ? 'selected' : '' ?>>
                                <?= e($d['full_name']) ?> — <?= e($d['specialization']) ?> (Rs. <?= number_format($d['consultation_fee']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Date *</label>
                            <input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Time *</label>
                            <input type="time" name="appointment_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason for Visit</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Describe your symptoms or reason..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-calendar-plus me-2"></i>Book Appointment</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
