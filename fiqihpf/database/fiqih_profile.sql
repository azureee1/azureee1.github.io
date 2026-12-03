-- ============================================================================
-- DATABASE: fiqih_profile
-- Deskripsi: Database Web Profile Cyber - Fiqih Santoso
-- Cara Import di phpMyAdmin:
--   1. Buka http://localhost/phpmyadmin
--   2. Klik tab "Import" (Impor)
--   3. Pilih file ini (database/fiqih_profile.sql)
--   4. Klik tombol "Import" / "Go" di bagian bawah
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `fiqih_profile`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `fiqih_profile`;

-- ----------------------------------------------------------------------------
-- 1. Tabel profile_info (Data utama profil Fiqih Santoso)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `profile_info`;
CREATE TABLE `profile_info` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `handle` VARCHAR(60) NOT NULL,
  `role_primary` VARCHAR(120) NOT NULL,
  `roles_typing` VARCHAR(255) NOT NULL COMMENT 'Pisahkan dengan koma untuk animasi ketik',
  `tagline` VARCHAR(255) NOT NULL,
  `bio` TEXT NOT NULL,
  `location` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `github_url` VARCHAR(255) DEFAULT '#',
  `instagram_url` VARCHAR(255) DEFAULT '#',
  `linkedin_url` VARCHAR(255) DEFAULT '#',
  `avatar_path` VARCHAR(255) NOT NULL DEFAULT 'assets/img/fiqih-profile.jpg',
  `status_text` VARCHAR(80) NOT NULL DEFAULT 'SYSTEM ONLINE // READY FOR COLLAB',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `profile_info`
(`full_name`, `handle`, `role_primary`, `roles_typing`, `tagline`, `bio`, `location`, `email`, `phone`, `github_url`, `instagram_url`, `linkedin_url`, `avatar_path`, `status_text`)
VALUES
(
  'Fiqih Santoso',
  '@fiqih.sec',
  'Cyber Network & Web Architect',
  'Cybersecurity Enthusiast,Network & System Engineer,Full-Stack Web Developer,Lab TKJ Specialist',
  'Securing networks, building resilient systems, and crafting futuristic digital experiences.',
  'Saya adalah seorang penggiat teknologi informasi yang berfokus pada keamanan jaringan, administrasi server, dan pengembangan aplikasi web modern. Terbiasa mengelola infrastruktur jaringan, konfigurasi MikroTik & Linux Server, serta merancang antarmuka web interaktif bertema cyber.',
  'Indonesia // Lab TKJ Node',
  'fiqih.santoso@cybermail.id',
  '+62 812-0000-0000',
  'https://github.com/',
  'https://instagram.com/',
  'https://linkedin.com/',
  'assets/img/fiqih-profile.jpg',
  'ONLINE // OPEN FOR PROJECTS'
);

-- ----------------------------------------------------------------------------
-- 2. Tabel skills (Daftar keahlian & persentase bar animasi)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `skills`;
CREATE TABLE `skills` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `category` ENUM('Cyber & Network', 'Web & Backend', 'System & Tools') NOT NULL DEFAULT 'Cyber & Network',
  `level_percent` TINYINT UNSIGNED NOT NULL DEFAULT 80,
  `code_tag` VARCHAR(30) NOT NULL DEFAULT 'SYS',
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `skills` (`name`, `category`, `level_percent`, `code_tag`, `sort_order`) VALUES
('Network Security & Firewall', 'Cyber & Network', 90, 'NET-SEC', 1),
('MikroTik & Cisco Routing', 'Cyber & Network', 88, 'ROUTING', 2),
('Penetration Testing Basics', 'Cyber & Network', 82, 'PENTEST', 3),
('Linux Server Administration', 'System & Tools', 86, 'LINUX', 4),
('PHP & MySQL / MariaDB', 'Web & Backend', 89, 'BACKEND', 5),
('HTML5, CSS3 & Cyber UI/UX', 'Web & Backend', 92, 'FRONTEND', 6),
('JavaScript & Interactive DOM', 'Web & Backend', 85, 'JS-CORE', 7),
('Docker & Virtualization', 'System & Tools', 78, 'VM-OPS', 8);

