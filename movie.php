<?php
$title = 'Movie Details';
require_once 'includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM movies WHERE id = ?');
$stmt->execute([$id]);
$movie = $stmt->fetch();
if (!$movie) redirect('movies.php');
$showStmt = $pdo->prepare('SELECT s.*, t.name theater, t.location, sc.name screen FROM showtimes s JOIN theaters t ON t.id=s.theater_id JOIN screens sc ON sc.id=s.screen_id WHERE s.movie_id=? AND s.show_date >= CURDATE() ORDER BY s.show_date, s.show_time');
$showStmt->execute([$id]);
$showtimes = $showStmt->fetchAll();
$reviews = $pdo->prepare('SELECT r.*, u.name FROM movie_reviews r JOIN users u ON u.id=r.user_id WHERE r.movie_id=? ORDER BY r.created_at DESC');
$reviews->execute([$id]);
?>
<section class="movie-detail-hero" style="background-image:linear-gradient(90deg,rgba(5,8,7,.94),rgba(5,8,7,.35)),url('<?= e(media_url($movie['banner'])) ?>')">
    <img src="<?= e(media_url($movie['poster'])) ?>" alt="<?= e($movie['title']) ?>">
    <div>
        <span class="eyebrow"><?= e($movie['status']) ?></span>
        <h1><?= e($movie['title']) ?></h1>
        <p><?= e($movie['description']) ?></p>
        <div class="meta-row">
            <span><i class="fa-solid fa-star"></i> <?= e($movie['rating']) ?></span><span><?= e($movie['duration']) ?> min</span><span><?= e($movie['genre']) ?></span><span><?= e($movie['language']) ?></span>
        </div>
        <p><strong>Cast:</strong> <?= e($movie['cast']) ?></p>
        <a class="btn btn-glass" href="<?= e($movie['trailer_url']) ?>" target="_blank"><i class="fa-brands fa-youtube"></i> Watch Trailer</a>
        <?php if (is_logged_in()): ?><button class="btn btn-soft" data-favorite="<?= (int)$movie['id'] ?>"><i class="fa-solid fa-heart"></i> Favorite</button><?php endif; ?>
    </div>
</section>
<section class="section two-col">
    <div>
        <div class="section-head"><h2>Choose Showtime</h2></div>
        <div class="showtime-list">
            <?php foreach ($showtimes as $show): ?>
                <a class="showtime-card" href="book.php?showtime_id=<?= (int)$show['id'] ?>">
                    <strong><?= e($show['theater']) ?></strong><span><?= e($show['location']) ?> • <?= e($show['screen']) ?></span>
                    <b><?= e(date('M d', strtotime($show['show_date']))) ?> at <?= e(date('h:i A', strtotime($show['show_time']))) ?> • <?= money((float)$show['price']) ?></b>
                </a>
            <?php endforeach; ?>
            <?php if (!$showtimes): ?><p class="muted">No active showtimes yet.</p><?php endif; ?>
        </div>
    </div>
    <div class="glass-panel">
        <h2>Reviews</h2>
        <?php if (is_logged_in()): ?>
        <form action="api/review.php" method="post" class="review-form">
            <input type="hidden" name="movie_id" value="<?= (int)$movie['id'] ?>">
            <select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select>
            <textarea name="review" placeholder="Share your review" required></textarea>
            <button class="btn btn-primary">Post Review</button>
        </form>
        <?php endif; ?>
        <?php foreach ($reviews->fetchAll() as $review): ?>
            <div class="review"><strong><?= e($review['name']) ?></strong><span><?= str_repeat('★', (int)$review['rating']) ?></span><p><?= e($review['review']) ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
