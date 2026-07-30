-- Skema Database SIGAP

CREATE DATABASE IF NOT EXISTS sigap;
USE sigap;

-- Tabel Users (Siswa & Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('siswa', 'admin') NOT NULL DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pengaduan
CREATE TABLE IF NOT EXISTS pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tgl_pengaduan DATE NOT NULL,
    siswa_id INT NOT NULL,
    kategori_id INT NOT NULL,
    judul VARCHAR(255) NOT NULL,
    isi_laporan TEXT NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('0', 'proses', 'selesai', 'ditolak') NOT NULL DEFAULT '0',
    anonim BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
);

-- Tabel Tanggapan
CREATE TABLE IF NOT EXISTS tanggapan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengaduan_id INT NOT NULL,
    admin_id INT NOT NULL,
    tgl_tanggapan DATE NOT NULL,
    tanggapan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Arsip Pengaduan (untuk menyimpan laporan yang dihapus admin)
CREATE TABLE IF NOT EXISTS arsip_pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengaduan_id INT,
    siswa_id INT NOT NULL,
    judul VARCHAR(255) NOT NULL,
    alasan TEXT DEFAULT NULL,
    dibaca TINYINT(1) NOT NULL DEFAULT 0,
    tgl_arsip TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Default Admin
INSERT INTO users (nama, username, password, role) VALUES 
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); -- Password is 'password'

-- Insert Default Kategori
INSERT INTO kategori (nama_kategori) VALUES 
('Fasilitas Sekolah'),
('KBM (Kegiatan Belajar Mengajar)'),
('Keamanan & Ketertiban'),
('Lainnya');
