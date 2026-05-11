<?php
$title = 'Browse Movies';
require_once 'includes/header.php';
$genres = $pdo->query('SELECT DISTINCT genre FROM movies ORDER BY genre')->fetchAll();
$languages = $pdo->query('SELECT DISTINCT language FROM movies ORDER BY language')->fetchAll();
$initialQ = trim($_GET['q'] ?? '');
$initialGenre = trim($_GET['genre'] ?? '');
$initialLanguage = trim($_GET['language'] ?? '');
?>
<section class="page-head">
    <span class="eyebrow">Explore cinema</span><h1>Find your next show</h1>
    <p>Search across movies, cast, genres, and languages with instant results.</p>
    <div class="filters">
        <input id="movieSearch" value="<?= e($initialQ) ?>" placeholder="Search movies, cast, genre...">
        <select id="genreFilter"><option value="">All genres</option><?php foreach ($genres as $g): ?><option <?= $initialGenre === $g['genre'] ? 'selected' : '' ?>><?= e($g['genre']) ?></option><?php endforeach; ?></select>
        <select id="languageFilter"><option value="">All languages</option><?php foreach ($languages as $l): ?><option <?= $initialLanguage === $l['language'] ? 'selected' : '' ?>><?= e($l['language']) ?></option><?php endforeach; ?></select>
    </div>
    <div class="category-row">
        <?php foreach ($genres as $g): ?>
            <button class="pill" type="button" data-quick-filter="<?= e($g['genre']) ?>"><?= e($g['genre']) ?></button>
        <?php endforeach; ?>
    </div>
</section>
<section class="section"><div class="movie-grid" id="movieResults"></div></section>
<?php require_once 'includes/footer.php'; ?>
