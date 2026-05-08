<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
$toast = flash();
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="loader" id="loader"></div>
<nav class="navbar">
    <a href="index.php" class="brand"><i class="fa-solid fa-bolt"></i><span>ShowPulse</span></a>
    <button class="nav-toggle" data-nav-toggle><i class="fa-solid fa-bars"></i></button>
    <div class="nav-links" data-nav-links>
        <a href="movies.php">Movies</a>
        <a href="about.php">About</a>
        <a href="faq.php">FAQ</a>
        <a href="contact.php">Contact</a>
        <a class="btn btn-soft" href="admin/login.php"><i class="fa-solid fa-user-shield"></i> Admin</a>
        <button class="icon-btn" id="themeToggle" title="Toggle theme"><i class="fa-solid fa-moon"></i></button>
        <?php if ($user): ?>
            <a href="favorites.php"><i class="fa-solid fa-heart"></i></a>
            <a href="history.php">History</a>
            <a class="profile-link" href="profile.php" title="<?= e($user['name']) ?>">
                <img src="<?= e(media_url($user['profile_photo'] ?? 'assets/img/avatar-placeholder.svg')) ?>" alt="<?= e($user['name']) ?>">
            </a>
            <a class="btn btn-primary" href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a class="btn btn-primary" href="register.php">Join Now</a>
        <?php endif; ?>
    </div>
</nav>
<?php if ($toast): ?>
    <div class="toast <?= e($toast['type']) ?>" data-toast><?= e($toast['message']) ?></div>
<?php endif; ?>
<main>
