<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('doctor');
$pdo = getDBConnection();
$userId = $_SESSION['user_id'];
$doctorId = $_SESSION['doctor_id'];

$stmt = $pdo->prepare('SELECT u.*, d.* FROM users u JOIN doctors d ON u.id=d.user_id WHERE u.id=?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profileImage = $user['profile_image'];
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['profile_image'], 'profiles');
        if ($uploaded) $profileImage = $uploaded;
    }
    $pdo->prepare('UPDATE users SET full_name=?, phone=?, profile_image=? WHERE id=?')
        ->execute([trim($_POST['full_name']), trim($_POST['phone']), $profileImage, $userId]);
    $pdo->prepare('UPDATE doctors SET specialization=?, qualification=?, bio=?, consultation_fee=?, is_available=? WHERE id=?')
        ->execute([$_POST['specialization'], $_POST['qualification'], $_POST['bio'], $_POST['consultation_fee'], isset($_POST['is_available']) ? 1 : 0, $doctorId]);
    $_SESSION['full_name'] = $_POST['full_name'];
    $_SESSION['profile_image'] = $profileImage;
    flash('success', 'Profile updated.');
    redirect(APP_URL . '/doctor/profile.php');
}

$notifications = getUnreadNotifications($pdo, $userId);
$currentPage = 'profile';
$pageTitle = 'Profile';
require_once __DIR__ . '/../includes/dashboard-layout.php';
?>
<div class="col-lg-8 mx-auto">
    <div class="card border-0 shadow-sm p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3"><label class="form-label">Profile Photo</label><input type="file" name="profile_image" class="form-control" accept="image/*"></div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Specialization</label><input type="text" name="specialization" class="form-control" value="<?= e($user['specialization']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Qualification</label><input type="text" name="qualification" class="form-control" value="<?= e($user['qualification']) ?>"></div>
                <div class="col-md-6"><label class="form-label">Consultation Fee</label><input type="number" name="consultation_fee" class="form-control" value="<?= $user['consultation_fee'] ?>" step="0.01"></div>
                <div class="col-12"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="3"><?= e($user['bio']) ?></textarea></div>
                <div class="col-12"><div class="form-check"><input type="checkbox" name="is_available" class="form-check-input" id="avail" <?= $user['is_available'] ? 'checked' : '' ?>><label class="form-check-label" for="avail">Available for appointments</label></div></div>
            </div>
            <button class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard-end.php'; ?>
