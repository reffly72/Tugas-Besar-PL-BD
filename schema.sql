CREATE DATABASE IF NOT EXISTS db_toko_kain
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_toko_kain;

CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    bahan VARCHAR(100) NOT NULL,
    lebar_cm INT NOT NULL DEFAULT 0,
    gramasi INT NOT NULL DEFAULT 0,
    satuan VARCHAR(20) NOT NULL,
    harga_per_satuan DECIMAL(12,2) NOT NULL DEFAULT 0,
    min_order DECIMAL(10,2) NOT NULL DEFAULT 1.00,
    CONSTRAINT chk_produk_lebar CHECK (lebar_cm >= 0),
    CONSTRAINT chk_produk_gramasi CHECK (gramasi >= 0),
    CONSTRAINT chk_produk_harga CHECK (harga_per_satuan >= 0),
    CONSTRAINT chk_produk_min_order CHECK (min_order > 0),
    CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori)
        REFERENCES kategori(id_kategori)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS varian_produk (
    id_varian INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT NOT NULL,
    warna VARCHAR(50) NOT NULL,
    motif VARCHAR(100) NOT NULL DEFAULT 'Polos',
    stok DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    sku VARCHAR(40) NOT NULL UNIQUE,
    CONSTRAINT chk_varian_stok CHECK (stok >= 0),
    CONSTRAINT fk_varian_produk FOREIGN KEY (id_produk)
        REFERENCES produk(id_produk)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO kategori (id_kategori, nama_kategori) VALUES
(1, 'Kain Katun'),
(2, 'Kain Linen & Rayon'),
(3, 'Kain Brukat & Tile');

INSERT INTO produk (id_produk, id_kategori, nama_produk, deskripsi, bahan, lebar_cm, gramasi, satuan, harga_per_satuan, min_order) VALUES
(1, 1, 'Katun Jepang Tokai Senko', 'Kain katun halus, adem, menyerap keringat untuk gamis dan kemeja.', '100% Katun', 150, 135, 'Meter', 38000.00, 1.00),
(2, 1, 'Katun Madina Fodu', 'Tekstur serat rapat dan jatuh, cocok untuk busana muslim.', 'Katun Slub', 150, 145, 'Meter', 34000.00, 1.00),
(3, 2, 'Linen Rami Premium', 'Serat alami kokoh dengan tampilan kasual elegan.', 'Linen Rami', 150, 180, 'Meter', 42000.00, 0.50),
(4, 2, 'Rayon Viscose Twill', 'Sangat lembut dan dingin di kulit, cocok untuk homewear.', 'Rayon Viscose', 150, 130, 'Meter', 29000.00, 1.00),
(5, 3, 'Brukat Cornelli Glitter', 'Brukat motif bunga timbul dengan aksen kilau halus.', 'Polyester Lace', 140, 160, 'Meter', 55000.00, 0.50),
(6, 1, 'Toyobo Deluxe Original', 'Kain katun tebal, tidak menerawang, dan tidak mudah kusut.', 'Katun Toyobo', 150, 155, 'Meter', 36000.00, 1.00);

INSERT INTO varian_produk (id_varian, id_produk, warna, motif, stok, sku) VALUES
(1, 1, 'Dusty Pink', 'Bunga Sakura', 32.50, 'KTJ-DPK-01'),
(2, 1, 'Navy', 'Polos', 45.00, 'KTJ-NVY-02'),
(3, 2, 'Sage Green', 'Serat Halus', 28.00, 'KMD-SGE-01'),
(4, 3, 'Broken White', 'Polos', 19.50, 'LNR-BWH-01'),
(5, 4, 'Terracotta', 'Abstrak Daun', 40.00, 'RYN-TRC-01'),
(6, 5, 'Champagne', 'Bunga Cornelli', 15.00, 'BRK-CHP-01'),
(7, 6, 'Hitam', 'Polos', 60.00, 'TYB-BLK-01');