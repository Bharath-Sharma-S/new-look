<?php
$title = 'Admin Profile';
require_once __DIR__ . '/../includes/admin_header.php';
ensure_profile_photo_columns();
$admin = current_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $photo = upload_image('profile_photo', 'profiles') ?? ($admin['profile_photo'] ?? null);
    $password = $_POST['password'] ?? '';

    if ($password !== '') {
        if (strlen($password) < 6) {
            flash('error', 'Password must be at least 6 characters.');
            redirect('profile.php');
        }
        $stmt = $pdo->prepare('UPDATE admins SET name=?, email=?, profile_photo=?, password=? WHERE id=?');
        $stmt->execute([trim($_POST['name']), trim($_POST['email']), $photo, password_hash($password, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
    } else {
        $stmt = $pdo->prepare('UPDATE admins SET name=?, email=?, profile_photo=? WHERE id=?');
        $stmt->execute([trim($_POST['name']), trim($_POST['email']), $photo, $_SESSION['admin_id']]);
    }

    log_activity('Admin profile updated', $_SESSION['admin_id']);
    flash('success', 'Admin profile updated.');
    redirect('profile.php');
}
?>
<form method="post" enctype="multipart/form-data" class="glass-panel form-grid">
    <div class="span-2">
        <span class="eyebrow">Admin account</span>
        <h2>Edit Profile</h2>
    </div>
    <div class="profile-preview span-2">
        <img src="<?= e(media_url($admin['profile_photo'] ?? 'assets/img/avatar-placeholder.svg')) ?>" alt="Admin profile photo">
        <div><strong><?= e($admin['name'] ?? 'Admin') ?></strong><p class="muted">This photo appears in the admin topbar.</p></div>
    </div>
    <label>Name<input name="name" value="<?= e($admin['name'] ?? '') ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($admin['email'] ?? '') ?>" required></label>
    <label>New Password<input type="password" name="password" minlength="6" placeholder="Leave blank to keep current password"></label>
    <label>Profile Photo<input type="file" name="profile_photo" accept="image/*"></label>
    <button class="btn btn-primary span-2">Save Admin Profile</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>

