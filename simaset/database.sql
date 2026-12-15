CREATE DATABASE IF NOT EXISTS simaset_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE simaset_db;

CREATE TABLE IF NOT EXISTS pengguna (
    id_pengguna INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    PRIMARY KEY (id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
    id_produk INT NOT NULL AUTO_INCREMENT,
    nama_produk VARCHAR(100) NOT NULL,
    harga INT NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id_produk)
) ENGINE=InnoDB;
