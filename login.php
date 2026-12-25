<?php
require __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM users WHERE email=?', [strtolower(trim($_POST['email'] ?? ''))])->fetch();
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password'])) flash('Wrong email or password.');
    elseif ($u['status'] !== 'active') flash('Your account is disabled.');
    else { session_regenerate_id(true); $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']]; go($u['role'] === 'admin' ? '/admin/' : ($u['role'] === 'driver' ? '/driver/' : '/index.php')); }
}
$title = 'Login'; include __DIR__ . '/includes/header.php'; ?>
<form class="box narrow" method="post"><h2>Login</h2><?= csrf() ?><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button>Login</button></form>
<?php include __DIR__ . '/includes/footer.php';
