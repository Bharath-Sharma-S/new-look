<?php
$title = 'Booking History';
require_once 'includes/header.php';
require_user();
$stmt = $pdo->prepare('SELECT b.*, m.title movie, m.poster, t.name theater, s.show_date, s.show_time FROM bookings b JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id WHERE b.user_id=? ORDER BY b.created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>
<section class="page-head">
    <span class="eyebrow">My tickets</span>
    <h1>Booking History</h1>
    <p>Track confirmed, paid, and cancelled movie bookings in one place.</p>
</section>
<section class="section">
    <?php if (!$bookings): ?>
        <div class="glass-panel"><p class="muted">No bookings yet.</p><a class="btn btn-primary" href="movies.php">Browse Movies</a></div>
    <?php else: ?>
        <div class="history-grid">
            <?php foreach ($bookings as $b): ?>
                <article class="history-card">
                    <img src="<?= e(media_url($b['poster'])) ?>" alt="<?= e($b['movie']) ?>">
                    <div class="history-card-body">
                        <span class="pill"><?= e($b['status']) ?></span>
                        <h2><?= e($b['movie']) ?></h2>
                        <p class="muted"><?= e($b['theater']) ?> &bull; Seat <?= e($b['seat_number']) ?></p>
                        <p><?= e($b['show_date']) ?> <?= e(date('h:i A', strtotime($b['show_time']))) ?></p>
                        <div class="hero-actions">
                            <span class="pill">#<?= (int)$b['id'] ?></span>
                            <?php if ($b['status'] !== 'Cancelled'): ?><a class="btn btn-danger" href="api/cancel-booking.php?id=<?= (int)$b['id'] ?>">Cancel</a><?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
