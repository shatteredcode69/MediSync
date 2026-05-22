<?php
require_once __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json');
requireLogin();

$pdo = getDBConnection();
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

if (($input['action'] ?? '') === 'update_status') {
    $id = (int) ($input['id'] ?? 0);
    $status = $input['status'] ?? '';

    $allowed = ['pending','confirmed','completed','cancelled','rejected'];
    if (!in_array($status, $allowed, true)) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit;
    }

    $stmt = $pdo->prepare('SELECT a.*, du.id as doctor_user_id, pu.id as patient_user_id 
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.id JOIN users du ON d.user_id = du.id
        JOIN patients p ON a.patient_id = p.id JOIN users pu ON p.user_id = pu.id
        WHERE a.id = ?');
    $stmt->execute([$id]);
    $appt = $stmt->fetch();

    if (!$appt) {
        echo json_encode(['success' => false, 'message' => 'Appointment not found']);
        exit;
    }

    $role = $_SESSION['role'];
    if ($role === 'doctor' && $appt['doctor_id'] != $_SESSION['doctor_id']) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?')->execute([$status, $id]);
    createNotification($pdo, $appt['patient_user_id'], 'Appointment Updated', "Your appointment status is now: $status", 'appointment');

    echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
