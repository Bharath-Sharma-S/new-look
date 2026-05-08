<?php
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email=?');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
        $_SESSION['admin_id'] = (int)$admin['id'];
        log_activity('Admin login', (int)$admin['id']);
        redirect('dashboard.php');
    }
    flash('error', 'Invalid admin credentials.');
}
$toast = flash();
?>
<!doctype html><html lang="en" data-theme="dark"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ShowPulse Admin Login</title><link rel="stylesheet" href="../assets/css/style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"></head><body>
<?php if ($toast): ?><div class="toast <?= e($toast['type']) ?>"><?= e($toast['message']) ?></div><?php endif; ?>
<section class="auth-wrap"><form method="post" class="auth-card"><span class="eyebrow">Admin</span><h1>Secure Dashboard</h1><label>Email<input type="email" name="email" value="admin@showpulse.test" required></label><label>Password<input type="password" name="password" value="password" required></label><button class="btn btn-primary full">Login</button><p><a href="register.php">Register new admin</a> • <a href="../index.php">Back to site</a></p></form></section>
<script src="../assets/js/app.js"></script></body></html>
