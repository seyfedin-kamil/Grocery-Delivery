<?php $u = me(); $r = $u['role'] ?? ''; ?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Shop') ?> | FreshBasket</title><link rel="stylesheet" href="<?= BASE ?>/assets/style.css"></head><body>
<header class="nav"><a class="logo" href="<?= BASE ?>/">🛒 Fresh<span>Basket</span></a><nav>
<?php if ($r === 'admin'): ?><a href="<?= BASE ?>/admin/">Dashboard</a><a href="<?= BASE ?>/admin/orders.php">Orders</a><a href="<?= BASE ?>/admin/products.php">Products</a><a href="<?= BASE ?>/admin/users.php">Users</a>
<?php elseif ($r === 'driver'): ?><a href="<?= BASE ?>/driver/">My Deliveries</a>
<?php else: ?><a href="<?= BASE ?>/">Shop</a><a href="<?= BASE ?>/cart.php">🛒 Cart (<?= cart_count() ?>)</a><?php if ($u): ?><a href="<?= BASE ?>/orders.php">My Orders</a><?php endif; ?><?php endif; ?>
<?php if ($u): ?><a href="<?= BASE ?>/logout.php">Logout (<?= e($u['name']) ?>)</a><?php else: ?><a href="<?= BASE ?>/login.php">Login</a><a href="<?= BASE ?>/register.php">Register</a><?php endif; ?></nav></header>
<main class="wrap"><?php if ($m = flash()): ?><div class="flash"><?= e($m) ?></div><?php endif; ?>
