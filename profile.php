<?php
$title = 'Profile';
require_once 'includes/header.php';
require_user();
ensure_profile_photo_columns();
$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $photo = upload_image('profile_photo', 'profiles') ?? ($user['profile_photo'] ?? null);
    $stmt = $pdo->prepare('UPDATE users SET name=?, phone=?, address=?, profile_photo=? WHERE id=?');
    $stmt->execute([trim($_POST['name']), trim($_POST['phone']), trim($_POST['address']), $photo, $_SESSION['user_id']]);
    flash('success', 'Profile updated.');
    redirect('profile.php');
}
?>
<section class="auth-wrap"><form method="post" enctype="multipart/form-data" class="auth-card wide">
    <span class="eyebrow">My account</span><h1>Edit Profile</h1>
    <div class="profile-preview">
        <img src="<?= e(media_url($user['profile_photo'] ?? 'assets/img/avatar-placeholder.svg')) ?>" alt="Profile photo">
        <div><strong><?= e($user['name']) ?></strong><p class="muted">Upload a JPG, PNG, or WebP profile photo.</p></div>
    </div>
    <label>Name<input name="name" value="<?= e($user['name']) ?>" required></label>
    <label>Email<input value="<?= e($user['email']) ?>" disabled></label>
    <label>Phone<input name="phone" value="<?= e($user['phone']) ?>"></label>
    <label>Address<textarea name="address"><?= e($user['address']) ?></textarea></label>
    <label>Profile Photo<input type="file" name="profile_photo" accept="image/*"></label>
    <button class="btn btn-primary full">Save Changes</button>
</form></section>
<?php require_once 'includes/footer.php'; ?>
