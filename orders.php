<?php
require __DIR__ . '/includes/functions.php'; $u = need(['customer']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $o = q('SELECT status FROM orders WHERE id=? AND user_id=?', [(int)$_POST['id'], $u['id']])->fetch();
    flash($o && $o['status'] === 'placed' && set_status((int)$_POST['id'], 'cancelled') ? 'Order cancelled.' : 'This order can no longer be cancelled.'); go('/orders.php');
}
$os = q('SELECT o.*, d.name driver FROM orders o LEFT JOIN users d ON d.id=o.driver_id WHERE o.user_id=? ORDER BY o.id DESC', [$u['id']])->fetchAll();
$flow = ['placed' => 'Placed', 'confirmed' => 'Confirmed', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered']; $title = 'My Orders'; include __DIR__ . '/includes/header.php'; ?>
<h2>My orders</h2><?php foreach ($os as $o): $its = q('SELECT * FROM order_items WHERE order_id=?', [$o['id']])->fetchAll(); $reach = array_search($o['status'], array_keys($flow)); ?>
<div class="box"><b>Order #<?= $o['id'] ?></b> <?= badge($o['status']) ?> — <?= e($o['created_at']) ?><br><small>Delivery: <?= e($o['slot_date']) ?>, <?= e($o['slot_time']) ?> · <?= e($o['address']) ?><?= $o['driver'] ? ' · Driver: ' . e($o['driver']) : '' ?></small>
<?php if ($o['status'] !== 'cancelled'): ?><div class="steps"><?php $k = 0; foreach ($flow as $st => $lb): ?><span class="<?= $k <= $reach ? 'done' : '' ?>"><?= $k <= $reach ? '✔ ' : '' ?><?= $lb ?></span><?php $k++; endforeach; ?></div><?php endif; ?>
<table><tr><th>Item</th><th>Qty</th><th>Price</th></tr><?php foreach ($its as $i): ?><tr><td><?= e($i['name']) ?></td><td><?= $i['qty'] ?></td><td><?= money($i['price'] * $i['qty']) ?></td></tr><?php endforeach; ?></table>
<p>Delivery fee: <?= money($o['delivery_fee']) ?> · <b>Total: <?= money($o['total']) ?></b> (cash)</p>
<?php if ($o['status'] === 'placed'): ?><form method="post" onsubmit="return confirm('Cancel this order?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $o['id'] ?>"><button class="red sm">Cancel order</button></form><?php endif; ?></div><?php endforeach; ?>
<?php if (!$os) echo '<p>No orders yet. <a href="' . BASE . '/">Start shopping</a></p>'; include __DIR__ . '/includes/footer.php';
