<?php
require __DIR__ . '/../includes/functions.php'; need(['admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'toggle') { q('UPDATE users SET status=IF(status="active","disabled","active") WHERE id=? AND role<>"admin"', [(int)$_POST['id']]); flash('Status changed.'); }
    elseif (($_POST['action'] ?? '') === 'driver') {
        $n = trim($_POST['name']); $em = strtolower(trim($_POST['email']));
        if ($n === '' || !filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($_POST['password']) < 6) flash('Fill all fields (password min 6).');
        elseif (q('SELECT id FROM users WHERE email=?', [$em])->fetch()) flash('Email already exists.');
        else { q('INSERT INTO users(name,email,password,phone,role) VALUES(?,?,?,?,"driver")', [$n, $em, password_hash($_POST['password'], PASSWORD_DEFAULT), trim($_POST['phone'])]); flash('Driver added.'); }
    }
    go('/admin/users.php');
}
$us = q('SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id=u.id OR o.driver_id=u.id) n FROM users u ORDER BY role, id')->fetchAll(); $title = 'Users'; include __DIR__ . '/../includes/header.php'; ?>
<h2>Users & drivers</h2><form class="box row" method="post"><?= csrf() ?><input type="hidden" name="action" value="driver"><input name="name" placeholder="Driver name" required><input type="email" name="email" placeholder="Email" required><input name="phone" placeholder="Phone"><input type="password" name="password" placeholder="Password" required><button>+ Add driver</button></form>
<table><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Orders</th><th>Status</th><th></th></tr><?php foreach ($us as $x): ?><tr><td><?= e($x['name']) ?></td><td><?= e($x['email']) ?></td><td><?= e($x['phone']) ?></td><td><?= e($x['role']) ?></td><td><?= $x['n'] ?></td><td><span class="tag <?= $x['status'] === 'active' ? 'delivered' : 'cancelled' ?>"><?= e($x['status']) ?></span></td>
<td><?php if ($x['role'] !== 'admin'): ?><form method="post"><?= csrf() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="sm gray">Enable/Disable</button></form><?php endif; ?></td></tr><?php endforeach; ?></table>
<?php include __DIR__ . '/../includes/footer.php';
