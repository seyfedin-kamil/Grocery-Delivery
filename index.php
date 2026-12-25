<?php
require __DIR__ . '/includes/functions.php';
if (($u = me()) && $u['role'] !== 'customer') go($u['role'] === 'admin' ? '/admin/' : '/driver/');
$s = trim($_GET['q'] ?? ''); $c = (int)($_GET['c'] ?? 0); $sql = 'SELECT p.* FROM products p WHERE p.active=1'; $a = [];
if ($s !== '') { $sql .= ' AND p.name LIKE ?'; $a[] = "%$s%"; }
if ($c) { $sql .= ' AND p.category_id=?'; $a[] = $c; }
$ps = q($sql . ' ORDER BY p.stock=0, p.name', $a)->fetchAll(); $cats = q('SELECT * FROM categories ORDER BY id')->fetchAll();
$title = 'Home'; include __DIR__ . '/includes/header.php'; ?>
<section class="hero"><h1>Fresh groceries, delivered to your door 🚚</h1><p>Free delivery over <?= FREE_DELIVERY_OVER ?> ETB · Choose your delivery time · Pay cash on delivery</p></section>
<div class="chips"><a href="<?= BASE ?>/" class="<?= !$c ? 'on' : '' ?>">All</a><?php foreach ($cats as $x): ?><a href="<?= BASE ?>/?c=<?= $x['id'] ?>" class="<?= $c == $x['id'] ? 'on' : '' ?>"><?= e($x['name']) ?></a><?php endforeach; ?></div>
<form class="row" method="get"><?php if ($c): ?><input type="hidden" name="c" value="<?= $c ?>"><?php endif; ?><input name="q" placeholder="Search groceries..." value="<?= e($s) ?>"><button>Search</button></form>
<div class="grid"><?php foreach ($ps as $p): ?><div class="card"><img src="<?= img($p) ?>" alt=""><h3><?= e($p['name']) ?></h3><b><?= money($p['price']) ?> <small>/ <?= e($p['unit']) ?></small></b>
<?php if ($p['stock'] > 0): ?><small><?= $p['stock'] < 10 ? '⚠️ Only ' . $p['stock'] . ' left' : 'In stock' ?></small>
<form method="post" action="<?= BASE ?>/cart.php"><?= csrf() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">
<select name="qty"><?php for ($i = 1; $i <= min(10, $p['stock']); $i++) echo "<option>$i</option>"; ?></select><button>Add</button></form>
<?php else: ?><small style="color:#e11d48">Out of stock</small><?php endif; ?></div><?php endforeach; ?></div>
<?php if (!$ps) echo '<p>No products found.</p>'; include __DIR__ . '/includes/footer.php';
