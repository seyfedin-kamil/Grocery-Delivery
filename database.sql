-- FreshBasket Grocery Delivery database (import in phpMyAdmin)
CREATE DATABASE IF NOT EXISTS grocery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE grocery;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS order_items, orders, products, categories, users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, phone VARCHAR(30) NOT NULL DEFAULT '', address VARCHAR(255) NOT NULL DEFAULT '',
 role ENUM('customer','driver','admin') NOT NULL DEFAULT 'customer', status ENUM('active','disabled') NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE) ENGINE=InnoDB;
CREATE TABLE products(id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NOT NULL, name VARCHAR(120) NOT NULL, price DECIMAL(10,2) NOT NULL, unit VARCHAR(20) NOT NULL DEFAULT 'piece', stock INT NOT NULL DEFAULT 0,
 image VARCHAR(80) NULL, active TINYINT NOT NULL DEFAULT 1, FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE orders(id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, driver_id INT NULL, address VARCHAR(255) NOT NULL, phone VARCHAR(30) NOT NULL, slot_date DATE NOT NULL, slot_time VARCHAR(30) NOT NULL, notes VARCHAR(200) NOT NULL DEFAULT '',
 subtotal DECIMAL(10,2) NOT NULL, delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0, total DECIMAL(10,2) NOT NULL, status ENUM('placed','confirmed','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'placed',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, delivered_at DATETIME NULL, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY(driver_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE order_items(id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NULL, name VARCHAR(120) NOT NULL, price DECIMAL(10,2) NOT NULL, qty INT NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE, FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL) ENGINE=InnoDB;

-- Demo data. Logins: admin@grocery.com/admin123, driver1@grocery.com & driver2@grocery.com/driver123, demo@grocery.com & sara@grocery.com/demo123
INSERT INTO users(id,name,email,password,phone,address,role) VALUES
(1,'Store Admin','admin@grocery.com','$2y$10$4Mn3/yA3IMxl8educNuINuAQP/wNreEvuCp44R1YLd0hcF8Fx.lWm','0911000000','','admin'),(2,'Dawit Driver','driver1@grocery.com','$2y$10$PN8/4TPtmbdqGy6zsUm3zeXndcX5gQMyo3oc8CgdCWLkEqoURSaXW','0911000001','','driver'),(3,'Kebede Driver','driver2@grocery.com','$2y$10$PN8/4TPtmbdqGy6zsUm3zeXndcX5gQMyo3oc8CgdCWLkEqoURSaXW','0911000002','','driver'),
(4,'Demo Customer','demo@grocery.com','$2y$10$GRgWhYxqvrV1n7I12pHLku/jK.wQtSn5xlibg52hO6PGzHsVrf/zO','0911222333','Arba Minch, Sikela, near the bridge','customer'),(5,'Sara Customer','sara@grocery.com','$2y$10$GRgWhYxqvrV1n7I12pHLku/jK.wQtSn5xlibg52hO6PGzHsVrf/zO','0911444555','Arba Minch, Secha, house 12','customer');
INSERT INTO categories(name) VALUES ('🍎 Fruits'),('🥦 Vegetables'),('🥛 Dairy & Eggs'),('🍞 Bakery'),('🥩 Meat & Fish'),('🥤 Drinks'),('🌾 Grains & Spices'),('🧼 Household');
INSERT INTO products(category_id,name,price,unit,stock,image) VALUES
(1,'Banana',60.00,'kg',80,'g_1.svg'),(1,'Red Apple',150.00,'kg',60,'g_2.svg'),(1,'Orange',90.00,'kg',70,'g_3.svg'),(1,'Mango',120.00,'kg',50,'g_4.svg'),(1,'Avocado',80.00,'kg',8,'g_5.svg'),(1,'Watermelon',40.00,'kg',40,'g_6.svg'),(2,'Tomato',50.00,'kg',90,'g_7.svg'),(2,'Potato',35.00,'kg',120,'g_8.svg'),(2,'Red Onion',45.00,'kg',100,'g_9.svg'),(2,'Carrot',40.00,'kg',70,'g_10.svg'),(2,'Cabbage',30.00,'kg',60,'g_11.svg'),(2,'Hot Chili',100.00,'kg',25,'g_12.svg'),(2,'Garlic',200.00,'kg',30,'g_13.svg'),(3,'Fresh Milk',70.00,'litre',100,'g_14.svg'),(3,'Eggs (12)',240.00,'pack',60,'g_15.svg'),(3,'Butter',380.00,'pack',20,'g_16.svg'),(3,'Cheese',450.00,'pack',9,'g_17.svg'),(4,'Bread Loaf',45.00,'piece',80,'g_18.svg'),(4,'Croissant',35.00,'piece',40,'g_19.svg'),(4,'Birthday Cake',600.00,'piece',6,'g_20.svg'),(5,'Beef',650.00,'kg',30,'g_21.svg'),(5,'Chicken',420.00,'kg',35,'g_22.svg'),(5,'Fresh Fish',380.00,'kg',20,'g_23.svg'),(6,'Mineral Water',25.00,'bottle',200,'g_24.svg'),(6,'Orange Juice',110.00,'litre',45,'g_25.svg'),(6,'Coffee',650.00,'pack',30,'g_26.svg'),(6,'Tea',120.00,'pack',50,'g_27.svg'),(6,'Soft Drink',40.00,'bottle',150,'g_28.svg'),(7,'Teff Flour',120.00,'kg',80,'g_29.svg'),(7,'Rice',85.00,'kg',90,'g_30.svg'),(7,'Pasta',70.00,'pack',70,'g_31.svg'),(7,'Berbere Spice',350.00,'pack',25,'g_32.svg'),(7,'Honey',800.00,'jar',15,'g_33.svg'),(8,'Soap',45.00,'piece',100,'g_34.svg'),(8,'Detergent',220.00,'pack',40,'g_35.svg'),(8,'Toilet Paper',90.00,'pack',60,'g_36.svg');
INSERT INTO orders(id,user_id,driver_id,address,phone,slot_date,slot_time,subtotal,delivery_fee,total,status,created_at,delivered_at) VALUES
(1,4,2,'Arba Minch, Sikela, near the bridge','0911222333',DATE_SUB(CURDATE(),INTERVAL 6 DAY),'Afternoon (12-4)',3585.00,0.00,3585.00,'delivered',DATE_SUB(NOW(),INTERVAL 6 DAY),DATE_SUB(NOW(),INTERVAL 6 DAY)),
(2,5,3,'Arba Minch, Secha, house 12','0911444555',DATE_SUB(CURDATE(),INTERVAL 5 DAY),'Evening (4-8)',1970.00,0.00,1970.00,'delivered',DATE_SUB(NOW(),INTERVAL 5 DAY),DATE_SUB(NOW(),INTERVAL 5 DAY)),
(3,4,2,'Arba Minch, Sikela, near the bridge','0911222333',DATE_SUB(CURDATE(),INTERVAL 4 DAY),'Morning (8-12)',2310.00,0.00,2310.00,'delivered',DATE_SUB(NOW(),INTERVAL 4 DAY),DATE_SUB(NOW(),INTERVAL 4 DAY)),
(4,5,3,'Arba Minch, Secha, house 12','0911444555',DATE_SUB(CURDATE(),INTERVAL 3 DAY),'Afternoon (12-4)',845.00,0.00,845.00,'delivered',DATE_SUB(NOW(),INTERVAL 3 DAY),DATE_SUB(NOW(),INTERVAL 3 DAY)),
(5,4,2,'Arba Minch, Sikela, near the bridge','0911222333',DATE_SUB(CURDATE(),INTERVAL 3 DAY),'Evening (4-8)',1695.00,0.00,1695.00,'delivered',DATE_SUB(NOW(),INTERVAL 3 DAY),DATE_SUB(NOW(),INTERVAL 3 DAY)),
(6,5,3,'Arba Minch, Secha, house 12','0911444555',DATE_SUB(CURDATE(),INTERVAL 2 DAY),'Morning (8-12)',1350.00,0.00,1350.00,'delivered',DATE_SUB(NOW(),INTERVAL 2 DAY),DATE_SUB(NOW(),INTERVAL 2 DAY)),
(7,4,NULL,'Arba Minch, Sikela, near the bridge','0911222333',DATE_SUB(CURDATE(),INTERVAL 2 DAY),'Afternoon (12-4)',210.00,50.00,260.00,'cancelled',DATE_SUB(NOW(),INTERVAL 2 DAY),NULL),
(8,5,2,'Arba Minch, Secha, house 12','0911444555',DATE_SUB(CURDATE(),INTERVAL 1 DAY),'Evening (4-8)',460.00,50.00,510.00,'delivered',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY)),
(9,4,3,'Arba Minch, Sikela, near the bridge','0911222333',DATE_SUB(CURDATE(),INTERVAL 1 DAY),'Morning (8-12)',2025.00,0.00,2025.00,'out_for_delivery',DATE_SUB(NOW(),INTERVAL 1 DAY),NULL),
(10,5,2,'Arba Minch, Secha, house 12','0911444555',DATE_SUB(CURDATE(),INTERVAL 0 DAY),'Afternoon (12-4)',1115.00,0.00,1115.00,'confirmed',DATE_SUB(NOW(),INTERVAL 0 DAY),NULL),
(11,4,NULL,'Arba Minch, Sikela, near the bridge','0911222333',DATE_SUB(CURDATE(),INTERVAL 0 DAY),'Evening (4-8)',1980.00,0.00,1980.00,'placed',DATE_SUB(NOW(),INTERVAL 0 DAY),NULL),
(12,5,NULL,'Arba Minch, Secha, house 12','0911444555',DATE_SUB(CURDATE(),INTERVAL 0 DAY),'Morning (8-12)',645.00,0.00,645.00,'placed',DATE_SUB(NOW(),INTERVAL 0 DAY),NULL);
INSERT INTO order_items(order_id,product_id,name,price,qty) VALUES
(1,36,'Toilet Paper',90.00,1),
(1,30,'Rice',85.00,3),
(1,29,'Teff Flour',120.00,2),
(1,33,'Honey',800.00,3),
(1,13,'Garlic',200.00,3),
(2,7,'Tomato',50.00,1),
(2,29,'Teff Flour',120.00,1),
(2,20,'Birthday Cake',600.00,3),
(3,26,'Coffee',650.00,3),
(3,29,'Teff Flour',120.00,3),
(4,11,'Cabbage',30.00,1),
(4,1,'Banana',60.00,1),
(4,34,'Soap',45.00,3),
(4,5,'Avocado',80.00,1),
(4,4,'Mango',120.00,2),
(4,2,'Red Apple',150.00,2),
(5,13,'Garlic',200.00,1),
(5,34,'Soap',45.00,3),
(5,15,'Eggs (12)',240.00,1),
(5,19,'Croissant',35.00,2),
(5,32,'Berbere Spice',350.00,3),
(6,27,'Tea',120.00,2),
(6,36,'Toilet Paper',90.00,1),
(6,6,'Watermelon',40.00,3),
(6,17,'Cheese',450.00,2),
(7,5,'Avocado',80.00,2),
(7,7,'Tomato',50.00,1),
(8,25,'Orange Juice',110.00,1),
(8,5,'Avocado',80.00,1),
(8,2,'Red Apple',150.00,1),
(8,1,'Banana',60.00,2),
(9,26,'Coffee',650.00,2),
(9,27,'Tea',120.00,1),
(9,5,'Avocado',80.00,2),
(9,13,'Garlic',200.00,2),
(9,18,'Bread Loaf',45.00,1),
(10,8,'Potato',35.00,1),
(10,9,'Red Onion',45.00,2),
(10,16,'Butter',380.00,2),
(10,7,'Tomato',50.00,1),
(10,1,'Banana',60.00,3),
(11,13,'Garlic',200.00,3),
(11,29,'Teff Flour',120.00,2),
(11,33,'Honey',800.00,1),
(11,36,'Toilet Paper',90.00,2),
(11,9,'Red Onion',45.00,2),
(11,14,'Fresh Milk',70.00,1),
(12,18,'Bread Loaf',45.00,1),
(12,20,'Birthday Cake',600.00,1);
