CREATE DATABASE IF NOT EXISTS pendataan_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pendataan_desa;

CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(100) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL,
 name VARCHAR(150) DEFAULT 'Admin'
);
INSERT INTO users(username,password,name) VALUES
('admin', '$2y$10$yUKeWZC0pJIYGeC7vVnB9eS3gFBl2dHfP7oQmx6pJXz9ycZC9TJSO', 'Administrator');

CREATE TABLE IF NOT EXISTS penduduk(
 id INT AUTO_INCREMENT PRIMARY KEY,
 nik VARCHAR(20),
 kk VARCHAR(20),
 nama_penduduk VARCHAR(150),
 alamat VARCHAR(255),
 pekerjaan VARCHAR(100),
 penghasilan INT,
 tanggungan INT
);

CREATE TABLE IF NOT EXISTS kriteria(
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(200),
 bobot DOUBLE DEFAULT 0,
 atribut TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS nilai_penduduk(
 id INT AUTO_INCREMENT PRIMARY KEY,
 id_penduduk INT,
 id_kriteria INT,
 nilai DOUBLE,
 UNIQUE(id_penduduk,id_kriteria)
);

CREATE TABLE IF NOT EXISTS perhitungan(
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(255),
 user_id INT,
 data_created DATETIME,
 hasil_json LONGTEXT
);

INSERT INTO penduduk(nik,kk,nama_penduduk,alamat,pekerjaan,penghasilan,tanggungan) VALUES
('3170123456780001','3170123456780001','Siti','Jl. Mawar','Buruh',1000000,4),
('3170123456780002','3170123456780002','Rahmat','Jl. Melati','Petani',800000,6),
('3170123456780003','3170123456780003','Aminah','Jl. Kenanga','Ibu Rumah Tangga',500000,5);

INSERT INTO kriteria(nama,bobot,atribut) VALUES
('Penghasilan (per bulan)', 0.35, 0),
('Jumlah Tanggungan', 0.25, 0),
('Kondisi Rumah (1-10)', 0.2, 0),
('Status Pekerjaan (1-10)', 0.1, 1),
('Aset (1-10)', 0.1, 0);
