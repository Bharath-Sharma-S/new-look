<?php
require_once 'includes/functions.php';
require_user();
ensure_payment_currency_column();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('movies.php');
}

$showtimeId = (int)($_POST['showtime_id'] ?? 0);
$seats = array_values(array_unique(array_filter(array_map('trim', explode(',', $_POST['seats'] ?? '')))));
$paymentAction = $_POST['payment_action'] ?? 'review';

if (!$showtimeId || !$seats) {
    flash('error', 'Please select at least one seat.');
    redirect('movies.php');
}

foreach ($seats as $seat) {
    if (!preg_match('/^[A-Z][0-9]{1,2}$/', $seat)) {
        flash('error', 'Invalid seat selection.');
        redirect('book.php?showtime_id=' . $showtimeId);
    }
}

$stmt = $pdo->prepare('SELECT s.*, m.title movie, m.poster, t.name theater, sc.name screen FROM showtimes s JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id JOIN screens sc ON sc.id=s.screen_id WHERE s.id=?');
$stmt->execute([$showtimeId]);
$show = $stmt->fetch();

if (!$show) {
    redirect('movies.php');
}

$takenStmt = $pdo->prepare("SELECT seat_number FROM bookings WHERE showtime_id=? AND seat_number IN (" . implode(',', array_fill(0, count($seats), '?')) . ") AND status IN ('Confirmed','Paid')");
$takenStmt->execute([$showtimeId, ...$seats]);
$takenSeats = array_column($takenStmt->fetchAll(), 'seat_number');

if ($takenSeats) {
    flash('error', 'Seat ' . implode(', ', $takenSeats) . ' is already booked. Please choose again.');
    redirect('book.php?showtime_id=' . $showtimeId);
}

$subtotal = (float)$show['price'] * count($seats);
$paymentMethods = [
    'UPI' => ['icon' => 'fa-mobile-screen-button', 'hint' => 'INR payment using UPI'],
    'Card' => ['icon' => 'fa-credit-card', 'hint' => 'INR debit or credit card'],
    'Net Banking' => ['icon' => 'fa-building-columns', 'hint' => 'INR bank payment'],
];

if ($paymentAction === 'confirm') {
    $paymentMethod = trim($_POST['payment_method'] ?? '');
    $paymentReference = trim($_POST['payment_reference'] ?? '');

    if (!isset($paymentMethods[$paymentMethod])) {
        flash('error', 'Select a valid INR payment method to confirm your booking.');
        redirect('book.php?showtime_id=' . $showtimeId);
    }

    if ($paymentReference === '') {
        $paymentReference = 'INR' . date('His');
    }

    $pdo->beginTransaction();

    try {
        $bookingIds = [];
        $transaction = 'TXN' . strtoupper(bin2hex(random_bytes(5)));

        foreach ($seats as $seat) {
            $check = $pdo->prepare("SELECT id FROM bookings WHERE showtime_id=? AND seat_number=? AND status IN ('Confirmed','Paid') FOR UPDATE");
            $check->execute([$showtimeId, $seat]);

            if ($check->fetch()) {
                continue;
            }

            $bookingStmt = $pdo->prepare('INSERT INTO bookings (user_id, showtime_id, seat_number, amount, status) VALUES (?, ?, ?, ?, "Paid")');
            $bookingStmt->execute([$_SESSION['user_id'], $showtimeId, $seat, $show['price']]);
            $bookingId = (int)$pdo->lastInsertId();
            $bookingIds[] = $bookingId;

            $pay = $pdo->prepare('INSERT INTO payments (booking_id, transaction_id, amount, currency, status, payment_method) VALUES (?, ?, ?, "INR", "Success", ?)');
            $pay->execute([$bookingId, $transaction . '-' . $paymentReference, $show['price'], $paymentMethod]);
        }

        if (!$bookingIds) {
            $pdo->rollBack();
            flash('error', 'Selected seats were just booked. Please choose again.');
            redirect('book.php?showtime_id=' . $showtimeId);
        }

        $note = $pdo->prepare('INSERT INTO notifications (user_id, message, type) VALUES (?, ?, "booking")');
        $note->execute([$_SESSION['user_id'], 'Payment received and booking confirmed for ' . $show['movie']]);

        $pdo->commit();
        redirect('receipt.php?ids=' . implode(',', $bookingIds));
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        flash('error', 'Payment could not be completed. Please try again.');
        redirect('book.php?showtime_id=' . $showtimeId);
    }
}

$title = 'Complete Payment';
require_once 'includes/header.php';
?>
<section class="payment-layout">
    <form method="post" action="payment.php" class="glass-panel form-grid">
        <input type="hidden" name="payment_action" value="confirm">
        <input type="hidden" name="showtime_id" value="<?= (int)$showtimeId ?>">
        <input type="hidden" name="seats" value="<?= e(implode(',', $seats)) ?>">

        <div class="span-2">
            <span class="eyebrow">INR payment</span>
            <h1>Pay in INR to confirm tickets</h1>
            <p class="muted">Select an INR payment method. Your seats are checked again before the bill is generated.</p>
        </div>

        <div class="payment-methods span-2">
            <?php foreach ($paymentMethods as $method => $meta): ?>
                <label class="payment-method">
                    <input type="radio" name="payment_method" value="<?= e($method) ?>" <?= $method === 'UPI' ? 'checked' : '' ?> required>
                    <i class="fa-solid <?= e($meta['icon']) ?>"></i>
                    <span><?= e($method) ?></span>
                    <small><?= e($meta['hint']) ?></small>
                </label>
            <?php endforeach; ?>
        </div>

        <label class="span-2">UPI / Card / Bank Reference <span class="muted">(optional)</span>
            <input name="payment_reference" placeholder="Example: UPI12345 or CARD9876">
        </label>

        <button class="btn btn-primary span-2"><i class="fa-solid fa-indian-rupee-sign"></i> Pay <?= e(money($subtotal)) ?> and Generate Bill</button>
        <a class="btn btn-soft span-2" href="book.php?showtime_id=<?= (int)$showtimeId ?>"><i class="fa-solid fa-arrow-left"></i> Change Seats</a>
    </form>

    <aside class="payment-summary">
        <img class="booking-poster" src="<?= e(media_url($show['poster'])) ?>" alt="<?= e($show['movie']) ?>">
        <div class="glass-panel bill-lines">
            <span class="eyebrow">Bill summary</span>
            <h2><?= e($show['movie']) ?></h2>
            <div class="bill-line"><span>Theater</span><strong><?= e($show['theater']) ?></strong></div>
            <div class="bill-line"><span>Screen</span><strong><?= e($show['screen']) ?></strong></div>
            <div class="bill-line"><span>Showtime</span><strong><?= e($show['show_date']) ?> <?= e(date('h:i A', strtotime($show['show_time']))) ?></strong></div>
            <div class="bill-line"><span>Seats</span><strong><?= e(implode(', ', $seats)) ?></strong></div>
            <div class="bill-line"><span>Payment currency</span><strong>INR</strong></div>
            <div class="bill-line"><span>Ticket price</span><strong><?= e(money((float)$show['price'])) ?></strong></div>
            <div class="bill-line"><span>Tickets</span><strong><?= count($seats) ?></strong></div>
            <div class="bill-line"><span>Total payable</span><strong class="bill-total"><?= e(money($subtotal)) ?></strong></div>
        </div>
    </aside>
</section>
<?php require_once 'includes/footer.php'; ?>
