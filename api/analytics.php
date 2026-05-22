<?php
require_once __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json');
requireLogin();

$pdo = getDBConnection();
$role = $_SESSION['role'];

try {
    $data = [];

    if ($role === 'admin') {
        $data['total_patients'] = (int) $pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn();
        $data['total_doctors'] = (int) $pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn();
        $data['total_appointments'] = (int) $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn();
        $data['total_revenue'] = (float) $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetchColumn();

        $stmt = $pdo->query("SELECT DATE_FORMAT(appointment_date,'%b') as month, COUNT(*) as count 
            FROM appointments WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
            GROUP BY YEAR(appointment_date), MONTH(appointment_date) ORDER BY appointment_date");
        $data['monthly_visits'] = $stmt->fetchAll();

        $stmt = $pdo->query("SELECT u.full_name, COUNT(a.id) as appointments 
            FROM doctors d JOIN users u ON d.user_id=u.id 
            LEFT JOIN appointments a ON a.doctor_id=d.id 
            GROUP BY d.id ORDER BY appointments DESC LIMIT 5");
        $data['doctor_performance'] = $stmt->fetchAll();

        $stmt = $pdo->query("SELECT DATE_FORMAT(created_at,'%b') as month, SUM(amount) as revenue 
            FROM payments WHERE status='paid' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
            GROUP BY YEAR(created_at), MONTH(created_at)");
        $data['revenue_chart'] = $stmt->fetchAll();

        $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM appointments GROUP BY status");
        $data['appointment_status'] = $stmt->fetchAll();
    } elseif ($role === 'doctor') {
        $doctorId = $_SESSION['doctor_id'];
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM appointments WHERE doctor_id = ?');
        $stmt->execute([$doctorId]);
        $data['total_appointments'] = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM appointments WHERE doctor_id = ? GROUP BY status");
        $stmt->execute([$doctorId]);
        $data['appointment_status'] = $stmt->fetchAll();

        $stmt = $pdo->prepare("SELECT DATE_FORMAT(appointment_date,'%b %d') as label, COUNT(*) as count 
            FROM appointments WHERE doctor_id = ? AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) 
            GROUP BY appointment_date ORDER BY appointment_date");
        $stmt->execute([$doctorId]);
        $data['recent_trend'] = $stmt->fetchAll();
    }

    echo json_encode(['success' => true, 'data' => $data]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
