<?php
$title = 'Manage Movies';
require_once __DIR__ . '/../includes/admin_header.php';
$edit = null;
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM movies WHERE id=?')->execute([(int)$_GET['delete']]);
    flash('success', 'Movie deleted.');
    redirect('movies.php');
}
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM movies WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $poster = upload_image('poster', 'posters') ?? ($_POST['old_poster'] ?? 'assets/img/poster-placeholder.svg');
    $banner = upload_image('banner', 'banners') ?? ($_POST['old_banner'] ?? 'assets/img/banner-placeholder.svg');
    $data = [$_POST['title'], $_POST['description'], $_POST['cast'], (int)$_POST['duration'], (float)$_POST['rating'], $_POST['genre'], $_POST['language'], $_POST['release_date'], $_POST['trailer_url'], $_POST['status'], $poster, $banner];
    if (!empty($_POST['id'])) {
        $stmt = $pdo->prepare('UPDATE movies SET title=?, description=?, cast=?, duration=?, rating=?, genre=?, language=?, release_date=?, trailer_url=?, status=?, poster=?, banner=? WHERE id=?');
        $stmt->execute([...$data, (int)$_POST['id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO movies (title, description, cast, duration, rating, genre, language, release_date, trailer_url, status, poster, banner) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute($data);
    }
    flash('success', 'Movie saved.');
    redirect('movies.php');
}
$movies = $pdo->query('SELECT * FROM movies ORDER BY created_at DESC')->fetchAll();
?>
<div class="admin-grid">
<form method="post" enctype="multipart/form-data" class="glass-panel form-grid">
    <h2><?= $edit ? 'Edit Movie' : 'Add Movie' ?></h2><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>"><input type="hidden" name="old_poster" value="<?= e($edit['poster'] ?? '') ?>"><input type="hidden" name="old_banner" value="<?= e($edit['banner'] ?? '') ?>">
    <label>Title<input name="title" value="<?= e($edit['title'] ?? '') ?>" required></label>
    <label>Genre<input name="genre" value="<?= e($edit['genre'] ?? '') ?>" required></label>
    <label>Language<input name="language" value="<?= e($edit['language'] ?? '') ?>" required></label>
    <label>Duration<input type="number" name="duration" value="<?= e($edit['duration'] ?? '120') ?>" required></label>
    <label>Rating<input type="number" step=".1" name="rating" value="<?= e($edit['rating'] ?? '8.0') ?>" required></label>
    <label>Release Date<input type="date" name="release_date" value="<?= e($edit['release_date'] ?? date('Y-m-d')) ?>" required></label>
    <label>Status<select name="status"><option <?= (($edit['status'] ?? '')==='Now Showing')?'selected':'' ?>>Now Showing</option><option <?= (($edit['status'] ?? '')==='Upcoming')?'selected':'' ?>>Upcoming</option></select></label>
    <label>Trailer URL<input name="trailer_url" value="<?= e($edit['trailer_url'] ?? '') ?>"></label>
    <label>Cast<input name="cast" value="<?= e($edit['cast'] ?? '') ?>"></label>
    <label class="span-2">Description<textarea name="description" required><?= e($edit['description'] ?? '') ?></textarea></label>
    <label>Poster<input type="file" name="poster" accept="image/*"></label><label>Banner<input type="file" name="banner" accept="image/*"></label>
    <button class="btn btn-primary span-2">Save Movie</button>
</form>
<div class="glass-panel"><div class="section-head"><h2>Movies</h2><input class="table-search" placeholder="Search"></div><div class="responsive-table"><table><thead><tr><th>Movie</th><th>Genre</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($movies as $m): ?><tr><td><div class="table-movie"><img class="mini-poster" src="<?= e(media_url($m['poster'])) ?>" alt="<?= e($m['title']) ?>"><strong><?= e($m['title']) ?></strong></div></td><td><?= e($m['genre']) ?></td><td><span class="pill"><?= e($m['status']) ?></span></td><td><a class="btn btn-soft" href="?edit=<?= (int)$m['id'] ?>">Edit</a> <a class="btn btn-danger" onclick="return confirm('Delete movie?')" href="?delete=<?= (int)$m['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
