<?php
require_once __DIR__ . '/functions.php';
require_admin();
$admin = current_admin();
$toast = flash();
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Admin') ?> - ShowPulse</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php if ($toast): ?><div class="toast <?= e($toast['type']) ?>" data-toast><?= e($toast['message']) ?></div><?php endif; ?>
<aside class="sidebar">
    <a class="brand" href="dashboard.php"><i class="fa-solid fa-clapperboard"></i><span>ShowPulse</span></a>
    <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a href="users.php"><i class="fa-solid fa-users"></i> Users</a>
    <a href="movies.php"><i class="fa-solid fa-film"></i> Movies</a>
    <a href="theaters.php"><i class="fa-solid fa-building"></i> Theaters</a>
    <a href="showtimes.php"><i class="fa-solid fa-clock"></i> Showtimes</a>
    <a href="bookings.php"><i class="fa-solid fa-receipt"></i> Bookings</a>
    <a href="reports.php"><i class="fa-solid fa-file-export"></i> Reports</a>
    <a href="profile.php"><i class="fa-solid fa-user-gear"></i> Profile</a>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</aside>
<section class="admin-main">
    <header class="admin-topbar">
        <button class="icon-btn mobile-sidebar" data-sidebar-toggle><i class="fa-solid fa-bars"></i></button>
        <h1><?= e($title ?? 'Dashboard') ?></h1>
        <div class="admin-actions">
            <a class="profile-chip" href="profile.php" title="<?= e($admin['name'] ?? 'Admin') ?>">
                <img src="<?= e(media_url($admin['profile_photo'] ?? 'assets/img/avatar-placeholder.svg')) ?>" alt="<?= e($admin['name'] ?? 'Admin') ?>">
            </a>
            <button class="icon-btn" id="themeToggle"><i class="fa-solid fa-moon"></i></button>
        </div>
    </header>
