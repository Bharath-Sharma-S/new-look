<?php
$title = 'Favorite Movies';
require_once 'includes/header.php';
require_user();
$stmt = $pdo->prepare('SELECT m.* FROM favorites f JOIN movies m ON m.id=f.movie_id WHERE f.user_id=?');
$stmt->execute([$_SESSION['user_id']]);
$movies = $stmt->fetchAll();
?>
<section class="page-head">
    <span class="eyebrow">Watchlist</span>
    <h1>Favorite Movies</h1>
    <p>Your saved movies are ready whenever you want to book the next show.</p>
</section>
<section class="section">
    <?php if (!$movies): ?>
        <div class="glass-panel"><p class="muted">No favorite movies yet.</p><a class="btn btn-primary" href="movies.php">Explore Movies</a></div>
    <?php else: ?>
        <div class="movie-grid">
            <?php foreach ($movies as $movie): ?>
                <article class="movie-card">
                    <img src="<?= e(media_url($movie['poster'])) ?>" alt="<?= e($movie['title']) ?>">
                    <div class="movie-card-body">
                        <span><?= e($movie['genre']) ?> &bull; <?= e($movie['language']) ?></span>
                        <h3><?= e($movie['title']) ?></h3>
                        <div class="rating"><i class="fa-solid fa-star"></i> <?= e($movie['rating']) ?>/10</div>
                        <a class="btn btn-primary full" href="movie.php?id=<?= (int)$movie['id'] ?>">View Details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
