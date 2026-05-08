<?php
$title = 'Booking History';
require_once 'includes/header.php';
require_user();
$stmt = $pdo->prepare('SELECT b.*, m.title movie, t.name theater, s.show_date, s.show_time FROM bookings b JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id WHERE b.user_id=? ORDER BY b.created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
?>
<section class="section"><div class="section-head"><h1>Booking History</h1></div>
<div class="responsive-table"><table><thead><tr><th>ID</th><th>Movie</th><th>Theater</th><th>Seat</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($stmt->fetchAll() as $b): ?>
<tr><td>#<?= (int)$b['id'] ?></td><td><?= e($b['movie']) ?></td><td><?= e($b['theater']) ?></td><td><?= e($b['seat_number']) ?></td><td><?= e($b['show_date']) ?> <?= e($b['show_time']) ?></td><td><span class="pill"><?= e($b['status']) ?></span></td><td><?php if ($b['status'] !== 'Cancelled'): ?><a class="btn btn-danger" href="api/cancel-booking.php?id=<?= (int)$b['id'] ?>">Cancel</a><?php endif; ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></section>
<?php require_once 'includes/footer.php'; ?>

