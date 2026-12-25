<?php
require __DIR__ . '/../includes/functions.php'; need(['admin']);
$s = q('SELECT (SELECT COUNT(*) FROM orders WHERE DATE(created_at)=CURDATE()) today,(SELECT COALESCE(SUM(total),0) FROM orders WHERE status="delivered") rev,
 (SELECT COUNT(*) FROM orders WHERE status IN ("placed","confirmed")) pend,(SELECT COUNT(*) FROM orders WHERE status="out_for_delivery") out_,
 (SELECT COUNT(*) FROM users WHERE role="customer") cust,(SELECT COUNT(*) FROM products WHERE stock<10 AND active=1) low')->fetch();
$ch = fill7(q('SELECT DATE(created_at) d, SUM(total) s FROM orders WHERE status<>"cancelled" AND created_at>=DATE_SUB(CURDATE(),INTERVAL 6 DAY) GROUP BY d')->fetchAll());
$rec = q('SELECT o.*, u.name cn FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 8')->fetchAll(); $low = q('SELECT name, stock, unit FROM products WHERE stock<10 AND active=1 ORDER BY stock LIMIT 8')->fetchAll();
$title = 'Admin Dashboard'; include __DIR__ . '/../includes/header.php'; ?>
<h2>Admin dashboard 🛡️</h2><div class="stats"><?= stat_card('🧾', $s['today'], "Today's orders", 's1') ?><?= stat_card('⏳', $s['pend'], 'Waiting (placed/confirmed)', 's2') ?><?= stat_card('🚚', $s['out_'], 'Out for delivery', 's3') ?>
<?= stat_card('💰', money($s['rev']), 'Delivered revenue (cash)', 's4') ?><?= stat_card('👥', $s['cust'], 'Customers', 's5') ?></div>
<div class="grid2"><div class="box"><h3>Sales — last 7 days (ETB)</h3><?= chart($ch) ?></div><div class="box"><h3>⚠️ Low stock (<?= $s['low'] ?>)</h3><?php foreach ($low as $x) echo '<p>' . e($x['name']) . ' — <b>' . $x['stock'] . '</b> ' . e($x['unit']) . '</p>'; if (!$low) echo '<p>All good ✔</p>'; ?><a href="<?= BASE ?>/admin/products.php">Manage products →</a></div></div>
<h3>Recent orders</h3><table><tr><th>#</th><th>Customer</th><th>Slot</th><th>Total</th><th>Status</th></tr><?php foreach ($rec as $o): ?><tr><td><?= $o['id'] ?></td><td><?= e($o['cn']) ?></td><td><?= e($o['slot_date'] . ' ' . $o['slot_time']) ?></td><td><?= money($o['total']) ?></td><td><?= badge($o['status']) ?></td></tr><?php endforeach; ?></table>
<?php include __DIR__ . '/../includes/footer.php';
