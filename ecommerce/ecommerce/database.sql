-- Import file ini lewat phpMyAdmin (tab Import) atau jalankan di tab SQL
CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ecommerce_db;

DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS produk;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  harga INT NOT NULL,
  gambar VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produk_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO produk (nama, harga, gambar) VALUES
('Headphone Nirkabel Pro', 899000, 'assets/img/headphone.svg'),
('Smartwatch Active X', 1299000, 'assets/img/smartwatch.svg'),
('Sepatu Sneakers Urban', 749000, 'assets/img/sepatu.svg'),
('Ransel Laptop Anti Air', 389000, 'assets/img/ransel.svg'),
('Keyboard Mekanik RGB', 649000, 'assets/img/keyboard.svg'),
('Kamera Mirrorless Lite', 5990000, 'assets/img/kamera.svg');
