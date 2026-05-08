<?php
require_once __DIR__ . '/../includes/functions.php';
require_user();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("UPDATE bookings SET status='Cancelled' WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);
flash('success', 'Booking cancelled.');
redirect('../history.php');

