<?php
$title = 'Favorite Movies';
require_once 'includes/header.php';
require_user();
$stmt = $pdo->prepare('SELECT m.* FROM favorites f JOIN movies m ON m.id=f.movie_id WHERE f.user_id=?');
$stmt->execute([$_SESSION['user_id']]);
?>
<section class="section"><div class="section-head"><h1>Favorite Movies</h1></div><div class="movie-grid">
<?php foreach ($stmt->fetchAll() as $movie): ?><article class="movie-card"><img src="<?= e(media_url($movie['poster'])) ?>"><div class="movie-card-body"><h3><?= e($movie['title']) ?></h3><p><?= e($movie['genre']) ?> / <?= e($movie['language']) ?></p><a class="btn btn-primary full" href="movie.php?id=<?= (int)$movie['id'] ?>">View</a></div></article><?php endforeach; ?>
</div></section>
<?php require_once 'includes/footer.php'; ?>
