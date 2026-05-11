<?php
$title = 'Booking Receipt';
require_once 'includes/header.php';
require_user();
ensure_payment_currency_column();
$ids = array_map('intval', explode(',', $_GET['ids'] ?? '0'));
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT b.*, p.transaction_id, p.amount payment_amount, p.currency payment_currency, u.name user_name, m.title movie, t.name theater, s.show_date, s.show_time FROM bookings b JOIN payments p ON p.booking_id=b.id JOIN users u ON u.id=b.user_id JOIN showtimes s ON s.id=b.showtime_id JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id WHERE b.id IN ($placeholders) AND b.user_id=?");
$stmt->execute([...$ids, $_SESSION['user_id']]);
$rows = $stmt->fetchAll();
if (!$rows) redirect('history.php');
$first = $rows[0];
?>
<section class="receipt-wrap">
    <div class="success-badge"><i class="fa-solid fa-check"></i></div>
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
            <dt>Total Paid</dt><dd><?= money(array_sum(array_column($rows, 'payment_amount')), 'INR') ?></dd>
        </dl>
    </div>
    <div class="hero-actions">
        <button class="btn btn-primary" id="downloadTicket"><i class="fa-solid fa-download"></i> Download Ticket</button>
        <a class="btn btn-soft" href="history.php"><i class="fa-solid fa-clock-rotate-left"></i> Booking History</a>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
