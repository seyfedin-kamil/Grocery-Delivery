<?php
require __DIR__ . '/../includes/functions.php'; $u = need(['driver']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $o = q('SELECT status FROM orders WHERE id=? AND driver_id=?', [(int)$_POST['id'], $u['id']])->fetch(); $a = $_POST['action'] ?? '';
    if ($o && $a === 'start' && $o['status'] === 'confirmed') { set_status((int)$_POST['id'], 'out_for_delivery'); flash('Delivery started 🚚'); }
    elseif ($o && $a === 'deliver' && $o['status'] === 'out_for_delivery') { set_status((int)$_POST['id'], 'delivered'); flash('Marked as delivered. Cash collected ✔'); }
    else flash('Action not allowed.');
    go('/driver/');
}
$act = q('SELECT o.*, c.name cn FROM orders o JOIN users c ON c.id=o.user_id WHERE o.driver_id=? AND o.status IN ("confirmed","out_for_delivery") ORDER BY o.slot_date, o.slot_time', [$u['id']])->fetchAll();
$st = q('SELECT COUNT(*) n, COALESCE(SUM(total),0) s FROM orders WHERE driver_id=? AND status="delivered"', [$u['id']])->fetch();
$title = 'My Deliveries'; include __DIR__ . '/../includes/header.php'; ?>
<div class="stats"><?= stat_card('📦', count($act), 'Active deliveries', 's2') ?><?= stat_card('✅', $st['n'], 'Delivered (all time)', 's1') ?><?= stat_card('💵', money($st['s']), 'Cash collected', 's3') ?></div>
<?php foreach ($act as $o): $its = q('SELECT name, qty FROM order_items WHERE order_id=?', [$o['id']])->fetchAll(); ?>
<div class="box"><b>Order #<?= $o['id'] ?></b> <?= badge($o['status']) ?> — <?= e($o['slot_date']) ?>, <?= e($o['slot_time']) ?><p>👤 <?= e($o['cn']) ?> · 📞 <a href="tel:<?= e($o['phone']) ?>"><?= e($o['phone']) ?></a><br>📍 <?= e($o['address']) ?><br><?= e($o['notes']) ?></p>
<p>🛍️ <?php foreach ($its as $i) echo e($i['name']) . ' ×' . $i['qty'] . '; '; ?></p><p><b>Collect: <?= money($o['total']) ?> (cash)</b></p>
<form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $o['id'] ?>"><?php if ($o['status'] === 'confirmed'): ?><input type="hidden" name="action" value="start"><button class="org">🚚 Start delivery</button><?php else: ?><input type="hidden" name="action" value="deliver"><button>✅ Mark delivered</button><?php endif; ?></form></div><?php endforeach; ?>
<?php if (!$act) echo '<p>No active deliveries assigned to you.</p>'; include __DIR__ . '/../includes/footer.php';
