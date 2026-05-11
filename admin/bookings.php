<?php
$title = 'Manage Bookings';
require_once __DIR__ . '/../includes/admin_header.php';
ensure_payment_currency_column();
$bookings = $pdo->query('SELECT b.*, u.name user, m.title movie, m.poster, t.name theater, p.transaction_id, p.amount payment_amount, p.currency payment_currency FROM bookings b JOIN users u ON u.id=b.user_id JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id LEFT JOIN payments p ON p.booking_id=b.id ORDER BY b.created_at DESC')->fetchAll();
?>
<div class="glass-panel">
    <div class="section-head">
        <div><span class="eyebrow">Operations</span><h2>Bookings & Payment Receipts</h2></div>
        <input class="table-search" placeholder="Search bookings">
    </div>
    <div class="responsive-table">
        <table>
            <thead><tr><th>ID</th><th>User</th><th>Movie</th><th>Theater</th><th>Seat</th><th>Txn</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td>#<?= (int)$b['id'] ?></td>
                    <td><?= e($b['user']) ?></td>
                    <td><div class="table-movie"><img class="mini-poster" src="<?= e(media_url($b['poster'])) ?>" alt="<?= e($b['movie']) ?>"><strong><?= e($b['movie']) ?></strong></div></td>
                    <td><?= e($b['theater']) ?></td>
                    <td><?= e($b['seat_number']) ?></td>
                    <td><?= e($b['transaction_id']) ?></td>
                    <td><?= money((float)($b['payment_amount'] ?? $b['amount']), 'INR') ?></td>
                    <td><span class="pill"><?= e($b['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
