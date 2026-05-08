<?php
$title = 'Manage Users';
require_once __DIR__ . '/../includes/admin_header.php';
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare('UPDATE users SET is_banned = 1 - is_banned WHERE id=?')->execute([$id]);
    flash('success', 'User status updated.');
    redirect('users.php');
}
$users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
?>
<div class="glass-panel"><div class="section-head"><h2>Users</h2><input class="table-search" placeholder="Search users"></div><div class="responsive-table"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']) ?></td><td><span class="pill"><?= $u['is_banned'] ? 'Banned' : 'Active' ?></span></td><td><a class="btn btn-soft" href="?toggle=<?= (int)$u['id'] ?>"><?= $u['is_banned'] ? 'Unban' : 'Ban' ?></a></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>

