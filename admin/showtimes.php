<?php
$title = 'Manage Show Timings';
require_once __DIR__ . '/../includes/admin_header.php';
if (isset($_GET['delete'])) { $pdo->prepare('DELETE FROM showtimes WHERE id=?')->execute([(int)$_GET['delete']]); redirect('showtimes.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare('INSERT INTO showtimes (movie_id,theater_id,screen_id,show_date,show_time,price) VALUES (?,?,?,?,?,?)')->execute([$_POST['movie_id'],$_POST['theater_id'],$_POST['screen_id'],$_POST['show_date'],$_POST['show_time'],$_POST['price']]);
    flash('success','Showtime added.'); redirect('showtimes.php');
}
$movies=$pdo->query('SELECT id,title FROM movies ORDER BY title')->fetchAll(); $theaters=$pdo->query('SELECT id,name FROM theaters ORDER BY name')->fetchAll(); $screens=$pdo->query('SELECT id,name FROM screens ORDER BY name')->fetchAll();
$shows=$pdo->query('SELECT s.*,m.title movie,t.name theater,sc.name screen FROM showtimes s JOIN movies m ON m.id=s.movie_id JOIN theaters t ON t.id=s.theater_id JOIN screens sc ON sc.id=s.screen_id ORDER BY show_date DESC')->fetchAll();
?>
<div class="admin-grid"><form method="post" class="glass-panel form-grid"><h2>Add Showtime</h2><label>Movie<select name="movie_id"><?php foreach($movies as $m): ?><option value="<?= (int)$m['id'] ?>"><?= e($m['title']) ?></option><?php endforeach; ?></select></label><label>Theater<select name="theater_id"><?php foreach($theaters as $t): ?><option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></label><label>Screen<select name="screen_id"><?php foreach($screens as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></label><label>Date<input type="date" name="show_date" value="<?= date('Y-m-d') ?>"></label><label>Time<input type="time" name="show_time" value="19:00"></label><label>Price (INR)<input type="number" step=".01" name="price" value="180"></label><button class="btn btn-primary span-2">Add</button></form>
<div class="glass-panel"><h2>Showtimes</h2><div class="responsive-table"><table><thead><tr><th>Movie</th><th>Theater</th><th>Screen</th><th>Date</th><th>Price</th><th></th></tr></thead><tbody><?php foreach($shows as $s): ?><tr><td><?= e($s['movie']) ?></td><td><?= e($s['theater']) ?></td><td><?= e($s['screen']) ?></td><td><?= e($s['show_date']) ?> <?= e($s['show_time']) ?></td><td><?= money((float)$s['price']) ?></td><td><a class="btn btn-danger" href="?delete=<?= (int)$s['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
