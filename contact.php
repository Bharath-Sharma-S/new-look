<?php $title='Contact'; require_once 'includes/header.php'; if($_SERVER['REQUEST_METHOD']==='POST') flash('success','Message received. Demo support will reply soon.'); ?>
<section class="auth-wrap"><form method="post" class="auth-card wide"><span class="eyebrow">Support</span><h1>Contact Us</h1><label>Name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Message<textarea name="message" required></textarea></label><button class="btn btn-primary full">Send</button></form></section>
<?php require_once 'includes/footer.php'; ?>

