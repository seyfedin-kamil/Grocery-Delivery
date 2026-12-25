<?php
require __DIR__ . '/includes/functions.php';
$u = need(['customer']); $items = cart_items(); if (!$items) go('/cart.php'); [$sub, $fee, $tot] = cart_totals($items);
$p = q('SELECT * FROM users WHERE id=?', [$u['id']])->fetch(); $days = []; for ($i = 0; $i <= 3; $i++) $days[] = date('Y-m-d', strtotime("+$i day"));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $addr = trim($_POST['address'] ?? ''); $ph = trim($_POST['phone'] ?? ''); $sd = $_POST['slot_date'] ?? ''; $st = $_POST['slot_time'] ?? '';
    if ($sub < MIN_ORDER) flash('Minimum order is ' . money(MIN_ORDER) . '.');
    elseif ($addr === '' || !preg_match('/^[0-9+ \-]{7,20}$/', $ph) || !in_array($sd, $days) || !in_array($st, SLOTS)) flash('Please enter address, a valid phone and choose a delivery slot.');
    else {
        $pdo = db(); $pdo->beginTransaction();
        try {
            q('INSERT INTO orders(user_id,address,phone,slot_date,slot_time,notes,subtotal,delivery_fee,total) VALUES(?,?,?,?,?,?,?,?,?)', [$u['id'], $addr, $ph, $sd, $st, trim($_POST['notes'] ?? ''), $sub, $fee, $tot]);
            $oid = $pdo->lastInsertId();
            foreach ($items as $i) {
                $r = q('UPDATE products SET stock=stock-? WHERE id=? AND stock>=?', [$i['qty'], $i['id'], $i['qty']]);
                if ($r->rowCount() === 0) throw new Exception('Sorry, "' . $i['name'] . '" just went out of stock.');
                q('INSERT INTO order_items(order_id,product_id,name,price,qty) VALUES(?,?,?,?,?)', [$oid, $i['id'], $i['name'], $i['price'], $i['qty']]);
            }
            q('UPDATE users SET address=?, phone=? WHERE id=?', [$addr, $ph, $u['id']]);
            $pdo->commit(); unset($_SESSION['cart']); flash("Order #$oid placed! Pay cash on delivery."); go('/orders.php');
        } catch (Exception $x) { $pdo->rollBack(); flash($x->getMessage()); go('/cart.php'); }
    }
}
$title = 'Checkout'; include __DIR__ . '/includes/header.php'; ?>
<div class="grid2"><form class="box" method="post"><h2>Delivery details</h2><?= csrf() ?>
<label>Delivery address</label><textarea name="address" rows="3" required><?= e($p['address']) ?></textarea><label>Phone</label><input name="phone" value="<?= e($p['phone']) ?>" required>
<label>Delivery date</label><select name="slot_date"><?php foreach ($days as $d): ?><option value="<?= $d ?>"><?= $d === date('Y-m-d') ? 'Today' : date('D, M j', strtotime($d)) ?></option><?php endforeach; ?></select>
<label>Time slot</label><select name="slot_time"><?php foreach (SLOTS as $s): ?><option><?= e($s) ?></option><?php endforeach; ?></select>
<label>Notes (optional)</label><input name="notes" placeholder="e.g. call when you arrive"><button class="org">Place order (Cash on delivery)</button></form>
<div class="box"><h3>Order summary</h3><?php foreach ($items as $i) echo '<p>' . e($i['name']) . ' × ' . $i['qty'] . ' — ' . money($i['sub']) . '</p>'; ?><hr><p>Subtotal: <?= money($sub) ?></p><p>Delivery: <?= $fee ? money($fee) : 'FREE' ?></p><h3>Total: <?= money($tot) ?></h3></div></div>
<?php include __DIR__ . '/includes/footer.php';
