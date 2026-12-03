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
  id_personil INT NOT NULL DEFAULT 1,
  jenjang VARCHAR(255) NOT NULL DEFAULT '',
  institusi VARCHAR(255) NOT NULL DEFAULT '',
  tahun VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS pengalaman;
CREATE TABLE pengalaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_personil INT NOT NULL DEFAULT 1,
  posisi VARCHAR(255) NOT NULL DEFAULT '',
  instansi VARCHAR(255) NOT NULL DEFAULT '',
  tahun VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS keahlian;
CREATE TABLE keahlian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_personil INT NOT NULL DEFAULT 1,
  keahlian VARCHAR(255) NOT NULL DEFAULT '',
  level VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS publikasi;
CREATE TABLE publikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_personil INT NOT NULL DEFAULT 1,
  judul VARCHAR(255) NOT NULL DEFAULT '',
  tahun VARCHAR(255) NOT NULL DEFAULT ''
);
DROP TABLE IF EXISTS hobi;
CREATE TABLE hobi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_personil INT NOT NULL DEFAULT 1,
  hobi VARCHAR(255) NOT NULL DEFAULT ''
);
INSERT INTO biodata (nim,nama,agama,tgl_lahir,tempat_lahir,prodi,instagram,twitter,facebook) VALUES
('2024081044','Azka Hamizan Irawan','Islam','2005-08-17','Jakarta','Sistem Informasi','@azka.dummy','@azka_dummy','Azka Dummy'),
('2024081012','Rina Anjani Putri','Islam','2005-03-09','Bandung','Sistem Informasi','@rina.dummy','@rina_dummy','Rina Dummy'),
('2024081027','Dimas Pratama Wijaya','Kristen','2004-11-22','Surabaya','Sistem Informasi','@dimas.dummy','@dimas_dummy','Dimas Dummy'),
('2024081035','Salsabila Nur Aini','Islam','2005-06-30','Tangerang','Sistem Informasi','@salsa.dummy','@salsa_dummy','Salsa Dummy');
INSERT INTO pendidikan (id_personil,jenjang,institusi,tahun) VALUES
(1,'SMA','SMA Negeri 5 Jakarta','2020 - 2023'),(1,'S1 Sistem Informasi','Universitas Pembangunan Jaya','2024 - sekarang'),
(2,'SMA','SMA Negeri 3 Bandung','2020 - 2023'),(2,'S1 Sistem Informasi','Universitas Pembangunan Jaya','2024 - sekarang'),
(3,'SMK','SMK Negeri 2 Surabaya','2020 - 2023'),(3,'S1 Sistem Informasi','Universitas Pembangunan Jaya','2024 - sekarang'),
(4,'SMA','SMA Negeri 1 Tangerang','2020 - 2023'),(4,'S1 Sistem Informasi','Universitas Pembangunan Jaya','2024 - sekarang');
INSERT INTO pengalaman (id_personil,posisi,instansi,tahun) VALUES
(1,'Anggota Divisi Humas','Himpunan Mahasiswa Sistem Informasi','2025'),(1,'Asisten Praktikum Basis Data','Universitas Pembangunan Jaya','2025'),
(2,'Sekretaris Kegiatan','Himpunan Mahasiswa Sistem Informasi','2025'),
(3,'Magang Web Developer','PT Teknologi Nusantara','2025'),(3,'Panitia Seminar Teknologi','Universitas Pembangunan Jaya','2025'),
(4,'Desainer UI/UX Lepas','Komunitas Desain Kampus','2025');
INSERT INTO keahlian (id_personil,keahlian,level) VALUES
(1,'PHP & MySQL','Menengah'),(1,'HTML & CSS','Menengah'),(1,'Microsoft Office','Mahir'),
(2,'Analisis dan Perancangan Sistem','Menengah'),(2,'Dokumentasi Teknis','Mahir'),
(3,'JavaScript','Menengah'),(3,'PostgreSQL','Pemula'),
(4,'Figma','Mahir'),(4,'HTML & CSS','Menengah');
INSERT INTO publikasi (id_personil,judul,tahun) VALUES
(1,'Perancangan Sistem Informasi Warung Makan UMKM','2025'),(1,'Implementasi Data Warehouse untuk Analisis Penjualan','2025'),
(2,'Evaluasi Tata Kelola TI dengan COBIT 2019','2025'),
(3,'Dashboard Penjualan dengan Pentaho dan PostgreSQL','2025'),
(4,'Perancangan Antarmuka Aplikasi Pemesanan Makanan','2025');
INSERT INTO hobi (id_personil,hobi) VALUES
(1,'Pemrograman'),(1,'Membaca'),(1,'Bersepeda'),(1,'Futsal'),(1,'Fotografi'),
(2,'Menulis'),(2,'Memasak'),(2,'Traveling'),
(3,'Basket'),(3,'Gim Strategi'),(3,'Musik'),
(4,'Menggambar'),(4,'Fotografi'),(4,'Menonton Film');
