CREATE DATABASE IF NOT EXISTS db_ekstrakurikuler;
USE db_ekstrakurikuler;

CREATE TABLE IF NOT EXISTS tb_user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    level ENUM('admin','user') NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS tb_ekstrakurikuler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ekstra VARCHAR(100) NOT NULL,
    pembina VARCHAR(100) NOT NULL,
    jadwal VARCHAR(50) NOT NULL,
    ruangan VARCHAR(50) NOT NULL
);

INSERT INTO tb_ekstrakurikuler (nama_ekstra, pembina, jadwal, ruangan) VALUES
('Pramuka', 'Pak Budi', 'Sabtu 08:00-10:00', 'Lapangan'),
('OSIS', 'Bu Sari', 'Jumat 15:00-17:00', 'Aula'),
('Robotik', 'Pak Andi', 'Selasa 15:30-17:30', 'Lab Komputer'),
('Basket', 'Pak Dodi', 'Rabu 16:00-18:00', 'Lapangan Basket'),
('Padus', 'Bu Rina', 'Kamis 15:00-17:00', 'Ruang Musik');
