CREATE DATABASE IF NOT EXISTS db_profil;
USE db_profil;
DROP TABLE IF EXISTS biodata;
CREATE TABLE biodata (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(255) NOT NULL DEFAULT '',
  nama VARCHAR(255) NOT NULL DEFAULT '',
  agama VARCHAR(255) NOT NULL DEFAULT '',
  tgl_lahir DATE NULL,
  tempat_lahir VARCHAR(255) NOT NULL DEFAULT '',
  prodi VARCHAR(255) NOT NULL DEFAULT '',
  instagram VARCHAR(255) NOT NULL DEFAULT '',
  twitter VARCHAR(255) NOT NULL DEFAULT '',
  facebook VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS pendidikan;
CREATE TABLE pendidikan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jenjang VARCHAR(255) NOT NULL DEFAULT '',
  institusi VARCHAR(255) NOT NULL DEFAULT '',
  tahun VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS pengalaman;
CREATE TABLE pengalaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  posisi VARCHAR(255) NOT NULL DEFAULT '',
  instansi VARCHAR(255) NOT NULL DEFAULT '',
  tahun VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS keahlian;
CREATE TABLE keahlian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  keahlian VARCHAR(255) NOT NULL DEFAULT '',
  level VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS publikasi;
CREATE TABLE publikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL DEFAULT '',
  tahun VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS hobi;
CREATE TABLE hobi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hobi VARCHAR(255) NOT NULL DEFAULT ''
);
INSERT INTO biodata (nim,nama,agama,tgl_lahir,tempat_lahir,prodi,instagram,twitter,facebook) VALUES ('2024081044','Azka Hamizan Irawan','Islam','2005-08-17','Jakarta','Sistem Informasi','@azka.dummy','@azka_dummy','Azka Dummy');
INSERT INTO pendidikan (jenjang,institusi,tahun) VALUES
('TK','TK Islam Al-Hikmah','2009 - 2011'),
('SD','SD Negeri 01 Jakarta','2011 - 2017'),
('SMP','SMP Negeri 10 Jakarta','2017 - 2020'),
('SMA','SMA Negeri 5 Jakarta','2020 - 2023'),
('S1 Sistem Informasi','Universitas Pembangunan Jaya','2024 - sekarang');
INSERT INTO pengalaman (posisi,instansi,tahun) VALUES
('Anggota Divisi Humas','Himpunan Mahasiswa Sistem Informasi','2025'),
('Asisten Praktikum Basis Data','Universitas Pembangunan Jaya','2025'),
('Magang Web Developer','PT Teknologi Nusantara','2025');
INSERT INTO keahlian (keahlian,level) VALUES
('PHP & MySQL','Menengah'),
('HTML & CSS','Menengah'),
('JavaScript','Pemula'),
('Analisis dan Perancangan Sistem','Menengah'),
('Microsoft Office','Mahir');
INSERT INTO publikasi (judul,tahun) VALUES
('Perancangan Sistem Informasi Warung Makan UMKM','2025'),
('Implementasi Data Warehouse untuk Analisis Penjualan','2025'),
('Pemanfaatan Eco-Enzyme untuk Pengolahan Limbah Rumah Tangga','2025');
INSERT INTO hobi (hobi) VALUES ('Pemrograman'),('Membaca'),('Bersepeda'),('Futsal'),('Fotografi');
