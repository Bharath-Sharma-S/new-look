<?php
$title = 'Select Seats';
require_once 'includes/header.php';
require_user();
$showtimeId = (int)($_GET['showtime_id'] ?? 0);
$stmt = $pdo->prepare('SELECT s.*, m.title movie, m.poster, t.name theater, sc.name screen, sc.seat_capacity FROM showtimes s JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id JOIN screens sc ON sc.id=s.screen_id WHERE s.id=?');
$stmt->execute([$showtimeId]);
$show = $stmt->fetch();
if (!$show) redirect('movies.php');
$takenStmt = $pdo->prepare("SELECT seat_number FROM bookings WHERE showtime_id=? AND status IN ('Confirmed','Paid')");
$takenStmt->execute([$showtimeId]);
$taken = array_column($takenStmt->fetchAll(), 'seat_number');
$seatCapacity = max(1, (int)$show['seat_capacity']);
$seatColumns = min(10, max(6, (int)ceil(sqrt($seatCapacity))));
?>
<form method="post" action="payment.php" id="seatForm" class="booking-layout">
    <input type="hidden" name="showtime_id" value="<?= (int)$showtimeId ?>">
    <input type="hidden" name="seats" id="selectedSeats">
    <div class="seat-panel">
        <span class="eyebrow">Seat selection</span>
        <h1><?= e($show['movie']) ?></h1>
        <p class="muted"><?= e($show['theater']) ?> &bull; <?= e($show['screen']) ?> &bull; <?= e($show['show_date']) ?> <?= e(date('h:i A', strtotime($show['show_time']))) ?></p>
        <div class="seat-legend">
            <span class="seat-key"><i></i>Available</span>
            <span class="seat-key selected"><i></i>Selected</span>
            <span class="seat-key taken"><i></i>Booked</span>
        </div>
        <div class="screen">SCREEN</div>
        <div class="seats" style="--seat-columns: <?= (int)$seatColumns ?>">
            <?php for ($i = 0; $i < $seatCapacity; $i++): ?>
                <?php
                    $row = chr(65 + (int)floor($i / $seatColumns));
                    $seat = $row . (($i % $seatColumns) + 1);
                ?>
                    <button type="button" class="seat <?= in_array($seat, $taken, true) ? 'taken' : '' ?>" data-seat="<?= e($seat) ?>" <?= in_array($seat, $taken, true) ? 'disabled' : '' ?>><?= e($seat) ?></button>
            <?php endfor; ?>
        </div>
        <div class="booking-summary">
            <span>Selected: <strong id="seatText">None</strong></span>
            <span>Total: <strong id="totalPrice" data-price="<?= (float)$show['price'] ?>" data-currency="INR"><?= money(0) ?></strong></span>
            <button class="btn btn-primary" id="payBtn" disabled><i class="fa-solid fa-indian-rupee-sign"></i> Continue to INR Payment</button>
        </div>
    </div>
    <aside class="payment-summary">
        <img class="booking-poster" src="<?= e(media_url($show['poster'])) ?>" alt="<?= e($show['movie']) ?>">
        <div class="glass-panel">
            <span class="eyebrow">Booking summary</span>
            <h2><?= e($show['movie']) ?></h2>
            <p class="muted"><?= e($show['theater']) ?>, <?= e($show['screen']) ?></p>
            <p><span class="pill"><?= e(date('M d', strtotime($show['show_date']))) ?> at <?= e(date('h:i A', strtotime($show['show_time']))) ?></span></p>
            <p>Seats: <strong id="summarySeatText">None</strong></p>
            <p>Count: <strong id="seatCount">0</strong></p>
            <p>Total: <strong id="summaryTotalPrice"><?= money(0) ?></strong></p>
            <div class="payment-preview">
                <span><i class="fa-solid fa-mobile-screen-button"></i> UPI</span>
                <span><i class="fa-solid fa-credit-card"></i> Card</span>
                <span><i class="fa-solid fa-building-columns"></i> Net Banking</span>
            </div>
            <p class="muted">Select seats, then continue to INR payment and bill generation.</p>
        </div>
    </aside>
</form>
<?php require_once 'includes/footer.php'; ?>
