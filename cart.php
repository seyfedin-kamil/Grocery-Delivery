<?php
require __DIR__ . '/includes/functions.php';
if (($u = me()) && $u['role'] !== 'customer') go('/index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0); $qty = (int)($_POST['qty'] ?? 1); $act = $_POST['action'] ?? '';
    if ($act === 'add' && q('SELECT id FROM products WHERE id=? AND active=1', [$id])->fetch()) { $_SESSION['cart'][$id] = min(50, ($_SESSION['cart'][$id] ?? 0) + max(1, $qty)); flash('Added to cart ✔'); }
    elseif ($act === 'update') { if ($qty > 0) $_SESSION['cart'][$id] = min(50, $qty); else unset($_SESSION['cart'][$id]); }
    elseif ($act === 'remove') unset($_SESSION['cart'][$id]);
    elseif ($act === 'clear') unset($_SESSION['cart']);
    $b = $_POST['back'] ?? '';
    if ($act === 'add' && $b !== '' && $b[0] === '/' && ($b[1] ?? '') !== '/' && strpos($b, "\n") === false && strpos($b, "\r") === false) { header('Location: ' . $b); exit; }
    go('/cart.php');
}
$items = cart_items(); [$sub, $fee, $tot] = cart_totals($items);
$title = 'Your Cart'; include __DIR__ . '/includes/header.php'; ?>
<h2>🛒 Your cart</h2>
<?php if (!$items): ?><p>Your cart is empty. <a href="<?= BASE ?>/">Start shopping</a></p><?php else: ?>
<table><tr><th></th><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
<?php foreach ($items as $i): ?><tr><td><img src="<?= img($i) ?>" width="56"></td><td><?= e($i['name']) ?></td><td><?= money($i['price']) ?> / <?= e($i['unit']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $i['id'] ?>"><input type="number" name="qty" value="<?= $i['qty'] ?>" min="0" max="<?= min(50, $i['stock']) ?>" style="width:70px"> <button class="sm gray">Update</button></form></td>
<td><?= money($i['sub']) ?></td><td><form method="post"><?= csrf() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= $i['id'] ?>"><button class="sm red">✕</button></form></td></tr><?php endforeach; ?></table>
<div class="box" style="max-width:420px;margin-left:auto"><p>Subtotal: <b><?= money($sub) ?></b></p><p>Delivery: <b><?= $fee ? money($fee) : 'FREE' ?></b></p>
<?php if ($sub < FREE_DELIVERY_OVER): ?><small>Add <?= money(FREE_DELIVERY_OVER - $sub) ?> more for free delivery.</small><?php endif; ?><h3>Total: <?= money($tot) ?></h3>
<?php if ($sub < MIN_ORDER): ?><p style="color:#e11d48">Minimum order is <?= money(MIN_ORDER) ?>.</p><?php else: ?><a class="btn org" href="<?= BASE ?>/checkout.php">Checkout →</a><?php endif; ?></div>
<?php endif; include __DIR__ . '/includes/footer.php';
