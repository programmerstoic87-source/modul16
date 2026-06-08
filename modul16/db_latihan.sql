-- Jalankan di phpMyAdmin / MySQL
CREATE DATABASE IF NOT EXISTS db_latihan;
USE db_latihan;
CREATE TABLE IF NOT EXISTS tb_user (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    level    ENUM('admin','user') NOT NULL
);
