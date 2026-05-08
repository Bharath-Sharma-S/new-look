<?php
$title = 'Register';
require_once 'includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            flash('error', 'Email already registered.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, email_verified) VALUES (?, ?, ?, 1)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            log_activity('New user registration', null, $_SESSION['user_id']);
            redirect('profile.php');
        }
    } else {
        flash('error', 'Enter a valid name, email, and 6 character password.');
    }
}
?>
<section class="auth-wrap">
    <form method="post" class="auth-card">
        <span class="eyebrow">Create account</span><h1>Start booking in seconds</h1>
        <label>Name<input name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" minlength="6" required></label>
        <button class="btn btn-primary full">Register</button>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>

