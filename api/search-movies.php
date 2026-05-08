<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
$q = '%' . trim($_GET['q'] ?? '') . '%';
$genre = trim($_GET['genre'] ?? '');
$language = trim($_GET['language'] ?? '');
$sql = 'SELECT * FROM movies WHERE (title LIKE ? OR genre LIKE ? OR cast LIKE ? OR language LIKE ?)';
$params = [$q, $q, $q, $q];
if ($genre !== '') {
    $sql .= ' AND genre = ?';
    $params[] = $genre;
}
if ($language !== '') {
    $sql .= ' AND language = ?';
    $params[] = $language;
}
$sql .= ' ORDER BY status DESC, rating DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movies = $stmt->fetchAll();
foreach ($movies as &$movie) {
    $movie['poster'] = media_url($movie['poster'] ?? 'assets/img/poster-placeholder.svg');
    $movie['banner'] = media_url($movie['banner'] ?? 'assets/img/banner-placeholder.svg');
}
echo json_encode($movies);
