<?php
$title = 'Login';
require_once 'includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $userRow = $stmt->fetch();
    if ($userRow && (int)$userRow['is_banned'] === 0 && password_verify($_POST['password'] ?? '', $userRow['password'])) {
        $_SESSION['user_id'] = (int)$userRow['id'];
        log_activity('User login', null, (int)$userRow['id']);
        $redirectTo = $_SESSION['redirect_after_login'] ?? 'index.php';
        unset($_SESSION['redirect_after_login']);
        flash('success', 'Welcome back, ' . $userRow['name'] . '! You are logged in.');
        redirect($redirectTo);
    }
    flash('error', 'Invalid credentials or account banned.');
}
?>
<section class="auth-wrap">
    <form method="post" class="auth-card">
        <span class="eyebrow">Welcome back</span><h1>Login to ShowPulse</h1>
        <label>Email<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn btn-primary full">Login</button>
        <p><a href="forgot-password.php">Forgot password?</a> &bull; <a href="register.php">Create account</a></p>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