-- ----------------------------------------------------------------------------
-- 3. Tabel projects (Portofolio proyek)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(120) NOT NULL,
  `category` ENUM('cyber', 'network', 'web') NOT NULL DEFAULT 'cyber',
  `description` TEXT NOT NULL,
  `tech_stack` VARCHAR(200) NOT NULL COMMENT 'Pisahkan dengan koma',
  `demo_url` VARCHAR(255) DEFAULT '#',
  `repo_url` VARCHAR(255) DEFAULT '#',
  `badge` VARCHAR(40) DEFAULT 'DEPLOYED',
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` (`title`, `category`, `description`, `tech_stack`, `demo_url`, `repo_url`, `badge`, `sort_order`) VALUES
(
  'NetWatch Cyber Monitor',
  'network',
  'Dashboard pemantauan trafik jaringan real-time untuk mendeteksi anomali bandwidth, latensi node, dan status perangkat router di lingkungan lab.',
  'PHP,MySQL,Chart.js,SNMP',
  '#',
  '#',
  'ACTIVE NODE',
  1
),
(
  'Sentinel Auth Shield',
  'cyber',
  'Sistem proteksi login web dengan rate-limiting otomatis, pencatatan log IP mencurigakan, dan notifikasi percobaan brute-force.',
  'PHP 8,PDO,MySQL,JavaScript',
  '#',
  '#',
  'SECURED',
  2
),
(
  'CyberLab Inventory Portal',
  'web',
  'Aplikasi manajemen inventaris perangkat keras laboratorium TKJ dengan fitur QR code, pelacakan peminjaman, dan laporan otomatis.',
  'PHP,MariaDB,Cyber CSS,AJAX',
  '#',
  '#',
  'PRODUCTION',
  3
),
(
  'Auto-VLAN Provisioner',
  'network',
  'Skrip otomasi konfigurasi VLAN dan manajemen hotspot terpusat untuk mempercepat deployment topologi jaringan skala menengah.',
  'RouterOS API,PHP,Bash,Linux',
  '#',
  '#',
  'AUTOMATED',
  4
);

-- ----------------------------------------------------------------------------
-- 4. Tabel experiences (Riwayat pengalaman, pendidikan & sertifikasi)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `experiences`;
CREATE TABLE `experiences` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(120) NOT NULL,
  `organization` VARCHAR(120) NOT NULL,
  `period` VARCHAR(60) NOT NULL,
  `description` TEXT NOT NULL,
  `exp_type` ENUM('work', 'education', 'certification') NOT NULL DEFAULT 'work',
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `experiences` (`title`, `organization`, `period`, `description`, `exp_type`, `sort_order`) VALUES
(
  'Network & Lab Systems Specialist',
  'Lab TKJ Infrastructure',
  '2024 - Sekarang',
  'Mengelola instalasi jaringan LAN/WLAN, konfigurasi router MikroTik, manajemen server lokal, serta troubleshooting sistem operasi dan keamanan jaringan.',
  'work',
  1
),
(
  'Freelance Cyber Web Developer',
  'Independent / Remote',
  '2023 - Sekarang',
  'Merancang dan membangun website profil, sistem informasi berbasis PHP & MySQL, serta antarmuka modern dengan fokus pada performa dan keamanan data.',
  'work',
  2
),
(
  'Teknik Komputer & Jaringan (TKJ)',
  'Pendidikan Kejuruan Teknologi',
  '2022 - 2025',
  'Mempelajari arsitektur jaringan komputer, administrasi server Linux/Windows, keamanan siber dasar, dan pemrograman web.',
  'education',
  3
),
(
  'MTCNA & Cyber Hygiene Track',
  'Network & Security Certification',
  '2024',
  'Pelatihan intensif routing, firewall filtering, manajemen bandwidth, serta praktik terbaik keamanan sistem informasi.',
  'certification',
  4
);

-- ----------------------------------------------------------------------------
-- 5. Tabel messages (Pesan masuk dari form kontak website)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sender_name` VARCHAR(100) NOT NULL,
  `sender_email` VARCHAR(120) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `messages` (`sender_name`, `sender_email`, `subject`, `message`, `is_read`) VALUES
(
  'System Admin',
  'admin@cybernode.local',
  'Inisialisasi Database Berhasil',
  'Selamat datang Fiqih Santoso! Database fiqih_profile telah aktif dan siap menerima pesan dari pengunjung website Anda.',
  1
);
