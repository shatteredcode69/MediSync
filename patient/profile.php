<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('patient');
$pdo = getDBConnection();
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT u.*, p.* FROM users u JOIN patients p ON u.id=p.user_id WHERE u.id=?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $bloodGroup = $_POST['blood_group'] ?? null;
    $profileImage = $user['profile_image'];

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['profile_image'], 'profiles');
        if ($uploaded) $profileImage = $uploaded;
    }

    $pdo->prepare('UPDATE users SET full_name=?, phone=?, profile_image=? WHERE id=?')->execute([$fullName, $phone, $profileImage, $userId]);
    $pdo->prepare('UPDATE patients SET address=?, blood_group=? WHERE user_id=?')->execute([$address, $bloodGroup, $userId]);

    $_SESSION['full_name'] = $fullName;
    $_SESSION['profile_image'] = $profileImage;
    flash('success', 'Profile updated successfully.');
    redirect(APP_URL . '/patient/profile.php');
}

$notifications = getUnreadNotifications($pdo, $userId);
$currentPage = 'profile';
$pageTitle = 'My Profile';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <div class="text-center mb-4">
                        <?php if ($user['profile_image']): ?>
                        <img src="<?= APP_URL ?>/<?= e($user['profile_image']) ?>" class="rounded-circle mb-2" width="100" height="100">
                        <?php endif; ?>
                        <input type="file" name="profile_image" class="form-control mt-2" accept="image/*">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($user['phone']) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Blood Group</label>
                            <select name="blood_group" class="form-select">
                                <option value="">—</option>
                                <?php foreach (['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                                <option value="<?= $bg ?>" <?= ($user['blood_group'] ?? '') === $bg ? 'selected' : '' ?>><?= $bg ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?= e($user['address']) ?></textarea></div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
