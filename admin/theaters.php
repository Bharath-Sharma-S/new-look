<?php
$title = 'Manage Theaters';
require_once __DIR__ . '/../includes/admin_header.php';
if (isset($_GET['delete'])) { $pdo->prepare('DELETE FROM theaters WHERE id=?')->execute([(int)$_GET['delete']]); redirect('theaters.php'); }
$edit = null;
if (isset($_GET['edit'])) { $stmt=$pdo->prepare('SELECT * FROM theaters WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
if (isset($_GET['delete_screen'])) { $pdo->prepare('DELETE FROM screens WHERE id=?')->execute([(int)$_GET['delete_screen']]); redirect('theaters.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['screen_name'])) {
        $pdo->prepare('INSERT INTO screens (theater_id, name, seat_capacity) VALUES (?,?,?)')->execute([$_POST['theater_id'],$_POST['screen_name'],$_POST['screen_capacity']]);
        flash('success','Screen saved.'); redirect('theaters.php');
    } else {
        if (!empty($_POST['id'])) $pdo->prepare('UPDATE theaters SET name=?, location=?, screens=?, seat_capacity=? WHERE id=?')->execute([$_POST['name'],$_POST['location'],$_POST['screens'],$_POST['seat_capacity'],$_POST['id']]);
        else $pdo->prepare('INSERT INTO theaters (name, location, screens, seat_capacity) VALUES (?,?,?,?)')->execute([$_POST['name'],$_POST['location'],$_POST['screens'],$_POST['seat_capacity']]);
        flash('success','Theater saved.'); redirect('theaters.php');
    }
}
$theaters=$pdo->query('SELECT * FROM theaters')->fetchAll();
$screens=$pdo->query('SELECT sc.*,t.name theater FROM screens sc JOIN theaters t ON t.id=sc.theater_id ORDER BY t.name, sc.name')->fetchAll();
?>
<div class="admin-grid"><form method="post" class="glass-panel form-grid"><h2><?= $edit ? 'Edit Theater' : 'Add Theater' ?></h2><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>"><label>Name<input name="name" value="<?= e($edit['name'] ?? '') ?>" required></label><label>Location<input name="location" value="<?= e($edit['location'] ?? '') ?>" required></label><label>Screens<input type="number" name="screens" value="<?= e($edit['screens'] ?? '2') ?>"></label><label>Seat Capacity<input type="number" name="seat_capacity" value="<?= e($edit['seat_capacity'] ?? '80') ?>"></label><button class="btn btn-primary span-2">Save</button></form>
<form method="post" class="glass-panel form-grid"><h2>Add Screen</h2><label>Theater<select name="theater_id"><?php foreach($theaters as $t): ?><option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></label><label>Screen Name<input name="screen_name" required></label><label>Seat Capacity<input type="number" name="screen_capacity" value="80"></label><button class="btn btn-primary">Save Screen</button></form>
<div class="glass-panel"><h2>Theaters</h2><div class="responsive-table"><table><thead><tr><th>Name</th><th>Location</th><th>Screens</th><th>Capacity</th><th></th></tr></thead><tbody><?php foreach($theaters as $t): ?><tr><td><?= e($t['name']) ?></td><td><?= e($t['location']) ?></td><td><?= (int)$t['screens'] ?></td><td><?= (int)$t['seat_capacity'] ?></td><td><a class="btn btn-soft" href="?edit=<?= (int)$t['id'] ?>">Edit</a> <a class="btn btn-danger" href="?delete=<?= (int)$t['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div></div>
<div class="glass-panel"><h2>Screens</h2><div class="responsive-table"><table><thead><tr><th>Theater</th><th>Screen</th><th>Capacity</th><th></th></tr></thead><tbody><?php foreach($screens as $s): ?><tr><td><?= e($s['theater']) ?></td><td><?= e($s['name']) ?></td><td><?= (int)$s['seat_capacity'] ?></td><td><a class="btn btn-danger" href="?delete_screen=<?= (int)$s['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
