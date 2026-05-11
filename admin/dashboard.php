<?php
$title = 'Dashboard';
require_once __DIR__ . '/../includes/admin_header.php';
$totals = [
    'users' => $pdo->query('SELECT COUNT(*) c FROM users')->fetch()['c'],
    'movies' => $pdo->query('SELECT COUNT(*) c FROM movies')->fetch()['c'],
    'bookings' => $pdo->query('SELECT COUNT(*) c FROM bookings')->fetch()['c'],
    'revenue' => $pdo->query("SELECT COALESCE(SUM(amount),0) c FROM bookings WHERE status='Paid'")->fetch()['c'],
];
$popular = $pdo->query("SELECT m.title, COUNT(b.id) total FROM bookings b JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id GROUP BY m.id ORDER BY total DESC LIMIT 5")->fetchAll();
$weekly = $pdo->query("SELECT DATE(created_at) day, SUM(amount) total FROM bookings WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(created_at)")->fetchAll();
$occupancy = $pdo->query("SELECT t.name, ROUND(COUNT(b.id)/(SUM(sc.seat_capacity)+1)*100,1) rate FROM theaters t JOIN screens sc ON sc.theater_id=t.id LEFT JOIN showtimes s ON s.screen_id=sc.id LEFT JOIN bookings b ON b.showtime_id=s.id GROUP BY t.id")->fetchAll();
?>
<div class="stats-grid">
    <div class="stat-card"><i class="fa-solid fa-users"></i><span>Total Users</span><strong><?= (int)$totals['users'] ?></strong></div>
    <div class="stat-card"><i class="fa-solid fa-film"></i><span>Total Movies</span><strong><?= (int)$totals['movies'] ?></strong></div>
    <div class="stat-card"><i class="fa-solid fa-ticket"></i><span>Total Bookings</span><strong><?= (int)$totals['bookings'] ?></strong></div>
    <div class="stat-card"><i class="fa-solid fa-indian-rupee-sign"></i><span>Revenue</span><strong><?= money((float)$totals['revenue']) ?></strong></div>
</div>
<div class="chart-grid">
    <div class="glass-panel"><h2>Revenue Statistics</h2><canvas data-chart="line" data-labels='<?= json_encode(array_column($weekly, 'day')) ?>' data-values='<?= json_encode(array_column($weekly, 'total')) ?>'></canvas></div>
    <div class="glass-panel"><h2>Most Booked Movies</h2><canvas data-chart="bar" data-labels='<?= json_encode(array_column($popular, 'title')) ?>' data-values='<?= json_encode(array_column($popular, 'total')) ?>'></canvas></div>
    <div class="glass-panel"><h2>Theater Occupancy</h2><canvas data-chart="pie" data-labels='<?= json_encode(array_column($occupancy, 'name')) ?>' data-values='<?= json_encode(array_column($occupancy, 'rate')) ?>'></canvas></div>
    <div class="glass-panel"><h2>Peak Booking Times</h2><canvas data-chart="bar" data-labels='["Morning","Afternoon","Evening","Night"]' data-values='[12,32,54,28]'></canvas></div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
