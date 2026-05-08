<?php
require_once __DIR__ . '/../includes/functions.php';
require_user();
$movieId = (int)($_POST['movie_id'] ?? 0);
$rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
$review = trim($_POST['review'] ?? '');
if ($movieId && $review) {
    $stmt = $pdo->prepare('INSERT INTO movie_reviews (movie_id, user_id, rating, review) VALUES (?, ?, ?, ?)');
    $stmt->execute([$movieId, $_SESSION['user_id'], $rating, $review]);
    flash('success', 'Review posted.');
}
redirect('../movie.php?id=' . $movieId);

