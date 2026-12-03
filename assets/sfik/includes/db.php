<?php
// includes/db.php - SQLite Database Connection & Auto-Migration/Seeding

define('DB_PATH', __DIR__ . '/../database/smk_bnb.db');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dbDir = dirname(DB_PATH);
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0777, true);
    }

    $isNew = !file_exists(DB_PATH);
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    if ($isNew) {
        initDatabase($pdo);
    }

    return $pdo;
}

function initDatabase(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            full_name TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'admin',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS departments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            code TEXT NOT NULL,
            name TEXT NOT NULL,
            tagline TEXT NOT NULL,
            description TEXT NOT NULL,
            vision TEXT NOT NULL,
            facilities TEXT NOT NULL,
            career_prospects TEXT NOT NULL,
            head_of_dept TEXT NOT NULL,
            student_count INTEGER DEFAULT 0,
            lab_count INTEGER DEFAULT 1,
            accent_color TEXT NOT NULL DEFAULT '#2563eb',
            icon TEXT NOT NULL DEFAULT 'cpu'
        );

        CREATE TABLE IF NOT EXISTS news (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            category TEXT NOT NULL DEFAULT 'Berita',
            department_slug TEXT DEFAULT NULL,
            excerpt TEXT NOT NULL,
            content TEXT NOT NULL,
            image_url TEXT NOT NULL,
            published_at DATE NOT NULL,
            is_featured INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS teachers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            nip TEXT DEFAULT '',
            position TEXT NOT NULL,
            department_slug TEXT DEFAULT NULL,
            bio TEXT NOT NULL,
            photo_url TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS registrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL,
            nisn TEXT NOT NULL,
            origin_school TEXT NOT NULL,
            phone TEXT NOT NULL,
            email TEXT DEFAULT '',
            department_slug TEXT NOT NULL,
            address TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'Menunggu',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            is_read INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT NOT NULL
        );
    ");

    // Seed default admin user (admin / admin123)
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator Utama', 'admin']);

    // Seed 3 Departments: TKJ, TKR, AK
    $depts = [
        [
            'tkj',
            'TKJ',
            'Teknik Komputer dan Jaringan',
            'Mencetak Teknisi Jaringan, Cloud & Keamanan Siber Andal',
            'Program keahlian Teknik Komputer dan Jaringan (TKJ) membekali peserta didik dengan kompetensi perakitan komputer, instalasi sistem operasi, administrasi server Linux/Windows, perancangan jaringan LAN/WAN, fiber optik, serta dasar-dasar cloud computing dan keamanan siber.',
            'Menjadi pusat pendidikan vokasi unggulan di bidang teknologi informasi dan jaringan komputer yang menghasilkan lulusan bersertifikasi industri dan berdaya saing global.',
            "Lab Komputer & Perakitan (40 Unit PC)\nLab Jaringan Cisco & MikroTik\nWorkshop Fiber Optik & Splicing\nServer Room & Cloud Sandbox",
            "Network Administrator\nIT Support & System Engineer\nCyber Security Analyst\nFiber Optic Technician\nCloud Infrastructure Specialist",
            'Budi Santoso, S.Kom., M.T.',
            216,
            4,
            '#2563eb',
            'network'
        ],
        [
            'tkr',
            'TKR',
            'Teknik Kendaraan Ringan',
            'Keahlian Otomotif Modern, EFI & Teknologi Kendaraan Listrik',
            'Program keahlian Teknik Kendaraan Ringan (TKR) berfokus pada penguasaan teknologi otomotif terkini mulai dari perawatan berkala, sistem mesin bensin & diesel, sistem kelistrikan bodi, EFI (Electronic Fuel Injection), hingga pengenalan kendaraan hybrid dan listrik.',
            'Mencetak mekanik dan teknisi otomotif profesional yang disiplin, berkarakter industri, serta adaptif terhadap perkembangan teknologi kendaraan ramah lingkungan.',
            "Bengkel Standar Industri Otomotif\nUnit Mobil Praktik EFI & Hybrid\nAlat Uji Emisi & Scanner OBD-II\nRuang Chasis, Spooring & Balancing",
            "Teknisi Bengkel Resmi (ATPM)\nService Advisor Otomotif\nSpesialis Kelistrikan & ECU\nWirausaha Bengkel Modern\nQuality Control Manufaktur",
            'Hendra Wijaya, S.Pd., M.Pd.',
            198,
            3,
            '#dc2626',
            'wrench'
        ],
        [
            'ak',
            'AK',
            'Akuntansi dan Keuangan Lembaga',
            'Profesional Keuangan, Perpajakan & Akuntansi Digital',
            'Program keahlian Akuntansi dan Keuangan Lembaga (AK) mempersiapkan siswa menjadi tenaga akuntansi yang teliti dan menguasai siklus akuntansi perusahaan jasa, dagang, manufaktur, perpajakan, serta aplikasi akuntansi komputer (MYOB, Accurate, dan Excel Lanjut).',
            'Menghasilkan lulusan akuntansi yang berintegritas tinggi, kompeten dalam pengelolaan keuangan digital, dan siap berkarier di sektor perbankan maupun korporasi.',
            "Lab Akuntansi Komputer (40 Unit)\nMini Bank Praktik Perbankan\nRuang Simulasi Perpajakan (e-Faktur)\nPerpustakaan & Arsip Keuangan",
            "Staf Akuntansi & Keuangan\nTeller & Customer Service Bank\nKonsultan Pajak Junior\nAuditor Internal Junior\nAdmin Keuangan Perusahaan",
            'Siti Rahmawati, S.E., M.Ak.',
            184,
            3,
            '#059669',
            'calculator'
        ]
    ];

    $deptStmt = $pdo->prepare("INSERT INTO departments (slug, code, name, tagline, description, vision, facilities, career_prospects, head_of_dept, student_count, lab_count, accent_color, icon) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($depts as $d) {
        $deptStmt->execute($d);
    }

    // Seed News
    $newsList = [
        [
            'SMK Bangun Nusa Bangsa Resmi Buka PPDB Tahun Ajaran 2026/2027',
            'ppdb-tahun-ajaran-2026-2027',
            'Pengumuman',
            null,
            'Pendaftaran Peserta Didik Baru (PPDB) untuk jurusan TKJ, TKR, dan AK telah dibuka secara online dengan berbagai jalur prestasi.',
            "SMK Bangun Nusa Bangsa resmi membuka Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027. Calon siswa dapat memilih salah satu dari tiga program keahlian unggulan: Teknik Komputer dan Jaringan (TKJ), Teknik Kendaraan Ringan (TKR), serta Akuntansi dan Keuangan Lembaga (AK).\n\nTersedia beasiswa penuh bagi siswa berprestasi akademik maupun non-akademik. Pendaftaran dapat dilakukan langsung melalui formulir PPDB Online di website ini.",
            'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80',
            '2026-11-28',
            1
        ],
        [
            'Tim TKJ Raih Juara 1 LKS Jaringan Komputer Tingkat Provinsi',
            'tim-tkj-raih-juara-1-lks-provinsi',
            'Prestasi',
            'tkj',
            'Siswa jurusan TKJ berhasil mengungguli 32 sekolah lain dalam Lomba Kompetensi Siswa bidang IT Network Systems Administration.',
            "Selamat kepada tim jurusan Teknik Komputer dan Jaringan (TKJ) SMK Bangun Nusa Bangsa yang berhasil meraih Juara 1 pada ajang Lomba Kompetensi Siswa (LKS) tingkat Provinsi.\n\nDalam kompetisi ini, siswa diuji kemampuan konfigurasi server Linux, routing MikroTik, serta mitigasi keamanan jaringan dalam waktu terbatas.",
            'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=900&q=80',
            '2026-11-20',
            1
        ],
        [
            'Kunjungan Industri Jurusan TKR ke Pabrik Perakitan Otomotif Nasional',
            'kunjungan-industri-tkr-pabrik-otomotif',
            'Kegiatan',
            'tkr',
            'Sebanyak 90 siswa kelas XI TKR mengikuti kunjungan industri untuk melihat langsung lini produksi dan teknologi kendaraan listrik.',
            "Untuk menjembatani teori di bengkel sekolah dengan dunia kerja nyata, jurusan Teknik Kendaraan Ringan (TKR) mengadakan kunjungan industri ke fasilitas perakitan otomotif modern.\n\nSiswa mendapatkan pemaparan mengenai standar keselamatan kerja (K3), otomasi perakitan, serta tren teknologi kendaraan hybrid dan listrik.",
            'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=900&q=80',
            '2026-11-15',
            0
        ],
        [
            'Uji Kompetensi Keahlian Akuntansi Bersama Ikatan Akuntan Indonesia',
            'uji-kompetensi-akuntansi-iai',
            'Akademik',
            'ak',
            'Siswa kelas XII AK mengikuti sertifikasi kompetensi akuntansi digital menggunakan Accurate dan simulasi perpajakan.',
            "Jurusan Akuntansi dan Keuangan Lembaga (AK) sukses menyelenggarakan Uji Kompetensi Keahlian (UKK) bekerja sama dengan asesor eksternal dari industri dan Ikatan Akuntan Indonesia.\n\nSertifikat kompetensi ini menjadi bekal penting bagi lulusan untuk langsung terserap di dunia perbankan dan perusahaan.",
            'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=900&q=80',
            '2026-11-10',
            0
        ]
    ];

    $newsStmt = $pdo->prepare("INSERT INTO news (title, slug, category, department_slug, excerpt, content, image_url, published_at, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($newsList as $n) {
        $newsStmt->execute($n);
    }

    // Seed Teachers
    $teachers = [
        ['Drs. H. Ahmad Fauzi, M.Pd.', '197004121995121001', 'Kepala Sekolah', null, 'Memimpin SMK Bangun Nusa Bangsa menuju sekolah vokasi berstandar industri dengan fokus karakter dan kompetensi.', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&q=80'],
        ['Budi Santoso, S.Kom., M.T.', '198503152010011008', 'Ketua Jurusan TKJ', 'tkj', 'Praktisi jaringan komputer & MikroTik Certified Trainer dengan pengalaman 12 tahun di bidang infrastruktur IT.', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=400&q=80'],
        ['Hendra Wijaya, S.Pd., M.Pd.', '198207212008011005', 'Ketua Jurusan TKR', 'tkr', 'Instruktur otomotif bersertifikat BNSP dengan keahlian khusus sistem EFI dan manajemen bengkel modern.', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80'],
        ['Siti Rahmawati, S.E., M.Ak.', '198811092012022003', 'Ketua Jurusan AK', 'ak', 'Akuntan pendidik yang aktif membimbing siswa dalam olimpiade akuntansi dan sertifikasi pajak.', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80']
    ];

    $tStmt = $pdo->prepare("INSERT INTO teachers (name, nip, position, department_slug, bio, photo_url) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($teachers as $t) {
        $tStmt->execute($t);
    }

    // Seed Sample Registration
    $pdo->prepare("INSERT INTO registrations (full_name, nisn, origin_school, phone, email, department_slug, address, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
        ->execute(['Rizky Pratama', '0081234567', 'SMPN 1 Nusantara', '081234567890', 'rizky@example.com', 'tkj', 'Jl. Merdeka No. 45, Kota Harapan', 'Diterima']);

    // Seed Settings
    $settings = [
        'school_name' => 'SMK Bangun Nusa Bangsa',
        'school_tagline' => 'Unggul dalam Vokasi, Berkarakter, Siap Kerja & Berwirausaha',
        'school_address' => 'Jl. Pendidikan Raya No. 88, Kec. Bangun Jaya, Kota Harapan 15111',
        'school_phone' => '(021) 555-0198',
        'school_email' => 'info@smkbangunnusabangsa.sch.id',
        'principal_name' => 'Drs. H. Ahmad Fauzi, M.Pd.',
        'principal_message' => 'Selamat datang di portal resmi SMK Bangun Nusa Bangsa. Kami berkomitmen mencetak generasi muda yang terampil di bidang Teknologi Komputer & Jaringan (TKJ), Teknik Kendaraan Ringan (TKR), dan Akuntansi (AK) dengan kurikulum berbasis industri.'
    ];
    $sStmt = $pdo->prepare("INSERT INTO settings (key, value) VALUES (?, ?)");
    foreach ($settings as $k => $v) {
        $sStmt->execute([$k, $v]);
    }
}

function getSettings(PDO $pdo): array {
    $rows = $pdo->query("SELECT key, value FROM settings")->fetchAll();
    $res = [];
    foreach ($rows as $r) {
        $res[$r['key']] = $r['value'];
    }
    return $res;
}
