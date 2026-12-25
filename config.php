<?php
// ---- Settings (XAMPP defaults) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'grocery');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE', '/grocery');           // folder name inside htdocs
define('DELIVERY_FEE', 50);           // ETB
define('FREE_DELIVERY_OVER', 500);    // free delivery above this subtotal
define('MIN_ORDER', 100);             // minimum order subtotal
define('SLOTS', ['Morning (8-12)', 'Afternoon (12-4)', 'Evening (4-8)']);
define('STATUSES', ['placed', 'confirmed', 'out_for_delivery', 'delivered', 'cancelled']);
date_default_timezone_set('Africa/Addis_Ababa');
