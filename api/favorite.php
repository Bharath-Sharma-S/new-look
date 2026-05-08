<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['message' => 'Login required']);
    exit;
}
$movieId = (int)($_POST['movie_id'] ?? 0);
$stmt = $pdo->prepare('SELECT id FROM favorites WHERE user_id=? AND movie_id=?');
$stmt->execute([$_SESSION['user_id'], $movieId]);
if ($row = $stmt->fetch()) {
    $pdo->prepare('DELETE FROM favorites WHERE id=?')->execute([$row['id']]);
    echo json_encode(['message' => 'Removed from favorites']);
} else {
    $pdo->prepare('INSERT INTO favorites (user_id, movie_id) VALUES (?, ?)')->execute([$_SESSION['user_id'], $movieId]);
    echo json_encode(['message' => 'Added to favorites']);
}

