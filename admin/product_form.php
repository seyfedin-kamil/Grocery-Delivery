<?php
require __DIR__ . '/../includes/functions.php'; need(['admin']); $id = (int)($_GET['id'] ?? 0);
$p = ['name' => '', 'category_id' => 0, 'price' => '', 'unit' => 'kg', 'stock' => '', 'active' => 1, 'image' => null];
if ($id) { $p = q('SELECT * FROM products WHERE id=?', [$id])->fetch(); if (!$p) go('/admin/products.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['name']); $c = (int)$_POST['category_id']; $pr = (float)$_POST['price']; $st = (int)$_POST['stock']; $un = trim($_POST['unit']) ?: 'piece'; $ac = isset($_POST['active']) ? 1 : 0;
    if ($n === '' || $pr <= 0 || $st < 0 || !q('SELECT id FROM categories WHERE id=?', [$c])->fetch()) flash('Name, category, price > 0 and stock >= 0 are required.');
    else {
        $im = upload_image($_FILES['image'] ?? []) ?? $p['image'];
        if ($id) q('UPDATE products SET name=?,category_id=?,price=?,unit=?,stock=?,active=?,image=? WHERE id=?', [$n, $c, $pr, $un, $st, $ac, $im, $id]);
        else q('INSERT INTO products(name,category_id,price,unit,stock,active,image) VALUES(?,?,?,?,?,?,?)', [$n, $c, $pr, $un, $st, $ac, $im]);
        flash('Product saved.'); go('/admin/products.php');
    }
}
$cats = q('SELECT * FROM categories ORDER BY id')->fetchAll(); $title = $id ? 'Edit product' : 'Add product'; include __DIR__ . '/../includes/header.php'; ?>
<form class="box narrow" method="post" enctype="multipart/form-data"><h2><?= e($title) ?></h2><?= csrf() ?><label>Name</label><input name="name" value="<?= e($p['name']) ?>" required>
<label>Category</label><select name="category_id"><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $p['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
<label>Price (ETB)</label><input type="number" step="0.01" name="price" value="<?= e($p['price']) ?>" required><label>Unit</label><select name="unit"><?php foreach (['kg', 'piece', 'litre', 'pack', 'bottle', 'jar'] as $u): ?><option <?= $p['unit'] === $u ? 'selected' : '' ?>><?= $u ?></option><?php endforeach; ?></select>
<label>Stock</label><input type="number" name="stock" value="<?= e($p['stock']) ?>" required><label><input type="checkbox" name="active" style="width:auto" <?= $p['active'] ? 'checked' : '' ?>> Visible in shop</label>
<label>Image (jpg/png/webp, max 3 MB)</label><input type="file" name="image" accept="image/*"><button>Save</button></form><?php include __DIR__ . '/../includes/footer.php';
