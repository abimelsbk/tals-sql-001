-- =====================================================================
--  COURSE 1: SQL INJECTION - database setup
--  Every lesson has its OWN database and its OWN low-privilege user,
--  so solving one lab never leaks the flag of another lab.
--  MySQL runs this file automatically the first time the lab starts.
--  Naming: database  lab_sqli_<module>_<lesson>,  user  sqli<module><lesson>
-- =====================================================================
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Lesson 2.1 - SQL Playground (learn normal SQL first)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_2_1;
USE lab_sqli_2_1;
CREATE TABLE products (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(100), category VARCHAR(50), price DECIMAL(10,2), stock INT);
INSERT INTO products (name, category, price, stock) VALUES
('Wireless Mouse','Electronics',599.00,40),('Mechanical Keyboard','Electronics',3499.00,12),
('USB-C Cable','Accessories',299.00,150),('Laptop Stand','Accessories',1299.00,25),
('Noise Cancelling Headphones','Electronics',7999.00,8),('Webcam HD','Electronics',2199.00,0);
CREATE TABLE users (id INT PRIMARY KEY AUTO_INCREMENT, username VARCHAR(50), email VARCHAR(100), role VARCHAR(20));
INSERT INTO users (username, email, role) VALUES
('anu','anu@example.com','customer'),('rahul','rahul@example.com','customer'),('admin','admin@cyberkart.local','admin');
CREATE TABLE orders (id INT PRIMARY KEY AUTO_INCREMENT, user_id INT, item VARCHAR(100), amount DECIMAL(10,2));
INSERT INTO orders (user_id, item, amount) VALUES (1,'Wireless Mouse',599.00),(1,'USB-C Cable',299.00),(2,'Laptop Stand',1299.00);

-- ---------------------------------------------------------------------
-- Lesson 3.1 - Login Bypass
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_3_1;
USE lab_sqli_3_1;
CREATE TABLE users (id INT PRIMARY KEY AUTO_INCREMENT, username VARCHAR(50), password VARCHAR(100), role VARCHAR(20), note VARCHAR(255));
INSERT INTO users (username, password, role, note) VALUES
('student','student123','customer','Nothing special here. Only the admin account has secret notes.'),
('rahul','Rahul@2026!','customer','Remember to buy a new charger.'),
('admin','Xk9#mQ2$vL7!pR4z','admin','FLAG{l0g1n_byp4ss_d0n3}');

-- ---------------------------------------------------------------------
-- Lesson 4.1 - UNION-based (Product Search)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_4_1;
USE lab_sqli_4_1;
CREATE TABLE products (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(100), category VARCHAR(50), price DECIMAL(10,2));
INSERT INTO products (name, category, price) VALUES
('Wireless Mouse','Electronics',599.00),('Mechanical Keyboard','Electronics',3499.00),
('USB-C Cable','Accessories',299.00),('Laptop Stand','Accessories',1299.00),
('Noise Cancelling Headphones','Electronics',7999.00),('Webcam HD','Electronics',2199.00),
('Phone Case','Accessories',249.00),('Smart Watch','Wearables',4999.00);
CREATE TABLE users (id INT PRIMARY KEY AUTO_INCREMENT, username VARCHAR(50), email VARCHAR(100), password_hash VARCHAR(64));
INSERT INTO users (username, email, password_hash) VALUES
('anu','anu@example.com','5f4dcc3b5aa765d61d8327deb882cf99'),
('rahul','rahul@example.com','e10adc3949ba59abbe56e057f20f883e'),
('admin','admin@cyberkart.local','21232f297a57a5a743894a0e4a801fc3');
CREATE TABLE s3cret_backup_x9 (id INT PRIMARY KEY AUTO_INCREMENT, flag_value VARCHAR(100));
INSERT INTO s3cret_backup_x9 (flag_value) VALUES ('FLAG{un10n_s3l3ct_pr0}');

