<?php
$title = 'Booking Receipt';
require_once 'includes/header.php';
require_user();
$ids = array_map('intval', explode(',', $_GET['ids'] ?? '0'));
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT b.*, p.transaction_id, u.name user_name, m.title movie, t.name theater, s.show_date, s.show_time FROM bookings b JOIN payments p ON p.booking_id=b.id JOIN users u ON u.id=b.user_id JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id WHERE b.id IN ($placeholders) AND b.user_id=?");
$stmt->execute([...$ids, $_SESSION['user_id']]);
$rows = $stmt->fetchAll();
if (!$rows) redirect('history.php');
$first = $rows[0];
?>
<section class="receipt-wrap">
    <div class="ticket" id="ticketReceipt">
        <div><span class="eyebrow">Booking confirmed</span><h1><?= e($first['movie']) ?></h1></div>
        <div id="qrcode" data-ticket="Booking <?= e(implode('-', $ids)) ?> <?= e($first['transaction_id']) ?>"></div>
        <dl>
            <dt>Booking ID</dt><dd>#<?= e(implode(', #', $ids)) ?></dd>
            <dt>User</dt><dd><?= e($first['user_name']) ?></dd>
            <dt>Theater</dt><dd><?= e($first['theater']) ?></dd>
            <dt>Seats</dt><dd><?= e(implode(', ', array_column($rows, 'seat_number'))) ?></dd>
            <dt>Showtime</dt><dd><?= e($first['show_date']) ?> <?= e(date('h:i A', strtotime($first['show_time']))) ?></dd>
            <dt>Transaction</dt><dd><?= e($first['transaction_id']) ?></dd>
            <dt>Total</dt><dd><?= money(array_sum(array_column($rows, 'amount'))) ?></dd>
        </dl>
    </div>
    <button class="btn btn-primary" id="downloadTicket"><i class="fa-solid fa-download"></i> Download PDF</button>
</section>
<?php require_once 'includes/footer.php'; ?>

