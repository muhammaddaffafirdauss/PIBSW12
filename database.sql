-- Database profil personil
CREATE DATABASE IF NOT EXISTS profil_personil CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE profil_personil;

CREATE TABLE IF NOT EXISTS biodata (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  agama VARCHAR(30) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  tempat_lahir VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS pendidikan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jenjang VARCHAR(30) NOT NULL,
  institusi VARCHAR(100) NOT NULL,
  tahun_masuk VARCHAR(4) NOT NULL,
  tahun_lulus VARCHAR(10) NOT NULL
);

CREATE TABLE IF NOT EXISTS pengalaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  posisi VARCHAR(100) NOT NULL,
  organisasi VARCHAR(100) NOT NULL,
  periode VARCHAR(30) NOT NULL,
  deskripsi TEXT
);

CREATE TABLE IF NOT EXISTS keahlian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_keahlian VARCHAR(100) NOT NULL,
  tingkat VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS publikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  penerbit VARCHAR(100) NOT NULL,
  tahun VARCHAR(4) NOT NULL
);

CREATE TABLE IF NOT EXISTS hobi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_hobi VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS kontak (
  id INT AUTO_INCREMENT PRIMARY KEY,
  platform VARCHAR(30) NOT NULL,
  akun VARCHAR(100) NOT NULL
);

-- Data contoh (silakan ubah lewat halaman admin)
INSERT INTO biodata (nim, nama, agama, tanggal_lahir, tempat_lahir) VALUES
('2025081028', 'Muhammad Daffa Firdaus', 'Islam', '2007-06-14', 'Tangerang');

INSERT INTO pendidikan (jenjang, institusi, tahun_masuk, tahun_lulus) VALUES
('SMA', 'SMA Al Mubarak', '2022', '2025'),
('S1 Sistem Informasi', 'Fakultas Teknologi dan Desain', '2025', 'Sekarang');

INSERT INTO pengalaman (posisi, organisasi, periode, deskripsi) VALUES
('Anggota Divisi Riset Akademik', 'HIMA Sistem Informasi', '2025 - 2026', 'Menyusun materi HTML dan CSS untuk mahasiswa baru pada program kerja AKADAY.');

INSERT INTO keahlian (nama_keahlian, tingkat) VALUES
('HTML & CSS', 'Menengah'),
('PHP & MySQL', 'Dasar'),
('Perancangan Sistem (UML)', 'Menengah');

INSERT INTO publikasi (judul, penerbit, tahun) VALUES
('Belum ada publikasi', '-', '2026');

INSERT INTO hobi (nama_hobi) VALUES ('Pemrograman'), ('Membaca'), ('Olahraga');

INSERT INTO kontak (platform, akun) VALUES
('Twitter', '@Daffa1467'), ('FB', '@daffa14'), ('Instagram', '@daffamdfr');
