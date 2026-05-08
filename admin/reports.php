<?php
$title = 'Reports';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if (isset($_GET['export']) && $_GET['export']==='csv') {
    if (ob_get_level() > 0) { ob_clean(); }
    header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="booking-report.csv"');
    $out=fopen('php://output','w'); fputcsv($out,['Booking ID','User','Movie','Theater','Seat','Amount','Status','Date']);
    $rows=$pdo->query('SELECT b.*,u.name user,m.title movie,t.name theater FROM bookings b JOIN users u ON u.id=b.user_id JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id')->fetchAll();
    foreach($rows as $r) fputcsv($out,[$r['id'],$r['user'],$r['movie'],$r['theater'],$r['seat_number'],$r['amount'],$r['status'],$r['created_at']]);
    exit;
}
require_once __DIR__ . '/../includes/admin_header.php';
$logs=$pdo->query('SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 30')->fetchAll();
?>
<div class="glass-panel"><div class="section-head"><h2>Daily / Weekly / Monthly Reports</h2><div><a class="btn btn-primary" href="?export=csv"><i class="fa-solid fa-file-excel"></i> Export Excel CSV</a> <button class="btn btn-soft" onclick="window.print()"><i class="fa-solid fa-file-pdf"></i> Export PDF</button></div></div><p class="muted">Use browser print to save the analytics report as PDF. CSV opens directly in Excel.</p></div>
<div class="glass-panel"><h2>Activity Logs & Admin Notifications</h2><div class="responsive-table"><table><thead><tr><th>Action</th><th>IP</th><th>Date</th></tr></thead><tbody><?php foreach($logs as $l): ?><tr><td><?= e($l['action']) ?></td><td><?= e($l['ip_address']) ?></td><td><?= e($l['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
