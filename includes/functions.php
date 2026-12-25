<?php
require_once __DIR__ . '/../config.php';
session_start();
if (empty($_SESSION['t'])) $_SESSION['t'] = bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['t'], $_POST['t'] ?? '')) die('Invalid CSRF token');

function db() {
    static $p;
    if (!$p) $p = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone='+03:00'"]);
    return $p;
}
function q($sql, $a = []) { $s = db()->prepare($sql); $s->execute($a); return $s; }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf() { return '<input type="hidden" name="t" value="' . $_SESSION['t'] . '">'; }
function me() { return $_SESSION['user'] ?? null; }
function go($u) { header('Location: ' . BASE . $u); exit; }
function need(array $roles = []) {
    $u = me();
    if (!$u) { flash('Please login first.'); go('/login.php'); }
    if ($roles && !in_array($u['role'], $roles)) { flash('Access denied.'); go('/index.php'); }
    return $u;
}
function flash($m = null) {
    if ($m !== null) { $_SESSION['f'] = $m; return; }
    $x = $_SESSION['f'] ?? ''; unset($_SESSION['f']); return $x;
}
function money($n) { return number_format((float)$n, 2) . ' ETB'; }
function img($p) { return !empty($p['image']) ? BASE . '/uploads/' . e($p['image']) : BASE . '/assets/noimg.svg'; }
function status_label($s) { return ['placed' => 'Placed', 'confirmed' => 'Confirmed', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'][$s] ?? $s; }
function badge($s) { return '<span class="tag ' . e($s) . '">' . e(status_label($s)) . '</span>'; }
function stat_card($icon, $v, $l, $c) { return "<div class='stat $c'><span>$icon</span><b>$v</b><small>$l</small></div>"; }
function cart_count() { return array_sum($_SESSION['cart'] ?? []); }
function cart_items() {
    $c = $_SESSION['cart'] ?? []; if (!$c) return [];
    $r = q('SELECT * FROM products WHERE active=1 AND id IN (' . implode(',', array_fill(0, count($c), '?')) . ')', array_keys($c))->fetchAll();
    foreach ($r as &$p) { $p['qty'] = min((int)$c[$p['id']], (int)$p['stock']); $p['sub'] = $p['qty'] * $p['price']; }
    unset($p);
    return array_values(array_filter($r, fn($p) => $p['qty'] > 0));
}
function cart_totals($items) { $s = array_sum(array_column($items, 'sub')); $f = ($s == 0 || $s >= FREE_DELIVERY_OVER) ? 0 : DELIVERY_FEE; return [$s, $f, $s + $f]; }
// Change order status safely (final states can't change; cancelling returns stock).
function set_status($oid, $new) {
    if (!in_array($new, STATUSES)) return false;
    $pdo = db(); $pdo->beginTransaction();
    $o = q('SELECT status FROM orders WHERE id=? FOR UPDATE', [$oid])->fetch();
    if (!$o || in_array($o['status'], ['delivered', 'cancelled']) || $o['status'] === $new) { $pdo->rollBack(); return false; }
    if ($new === 'cancelled') foreach (q('SELECT product_id,qty FROM order_items WHERE order_id=?', [$oid]) as $i) q('UPDATE products SET stock=stock+? WHERE id=?', [$i['qty'], $i['product_id']]);
    q('UPDATE orders SET status=?, delivered_at=IF(?="delivered",NOW(),delivered_at) WHERE id=?', [$new, $new, $oid]);
    $pdo->commit(); return true;
}
function upload_image($f) {
    if (empty($f['name']) || $f['error'] !== 0 || $f['size'] > 3 * 1024 * 1024) return null;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']) || !@getimagesize($f['tmp_name'])) return null;
    $n = 'u_' . bin2hex(random_bytes(8)) . '.' . $ext; move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/' . $n); return $n;
}
function fill7($rows) {
    $m = []; foreach ($rows as $r) $m[$r['d']] = (float)$r['s']; $o = [];
    for ($i = 0; $i < 7; $i++) { $d = date('Y-m-d', strtotime("-$i day")); $o[] = ['d' => $d, 's' => $m[$d] ?? 0]; }
    return $o;
}
function chart($rows) {
    $rows = array_reverse($rows); $m = max(array_column($rows, 's')) ?: 1; $h = '<div class="chart">';
    foreach ($rows as $r) $h .= '<div class="bar"><em>' . number_format($r['s']) . '</em><i style="height:' . round($r['s'] / $m * 100) . '%"></i><small>' . e(substr($r['d'], 5)) . '</small></div>';
    return $h . '</div>';
}
