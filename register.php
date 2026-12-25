<?php
require __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name'] ?? ''); $em = strtolower(trim($_POST['email'] ?? '')); $ph = trim($_POST['phone'] ?? '');
    if ($n === '' || !filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($_POST['password'] ?? '') < 6) flash('Fill name, valid email and a password (min 6).');
    elseif (q('SELECT id FROM users WHERE email=?', [$em])->fetch()) flash('Email already registered.');
    else { q('INSERT INTO users(name,email,password,phone) VALUES(?,?,?,?)', [$n, $em, password_hash($_POST['password'], PASSWORD_DEFAULT), $ph]); flash('Account created! Please login.'); go('/login.php'); }
}
$title = 'Register'; include __DIR__ . '/includes/header.php'; ?>
<form class="box narrow" method="post"><h2>Create account</h2><?= csrf() ?><label>Name</label><input name="name" required><label>Email</label><input type="email" name="email" required>
<label>Phone</label><input name="phone" placeholder="09..."><label>Password</label><input type="password" name="password" required><button>Register</button></form>
<?php include __DIR__ . '/includes/footer.php';