-- ---------------------------------------------------------------------
-- Lesson 4.2 - Error-based (Stock Checker)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_4_2;
USE lab_sqli_4_2;
CREATE TABLE products (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(100), stock INT);
INSERT INTO products (name, stock) VALUES
('Wireless Mouse',40),('Mechanical Keyboard',12),('USB-C Cable',150),('Laptop Stand',25),('Webcam HD',0);
CREATE TABLE api_keys (id INT PRIMARY KEY AUTO_INCREMENT, service VARCHAR(50), api_key VARCHAR(100));
INSERT INTO api_keys (service, api_key) VALUES
('sms-gateway','sk_test_4f9a8b7c6d5e'),('payment-gateway','FLAG{3rr0r_b4s3d_l34k}');

-- ---------------------------------------------------------------------
-- Lesson 5.1 - Boolean-based Blind (Order Tracking)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_5_1;
USE lab_sqli_5_1;
CREATE TABLE orders (id INT PRIMARY KEY AUTO_INCREMENT, tracking_id VARCHAR(20), status VARCHAR(50));
INSERT INTO orders (tracking_id, status) VALUES ('CK-1001','Shipped'),('CK-1002','Out for delivery'),('CK-1003','Delivered');
CREATE TABLE secrets (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(50), value VARCHAR(100));
INSERT INTO secrets (name, value) VALUES ('backup_server','10.0.0.12'),('flag','FLAG{bl1nd_b00l34n}');

-- ---------------------------------------------------------------------
-- Lesson 5.2 - Time-based Blind (Newsletter)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_5_2;
USE lab_sqli_5_2;
CREATE TABLE subscribers (id INT PRIMARY KEY AUTO_INCREMENT, email VARCHAR(100));
INSERT INTO subscribers (email) VALUES ('anu@example.com'),('rahul@example.com');
CREATE TABLE app_config (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(50), value VARCHAR(100));
INSERT INTO app_config (name, value) VALUES ('site_name','CyberKart'),('flag','FLAG{t1m3_1s_k3y}');

-- ---------------------------------------------------------------------
-- Lesson 6.1 - sqlmap target (Reviews API)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_6_1;
USE lab_sqli_6_1;
CREATE TABLE reviews (id INT PRIMARY KEY AUTO_INCREMENT, product_id INT, author VARCHAR(50), rating INT, comment VARCHAR(255));
INSERT INTO reviews (product_id, author, rating, comment) VALUES
(1,'anu',5,'Smooth and silent clicks. Love it.'),(1,'rahul',4,'Good mouse, battery could be better.'),
(2,'meera',5,'Best keyboard I have used.'),(3,'arjun',3,'Works fine. Cable is a bit short.');
CREATE TABLE staff_accounts (id INT PRIMARY KEY AUTO_INCREMENT, email VARCHAR(100), password VARCHAR(100), role VARCHAR(20));
INSERT INTO staff_accounts (email, password, role) VALUES
('support@cyberkart.local','Support#123','support'),
('superadmin@cyberkart.local','FLAG{sqlm4p_dump3d}','superadmin');

-- ---------------------------------------------------------------------
-- Lesson 7.1 - WAF / Filter Bypass (News)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_7_1;
USE lab_sqli_7_1;
CREATE TABLE articles (id INT PRIMARY KEY AUTO_INCREMENT, title VARCHAR(150), body TEXT);
INSERT INTO articles (title, body) VALUES
('CyberKart launches in Kerala','We are happy to start delivery across all 14 districts.'),
('Festival sale is live','Get up to 40% off on electronics this week.'),
('We now have a WAF!','Our new firewall blocks all hackers. SQL injection is impossible now. Probably.');
CREATE TABLE archive_flag (id INT PRIMARY KEY AUTO_INCREMENT, flag VARCHAR(100));
INSERT INTO archive_flag (flag) VALUES ('FLAG{w4f_byp4ss3d}');

