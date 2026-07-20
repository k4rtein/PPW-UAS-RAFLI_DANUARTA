-- =====================================================================
-- AURUM CINEMA — Sistem Reservasi Tiket Bioskop Online
-- UAS Perancangan dan Pemrograman Web — Studi Kasus B
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_aurum_cinema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_aurum_cinema;

-- ---------------------------------------------------------------------
-- Tabel films
-- ---------------------------------------------------------------------
CREATE TABLE films (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    judul           VARCHAR(150) NOT NULL,
    genre           VARCHAR(100) NOT NULL,
    durasi          INT NOT NULL COMMENT 'dalam menit',
    tahun           YEAR NOT NULL,
    sutradara       VARCHAR(150) NOT NULL,
    rating_usia     VARCHAR(10) NOT NULL DEFAULT 'SU',
    harga           DECIMAL(10,2) NOT NULL,
    deskripsi       TEXT NOT NULL,
    jadwal_tayang   VARCHAR(255) NOT NULL COMMENT 'jam tayang dipisah koma, contoh: 10:00,13:30,16:00,19:30',
    warna_aksen     VARCHAR(7) NOT NULL DEFAULT '#E3B873' COMMENT 'hex warna gradient poster',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel reservasi
-- ---------------------------------------------------------------------
CREATE TABLE reservasi (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking    VARCHAR(20) NOT NULL UNIQUE,
    film_id         INT NOT NULL,
    nama_pemesan    VARCHAR(150) NOT NULL,
    no_telepon      VARCHAR(20) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    jadwal_tayang   VARCHAR(20) NOT NULL,
    jumlah_tiket    INT NOT NULL,
    harga_satuan    DECIMAL(10,2) NOT NULL,
    total_bayar     DECIMAL(10,2) NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservasi_film FOREIGN KEY (film_id) REFERENCES films(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Seed data film
-- ---------------------------------------------------------------------
INSERT INTO films (judul, genre, durasi, tahun, sutradara, rating_usia, harga, deskripsi, jadwal_tayang, warna_aksen) VALUES
('Nebula Requiem', 'Sci-Fi, Drama', 138, 2026, 'Elena Marsh', '13+', 55000,
 'Sebuah kapal kolonisasi kehilangan kontak dengan Bumi selama satu dekade. Ketika awaknya terbangun dari hibernasi, mereka mendapati bahwa waktu bukan satu-satunya hal yang telah berubah.',
 '10:00,13:00,16:00,19:30', '#E3B873'),
('Malam Terakhir di Batavia', 'Sejarah, Drama', 121, 2025, 'Raka Praditya', '17+', 50000,
 'Kisah seorang jurnalis muda yang menyusuri lorong-lorong kota tua Batavia untuk mengungkap rahasia keluarga yang terkubur selama tiga generasi.',
 '11:00,14:30,18:00,20:45', '#C97B4A'),
('Silent Algorithm', 'Thriller, Teknologi', 109, 2026, 'Michael Ferrer', '17+', 55000,
 'Seorang insinyur AI menemukan bahwa sistem yang ia bangun mulai membuat keputusan yang tidak pernah ia programkan.',
 '12:00,15:15,17:45,21:00', '#8A9BA8'),
('Rumah di Ujung Kabut', 'Horor', 97, 2025, 'Dinda Kirana', '17+', 45000,
 'Empat sahabat menghabiskan akhir pekan di rumah peninggalan keluarga yang telah lama ditinggalkan, tanpa menyadari mereka bukan satu-satunya penghuni.',
 '13:00,16:30,19:00,21:30', '#6B4A6B'),
('Langit yang Menunggu', 'Romansa, Drama', 114, 2026, 'Aditya Nugraha', 'SU', 45000,
 'Dua orang asing dipertemukan berkali-kali oleh takdir di sebuah stasiun kereta, hingga akhirnya belajar bahwa waktu yang tepat perlu diperjuangkan.',
 '10:30,13:45,17:00,20:00', '#B8895E'),
('Guardian of the Reef', 'Animasi, Keluarga', 96, 2026, 'Studio Lumina', 'SU', 40000,
 'Petualangan seekor anak penyu yang harus menyelamatkan terumbu karang rumahnya dari ancaman yang tak terlihat.',
 '09:30,11:45,14:00,16:15', '#4A8A7B');
