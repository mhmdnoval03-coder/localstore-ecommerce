-- Skema database LocalStore E-Commerce (data dummy, bukan data asli)
CREATE DATABASE IF NOT EXISTS db_localstore
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_localstore;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price INT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (name, description, price, stock) VALUES
('Brem Madiun', 'Brem padat khas Madiun, manis dan lumer di mulut.', 25000, 40),
('Bumbu Pecel Madiun', 'Bumbu pecel kacang tanah dengan cabai pilihan.', 18000, 60),
('Keripik Tempe', 'Keripik tempe renyah, gurih, dan tanpa pengawet.', 15000, 12),
('Sambal Bawang', 'Sambal bawang pedas dalam kemasan botol.', 22000, 35),
('Madu Hutan', 'Madu murni dari peternak lebah lokal, 250 ml.', 55000, 10),
('Gula Semut', 'Gula aren bubuk alami untuk minuman dan kue.', 20000, 45),
('Kopi Robusta', 'Kopi robusta sangrai medium, kemasan 200 gram.', 38000, 28),
('Batik Cap Madiun', 'Kain batik cap motif khas Madiun, katun halus.', 125000, 8);

-- Tabel pesanan (checkout simulasi)
CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  address TEXT NOT NULL,
  total INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  product_name VARCHAR(100) NOT NULL,
  price INT UNSIGNED NOT NULL,
  qty INT UNSIGNED NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;