<?php
/**
 * Konfigurasi Koneksi Database MySQL (PDO)
 * Sesuaikan DB_HOST, DB_USER, DB_PASS jika berbeda di XAMPP/Laragon Anda.
 */

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'fiqih_profile');
define('DB_USER', 'root');
define('DB_PASS', '');

$pdo = null;
$dbConnected = false;
$dbError = '';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $dbConnected = true;
} catch (PDOException $e) {
    $dbConnected = false;
    $dbError = $e->getMessage();
}

/**
 * Mengambil seluruh data profil dari database, atau fallback data demo
 * jika database belum di-import ke phpMyAdmin.
 */
function loadProfileBundle(?PDO $pdo): array
{
    $fallback = [
        'profile' => [
            'full_name'     => 'Fiqih Santoso',
            'handle'        => '@fiqih.sec',
            'role_primary'  => 'Cyber Network & Web Architect',
            'roles_typing'  => 'Cybersecurity Enthusiast,Network & System Engineer,Full-Stack Web Developer,Lab TKJ Specialist',
            'tagline'       => 'Securing networks, building resilient systems, and crafting futuristic digital experiences.',
            'bio'           => 'Saya adalah seorang penggiat teknologi informasi yang berfokus pada keamanan jaringan, administrasi server, dan pengembangan aplikasi web modern. Terbiasa mengelola infrastruktur jaringan, konfigurasi MikroTik & Linux Server, serta merancang antarmuka web interaktif bertema cyber.',
            'location'      => 'Indonesia // Lab TKJ Node',
            'email'         => 'fiqih.santoso@cybermail.id',
            'phone'         => '+62 812-0000-0000',
            'github_url'    => 'https://github.com/',
            'instagram_url' => 'https://instagram.com/',
            'linkedin_url'  => 'https://linkedin.com/',
            'avatar_path'   => 'assets/img/fiqih-profile.jpg',
            'status_text'   => 'ONLINE // OPEN FOR PROJECTS',
        ],
        'skills' => [
            ['name' => 'Network Security & Firewall', 'category' => 'Cyber & Network', 'level_percent' => 90, 'code_tag' => 'NET-SEC'],
            ['name' => 'MikroTik & Cisco Routing', 'category' => 'Cyber & Network', 'level_percent' => 88, 'code_tag' => 'ROUTING'],
            ['name' => 'Penetration Testing Basics', 'category' => 'Cyber & Network', 'level_percent' => 82, 'code_tag' => 'PENTEST'],
            ['name' => 'Linux Server Administration', 'category' => 'System & Tools', 'level_percent' => 86, 'code_tag' => 'LINUX'],
            ['name' => 'PHP & MySQL / MariaDB', 'category' => 'Web & Backend', 'level_percent' => 89, 'code_tag' => 'BACKEND'],
            ['name' => 'HTML5, CSS3 & Cyber UI/UX', 'category' => 'Web & Backend', 'level_percent' => 92, 'code_tag' => 'FRONTEND'],
            ['name' => 'JavaScript & Interactive DOM', 'category' => 'Web & Backend', 'level_percent' => 85, 'code_tag' => 'JS-CORE'],
            ['name' => 'Docker & Virtualization', 'category' => 'System & Tools', 'level_percent' => 78, 'code_tag' => 'VM-OPS'],
        ],
        'projects' => [
            [
                'title' => 'NetWatch Cyber Monitor',
                'category' => 'network',
                'description' => 'Dashboard pemantauan trafik jaringan real-time untuk mendeteksi anomali bandwidth, latensi node, dan status perangkat router di lingkungan lab.',
                'tech_stack' => 'PHP,MySQL,Chart.js,SNMP',
                'demo_url' => '#',
                'repo_url' => '#',
                'badge' => 'ACTIVE NODE',
            ],
            [
                'title' => 'Sentinel Auth Shield',
                'category' => 'cyber',
                'description' => 'Sistem proteksi login web dengan rate-limiting otomatis, pencatatan log IP mencurigakan, dan notifikasi percobaan brute-force.',
                'tech_stack' => 'PHP 8,PDO,MySQL,JavaScript',
                'demo_url' => '#',
                'repo_url' => '#',
                'badge' => 'SECURED',
            ],
            [
                'title' => 'CyberLab Inventory Portal',
                'category' => 'web',
                'description' => 'Aplikasi manajemen inventaris perangkat keras laboratorium TKJ dengan fitur QR code, pelacakan peminjaman, dan laporan otomatis.',
                'tech_stack' => 'PHP,MariaDB,Cyber CSS,AJAX',
                'demo_url' => '#',
                'repo_url' => '#',
                'badge' => 'PRODUCTION',
            ],
            [
                'title' => 'Auto-VLAN Provisioner',
                'category' => 'network',
                'description' => 'Skrip otomasi konfigurasi VLAN dan manajemen hotspot terpusat untuk mempercepat deployment topologi jaringan skala menengah.',
                'tech_stack' => 'RouterOS API,PHP,Bash,Linux',
                'demo_url' => '#',
                'repo_url' => '#',
                'badge' => 'AUTOMATED',
            ],
        ],
        'experiences' => [
            [
                'title' => 'Network & Lab Systems Specialist',
                'organization' => 'Lab TKJ Infrastructure',
                'period' => '2024 - Sekarang',
                'description' => 'Mengelola instalasi jaringan LAN/WLAN, konfigurasi router MikroTik, manajemen server lokal, serta troubleshooting sistem operasi dan keamanan jaringan.',
                'exp_type' => 'work',
            ],
            [
                'title' => 'Freelance Cyber Web Developer',
                'organization' => 'Independent / Remote',
                'period' => '2023 - Sekarang',
                'description' => 'Merancang dan membangun website profil, sistem informasi berbasis PHP & MySQL, serta antarmuka modern dengan fokus pada performa dan keamanan data.',
                'exp_type' => 'work',
            ],
            [
                'title' => 'Teknik Komputer & Jaringan (TKJ)',
                'organization' => 'Pendidikan Kejuruan Teknologi',
                'period' => '2022 - 2025',
                'description' => 'Mempelajari arsitektur jaringan komputer, administrasi server Linux/Windows, keamanan siber dasar, dan pemrograman web.',
                'exp_type' => 'education',
            ],
            [
                'title' => 'MTCNA & Cyber Hygiene Track',
                'organization' => 'Network & Security Certification',
                'period' => '2024',
                'description' => 'Pelatihan intensif routing, firewall filtering, manajemen bandwidth, serta praktik terbaik keamanan sistem informasi.',
                'exp_type' => 'certification',
            ],
        ],
    ];

    if (!$pdo) {
        return $fallback;
    }

    try {
        $profileRow = $pdo->query('SELECT * FROM profile_info ORDER BY id ASC LIMIT 1')->fetch();
        $skillsRows = $pdo->query('SELECT * FROM skills ORDER BY sort_order ASC, id ASC')->fetchAll();
        $projectsRows = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
        $expRows = $pdo->query('SELECT * FROM experiences ORDER BY sort_order ASC, id ASC')->fetchAll();

        return [
            'profile'     => $profileRow ?: $fallback['profile'],
            'skills'      => $skillsRows ?: $fallback['skills'],
            'projects'    => $projectsRows ?: $fallback['projects'],
            'experiences' => $expRows ?: $fallback['experiences'],
        ];
    } catch (PDOException $e) {
        return $fallback;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
