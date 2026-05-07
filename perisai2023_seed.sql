-- =============================================================
-- PERISAI 2023 — Database Setup & Mock Data
-- Compatible with DBeaver import (File > Import SQL Script)
-- =============================================================

CREATE DATABASE IF NOT EXISTS `perisa12_perisai`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `perisa12_perisai`;

-- =============================================================
-- TABLE: admin
-- =============================================================
CREATE TABLE IF NOT EXISTS `admin` (
  `id`       INT          NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name`     VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- TABLE: posters
-- =============================================================
CREATE TABLE IF NOT EXISTS `posters` (
  `id_poster`  INT          NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(200) NOT NULL,
  `desc`       TEXT         NOT NULL,
  `imgposter`  VARCHAR(255) NOT NULL,
  `total_vote` INT          NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_poster`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- TABLE: users
-- =============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`                INT          NOT NULL AUTO_INCREMENT,
  `created_at`        DATETIME     NOT NULL,
  `updated_at`        DATETIME     NOT NULL,
  `fullname`          VARCHAR(200) NOT NULL,
  `email`             VARCHAR(200) NOT NULL,
  `phone`             VARCHAR(30)  NOT NULL,
  `role_id`           TINYINT      NOT NULL DEFAULT 3,
  `instansi`          VARCHAR(200) NOT NULL,
  `status`            VARCHAR(50)  NOT NULL DEFAULT 'registered',
  `status_id`         TINYINT      NOT NULL DEFAULT 0,
  `vote_opportunity`  TINYINT      NOT NULL DEFAULT 0,
  `kode_verifikasi`   CHAR(6)      NOT NULL,
  `status_verifikasi` TINYINT      NOT NULL DEFAULT 0,
  `scanned_time`      DATETIME     NULL     DEFAULT NULL,
  `scanner_by`        INT          NULL     DEFAULT NULL,
  `status_delivery`   TINYINT      NOT NULL DEFAULT 0,
  `id_voted`          INT          NULL     DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_status`    (`status`),
  KEY `idx_users_scanner`   (`scanner_by`),
  CONSTRAINT `fk_users_scanner` FOREIGN KEY (`scanner_by`) REFERENCES `admin` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_users_poster`  FOREIGN KEY (`id_voted`)   REFERENCES `posters` (`id_poster`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================
-- SEED: admin
-- Passwords stored as plain text (matches app login logic)
-- =============================================================
INSERT INTO `admin` (`username`, `password`, `name`) VALUES
  ('admin',    'admin123',    'Administrator Utama'),
  ('panitia1', 'panitia123',  'Budi Santoso'),
  ('panitia2', 'panitia456',  'Siti Rahayu');


-- =============================================================
-- SEED: posters
-- 10 palm oil research posters
-- =============================================================
INSERT INTO `posters` (`nama`, `desc`, `imgposter`, `total_vote`) VALUES
  (
    'Dr. Ahmad Fauzi',
    'Inovasi Teknik Pemupukan Kelapa Sawit Berbasis Sensor Tanah untuk Efisiensi Nutrisi dan Peningkatan Produksi CPO. Penelitian ini menunjukkan bahwa pemupukan berbasis sensor dapat mengurangi biaya input hingga 30% sambil mempertahankan produktivitas optimal.',
    'poster_01.jpg', 12
  ),
  (
    'Prof. Dewi Kusuma',
    'Pemanfaatan Limbah Tandan Kosong Kelapa Sawit (TKKS) sebagai Bahan Baku Bioetanol Generasi Kedua: Studi Optimasi Pretreatment dan Sakarifikasi.',
    'poster_02.jpg', 8
  ),
  (
    'Dr. Hendra Wijaya',
    'Biodiesel dari Minyak Kelapa Sawit Mentah (CPO) dengan Katalis Heterogen Berbasis Zeolit: Karakteristik dan Kualitas Bahan Bakar.',
    'poster_03.jpg', 15
  ),
  (
    'Ir. Rina Apriyanti, M.Sc.',
    'Pengendalian Hayati Ganoderma boninense Penyebab Busuk Pangkal Batang Kelapa Sawit Menggunakan Trichoderma asperellum Lokal.',
    'poster_04.jpg', 5
  ),
  (
    'Dr. Yusuf Maulana',
    'Analisis Jejak Karbon Perkebunan Kelapa Sawit di Lahan Gambut: Studi Kasus Sumatera Selatan dan Kalimantan Tengah.',
    'poster_05.jpg', 20
  ),
  (
    'Dr. Nita Anggraini',
    'Pengembangan Minyak Goreng Fungsional Berbasis CPO yang Diperkaya Karotenoid: Karakterisasi Fisikokimia dan Uji Keamanan Pangan.',
    'poster_06.jpg', 9
  ),
  (
    'Prof. Agus Salim',
    'Sistem Informasi Geospasial untuk Pemantauan Lahan Kelapa Sawit Bersertifikat RSPO: Integrasi Data Satelit Sentinel-2 dan Ground Truth.',
    'poster_07.jpg', 11
  ),
  (
    'Dr. Lestari Handayani',
    'Komposit Polimer Biodegradable Berbasis Selulosa Serat Mesokarp Kelapa Sawit: Sintesis, Karakterisasi dan Aplikasi Kemasan Ramah Lingkungan.',
    'poster_08.jpg', 7
  ),
  (
    'Ir. Bambang Purnomo, Ph.D.',
    'Model Ekonomi Kemitraan Petani Plasma dan Inti Sawit: Evaluasi Keberhasilan dan Rekomendasi Kebijakan untuk Peningkatan Kesejahteraan Petani.',
    'poster_09.jpg', 3
  ),
  (
    'Dr. Fitri Handayani',
    'Produksi Biosurfaktan dari Minyak Kelapa Sawit oleh Bacillus subtilis: Optimasi Fermentasi dan Aplikasi pada Industri Kosmetik.',
    'poster_10.jpg', 6
  );


-- =============================================================
-- SEED: users  (30 participants in various lifecycle states)
--
-- States represented:
--   A. Registered, email NOT verified, no vote           (IDs 1–5)
--   B. Registered, email verified, vote_opportunity=1    (IDs 6–10)
--   C. Registered, email verified, already voted         (IDs 11–15)
--   D. Scanned at event, email verified, voted           (IDs 16–22)
--   E. Scanned at event, certificate delivered           (IDs 23–28)
--   F. Scanned, verified, not yet voted                  (IDs 29–30)
-- =============================================================

-- ── A. Registered + unverified email ───────────────────────
INSERT INTO `users`
  (`created_at`, `updated_at`, `fullname`, `email`, `phone`, `role_id`, `instansi`, `status`, `status_id`, `vote_opportunity`, `kode_verifikasi`, `status_verifikasi`, `scanned_time`, `scanner_by`, `status_delivery`, `id_voted`)
VALUES
  ('2023-10-10 08:12:00', '2023-10-10 08:12:00', 'Andi Prasetyo',        'andi.prasetyo@gmail.com',       '081234567890', 3, 'Universitas Indonesia',              'registered', 0, 0, '472819', 0, NULL, NULL, 0, NULL),
  ('2023-10-11 09:05:33', '2023-10-11 09:05:33', 'Bela Saraswati',       'bela.saraswati@yahoo.com',      '082198765432', 3, 'Institut Pertanian Bogor',           'registered', 0, 0, '384920', 0, NULL, NULL, 0, NULL),
  ('2023-10-12 10:44:17', '2023-10-12 10:44:17', 'Cahyo Nugroho',        'cahyo.nugroho@gmail.com',       '083112345678', 3, 'Universitas Gadjah Mada',            'registered', 0, 0, '591047', 0, NULL, NULL, 0, NULL),
  ('2023-10-13 11:30:45', '2023-10-13 11:30:45', 'Diana Kusumawati',     'diana.kusuma@hotmail.com',      '085678901234', 3, 'PT Sinar Mas Agro Resources',        'registered', 0, 0, '203847', 0, NULL, NULL, 0, NULL),
  ('2023-10-14 14:22:00', '2023-10-14 14:22:00', 'Eko Budiyanto',        'eko.budi@gmail.com',            '087890123456', 3, 'Balai Penelitian Tanaman Industri',  'registered', 0, 0, '748293', 0, NULL, NULL, 0, NULL),

-- ── B. Registered + verified + can vote ────────────────────
  ('2023-10-15 08:00:00', '2023-10-15 08:15:00', 'Farah Amelia',         'farah.amelia@gmail.com',        '081345678901', 3, 'Universitas Hasanuddin',             'registered', 0, 1, '112233', 1, NULL, NULL, 0, NULL),
  ('2023-10-15 09:10:00', '2023-10-15 09:20:00', 'Gilang Ramadhan',      'gilang.rama@gmail.com',         '082456789012', 3, 'BPDPKS',                             'registered', 0, 1, '445566', 1, NULL, NULL, 0, NULL),
  ('2023-10-16 10:05:00', '2023-10-16 10:18:00', 'Hesti Wulandari',      'hesti.wulandari@gmail.com',     '083567890123', 3, 'Kementerian Pertanian RI',           'registered', 0, 1, '778899', 1, NULL, NULL, 0, NULL),
  ('2023-10-16 11:30:00', '2023-10-16 11:45:00', 'Irfan Hakim',          'irfan.hakim@outlook.com',       '085678901235', 3, 'PT Astra Agro Lestari',              'registered', 0, 1, '321654', 1, NULL, NULL, 0, NULL),
  ('2023-10-17 13:00:00', '2023-10-17 13:12:00', 'Juliana Putri',        'juliana.putri@gmail.com',       '086789012346', 3, 'Pusat Penelitian Kelapa Sawit PPKS', 'registered', 0, 1, '987456', 1, NULL, NULL, 0, NULL),

-- ── C. Registered + verified + already voted ───────────────
  ('2023-10-17 14:00:00', '2023-10-20 10:00:00', 'Kevin Aditya',         'kevin.aditya@gmail.com',        '087890123457', 3, 'Universitas Riau',                   'registered', 0, 0, '654321', 1, NULL, NULL, 0, 3),
  ('2023-10-18 08:30:00', '2023-10-20 11:00:00', 'Laila Nurhayati',      'laila.nurhayati@gmail.com',     '081901234568', 3, 'Institut Teknologi Bandung',         'registered', 0, 0, '135790', 1, NULL, NULL, 0, 5),
  ('2023-10-18 09:45:00', '2023-10-21 09:00:00', 'Muhamad Rizal',        'm.rizal@gmail.com',             '082012345679', 3, 'Dinas Perkebunan Kalimantan Timur',  'registered', 0, 0, '246813', 1, NULL, NULL, 0, 1),
  ('2023-10-19 10:00:00', '2023-10-21 10:30:00', 'Nadia Fitriana',       'nadia.fitri@gmail.com',         '083123456780', 3, 'PT Wilmar International',            'registered', 0, 0, '369258', 1, NULL, NULL, 0, 7),
  ('2023-10-19 11:15:00', '2023-10-21 11:00:00', 'Oscar Firmansyah',     'oscar.firma@yahoo.com',         '085234567891', 3, 'Universitas Tanjungpura',            'registered', 0, 0, '147258', 1, NULL, NULL, 0, 2),

-- ── D. Scanned at event + verified + voted ─────────────────
  ('2023-10-20 07:50:00', '2023-10-25 09:15:00', 'Putri Ramadhani',      'putri.ramadhani@gmail.com',     '086345678902', 3, 'Universitas Lampung',                'scanned',    1, 0, '258147', 1, '2023-10-25 09:15:00', 1, 0, 3),
  ('2023-10-20 08:00:00', '2023-10-25 09:22:00', 'Qorry Auliya',         'qorry.auliya@gmail.com',        '087456789013', 3, 'PT Musim Mas',                       'scanned',    1, 0, '369147', 1, '2023-10-25 09:22:00', 1, 0, 5),
  ('2023-10-20 08:10:00', '2023-10-25 09:35:00', 'Rizki Maulana',        'rizki.maulana@gmail.com',       '088567890124', 3, 'BPDPKS',                             'scanned',    1, 0, '741852', 1, '2023-10-25 09:35:00', 2, 0, 1),
  ('2023-10-20 08:20:00', '2023-10-25 09:48:00', 'Sari Indrayani',       'sari.indra@gmail.com',          '081678901235', 3, 'IPB University',                     'scanned',    1, 0, '852963', 1, '2023-10-25 09:48:00', 2, 0, 7),
  ('2023-10-21 09:00:00', '2023-10-25 10:05:00', 'Teguh Prabowo',        'teguh.prabowo@gmail.com',       '082789012346', 3, 'Kementerian Perindustrian RI',        'scanned',    1, 0, '963741', 1, '2023-10-25 10:05:00', 1, 0, 10),
  ('2023-10-21 09:15:00', '2023-10-26 08:30:00', 'Uswatun Hasanah',      'uswatun.hasanah@gmail.com',     '083890123457', 3, 'Universitas Syiah Kuala',            'scanned',    1, 0, '159357', 1, '2023-10-26 08:30:00', 2, 0, 4),
  ('2023-10-21 09:30:00', '2023-10-26 08:45:00', 'Vira Andriyani',       'vira.andriyani@gmail.com',      '085901234568', 3, 'PT Sampoerna Agro',                  'scanned',    1, 0, '753951', 1, '2023-10-26 08:45:00', 1, 0, 6),

-- ── E. Scanned + certificate delivered ─────────────────────
  ('2023-10-15 07:30:00', '2023-10-26 09:00:00', 'Wahyu Ningsih',        'wahyu.ningsih@gmail.com',       '086012345679', 3, 'Universitas Bengkulu',               'scanned',    1, 0, '852741', 1, '2023-10-25 09:00:00', 1, 1, 3),
  ('2023-10-15 08:00:00', '2023-10-26 09:15:00', 'Xander Kusuma',        'xander.kusuma@gmail.com',       '087123456780', 3, 'Dinas Perkebunan Sumatera Selatan',  'scanned',    1, 0, '963852', 1, '2023-10-25 09:15:00', 2, 1, 5),
  ('2023-10-16 07:45:00', '2023-10-26 09:30:00', 'Yasmin Putri',         'yasmin.putri@gmail.com',        '088234567891', 3, 'PT Smart Tbk',                       'scanned',    1, 0, '147963', 1, '2023-10-25 09:30:00', 1, 1, 8),
  ('2023-10-16 08:00:00', '2023-10-26 09:45:00', 'Zara Aulia',           'zara.aulia@gmail.com',          '081345678902', 3, 'Institut Teknologi Surabaya',         'scanned',    1, 0, '258369', 1, '2023-10-26 08:00:00', 2, 1, 2),
  ('2023-10-17 08:15:00', '2023-10-26 10:00:00', 'Arif Wicaksono',       'arif.wicaksono@gmail.com',      '082456789013', 3, 'Pusat Litbang Perkebunan',           'scanned',    1, 0, '741369', 1, '2023-10-26 08:15:00', 1, 1, 9),
  ('2023-10-17 08:30:00', '2023-10-26 10:15:00', 'Baiq Nurmala',         'baiq.nurmala@gmail.com',        '083567890124', 3, 'Universitas Mataram',                'scanned',    1, 0, '369741', 1, '2023-10-26 08:30:00', 2, 1, 1),

-- ── F. Scanned + verified + not yet voted ──────────────────
  ('2023-10-22 10:00:00', '2023-10-25 11:00:00', 'Chandra Setiawan',     'chandra.seti@gmail.com',        '084678901235', 3, 'Universitas Jambi',                  'scanned',    1, 1, '482013', 1, '2023-10-25 11:00:00', 2, 0, NULL),
  ('2023-10-22 11:00:00', '2023-10-25 11:30:00', 'Dina Mardiana',        'dina.mardiana@gmail.com',       '085789012346', 3, 'Badan Standarisasi Nasional',        'scanned',    1, 1, '509362', 1, '2023-10-25 11:30:00', 1, 0, NULL);


-- =============================================================
-- Summary view (optional helper — run to verify data)
-- =============================================================
-- SELECT
--   (SELECT COUNT(*) FROM users)                          AS total_users,
--   (SELECT COUNT(*) FROM users WHERE status_id = 1)     AS total_scanned,
--   (SELECT COUNT(*) FROM users WHERE status_verifikasi = 1) AS total_verified,
--   (SELECT COUNT(*) FROM users WHERE id_voted IS NOT NULL)  AS total_voted,
--   (SELECT COUNT(*) FROM users WHERE status_delivery = 1)   AS total_cert_sent,
--   (SELECT COUNT(*) FROM admin)                          AS total_admins,
--   (SELECT COUNT(*) FROM posters)                        AS total_posters;
