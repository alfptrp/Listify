-- Database dan tabel untuk Listify
CREATE DATABASE IF NOT EXISTS listify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE listify;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    mata_kuliah VARCHAR(100) NOT NULL,
    tenggat DATE NOT NULL,
    status ENUM('Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai') NOT NULL DEFAULT 'Belum Dikerjakan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
