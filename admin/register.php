<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Enter a valid admin name and email.');
    } elseif (strlen($password) < 6) {
        flash('error', 'Password must be at least 6 characters.');
    } elseif ($password !== $confirmPassword) {
        flash('error', 'Passwords do not match.');
    } else {
        $stmt = $pdo->prepare('SELECT id FROM admins WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            flash('error', 'An admin already exists with this email.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO admins (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'Admin']);
            $_SESSION['admin_id'] = (int)$pdo->lastInsertId();
            log_activity('New admin registration', $_SESSION['admin_id']);
            flash('success', 'Admin account created successfully.');
            redirect('dashboard.php');
        }
    }
}

$toast = flash();
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
<?php if ($toast): ?><div class="toast <?= e($toast['type']) ?>" data-toast><?= e($toast['message']) ?></div><?php endif; ?>
<section class="auth-wrap">
    <form method="post" class="auth-card">
        <span class="eyebrow">Admin access</span>
        <h1>Register Admin</h1>
        <label>Name<input name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" minlength="6" required></label>
        <label>Confirm Password<input type="password" name="confirm_password" minlength="6" required></label>
        <button class="btn btn-primary full">Create Admin</button>
        <p><a href="login.php">Already have admin access?</a> • <a href="../index.php">Back to site</a></p>
    </form>
</section>
<script src="../assets/js/app.js"></script>
</body>
</html>
