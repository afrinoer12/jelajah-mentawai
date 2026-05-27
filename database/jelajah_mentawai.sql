CREATE DATABASE IF NOT EXISTS jelajah_mentawai;
USE jelajah_mentawai;

CREATE TABLE IF NOT EXISTS destinasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS paket_wisata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    durasi VARCHAR(50) NOT NULL,
    deskripsi TEXT NOT NULL,
    fasilitas TEXT NOT NULL,
    icon VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    destinasi VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    jumlah_pengunjung INT NOT NULL,
    paket VARCHAR(100) NOT NULL,
    catatan TEXT NULL,
    status ENUM('Menunggu','Diproses','Selesai','Dibatalkan') DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password)
VALUES ('admin', SHA2('admin123', 256))
ON DUPLICATE KEY UPDATE username = username;

INSERT INTO destinasi (nama, kategori, harga, deskripsi, gambar) VALUES
('Pulau Siberut', 'Budaya', 25000, 'Destinasi budaya dan alam yang terkenal dengan hutan tropis serta kehidupan masyarakat lokal Mentawai.', 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=80'),
('Spot Surfing Mentawai', 'Surfing', 50000, 'Mentawai dikenal sebagai salah satu surga surfing dengan ombak menantang untuk peselancar dunia.', 'https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=900&q=80'),
('Pantai Mapadegat', 'Pantai', 20000, 'Pantai indah dengan pasir putih dan suasana tenang, cocok untuk liburan keluarga dan menikmati sunset.', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80'),
('Pulau Awera', 'Pulau', 30000, 'Pulau kecil dengan pemandangan tropis yang cocok untuk snorkeling dan bersantai.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80'),
('Pantai Katiet', 'Adventure', 35000, 'Lokasi wisata favorit dengan panorama laut biru dan suasana petualangan.', 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=900&q=80'),
('Desa Budaya Mentawai', 'Budaya', 15000, 'Tempat mengenal tradisi, rumah adat, dan kehidupan masyarakat lokal Mentawai.', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80');

INSERT INTO paket_wisata (nama, harga, durasi, deskripsi, fasilitas, icon) VALUES
('Backpacker', 350000, '2 Hari 1 Malam', 'Paket hemat untuk kamu yang ingin menjelajah Mentawai dengan biaya terjangkau.', 'Tiket destinasi, Guide lokal, Dokumentasi sederhana', 'fa-person-walking-luggage'),
('Keluarga', 750000, '3 Hari 2 Malam', 'Paket nyaman untuk keluarga yang ingin menikmati pantai, kuliner, dan wisata santai.', 'Penginapan, Transport lokal, Tiket wisata, Guide lokal', 'fa-people-group'),
('Adventure', 1200000, '4 Hari 3 Malam', 'Paket petualangan untuk surfing, island hopping, dan eksplorasi alam Mentawai.', 'Surfing trip, Island hopping, Dokumentasi foto, Transport lokal', 'fa-water');
