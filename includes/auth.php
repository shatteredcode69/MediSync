<?php
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function loginUser(PDO $pdo, string $email, string $password, ?string $requiredRole = null): bool
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    if ($requiredRole && $user['role'] !== $requiredRole) {
        return false;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['profile_image'] = $user['profile_image'];

    if ($user['role'] === 'patient') {
        $p = $pdo->prepare('SELECT id FROM patients WHERE user_id = ?');
        $p->execute([$user['id']]);
        $_SESSION['patient_id'] = $p->fetchColumn();
    } elseif ($user['role'] === 'doctor') {
        $d = $pdo->prepare('SELECT id FROM doctors WHERE user_id = ?');
        $d->execute([$user['id']]);
        $_SESSION['doctor_id'] = $d->fetchColumn();
    }

    return true;
}

function logoutUser(): void
{
    session_destroy();
    session_start();
}

function validateRegistrationInput(array $data): ?array
{
    if (!validateEmail($data['email'] ?? '')) {
        return ['success' => false, 'message' => 'Invalid email address.'];
    }
    if (strlen($data['password'] ?? '') < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
    }
    if (trim($data['full_name'] ?? '') === '') {
        return ['success' => false, 'message' => 'Full name is required.'];
    }

    $check = getDBConnection()->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([trim($data['email'])]);
    if ($check->fetch()) {
        return ['success' => false, 'message' => 'Email already registered.'];
    }

    return null;
}

function registerPatient(PDO $pdo, array $data): array
{
    if ($err = validateRegistrationInput($data)) {
        return $err;
    }

    $pdo->beginTransaction();
    try {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO users (email, password, role, full_name, phone) VALUES (?, ?, "patient", ?, ?)');
        $stmt->execute([trim($data['email']), $hash, trim($data['full_name']), $data['phone'] ?? null]);
        $userId = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare('INSERT INTO patients (user_id, date_of_birth, gender, blood_group, address) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            $data['date_of_birth'] ?: null,
            $data['gender'] ?? 'other',
            $data['blood_group'] ?? null,
            $data['address'] ?? null,
        ]);

        createNotification($pdo, $userId, 'Welcome to MediSync', 'Your patient account has been created successfully!', 'success');
        $pdo->commit();
        return ['success' => true, 'message' => 'Patient registration successful! Please login as Patient.'];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

function registerDoctor(PDO $pdo, array $data): array
{
    if ($err = validateRegistrationInput($data)) {
        return $err;
    }
    if (trim($data['specialization'] ?? '') === '') {
        return ['success' => false, 'message' => 'Specialization is required for doctors.'];
    }

    $pdo->beginTransaction();
    try {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO users (email, password, role, full_name, phone) VALUES (?, ?, "doctor", ?, ?)');
        $stmt->execute([trim($data['email']), $hash, trim($data['full_name']), $data['phone'] ?? null]);
        $userId = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare('INSERT INTO doctors (user_id, specialization, qualification, experience_years, consultation_fee, bio) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            trim($data['specialization']),
            trim($data['qualification'] ?? '') ?: null,
            (int) ($data['experience_years'] ?? 0),
            (float) ($data['consultation_fee'] ?? 1500),
            trim($data['bio'] ?? '') ?: null,
        ]);

        createNotification($pdo, $userId, 'Welcome to MediSync', 'Your doctor account has been created. You can manage appointments from your dashboard.', 'success');
        $pdo->commit();
        return ['success' => true, 'message' => 'Doctor registration successful! Please login as Doctor.'];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

function registerAdmin(PDO $pdo, array $data): array
{
    if ($err = validateRegistrationInput($data)) {
        return $err;
    }

    $code = trim($data['admin_code'] ?? '');
    if ($code === '' || !hash_equals(ADMIN_REGISTER_CODE, $code)) {
        return ['success' => false, 'message' => 'Invalid admin registration code.'];
    }

    $pdo->beginTransaction();
    try {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO users (email, password, role, full_name, phone) VALUES (?, ?, "admin", ?, ?)');
        $stmt->execute([trim($data['email']), $hash, trim($data['full_name']), $data['phone'] ?? null]);
        $userId = (int) $pdo->lastInsertId();

        createNotification($pdo, $userId, 'Admin Account Created', 'You now have full access to the MediSync admin panel.', 'success');
        $pdo->commit();
        return ['success' => true, 'message' => 'Admin registration successful! Please login as Admin.'];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

function requestPasswordReset(PDO $pdo, string $email): array
{
    $stmt = $pdo->prepare('SELECT id, full_name FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user) {
        return ['success' => true, 'message' => 'If the email exists, a reset link has been sent.'];
    }

    $token = generateToken();
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
    $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?')
        ->execute([$token, $expires, $user['id']]);

    $resetLink = APP_URL . '/auth/reset-password.php?token=' . $token;
    return [
        'success' => true,
        'message' => 'Reset link generated. In production, this would be emailed.',
        'reset_link' => $resetLink,
    ];
}

function resetPassword(PDO $pdo, string $token, string $password): array
{
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
    }
    $stmt = $pdo->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if (!$user) {
        return ['success' => false, 'message' => 'Invalid or expired reset token.'];
    }
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?')
        ->execute([$hash, $user['id']]);
    return ['success' => true, 'message' => 'Password updated successfully. You can now login.'];
}