-- ---------------------------------------------------------------------
-- Lesson 7.2 - Second-order (My Account)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_7_2;
USE lab_sqli_7_2;
CREATE TABLE customers (id INT PRIMARY KEY AUTO_INCREMENT, username VARCHAR(200) UNIQUE, password_hash VARCHAR(255));
-- password for rahul is: Rahul@2026!
INSERT INTO customers (username, password_hash) VALUES ('rahul','$2y$10$9u5Cvn8ZhKXluxFIiaBq7uFseRPCGubQ.3qILEEAvqi/zFHHX6Wrm');
CREATE TABLE orders (id INT PRIMARY KEY AUTO_INCREMENT, customer VARCHAR(200), item VARCHAR(100), amount DECIMAL(10,2));
INSERT INTO orders (customer, item, amount) VALUES ('rahul','Smart Watch',4999.00),('rahul','Phone Case',249.00);
CREATE TABLE vault (id INT PRIMARY KEY AUTO_INCREMENT, secret VARCHAR(100));
INSERT INTO vault (secret) VALUES ('FLAG{s3c0nd_0rd3r}');

-- ---------------------------------------------------------------------
-- Lesson 9.1 - Final Challenge (Coupon Checker)
-- ---------------------------------------------------------------------
CREATE DATABASE lab_sqli_9_1;
USE lab_sqli_9_1;
CREATE TABLE coupons (id INT PRIMARY KEY AUTO_INCREMENT, code VARCHAR(30), discount INT, active TINYINT);
INSERT INTO coupons (code, discount, active) VALUES ('WELCOME10',10,1),('ONAM25',25,1),('OLD50',50,0);
CREATE TABLE zz_trophy_room (id INT PRIMARY KEY AUTO_INCREMENT, trophy VARCHAR(100));
INSERT INTO zz_trophy_room (trophy) VALUES ('FLAG{f1n4l_b0ss_d0n3}');

-- ---------------------------------------------------------------------
-- Low-privilege users: one per lesson. Read-only, except 7.2
-- (it needs INSERT so students can register an account).
-- ---------------------------------------------------------------------
CREATE USER 'sqli21'@'%' IDENTIFIED BY 'Sqli21#lab';
CREATE USER 'sqli31'@'%' IDENTIFIED BY 'Sqli31#lab';
CREATE USER 'sqli41'@'%' IDENTIFIED BY 'Sqli41#lab';
CREATE USER 'sqli42'@'%' IDENTIFIED BY 'Sqli42#lab';
CREATE USER 'sqli51'@'%' IDENTIFIED BY 'Sqli51#lab';
CREATE USER 'sqli52'@'%' IDENTIFIED BY 'Sqli52#lab';
CREATE USER 'sqli61'@'%' IDENTIFIED BY 'Sqli61#lab';
CREATE USER 'sqli71'@'%' IDENTIFIED BY 'Sqli71#lab';
CREATE USER 'sqli72'@'%' IDENTIFIED BY 'Sqli72#lab';
CREATE USER 'sqli91'@'%' IDENTIFIED BY 'Sqli91#lab';

GRANT SELECT ON lab_sqli_2_1.* TO 'sqli21'@'%';
GRANT SELECT ON lab_sqli_3_1.* TO 'sqli31'@'%';
GRANT SELECT ON lab_sqli_4_1.* TO 'sqli41'@'%';
GRANT SELECT ON lab_sqli_4_2.* TO 'sqli42'@'%';
GRANT SELECT ON lab_sqli_5_1.* TO 'sqli51'@'%';
GRANT SELECT ON lab_sqli_5_2.* TO 'sqli52'@'%';
GRANT SELECT ON lab_sqli_6_1.* TO 'sqli61'@'%';
GRANT SELECT ON lab_sqli_7_1.* TO 'sqli71'@'%';
GRANT SELECT, INSERT ON lab_sqli_7_2.* TO 'sqli72'@'%';
GRANT SELECT ON lab_sqli_9_1.* TO 'sqli91'@'%';
FLUSH PRIVILEGES;
