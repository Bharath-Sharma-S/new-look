<?php
$title = 'ShowPulse - Movie Ticket Booking';
require_once 'includes/header.php';
$heroMovies = $pdo->query("SELECT * FROM movies WHERE status='Now Showing' ORDER BY rating DESC LIMIT 6")->fetchAll();
$featured = $pdo->query("SELECT * FROM movies ORDER BY rating DESC, created_at DESC LIMIT 12")->fetchAll();
$genres = $pdo->query("SELECT DISTINCT genre FROM movies ORDER BY genre LIMIT 8")->fetchAll();
$upcoming = $pdo->query("SELECT * FROM movies WHERE status='Upcoming' ORDER BY release_date LIMIT 4")->fetchAll();
$movieCount = (int)$pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn();
$theaterCount = (int)$pdo->query("SELECT COUNT(*) FROM theaters")->fetchColumn();
$showtimeCount = (int)$pdo->query("SELECT COUNT(*) FROM showtimes WHERE show_date >= CURDATE()")->fetchColumn();
?>
<section class="hero landing-hero">
    <div class="hero-slider cinematic-slider" data-hero-slider>
        <?php foreach ($heroMovies as $movie): ?>
            <div class="hero-slide cinema-hero-slide" style="--hero-poster:url('<?= e(media_url($movie['poster'])) ?>'); --hero-banner:url('<?= e(media_url($movie['banner'])) ?>')">
                <div class="hero-content cinema-copy">
                    <span class="eyebrow">Now booking in INR</span>
                    <h1>Book <?= e($movie['title']) ?> tonight</h1>
                    <p><?= e(substr($movie['description'], 0, 150)) ?>...</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="movie.php?id=<?= (int)$movie['id'] ?>"><i class="fa-solid fa-ticket"></i> Book Tickets</a>
                        <a class="btn btn-glass" href="<?= e($movie['trailer_url']) ?>" target="_blank"><i class="fa-brands fa-youtube"></i> Trailer</a>
                    </div>
                    <div class="hero-proof-strip" aria-label="ShowPulse stats">
                        <div><strong><?= $movieCount ?>+</strong><span>Movies</span></div>
                        <div><strong><?= $showtimeCount ?>+</strong><span>Shows</span></div>
                        <div><strong><?= $theaterCount ?>+</strong><span>Theaters</span></div>
                    </div>
                    <form class="hero-search" action="movies.php" method="get">
                        <input name="q" placeholder="Search movies, cast, genre, language...">
                        <button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                    </form>
                    <div class="hero-tags">
                        <?php foreach ($genres as $genre): ?>
                            <button class="pill hot" type="button" data-quick-filter="<?= e($genre['genre']) ?>"><?= e($genre['genre']) ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="hero-showcase hero-cart-cluster" aria-label="Trending movie carts">
                    <?php foreach (array_slice($featured, 0, 4) as $index => $cartMovie): ?>
                        <a class="hero-movie-cart cart-<?= $index + 1 ?>" href="movie.php?id=<?= (int)$cartMovie['id'] ?>" aria-label="Book <?= e($cartMovie['title']) ?>">
                            <span class="hero-cart-badge"><i class="fa-solid fa-cart-shopping"></i></span>
                            <img src="<?= e(media_url($cartMovie['poster'])) ?>" alt="<?= e($cartMovie['title']) ?>">
                            <span class="hero-cart-copy">
                                <small>Trending movie</small>
                                <strong><?= e($cartMovie['title']) ?></strong>
                                <em><?= e($cartMovie['genre']) ?> / <?= e($cartMovie['language']) ?></em>
                                <b><i class="fa-solid fa-star"></i> <?= e($cartMovie['rating']) ?>/10</b>
                            </span>
                            <span class="hero-cart-action">Book</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-scroll-cue"><span></span><b>Popular Movies</b></div>
</section>

<section class="landing-banners cinema-banners" aria-label="Featured movie banners">
    <?php foreach (array_slice($featured, 0, 4) as $movie): ?>
        <a class="landing-banner" href="movie.php?id=<?= (int)$movie['id'] ?>" style="background-image:linear-gradient(180deg,rgba(7,8,13,.08),rgba(7,8,13,.9)),url('<?= e(media_url($movie['poster'])) ?>')">
            <span><i class="fa-solid fa-cart-shopping"></i> <?= e($movie['language']) ?> / <?= e($movie['genre']) ?></span>
            <strong><?= e($movie['title']) ?></strong>
        </a>
    <?php endforeach; ?>
</section>

<section class="section popular-section">
    <div class="section-head">
        <div>
            <span class="eyebrow">Trending now</span>
            <h2>Popular Movies</h2>
            <p class="section-subtitle">Browse high-rated movies and jump straight into showtime selection.</p>
        </div>
        <a href="movies.php" class="btn btn-soft">View All</a>
    </div>
    <div class="movie-rail">
        <?php foreach ($featured as $index => $movie): ?>
            <article class="movie-card movie-card-cinema" style="--delay: <?= (int)$index * 70 ?>ms">
                <img src="<?= e(media_url($movie['poster'])) ?>" alt="<?= e($movie['title']) ?>">
                <span class="movie-rank">#<?= $index + 1 ?></span>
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
    <div class="section-head">
        <div>
            <span class="eyebrow">Now showing</span>
            <h2>Book your next screen</h2>
            <p class="section-subtitle">Fast booking flow with secure login, interactive seat map, instant receipt, and downloadable ticket.</p>
        </div>
    </div>
    <div class="feature-grid">
        <div class="glass-panel"><span class="eyebrow">01</span><h2>Pick a movie</h2><p class="muted">Use search, filters, and movie cards to choose the show you want.</p></div>
        <div class="glass-panel"><span class="eyebrow">02</span><h2>Select seats</h2><p class="muted">Available, selected, and booked seats are visually separated for clarity.</p></div>
        <div class="glass-panel"><span class="eyebrow">03</span><h2>Get ticket</h2><p class="muted">Confirm demo payment and download a QR styled booking receipt.</p></div>
    </div>
</section>

<section class="section alt-band">
    <div class="section-head">
        <div><span class="eyebrow">Coming soon</span><h2>Upcoming Movies</h2></div>
    </div>
    <div class="carousel">
        <?php foreach ($upcoming as $movie): ?>
            <a class="upcoming" href="movie.php?id=<?= (int)$movie['id'] ?>">
                <img src="<?= e(media_url($movie['poster'])) ?>" alt="<?= e($movie['title']) ?>">
                <div><strong><?= e($movie['title']) ?></strong><span><?= e(date('M d, Y', strtotime($movie['release_date']))) ?></span></div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
