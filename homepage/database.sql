-- Import file ini lewat phpMyAdmin (localhost/phpmyadmin > tab Import)
-- Aman di-import ulang: tabel article dibuat ulang beserta 5 data awal.
CREATE DATABASE IF NOT EXISTS db_homepage;
USE db_homepage;

CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- akun: admin / 123 (password disimpan dalam bentuk hash)
INSERT IGNORE INTO user (username, password) VALUES ('admin', '$2y$10$8SYdYFUinh5rGCipdVYReuQrdPpqEG/JYqnJ68xuY4E.agUkQ9Hm.');

DROP TABLE IF EXISTS article;
CREATE TABLE article (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    isi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL DEFAULT '',
    tanggal DATETIME NOT NULL,
    username VARCHAR(50) NOT NULL DEFAULT ''
);

INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES
('Perpustakaan Kampus', 'Tempat favorit untuk membaca, mencari referensi, dan mengerjakan tugas dengan tenang.', 'https://images.unsplash.com/photo-1764728671460-34931d8261f5?auto=format&fit=crop&w=800&h=520&q=80', '2026-12-15 09:00:00', 'admin'),
('Ruang Kelas', 'Catatan harian tentang kegiatan belajar dan materi yang dipelajari di dalam kelas.', 'https://images.unsplash.com/photo-1727109369808-fbab005cca4b?auto=format&fit=crop&w=800&h=520&q=80', '2026-12-14 09:00:00', 'admin'),
('Kelompok Belajar', 'Belajar bersama teman-teman membuat materi yang sulit terasa lebih mudah dan menyenangkan.', 'https://images.unsplash.com/photo-1758270705290-62b6294dd044?auto=format&fit=crop&w=800&h=520&q=80', '2026-12-13 09:00:00', 'admin'),
('Kegiatan Kampus', 'Cerita seputar kegiatan dan acara kampus yang diikuti sepanjang semester.', 'https://images.unsplash.com/photo-1760111085279-6c4b6d831acc?auto=format&fit=crop&w=800&h=520&q=80', '2026-12-12 09:00:00', 'admin'),
('Teman Kuliah', 'Momen kebersamaan bersama teman-teman kuliah yang selalu layak untuk dikenang.', 'https://images.unsplash.com/photo-1758270705317-3ef6142d306f?auto=format&fit=crop&w=800&h=520&q=80', '2026-12-11 09:00:00', 'admin');
