CREATE DATABASE IF NOT EXISTS pengaduan_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pengaduan_sekolah;

-- Schema reset for the jobsheet version. Existing application tables are intentionally
-- replaced to match the required users/categories/complaints contract.
-- Copy legacy category labels through a temporary table before replacing the old schema.
DROP TEMPORARY TABLE IF EXISTS legacy_school_categories;
SET @has_legacy_categories = (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='categories');
SET @legacy_copy_sql = 'CREATE TEMPORARY TABLE legacy_school_categories (nama_kategori VARCHAR(100))';
PREPARE legacy_stmt FROM @legacy_copy_sql; EXECUTE legacy_stmt; DEALLOCATE PREPARE legacy_stmt;
SET @legacy_has_name = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='categories' AND COLUMN_NAME='name');
SET @legacy_has_nama = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='categories' AND COLUMN_NAME='nama_kategori');
SET @copy_legacy_sql = IF(@legacy_has_name=1, 'INSERT INTO legacy_school_categories SELECT name FROM categories WHERE name IS NOT NULL', IF(@legacy_has_nama=1, 'INSERT INTO legacy_school_categories SELECT nama_kategori FROM categories WHERE nama_kategori IS NOT NULL', 'SELECT 1'));
PREPARE legacy_copy_stmt FROM @copy_legacy_sql; EXECUTE legacy_copy_stmt; DEALLOCATE PREPARE legacy_copy_stmt;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS complaint_logs;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('pelapor','petugas','admin') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE complaints (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomor_pengaduan VARCHAR(30) NOT NULL UNIQUE,
  user_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  CONSTRAINT fk_complaints_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_complaints_category FOREIGN KEY (category_id) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_complaints_user_date (user_id, tanggal),
  INDEX idx_complaints_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Demo passwords: Admin123!, Petugas123!, Pelapor123! (password_hash bcrypt)
INSERT INTO users (nama,username,password,role) VALUES
('Administrator Sekolah','admin','$2y$12$tVIPS0ksAz5EOv.KyCMadu/mggjeusJPdKMAlTwxZ2jZ36r73N7Su','admin'),
('Petugas Layanan','petugas','$2y$12$bZTwkcFj4gr617b0Q.ZhmuiyVVrNmlFDcdp4azXzd0RdYqF4fYb7W','petugas'),
('Budi Santoso','pelapor','$2y$12$qjx.kpuo1GjfOVeW1KA45Oadno8TYDLbaioFQXEUrf9mqR7T5cTi2','pelapor')
ON DUPLICATE KEY UPDATE nama=VALUES(nama);

INSERT IGNORE INTO categories (nama_kategori) VALUES
('Sarana dan Prasarana'),('Kebersihan Sekolah'),('Layanan Akademik'),('Keamanan'),('Layanan Administrasi'),('Lainnya');
INSERT IGNORE INTO categories (nama_kategori) SELECT nama_kategori FROM legacy_school_categories WHERE nama_kategori IS NOT NULL AND nama_kategori <> '';
DROP TEMPORARY TABLE IF EXISTS legacy_school_categories;
