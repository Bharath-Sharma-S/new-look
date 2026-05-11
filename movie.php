<?php
$title = 'Movie Details';
require_once 'includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM movies WHERE id = ?');
$stmt->execute([$id]);
$movie = $stmt->fetch();
if (!$movie) redirect('movies.php');
refresh_expired_showtimes_for_movie($id);
$showStmt = $pdo->prepare('SELECT s.*, t.name theater, t.location, sc.name screen FROM showtimes s JOIN theaters t ON t.id=s.theater_id JOIN screens sc ON sc.id=s.screen_id WHERE s.movie_id=? AND s.show_date >= CURDATE() ORDER BY s.show_date, s.show_time');
$showStmt->execute([$id]);
$showtimes = $showStmt->fetchAll();
$reviews = $pdo->prepare('SELECT r.*, u.name FROM movie_reviews r JOIN users u ON u.id=r.user_id WHERE r.movie_id=? ORDER BY r.created_at DESC');
$reviews->execute([$id]);
$castMembers = array_filter(array_map('trim', explode(',', $movie['cast'] ?? '')));
$trailerEmbed = '';
if (!empty($movie['trailer_url']) && preg_match('~(?:v=|youtu\.be/|embed/)([A-Za-z0-9_-]{6,})~', $movie['trailer_url'], $match)) {
    $trailerEmbed = 'https://www.youtube.com/embed/' . $match[1];
}
?>
<section class="movie-detail-hero" style="background-image:linear-gradient(90deg,rgba(7,8,13,.96),rgba(7,8,13,.42)),url('<?= e(media_url($movie['banner'])) ?>')">
    <img src="<?= e(media_url($movie['poster'])) ?>" alt="<?= e($movie['title']) ?>">
    <div>
        <span class="eyebrow"><?= e($movie['status']) ?></span>
        <h1><?= e($movie['title']) ?></h1>
        <p><?= e($movie['description']) ?></p>
        <div class="meta-row">
            <span class="pill hot"><i class="fa-solid fa-star"></i> <?= e($movie['rating']) ?>/10</span>
            <span class="pill"><?= e($movie['duration']) ?> min</span>
            <span class="pill"><?= e($movie['genre']) ?></span>
            <span class="pill"><?= e($movie['language']) ?></span>
        </div>
        <div class="movie-info-grid">
            <div class="info-card"><span>Release</span><strong><?= e(date('M d, Y', strtotime($movie['release_date']))) ?></strong></div>
            <div class="info-card"><span>Genre</span><strong><?= e($movie['genre']) ?></strong></div>
            <div class="info-card"><span>Language</span><strong><?= e($movie['language']) ?></strong></div>
            <div class="info-card"><span>Runtime</span><strong><?= e($movie['duration']) ?> min</strong></div>
        </div>
        <?php if ($castMembers): ?>
            <div class="cast-row">
                <?php foreach (array_slice($castMembers, 0, 8) as $member): ?>
                    <span class="cast-chip"><?= e($member) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="detail-actions">
            <a class="btn btn-primary" href="#showtimes"><i class="fa-solid fa-ticket"></i> Book Now</a>
            <a class="btn btn-glass" href="<?= e($movie['trailer_url']) ?>" target="_blank"><i class="fa-brands fa-youtube"></i> Watch Trailer</a>
            <?php if (is_logged_in()): ?><button class="btn btn-soft" data-favorite="<?= (int)$movie['id'] ?>"><i class="fa-solid fa-heart"></i> Favorite</button><?php endif; ?>
        </div>
    </div>
</section>
<section class="section two-col">
    <div>
        <div class="section-head" id="showtimes"><div><span class="eyebrow">Live shows</span><h2>Choose Showtime</h2></div></div>
        <div class="showtime-list">
            <?php foreach ($showtimes as $show): ?>
                <a class="showtime-card" href="book.php?showtime_id=<?= (int)$show['id'] ?>">
                    <div>
                        <strong><?= e($show['theater']) ?></strong>
                        <span><?= e($show['location']) ?> &bull; <?= e($show['screen']) ?></span>
                    </div>
                    <b><?= e(date('M d', strtotime($show['show_date']))) ?> at <?= e(date('h:i A', strtotime($show['show_time']))) ?> &bull; <?= money((float)$show['price']) ?></b>
                    <span class="btn btn-primary">Book</span>
                </a>
            <?php endforeach; ?>
            <?php if (!$showtimes): ?>
                <div class="glass-panel">
                    <span class="eyebrow">Shows updating</span>
                    <h2>No active showtimes right now</h2>
                    <p class="muted">Please choose another popular movie or ask admin to add a current showtime for this movie.</p>
                    <a class="btn btn-primary" href="movies.php"><i class="fa-solid fa-film"></i> Browse Movies</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="detail-side">
        <?php if ($trailerEmbed): ?>
            <div class="glass-panel trailer-panel">
                <span class="eyebrow">Trailer</span>
                <div class="trailer-frame"><iframe src="<?= e($trailerEmbed) ?>" title="<?= e($movie['title']) ?> trailer" allowfullscreen></iframe></div>
            </div>
        <?php endif; ?>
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
                <div class="review"><strong><?= e($review['name']) ?></strong><span><?= str_repeat('*', (int)$review['rating']) ?></span><p><?= e($review['review']) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
