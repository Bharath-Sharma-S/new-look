<?php
$title = 'Manage Bookings';
require_once __DIR__ . '/../includes/admin_header.php';
$bookings=$pdo->query('SELECT b.*,u.name user,m.title movie,t.name theater,p.transaction_id FROM bookings b JOIN users u ON u.id=b.user_id JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id LEFT JOIN payments p ON p.booking_id=b.id ORDER BY b.created_at DESC')->fetchAll();
?>
<div class="glass-panel"><div class="section-head"><h2>Bookings & Payment Receipts</h2><input class="table-search" placeholder="Search bookings"></div><div class="responsive-table"><table><thead><tr><th>ID</th><th>User</th><th>Movie</th><th>Theater</th><th>Seat</th><th>Txn</th><th>Amount</th><th>Status</th></tr></thead><tbody><?php foreach($bookings as $b): ?><tr><td>#<?= (int)$b['id'] ?></td><td><?= e($b['user']) ?></td><td><?= e($b['movie']) ?></td><td><?= e($b['theater']) ?></td><td><?= e($b['seat_number']) ?></td><td><?= e($b['transaction_id']) ?></td><td><?= money((float)$b['amount']) ?></td><td><span class="pill"><?= e($b['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>

