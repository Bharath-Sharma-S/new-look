<?php
require_once 'includes/functions.php';
require_user();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('movies.php');
$showtimeId = (int)($_POST['showtime_id'] ?? 0);
$seats = array_filter(array_map('trim', explode(',', $_POST['seats'] ?? '')));
if (!$showtimeId || !$seats) redirect('movies.php');
$stmt = $pdo->prepare('SELECT s.*, m.title movie, t.name theater FROM showtimes s JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id WHERE s.id=?');
$stmt->execute([$showtimeId]);
$show = $stmt->fetch();
if (!$show) redirect('movies.php');
$pdo->beginTransaction();
$bookingIds = [];
$transaction = 'TXN' . strtoupper(bin2hex(random_bytes(5)));
foreach ($seats as $seat) {
    $check = $pdo->prepare("SELECT id FROM bookings WHERE showtime_id=? AND seat_number=? AND status IN ('Confirmed','Paid')");
    $check->execute([$showtimeId, $seat]);
    if ($check->fetch()) continue;
    $stmt = $pdo->prepare('INSERT INTO bookings (user_id, showtime_id, seat_number, amount, status) VALUES (?, ?, ?, ?, "Paid")');
    $stmt->execute([$_SESSION['user_id'], $showtimeId, $seat, $show['price']]);
    $bookingId = (int)$pdo->lastInsertId();
    $bookingIds[] = $bookingId;
    $pay = $pdo->prepare('INSERT INTO payments (booking_id, transaction_id, amount, status, payment_method) VALUES (?, ?, ?, "Success", "Demo Pay")');
    $pay->execute([$bookingId, $transaction, $show['price']]);
}
$note = $pdo->prepare('INSERT INTO notifications (user_id, message, type) VALUES (?, ?, "booking")');
$note->execute([$_SESSION['user_id'], 'Booking confirmed for ' . $show['movie']]);
$pdo->commit();
if (!$bookingIds) {
    flash('error', 'Selected seats were just booked. Please choose again.');
    redirect('book.php?showtime_id=' . $showtimeId);
}
redirect('receipt.php?ids=' . implode(',', $bookingIds));

