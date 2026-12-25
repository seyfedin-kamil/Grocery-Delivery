<?php
require __DIR__ . '/../includes/functions.php'; need(['admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    if ($a === 'category' && trim($_POST['name']) !== '') { q('INSERT IGNORE INTO categories(name) VALUES(?)', [trim($_POST['name'])]); flash('Category added.'); }
    elseif ($a === 'toggle') { q('UPDATE products SET active=1-active WHERE id=?', [(int)$_POST['id']]); flash('Product visibility changed.'); }
    elseif ($a === 'delete') { q('DELETE FROM products WHERE id=?', [(int)$_POST['id']]); flash('Product deleted (past orders keep their item names).'); }
    go('/admin/products.php');
}
$ps = q('SELECT p.*, c.name cat FROM products p JOIN categories c ON c.id=p.category_id ORDER BY c.id, p.name')->fetchAll(); $title = 'Products'; include __DIR__ . '/../includes/header.php'; ?>
<h2>Products</h2><div class="row"><a class="btn" href="<?= BASE ?>/admin/product_form.php">+ Add product</a>
<form class="row" method="post" style="margin:0;flex:1"><?= csrf() ?><input type="hidden" name="action" value="category"><input name="name" placeholder="New category (e.g. 🍫 Snacks)"><button class="gray">Add category</button></form></div>
<table><tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr>
<?php foreach ($ps as $p): ?><tr><td><img src="<?= img($p) ?>" width="48"></td><td><?= e($p['name']) ?></td><td><?= e($p['cat']) ?></td><td><?= money($p['price']) ?>/<?= e($p['unit']) ?></td><td><?= $p['stock'] < 10 ? '⚠️ ' : '' ?><?= $p['stock'] ?></td><td><?= $p['active'] ? 'Visible' : 'Hidden' ?></td>
<td><a class="btn sm gray" href="<?= BASE ?>/admin/product_form.php?id=<?= $p['id'] ?>">Edit</a>
<form method="post"><?= csrf() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="sm gray"><?= $p['active'] ? 'Hide' : 'Show' ?></button></form>
<form method="post" onsubmit="return confirm('Delete product?')"><?= csrf() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="sm red">Delete</button></form></td></tr><?php endforeach; ?></table>
<?php include __DIR__ . '/../includes/footer.php';
