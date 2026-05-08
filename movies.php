<?php
$title = 'Browse Movies';
require_once 'includes/header.php';
$genres = $pdo->query('SELECT DISTINCT genre FROM movies ORDER BY genre')->fetchAll();
$languages = $pdo->query('SELECT DISTINCT language FROM movies ORDER BY language')->fetchAll();
?>
<section class="page-head">
    <span class="eyebrow">Explore</span><h1>Find your next show</h1>
    <div class="filters">
        <input id="movieSearch" placeholder="Search movies, cast, genre...">
        <select id="genreFilter"><option value="">All genres</option><?php foreach ($genres as $g): ?><option><?= e($g['genre']) ?></option><?php endforeach; ?></select>
        <select id="languageFilter"><option value="">All languages</option><?php foreach ($languages as $l): ?><option><?= e($l['language']) ?></option><?php endforeach; ?></select>
    </div>
</section>
<section class="section"><div class="movie-grid" id="movieResults"></div></section>
<?php require_once 'includes/footer.php'; ?>

