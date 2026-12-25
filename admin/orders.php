<?php
require __DIR__ . '/../includes/functions.php'; need(['admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id']; $new = $_POST['status'] ?? ''; $drv = (int)($_POST['driver_id'] ?? 0); $msg = [];
    if ($drv && q('SELECT id FROM users WHERE id=? AND role="driver" AND status="active"', [$drv])->fetch()) { q('UPDATE orders SET driver_id=? WHERE id=?', [$drv, $id]); $msg[] = 'Driver assigned.'; }
    $o = q('SELECT status FROM orders WHERE id=?', [$id])->fetch();
    if ($o && $new !== $o['status']) $msg[] = set_status($id, $new) ? 'Status updated.' : 'Status not changed (delivered/cancelled orders are final).';
    flash($msg ? implode(' ', $msg) : 'No changes.'); go('/admin/orders.php?status=' . urlencode($_POST['f'] ?? ''));
}
$f = in_array($_GET['status'] ?? '', STATUSES) ? $_GET['status'] : '';
$os = q('SELECT o.*, u.name cn, (SELECT GROUP_CONCAT(CONCAT(name," ×",qty) SEPARATOR ", ") FROM order_items WHERE order_id=o.id) its FROM orders o JOIN users u ON u.id=o.user_id' . ($f ? ' WHERE o.status=?' : '') . ' ORDER BY o.id DESC', $f ? [$f] : [])->fetchAll();
$drs = q('SELECT id,name FROM users WHERE role="driver" AND status="active"')->fetchAll(); $title = 'Orders'; include __DIR__ . '/../includes/header.php'; ?>
<h2>Orders</h2><div class="chips"><a href="?" class="<?= !$f ? 'on' : '' ?>">All</a><?php foreach (STATUSES as $s): ?><a href="?status=<?= $s ?>" class="<?= $f === $s ? 'on' : '' ?>"><?= status_label($s) ?></a><?php endforeach; ?></div>
<table><tr><th>#</th><th>Customer / Address</th><th>Items</th><th>Slot</th><th>Total</th><th>Manage</th></tr>
<?php foreach ($os as $o): $fin = in_array($o['status'], ['delivered', 'cancelled']); ?><tr><td><?= $o['id'] ?></td><td><?= e($o['cn']) ?><br><small><?= e($o['phone']) ?> · <?= e($o['address']) ?></small></td><td><small><?= e($o['its']) ?></small></td>
<td><?= e($o['slot_date']) ?><br><small><?= e($o['slot_time']) ?></small></td><td><?= money($o['total']) ?></td>
<td><?php if ($fin): echo badge($o['status']); else: ?><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $o['id'] ?>"><input type="hidden" name="f" value="<?= e($f) ?>">
<select name="status"><?php foreach (STATUSES as $s): ?><option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= status_label($s) ?></option><?php endforeach; ?></select>
<select name="driver_id"><option value="0">Driver —</option><?php foreach ($drs as $d): ?><option value="<?= $d['id'] ?>" <?= $o['driver_id'] == $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select> <button class="sm">Save</button></form><?php endif; ?></td></tr><?php endforeach; ?></table>
<?php if (!$os) echo '<p>No orders.</p>'; include __DIR__ . '/../includes/footer.php';
