-- SQL tạo schema và dữ liệu mẫu cho quanlykho_v3
CREATE DATABASE IF NOT EXISTS xuongmaymac CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE xuongmaymac;

DROP TABLE IF EXISTS phieu_xuat;
DROP TABLE IF EXISTS inventory;
DROP TABLE IF EXISTS lo_hang;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten_dang_nhap VARCHAR(50) NOT NULL,
  mat_khau VARCHAR(255) NOT NULL,
  ho_ten VARCHAR(100),
  vai_tro ENUM('QA','ThuKho','QuanLy') DEFAULT 'ThuKho'
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ma_san_pham VARCHAR(50) UNIQUE,
  ten_san_pham VARCHAR(100) NOT NULL,
  don_vi VARCHAR(20) DEFAULT 'Cái'
);

CREATE TABLE lo_hang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ma_lo VARCHAR(50) UNIQUE NOT NULL,
  product_id INT NOT NULL,
  so_luong INT NOT NULL,
  trang_thai ENUM('Chờ nhập','Đã nhập','Chờ xuất','Đã xuất') DEFAULT 'Chờ nhập',
  trang_thai_qa ENUM('Chưa kiểm tra','Đạt','Không đạt') DEFAULT 'Chưa kiểm tra',
  ngay_kiem_tra DATE DEFAULT NULL,
  ngay_nhap DATE DEFAULT NULL,
  ngay_xuat DATE DEFAULT NULL,
  ghi_chu TEXT DEFAULT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE inventory (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL UNIQUE,
  so_luong_ton INT DEFAULT 0,
  ngay_cap_nhat TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE phieu_xuat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ma_lo VARCHAR(50) NOT NULL,
  ngay_xuat DATE DEFAULT CURRENT_DATE,
  nguoi_xuat VARCHAR(100),
  ghi_chu TEXT,
  FOREIGN KEY (ma_lo) REFERENCES lo_hang(ma_lo)
);

-- dữ liệu mẫu
INSERT INTO products (ma_san_pham, ten_san_pham) VALUES
('SP001','Áo sơ mi nam'),
('SP002','Quần tây nữ'),
('SP003','Giày thể thao'),
('REAL1','áo đá banh REAL'),
('REAL2','quần đá banh REAL');

INSERT INTO lo_hang (ma_lo, product_id, so_luong, trang_thai, trang_thai_qa, ngay_kiem_tra) VALUES
('SP001', 1, 100, 'Đã xuất', 'Đạt', '2025-10-25'),
('SP002', 2, 50, 'Đã nhập', 'Đạt', '2025-10-26'),
('SP003', 3, 30, 'Đã nhập', 'Đạt', '2025-10-27'),
('REAL1', 4, 1000, 'Chờ nhập', 'Đạt', NULL),
('REAL2', 5, 1000, 'Chờ xuất', 'Đạt', NULL);

-- inventory mẫu
INSERT INTO inventory (product_id, so_luong_ton) VALUES
(1, 0),
(2, 50),
(3, 30),
(4, 0),
(5, 0);

CREATE TABLE don_dat_hang (
    ma_don INT AUTO_INCREMENT PRIMARY KEY,
    nha_cung_cap VARCHAR(255) NOT NULL,
    ngay_dat DATE NOT NULL,
    trang_thai ENUM('Chờ nhập kho', 'Đã nhập kho', 'Từ chối') DEFAULT 'Chờ nhập kho'
);

CREATE TABLE nguyen_lieu (
    ma_nl INT AUTO_INCREMENT PRIMARY KEY,
    ten_nl VARCHAR(255) NOT NULL,
    loai VARCHAR(100),
    don_vi VARCHAR(50),
    so_luong_ton INT DEFAULT 0
);

CREATE TABLE don_dat_hang_chi_tiet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_don INT NOT NULL,
    ma_nl INT NOT NULL,
    so_luong INT NOT NULL,
    don_gia DECIMAL(12,2) DEFAULT 0,
    ngay_nhap DATE DEFAULT NULL,
    FOREIGN KEY (ma_don) REFERENCES don_dat_hang(ma_don),
    FOREIGN KEY (ma_nl) REFERENCES nguyen_lieu(ma_nl)
);

CREATE TABLE phieu_nhap (
    ma_phieu INT AUTO_INCREMENT PRIMARY KEY,
    ma_don INT NOT NULL,
    ngay_nhap DATETIME DEFAULT CURRENT_TIMESTAMP,
    nguoi_nhap VARCHAR(100),
    FOREIGN KEY (ma_don) REFERENCES don_dat_hang(ma_don)
);

CREATE TABLE tu_choi_nhap (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_don INT NOT NULL,
    ly_do TEXT,
    ngay_tu_choi DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_don) REFERENCES don_dat_hang(ma_don)
);
