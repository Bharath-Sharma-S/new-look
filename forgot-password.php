<?php
$title = 'Forgot Password';
require_once 'includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    flash('success', 'Demo reset link generated. In production, send the email template from includes/email-template.html.');
}
?>
<section class="auth-wrap"><form method="post" class="auth-card">
    <span class="eyebrow">Password help</span><h1>Reset your password</h1>
    <label>Email<input type="email" name="email" required></label>
    <button class="btn btn-primary full">Send Reset Link</button>
</form></section>
<?php require_once 'includes/footer.php'; ?>

