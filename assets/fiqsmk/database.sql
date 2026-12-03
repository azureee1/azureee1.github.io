-- ============================================================================
-- Database: smk_bangun_nusa_bangsa
-- Deskripsi: Skema database dan data contoh untuk Website Profil
--            SMK Bangun Nusa Bangsa
-- Kompatibel dengan: MySQL 5.7+ / MariaDB 10.4+ (XAMPP / phpMyAdmin)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `smk_bangun_nusa_bangsa`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `smk_bangun_nusa_bangsa`;

-- ----------------------------------------------------------------------------
-- 1. Tabel admins
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `role` ENUM('superadmin', 'editor') NOT NULL DEFAULT 'editor',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel school_profiles
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `school_profiles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `school_name` VARCHAR(150) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `npsn` VARCHAR(30) DEFAULT NULL,
  `accreditation` VARCHAR(50) DEFAULT NULL,
  `founded_year` YEAR DEFAULT NULL,
  `history` TEXT NOT NULL,
  `vision` TEXT NOT NULL,
  `mission` TEXT NOT NULL,
  `principal_name` VARCHAR(120) NOT NULL,
  `principal_title` VARCHAR(120) NOT NULL DEFAULT 'Kepala Sekolah',
  `principal_message` TEXT NOT NULL,
  `principal_photo` VARCHAR(255) DEFAULT 'assets/images/placeholders/kepala-sekolah.svg',
  `facilities_json` JSON DEFAULT NULL,
  `teachers_json` JSON DEFAULT NULL,
  `address` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `whatsapp` VARCHAR(40) DEFAULT NULL,
  `map_embed` TEXT DEFAULT NULL,
  `facebook_url` VARCHAR(255) DEFAULT NULL,
  `instagram_url` VARCHAR(255) DEFAULT NULL,
  `youtube_url` VARCHAR(255) DEFAULT NULL,
  `tiktok_url` VARCHAR(255) DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel majors (Jurusan: TKJ, AK, TKR)
-- Catatan: Kepanjangan AK saat ini diset "Akuntansi" dan dapat diubah dengan mudah
--          melalui panel Admin -> Jurusan atau langsung di tabel ini.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `majors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(15) NOT NULL,
  `slug` VARCHAR(60) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `short_note` VARCHAR(255) DEFAULT NULL COMMENT 'Catatan internal atau keterangan tambahan nama jurusan',
  `summary` VARCHAR(300) NOT NULL,
  `description` TEXT NOT NULL,
  `competencies` TEXT NOT NULL COMMENT 'Daftar kompetensi dipisahkan baris baru',
  `facilities` TEXT NOT NULL COMMENT 'Daftar fasilitas/lab dipisahkan baris baru',
  `student_projects` TEXT NOT NULL COMMENT 'Daftar kegiatan/proyek siswa dipisahkan baris baru',
  `career_prospects` TEXT NOT NULL COMMENT 'Daftar prospek karier dipisahkan baris baru',
  `image` VARCHAR(255) DEFAULT NULL,
  `icon` VARCHAR(50) DEFAULT 'academic',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_majors_code` (`code`),
  UNIQUE KEY `uq_majors_slug` (`slug`),
  KEY `idx_majors_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel news (Berita)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED DEFAULT NULL,
  `major_id` INT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `category` VARCHAR(60) NOT NULL DEFAULT 'Kegiatan Sekolah',
  `excerpt` VARCHAR(350) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `published_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_news_slug` (`slug`),
  KEY `idx_news_category` (`category`),
  KEY `idx_news_published` (`is_published`, `published_at`),
  KEY `idx_news_admin` (`admin_id`),
  KEY `idx_news_major` (`major_id`),
  CONSTRAINT `fk_news_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_news_major` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel announcements (Pengumuman)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `content` TEXT NOT NULL,
  `priority` ENUM('normal', 'penting', 'mendesak') NOT NULL DEFAULT 'normal',
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_announcements_active` (`is_active`, `priority`),
  KEY `idx_announcements_dates` (`start_date`, `end_date`),
  CONSTRAINT `fk_announcements_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabel gallery (Galeri Foto Kegiatan)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `major_id` INT UNSIGNED DEFAULT NULL,
  `admin_id` INT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(160) NOT NULL,
  `category` VARCHAR(60) NOT NULL DEFAULT 'Kegiatan Sekolah',
  `description` VARCHAR(300) DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `taken_at` DATE DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_category` (`category`),
  KEY `idx_gallery_featured` (`is_featured`),
  KEY `idx_gallery_major` (`major_id`),
  CONSTRAINT `fk_gallery_major` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_gallery_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel ppdb_info (Informasi Penerimaan Peserta Didik Baru)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ppdb_info` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `academic_year` VARCHAR(30) NOT NULL,
  `is_open` TINYINT(1) NOT NULL DEFAULT 1,
  `hero_title` VARCHAR(180) NOT NULL,
  `description` TEXT NOT NULL,
  `steps_json` JSON NOT NULL,
  `requirements_json` JSON NOT NULL,
  `schedule_json` JSON NOT NULL,
  `contact_person` VARCHAR(150) DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel registrations (Data Pendaftar PPDB)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `major_id` INT UNSIGNED NOT NULL,
  `registration_number` VARCHAR(30) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `nisn` VARCHAR(20) NOT NULL,
  `gender` ENUM('L', 'P') NOT NULL,
  `birth_place` VARCHAR(80) NOT NULL,
  `birth_date` DATE NOT NULL,
  `previous_school` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `parent_name` VARCHAR(120) NOT NULL,
  `parent_phone` VARCHAR(30) NOT NULL,
  `address` TEXT NOT NULL,
  `status` ENUM('menunggu', 'diverifikasi', 'diterima', 'ditolak') NOT NULL DEFAULT 'menunggu',
  `notes` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_registrations_number` (`registration_number`),
  KEY `idx_registrations_nisn` (`nisn`),
  KEY `idx_registrations_status` (`status`),
  KEY `idx_registrations_major` (`major_id`),
  CONSTRAINT `fk_registrations_major` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Tabel contact_messages (Pesan dari Formulir Kontak)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(160) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_is_read` (`is_read`),
  KEY `idx_contact_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DATA CONTOH (REALISTIS & MUDAH DIGANTI)
-- Catatan: Semua data di bawah adalah data contoh/placeholder.
-- ============================================================================

-- Admin contoh:
-- Username : admin
-- Password : Admin@BNB2026 (segera ganti setelah login pertama kali)
INSERT INTO `admins` (`id`, `username`, `password_hash`, `full_name`, `email`, `role`) VALUES
(1, 'admin', '$2y$10$dob8O2/xs4v2Ujjy2nMoBenDtUYWJB7bnNDIaAw3tpKEsDneQJLH6', 'Administrator Sekolah', 'admin@smkbangunnusabangsa.sch.id', 'superadmin');

-- Profil Sekolah contoh
INSERT INTO `school_profiles` (
  `id`, `school_name`, `tagline`, `npsn`, `accreditation`, `founded_year`,
  `history`, `vision`, `mission`,
  `principal_name`, `principal_title`, `principal_message`, `principal_photo`,
  `facilities_json`, `teachers_json`,
  `address`, `phone`, `email`, `whatsapp`, `map_embed`,
  `facebook_url`, `instagram_url`, `youtube_url`, `tiktok_url`
) VALUES (
  1,
  'SMK Bangun Nusa Bangsa',
  'Unggul dalam Keterampilan, Berkarakter, dan Siap Kerja di Era Industri',
  '20299999 (Contoh)',
  'Terakreditasi A (Contoh)',
  2008,
  'SMK Bangun Nusa Bangsa didirikan pada tahun 2008 sebagai wujud komitmen untuk menghadirkan pendidikan kejuruan yang relevan dengan kebutuhan dunia usaha dan dunia industri (DUDI). Berawal dari dua rombongan belajar, sekolah ini terus berkembang dengan melengkapi fasilitas laboratorium praktik, menjalin kemitraan industri, serta membina peserta didik agar memiliki kompetensi teknis dan etos kerja yang unggul.',
  'Menjadi Sekolah Menengah Kejuruan yang unggul, berkarakter, adaptif terhadap perkembangan teknologi, serta mampu mencetak lulusan yang siap kerja, berwirausaha, dan melanjutkan pendidikan tinggi.',
  '1. Menyelenggarakan pembelajaran berbasis kompetensi dan praktik industri yang berkualitas.\n2. Membentuk karakter peserta didik yang disiplin, jujur, bertanggung jawab, dan berakhlak mulia.\n3. Mengembangkan kemitraan strategis dengan dunia usaha dan dunia industri untuk praktik kerja lapangan dan penyaluran lulusan.\n4. Mendorong budaya inovasi, literasi digital, dan jiwa kewirausahaan di lingkungan sekolah.',
  'Drs. H. Ahmad Fauzan, M.Pd. (Contoh)',
  'Kepala SMK Bangun Nusa Bangsa',
  'Assalamu''alaikum warahmatullahi wabarakatuh. Selamat datang di website resmi SMK Bangun Nusa Bangsa. Melalui media informasi ini, kami berkomitmen menghadirkan transparansi informasi akademik, prestasi siswa, kegiatan jurusan, serta layanan Penerimaan Peserta Didik Baru (PPDB) secara cepat dan mudah diakses.\n\nKami percaya bahwa pendidikan kejuruan tidak hanya membekali siswa dengan keterampilan teknis di bengkel dan laboratorium, tetapi juga menanamkan integritas, semangat kolaborasi, dan kesiapan menghadapi tantangan masa depan.',
  'assets/images/placeholders/kepala-sekolah.svg',
  JSON_ARRAY(
    JSON_OBJECT('name', 'Laboratorium Komputer & Jaringan', 'desc', 'Dilengkapi perangkat komputer praktik, router, switch manageable, dan akses internet berkecepatan tinggi.'),
    JSON_OBJECT('name', 'Laboratorium Akuntansi & Simulasi Bisnis', 'desc', 'Ruang praktik pembukuan manual dan komputerisasi akuntansi dengan perangkat lunak keuangan.'),
    JSON_OBJECT('name', 'Bengkel Teknik Kendaraan Ringan', 'desc', 'Area praktik otomotif dengan unit mesin, peralatan servis berkala, sistem kelistrikan, dan scanner diagnostik.'),
    JSON_OBJECT('name', 'Perpustakaan Digital & Ruang Baca', 'desc', 'Koleksi buku pelajaran, referensi kejuruan, serta akses e-book dan area belajar yang nyaman.'),
    JSON_OBJECT('name', 'Ruang Kelas Multimedia', 'desc', 'Ruang belajar berventilasi baik yang dilengkapi proyektor dan perangkat presentasi interaktif.'),
    JSON_OBJECT('name', 'Lapangan Olahraga & Area Kegiatan Siswa', 'desc', 'Sarana kegiatan upacara, olahraga, dan pengembangan bakat ekstrakurikuler siswa.')
  ),
  JSON_ARRAY(
    JSON_OBJECT('name', 'Drs. H. Ahmad Fauzan, M.Pd.', 'role', 'Kepala Sekolah', 'subject', 'Manajemen Pendidikan'),
    JSON_OBJECT('name', 'Budi Santoso, S.Kom.', 'role', 'Ketua Kompetensi Keahlian TKJ', 'subject', 'Administrasi Infrastruktur Jaringan'),
    JSON_OBJECT('name', 'Siti Rahmawati, S.E., M.Ak.', 'role', 'Ketua Kompetensi Keahlian AK', 'subject', 'Akuntansi Keuangan & Perpajakan'),
    JSON_OBJECT('name', 'Hendra Wijaya, S.T.', 'role', 'Ketua Kompetensi Keahlian TKR', 'subject', 'Pemeliharaan Mesin & Kelistrikan Otomotif'),
    JSON_OBJECT('name', 'Dewi Lestari, S.Pd.', 'role', 'Waka Kurikulum', 'subject', 'Bahasa Indonesia'),
    JSON_OBJECT('name', 'Rizki Pratama, S.Pd.', 'role', 'Waka Kesiswaan', 'subject', 'Pendidikan Jasmani & Olahraga')
  ),
  'Jl. Pendidikan Raya No. 45, Kec. Harapan Jaya, Kota Mandiri 17124 (Alamat Contoh)',
  '(021) 555-0192',
  'info@smkbangunnusabangsa.sch.id',
  '0812-3456-7890',
  '',
  'https://facebook.com',
  'https://instagram.com',
  'https://youtube.com',
  'https://tiktok.com'
);

-- Jurusan: TKJ, AK, TKR
INSERT INTO `majors` (
  `id`, `code`, `slug`, `name`, `short_note`, `summary`, `description`,
  `competencies`, `facilities`, `student_projects`, `career_prospects`, `image`, `icon`, `is_active`
) VALUES
(
  1,
  'TKJ',
  'tkj',
  'Teknik Komputer dan Jaringan',
  'Kompetensi Keahlian TKJ',
  'Mempelajari perakitan komputer, instalasi sistem operasi, administrasi jaringan lokal maupun luas (LAN/WAN), serta keamanan dan layanan server.',
  'Jurusan Teknik Komputer dan Jaringan (TKJ) di SMK Bangun Nusa Bangsa membekali peserta didik dengan kemampuan merancang, membangun, mengelola, dan mengamankan infrastruktur jaringan komputer. Siswa dilatih melalui praktik langsung menggunakan perangkat jaringan industri serta simulasi server agar siap bekerja sebagai teknisi jaringan maupun pengelola sistem IT.',
  'Perakitan, perawatan, dan perbaikan perangkat keras komputer\nInstalasi sistem operasi desktop dan server (Windows & Linux)\nPerancangan dan konfigurasi jaringan LAN, WLAN, dan routing MikroTik/Cisco\nAdministrasi layanan server (DNS, Web Server, DHCP, Mail, dan Firewall)\nKeamanan jaringan dasar dan pemecahan masalah (troubleshooting) konektivitas',
  'Laboratorium Perakitan & Troubleshooting PC\nLaboratorium Jaringan Komputer (Router, Switch Manageable, Access Point)\nRak Server Praktik & Perangkat Fiber Optik Dasar\nKoneksi Internet Khusus Praktik Laboratorium',
  'Membangun jaringan hotspot dan manajemen bandwidth untuk simulasi kantor\nInstalasi kabel fiber optik dan konfigurasi VLAN antar laboratorium\nPengembangan server lokal untuk sistem informasi ujian berbasis komputer\nLayanan perbaikan komputer dan jaringan bagi warga sekolah',
  'Teknisi Jaringan Komputer (Network Technician)\nAdministrator Jaringan & Sistem (Network/SysAdmin Junior)\nIT Support & Helpdesk Perusahaan\nTeknisi Fiber Optik & Infrastruktur ISP\nWirausaha Jasa Servis Komputer & Instalasi Jaringan',
  'assets/images/placeholders/jurusan-tkj.svg',
  'network',
  1
),
(
  2,
  'AK',
  'ak',
  'Akuntansi',
  'Kepanjangan diset "Akuntansi" (mudah diubah di Admin -> Jurusan jika kepanjangan resmi sekolah berbeda, misalnya Akuntansi dan Keuangan Lembaga)',
  'Mempelajari pencatatan transaksi keuangan, penyusunan laporan keuangan perusahaan jasa/dagang, perpajakan dasar, dan aplikasi komputer akuntansi.',
  'Jurusan Akuntansi (AK) di SMK Bangun Nusa Bangsa mempersiapkan peserta didik menjadi tenaga administrasi keuangan dan akuntansi yang teliti, jujur, dan menguasai teknologi pembukuan modern. Pembelajaran memadukan pemahaman siklus akuntansi manual dengan penggunaan perangkat lunak akuntansi serta pengelolaan administrasi perpajakan.',
  'Siklus akuntansi perusahaan jasa, dagang, dan manufaktur\nPengolahan data transaksi dengan aplikasi komputer akuntansi & spreadsheet\nPenyusunan laporan laba rugi, neraca, dan arus kas\nAdministrasi kas kecil, perbankan dasar, dan pengelolaan dokumen transaksi\nPerhitungan dan pelaporan administrasi perpajakan dasar',
  'Laboratorium Komputer Akuntansi dengan Software Pembukuan\nRuang Simulasi Bank Mini & Pelayanan Kasir\nPerangkat Lunak Pengolah Angka & Aplikasi Perkantoran\nModul Kasus Transaksi Keuangan Dunia Usaha',
  'Simulasi pembukuan koperasi siswa dan unit usaha sekolah\nPraktik penyusunan laporan keuangan berbasis spreadsheet dan software akuntansi\nPelatihan pengisian SPT pajak tahunan simulasi\nLomba Cerdas Cermat Akuntansi tingkat pelajar',
  'Staf Akuntansi & Pembukuan (Accounting Staff)\nStaf Administrasi Keuangan & Kasir\nAsisten Auditor & Konsultan Pajak Junior\nTeller / Customer Service Perbankan\nWirausaha Jasa Pembukuan UMKM',
  'assets/images/placeholders/jurusan-ak.svg',
  'calculator',
  1
),
(
  3,
  'TKR',
  'tkr',
  'Teknik Kendaraan Ringan',
  'Kompetensi Keahlian TKR',
  'Mempelajari perawatan, perbaikan, dan diagnosa sistem mesin, sasis, pemindah tenaga, serta kelistrikan kendaraan ringan berstandar bengkel.',
  'Jurusan Teknik Kendaraan Ringan (TKR) di SMK Bangun Nusa Bangsa melatih siswa menjadi mekanik otomotif yang terampil, disiplin terhadap keselamatan kerja (K3), dan mampu menangani teknologi kendaraan modern. Siswa melaksanakan praktik rutin di bengkel sekolah dengan pendampingan guru produktif berpengalaman.',
  'Pemeliharaan dan servis berkala mesin kendaraan ringan (bensin & diesel)\nPerawatan sistem sasis, suspensi, rem, dan kemudi\nPerawatan sistem pemindah tenaga (kopling, transmisi manual & otomatis)\nDiagnosa dan perbaikan sistem kelistrikan bodi serta pengapian/injeksi\nPenggunaan alat ukur presisi dan scanner diagnostik ECU',
  'Bengkel Praktik Otomotif Standar K3\nUnit Engine Stand & Kendaraan Praktik\nPeralatan Tune-Up, Scanner Diagnostik EFI, dan Kompresor\nAlat Angkat Kendaraan & Peralatan Spooring-Balancing Dasar',
  'Program servis berkala kendaraan guru dan masyarakat sekitar\nPembongkaran dan perakitan ulang (overhaul) mesin praktik\nPerakitan rangkaian kelistrikan bodi kendaraan pada papan trainer\nUji emisi dan pengecekan sistem injeksi bahan bakar',
  'Mekanik Bengkel Resmi & Umum Kendaraan Ringan\nTeknisi Servis Berkala & Diagnostik Otomotif\nQuality Control & Perakitan di Industri Otomotif\nService Advisor Bengkel\nWirausaha Bengkel Servis & Suku Cadang Kendaraan',
  'assets/images/placeholders/jurusan-tkr.svg',
  'wrench',
  1
);

-- Berita contoh
INSERT INTO `news` (`id`, `admin_id`, `major_id`, `title`, `slug`, `category`, `excerpt`, `content`, `image`, `is_published`, `published_at`) VALUES
(
  1, 1, NULL,
  'Pembukaan Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027',
  'pembukaan-ppdb-tahun-ajaran-2026-2027',
  'PPDB',
  'SMK Bangun Nusa Bangsa resmi membuka pendaftaran siswa baru untuk jurusan TKJ, Akuntansi, dan TKR melalui jalur daring dan luring.',
  'SMK Bangun Nusa Bangsa membuka Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 bagi lulusan SMP/MTs sederajat.\n\nCalon peserta didik dapat memilih salah satu dari tiga kompetensi keahlian unggulan yaitu Teknik Komputer dan Jaringan (TKJ), Akuntansi (AK), dan Teknik Kendaraan Ringan (TKR). Pendaftaran dapat dilakukan secara online melalui menu PPDB di website ini atau datang langsung ke sekretariat PPDB di kampus sekolah pada jam kerja.\n\nSegera lengkapi berkas persyaratan dan ikuti jadwal seleksi sesuai gelombang yang tersedia.',
  'assets/images/placeholders/berita-1.svg',
  1,
  '2026-05-10 09:00:00'
),
(
  2, 1, 1,
  'Siswa TKJ Laksanakan Uji Kompetensi Keahlian Berbasis Infrastruktur Jaringan',
  'siswa-tkj-laksanakan-uji-kompetensi-keahlian',
  'Prestasi & Akademik',
  'Peserta didik kelas XII TKJ mengikuti Uji Kompetensi Keahlian (UKK) dengan skenario konfigurasi router, VLAN, dan keamanan jaringan.',
  'Sebanyak dua kelas peserta didik jurusan Teknik Komputer dan Jaringan (TKJ) telah menyelesaikan rangkaian Uji Kompetensi Keahlian (UKK) di Laboratorium Jaringan SMK Bangun Nusa Bangsa.\n\nDalam ujian praktik ini, siswa ditantang merancang topologi jaringan, melakukan crimping kabel UTP, mengonfigurasi router dan firewall, serta menguji konektivitas antar klien dengan standar industri. Penilaian turut melibatkan penguji eksternal dari mitra industri teknologi informasi.',
  'assets/images/placeholders/berita-2.svg',
  1,
  '2026-04-22 13:30:00'
),
(
  3, 1, 3,
  'Bakti Sosial Servis Ringan Kendaraan Bersama Jurusan TKR',
  'bakti-sosial-servis-ringan-jurusan-tkr',
  'Kegiatan Sekolah',
  'Jurusan Teknik Kendaraan Ringan menggelar layanan pengecekan dan servis ringan kendaraan sebagai bagian dari pembelajaran berbasis proyek.',
  'Sebagai bagian dari pembelajaran berbasis proyek (Project-Based Learning), siswa jurusan Teknik Kendaraan Ringan (TKR) mengadakan kegiatan servis ringan kendaraan di area bengkel sekolah.\n\nKegiatan ini melatih siswa untuk berinteraksi langsung dengan pemilik kendaraan, melakukan pemeriksaan rem, oli, busi, dan kelistrikan secara sistematis di bawah pengawasan guru pembimbing.',
  'assets/images/placeholders/berita-3.svg',
  1,
  '2026-03-18 10:15:00'
);

-- Pengumuman contoh
INSERT INTO `announcements` (`id`, `admin_id`, `title`, `content`, `priority`, `start_date`, `end_date`, `is_active`) VALUES
(
  1, 1,
  'Jadwal Pengambilan Formulir dan Verifikasi Berkas PPDB Gelombang 1',
  'Calon peserta didik yang telah mendaftar secara online diharapkan membawa fotokopi rapor, Kartu Keluarga, dan Akta Kelahiran ke ruang sekretariat PPDB setiap hari Senin–Jumat pukul 08.00–14.00 WIB.',
  'penting',
  '2026-05-01',
  '2026-07-15',
  1
),
(
  2, 1,
  'Persiapan Praktik Kerja Lapangan (PKL) Kelas XI',
  'Seluruh siswa kelas XI dari jurusan TKJ, AK, dan TKR wajib mengikuti pembekalan PKL pada hari Senin mendatang di aula sekolah dengan mengenakan seragam praktik masing-masing.',
  'normal',
  '2026-05-05',
  '2026-06-30',
  1
);

-- Galeri contoh
INSERT INTO `gallery` (`id`, `major_id`, `admin_id`, `title`, `category`, `description`, `image_path`, `taken_at`, `is_featured`) VALUES
(1, 1, 1, 'Praktik Konfigurasi Jaringan Router di Lab TKJ', 'TKJ', 'Siswa TKJ melakukan konfigurasi perangkat jaringan dan pengujian konektivitas.', 'assets/images/placeholders/galeri-1.svg', '2026-04-15', 1),
(2, 2, 1, 'Simulasi Pembukuan & Komputer Akuntansi', 'AK', 'Pembelajaran penyusunan laporan keuangan menggunakan aplikasi akuntansi.', 'assets/images/placeholders/galeri-2.svg', '2026-04-12', 1),
(3, 3, 1, 'Praktik Tune-Up Mesin di Bengkel TKR', 'TKR', 'Siswa TKR memeriksa komponen mesin dan sistem kelistrikan kendaraan ringan.', 'assets/images/placeholders/galeri-3.svg', '2026-04-08', 1),
(4, NULL, 1, 'Upacara Bendera & Pembinaan Karakter Senin Pagi', 'Kegiatan Sekolah', 'Pembiasaan kedisiplinan peserta didik di lapangan utama sekolah.', 'assets/images/placeholders/galeri-4.svg', '2026-04-01', 1),
(5, 1, 1, 'Perakitan Komputer & Instalasi Sistem Operasi', 'TKJ', 'Kegiatan praktik merakit unit PC dan troubleshooting perangkat keras.', 'assets/images/placeholders/galeri-5.svg', '2026-03-25', 0),
(6, NULL, 1, 'Kunjungan Industri dan Penandatanganan Kemitraan', 'Kegiatan Sekolah', 'Peningkatan sinergi antara sekolah dengan mitra dunia usaha dan industri.', 'assets/images/placeholders/galeri-6.svg', '2026-03-10', 1);

-- Informasi PPDB contoh
INSERT INTO `ppdb_info` (
  `id`, `academic_year`, `is_open`, `hero_title`, `description`,
  `steps_json`, `requirements_json`, `schedule_json`, `contact_person`
) VALUES (
  1,
  '2026/2027',
  1,
  'Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027',
  'SMK Bangun Nusa Bangsa mengundang putra-putri terbaik lulusan SMP/MTs sederajat untuk bergabung dan mengembangkan potensi keahlian di jurusan TKJ, Akuntansi, dan Teknik Kendaraan Ringan.',
  JSON_ARRAY(
    JSON_OBJECT('step', '1. Pengisian Formulir Online', 'detail', 'Calon siswa mengisi formulir pendaftaran PPDB melalui halaman ini dengan data yang benar dan lengkap.'),
    JSON_OBJECT('step', '2. Simpan Nomor Pendaftaran', 'detail', 'Setelah mengirim formulir, catat atau simpan nomor pendaftaran yang muncul di layar.'),
    JSON_OBJECT('step', '3. Verifikasi Berkas di Sekolah', 'detail', 'Datang ke sekretariat PPDB SMK Bangun Nusa Bangsa membawa berkas persyaratan asli dan fotokopi.'),
    JSON_OBJECT('step', '4. Tes Minat Bakat & Wawancara', 'detail', 'Mengikuti asesmen dasar kesesuaian jurusan dan wawancara singkat bersama tim panitia.'),
    JSON_OBJECT('step', '5. Pengumuman & Daftar Ulang', 'detail', 'Hasil seleksi diumumkan sesuai jadwal dan peserta yang diterima melakukan daftar ulang.')
  ),
  JSON_ARRAY(
    'Lulusan SMP/MTs atau sederajat (atau memiliki Surat Keterangan Lulus sementara)',
    'Fotokopi Ijazah / SKL yang dilegalisir (2 lembar)',
    'Fotokopi Rapor semester 1–5 (1 rangkap)',
    'Fotokopi Kartu Keluarga (KK) dan Akta Kelahiran (masing-masing 2 lembar)',
    'Pas foto berwarna ukuran 3x4 sebanyak 4 lembar',
    'Surat keterangan sehat dari fasilitas kesehatan (khususnya untuk jurusan TKR & TKJ)'
  ),
  JSON_ARRAY(
    JSON_OBJECT('phase', 'Gelombang 1 (Pendaftaran & Verifikasi)', 'date', '1 Mei – 20 Juni 2026', 'status', 'Dibuka'),
    JSON_OBJECT('phase', 'Tes Minat Bakat & Wawancara Gel. 1', 'date', '22 – 24 Juni 2026', 'status', 'Terjadwal'),
    JSON_OBJECT('phase', 'Pengumuman Hasil Seleksi Gel. 1', 'date', '27 Juni 2026', 'status', 'Terjadwal'),
    JSON_OBJECT('phase', 'Gelombang 2 (Jika Kuota Masih Tersedia)', 'date', '1 – 15 Juli 2026', 'status', 'Menyusul')
  ),
  'Panitia PPDB: 0812-3456-7890 (Senin–Jumat, 08.00–15.00 WIB)'
);

-- Contoh Pendaftar PPDB (data fiktif/contoh)
INSERT INTO `registrations` (
  `major_id`, `registration_number`, `full_name`, `nisn`, `gender`,
  `birth_place`, `birth_date`, `previous_school`, `phone`, `email`,
  `parent_name`, `parent_phone`, `address`, `status`, `notes`
) VALUES
(1, 'PPDB-2026-0001', 'Rafi Ramadhan (Contoh)', '0091234567', 'L', 'Bekasi', '2010-08-14', 'SMP Negeri 1 Harapan (Contoh)', '081300001111', 'rafi.contoh@example.com', 'Slamet Riyadi', '081300002222', 'Jl. Melati No. 12, Harapan Jaya', 'diverifikasi', 'Berkas lengkap'),
(2, 'PPDB-2026-0002', 'Nadia Putri (Contoh)', '0097654321', 'P', 'Jakarta', '2010-11-03', 'SMP Harapan Bangsa (Contoh)', '081200003333', 'nadia.contoh@example.com', 'Yanti Kusuma', '081200004444', 'Jl. Kenanga No. 8, Kota Mandiri', 'menunggu', 'Menunggu verifikasi berkas');

-- Contoh Pesan Kontak
INSERT INTO `contact_messages` (`name`, `email`, `phone`, `subject`, `message`, `is_read`) VALUES
('Andi Saputra (Contoh)', 'andi.contoh@example.com', '081299998888', 'Informasi Jadwal Pendaftaran Jurusan TKR', 'Halo Admin, apakah pendaftaran jurusan Teknik Kendaraan Ringan gelombang 1 masih tersedia kuotanya? Terima kasih.', 0);
