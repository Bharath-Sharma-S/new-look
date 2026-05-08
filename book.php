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
?>
<section class="booking-layout">
    <div class="seat-panel">
        <span class="eyebrow">Seat selection</span><h1><?= e($show['movie']) ?></h1>
        <p><?= e($show['theater']) ?> • <?= e($show['screen']) ?> • <?= e($show['show_date']) ?> <?= e(date('h:i A', strtotime($show['show_time']))) ?></p>
        <div class="screen">SCREEN</div>
        <form method="post" action="payment.php" id="seatForm">
            <input type="hidden" name="showtime_id" value="<?= (int)$showtimeId ?>">
            <input type="hidden" name="seats" id="selectedSeats">
            <div class="seats">
                <?php for ($r = 0; $r < 8; $r++): $row = chr(65 + $r); ?>
                    <?php for ($c = 1; $c <= 10; $c++): $seat = $row . $c; ?>
                        <button type="button" class="seat <?= in_array($seat, $taken, true) ? 'taken' : '' ?>" data-seat="<?= e($seat) ?>" <?= in_array($seat, $taken, true) ? 'disabled' : '' ?>><?= e($seat) ?></button>
                    <?php endfor; ?>
                <?php endfor; ?>
            </div>
            <div class="booking-summary">
                <span>Selected: <strong id="seatText">None</strong></span>
                <span>Total: <strong id="totalPrice" data-price="<?= (float)$show['price'] ?>"><?= money(0) ?></strong></span>
                <button class="btn btn-primary" id="payBtn" disabled>Pay Now</button>
            </div>
        </form>
    </div>
    <img class="booking-poster" src="<?= e(media_url($show['poster'])) ?>" alt="">
</section>
<?php require_once 'includes/footer.php'; ?>
