<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('doctor');
$pdo = getDBConnection();
$doctorId = $_SESSION['doctor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int) $_POST['patient_id'];
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $medicines = trim($_POST['medicines'] ?? '');
    $appointmentId = (int) ($_POST['appointment_id'] ?? 0) ?: null;
    $filePath = null;
    if (isset($_FILES['prescription_file']) && $_FILES['prescription_file']['error'] === UPLOAD_ERR_OK) {
        $filePath = uploadFile($_FILES['prescription_file'], 'prescriptions');
    }
    $stmt = $pdo->prepare('INSERT INTO prescriptions (appointment_id, doctor_id, patient_id, diagnosis, medicines, file_path) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$appointmentId, $doctorId, $patientId, $diagnosis, $medicines, $filePath]);

    $pUser = $pdo->prepare('SELECT user_id FROM patients WHERE id=?');
    $pUser->execute([$patientId]);
    createNotification($pdo, (int)$pUser->fetchColumn(), 'New Prescription', 'A new prescription has been added to your records.', 'success');
    flash('success', 'Prescription saved.');
    redirect(APP_URL . '/doctor/prescriptions.php');
}

$patients = $pdo->prepare("SELECT DISTINCT p.id, u.full_name FROM patients p JOIN users u ON p.user_id=u.id 
    JOIN appointments a ON a.patient_id=p.id WHERE a.doctor_id=? ORDER BY u.full_name");
$patients->execute([$doctorId]);
$patientList = $patients->fetchAll();

$stmt = $pdo->prepare("SELECT pr.*, u.full_name as patient_name FROM prescriptions pr 
    JOIN patients p ON pr.patient_id=p.id JOIN users u ON p.user_id=u.id WHERE pr.doctor_id=? ORDER BY pr.created_at DESC");
$stmt->execute([$doctorId]);
$prescriptions = $stmt->fetchAll();

$notifications = getUnreadNotifications($pdo, $_SESSION['user_id']);
$currentPage = 'prescriptions';
$pageTitle = 'Prescriptions';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h5>Create Prescription</h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3"><label class="form-label">Patient *</label>
                    <select name="patient_id" class="form-select" required>
                        <?php foreach ($patientList as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['full_name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Diagnosis</label><input type="text" name="diagnosis" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Medicines *</label><textarea name="medicines" class="form-control" rows="4" required></textarea></div>
                <div class="mb-3"><label class="form-label">Upload File (optional)</label><input type="file" name="prescription_file" class="form-control" accept=".pdf,.jpg,.png"></div>
                <button class="btn btn-primary w-100">Save Prescription</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <?php foreach ($prescriptions as $pr): ?>
        <div class="card mb-3 border-0 shadow-sm"><div class="card-body">
            <strong><?= e($pr['patient_name']) ?></strong> — <?= formatDate($pr['created_at']) ?>
            <p class="small mt-2 mb-0"><?= e($pr['diagnosis']) ?></p>
            <pre class="small mt-2"><?= e($pr['medicines']) ?></pre>
        </div></div>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
