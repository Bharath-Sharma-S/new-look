<?php
$title = 'ShowPulse - Movie Ticket Booking';
require_once 'includes/header.php';
$featured = $pdo->query("SELECT * FROM movies WHERE status='Now Showing' ORDER BY rating DESC LIMIT 6")->fetchAll();
$upcoming = $pdo->query("SELECT * FROM movies WHERE status='Upcoming' ORDER BY release_date LIMIT 4")->fetchAll();
?>
<section class="hero">
    <div class="hero-slider" data-hero-slider>
        <?php foreach ($featured as $movie): ?>
            <div class="hero-slide" style="background-image:linear-gradient(90deg,rgba(5,8,7,.96),rgba(5,8,7,.72),rgba(5,8,7,.38)),url('<?= e(media_url($movie['banner'])) ?>')">
                <div class="hero-content">
                    <span class="eyebrow">Showtime network online</span>
                    <h1><?= e($movie['title']) ?></h1>
                    <p><?= e(substr($movie['description'], 0, 170)) ?>...</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="movie.php?id=<?= (int)$movie['id'] ?>"><i class="fa-solid fa-ticket"></i> Book Tickets</a>
                        <a class="btn btn-glass" href="<?= e($movie['trailer_url']) ?>" target="_blank"><i class="fa-brands fa-youtube"></i> Trailer</a>
                    </div>
                </div>
                <div class="hero-terminal">
                    <div class="terminal-top"><i class="terminal-dot"></i><i class="terminal-dot"></i><i class="terminal-dot"></i><span>booking-session.sql</span></div>
                    <div class="terminal-body">
                        <div><span>cine=&gt;</span> SELECT seats FROM showtimes;</div>
                        <div class="dim">movie: <?= e($movie['title']) ?></div>
                        <div class="dim">status: synced / payment: simulated</div>
                        <div class="terminal-meter"><i></i></div>
                        <div><b><?= e($movie['rating']) ?>/10</b> rating / <b><?= e($movie['duration']) ?> min</b> runtime</div>
                        <div><span>ready.</span> choose theater, select seats, confirm.</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div><span class="eyebrow">Trending</span><h2>Popular Movies</h2></div>
        <a href="movies.php" class="btn btn-soft">View All</a>
    </div>
    <div class="movie-grid">
        <?php foreach ($featured as $movie): ?>
            <article class="movie-card">
                <img src="<?= e(media_url($movie['poster'])) ?>" alt="<?= e($movie['title']) ?>">
                <div class="movie-card-body">
                    <span><?= e($movie['genre']) ?> / <?= e($movie['language']) ?></span>
                    <h3><?= e($movie['title']) ?></h3>
                    <div class="rating"><i class="fa-solid fa-star"></i> <?= e($movie['rating']) ?>/10</div>
                    <a href="movie.php?id=<?= (int)$movie['id'] ?>" class="btn btn-primary full">Book Now</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section alt-band">
    <div class="section-head"><div><span class="eyebrow">Soon</span><h2>Upcoming Movies</h2></div></div>
    <div class="carousel">
        <?php foreach ($upcoming as $movie): ?>
            <a class="upcoming" href="movie.php?id=<?= (int)$movie['id'] ?>">
                <img src="<?= e(media_url($movie['banner'])) ?>" alt="<?= e($movie['title']) ?>">
                <div><strong><?= e($movie['title']) ?></strong><span><?= e(date('M d, Y', strtotime($movie['release_date']))) ?></span></div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
