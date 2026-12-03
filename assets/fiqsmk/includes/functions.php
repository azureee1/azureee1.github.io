<?php
/**
 * Fungsi Pembantu Umum & Keamanan
 * Website Profil SMK Bangun Nusa Bangsa
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

/**
 * Escaping output untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Membentuk URL aset (gambar/CSS/JS) dengan fallback placeholder jika kosong/tidak ditemukan.
 */
function asset_url(?string $path, string $fallback = 'assets/images/placeholders/berita-1.svg'): string
{
    $clean = trim((string)$path);
    if ($clean === '') {
        return url($fallback);
    }
    if (preg_match('#^https?://#i', $clean)) {
        return $clean;
    }
    $fullPath = ROOT_PATH . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($clean, '/'));
    if (file_exists($fullPath)) {
        return url(ltrim($clean, '/'));
    }
    return url($fallback);
}

/**
 * Menghasilkan atau mengambil token CSRF sesi saat ini.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Input hidden CSRF untuk disisipkan di dalam tag <form>.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Memverifikasi token CSRF pada request POST.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Menyimpan pesan notifikasi sementara (flash message).
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type, // 'success', 'error', 'warning', 'info'
        'message' => $message,
    ];
}

/**
 * Mengambil sekaligus menghapus flash message.
 */
function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Redirect sederhana.
 */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Membuat slug ramah URL dari teks.
 */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string)$text, '-');
    return $text !== '' ? $text : 'item-' . time();
}

/**
 * Memformat tanggal ke bahasa Indonesia (mis. 10 Mei 2026).
 */
function format_tanggal(?string $dateStr, bool $withTime = false): string
{
    if (empty($dateStr)) {
        return '-';
    }
    $timestamp = strtotime($dateStr);
    if ($timestamp === false) {
        return e($dateStr);
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tgl = date('j', $timestamp);
    $bln = $bulan[(int)date('n', $timestamp)] ?? date('M', $timestamp);
    $thn = date('Y', $timestamp);
    $formatted = "$tgl $bln $thn";
    if ($withTime) {
        $formatted .= ' ' . date('H:i', $timestamp) . ' WIB';
    }
    return $formatted;
}

/**
 * Memecah teks multiline menjadi array baris bersih.
 */
function split_lines(?string $text): array
{
    if ($text === null || trim($text) === '') {
        return [];
    }
    $lines = preg_split('/\r\n|\r|\n/', $text);
    $result = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line !== '') {
            $result[] = $line;
        }
    }
    return $result;
}

/**
 * Mengunggah gambar dengan validasi ekstensi, ukuran, dan MIME type.
 * Mengembalikan array ['success' => bool, 'path' => string|null, 'error' => string|null].
 */
function upload_image(array $file, string $prefix = 'img'): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'path' => null, 'error' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'error' => 'Gagal mengunggah file gambar (kode error: ' . (int)$file['error'] . ').'];
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'path' => null, 'error' => 'Ukuran gambar maksimal adalah 2 MB.'];
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowedMime[$mime])) {
        return ['success' => false, 'path' => null, 'error' => 'Format file tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.'];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $ext = $allowedMime[$mime];
    $filename = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destination = UPLOAD_DIR . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'path' => null, 'error' => 'Tidak dapat menyimpan file gambar ke server.'];
    }

    return ['success' => true, 'path' => UPLOAD_URL_PREFIX . $filename, 'error' => null];
}

/**
 * Mengambil data profil sekolah (baris pertama dari school_profiles).
 */
function get_school_profile(): array
{
    static $profile = null;
    if ($profile !== null) {
        return $profile;
    }

    $pdo = getDB();
    $stmt = $pdo->query('SELECT * FROM school_profiles ORDER BY id ASC LIMIT 1');
    $row = $stmt->fetch();

    if (!$row) {
        $row = [
            'school_name'       => 'SMK Bangun Nusa Bangsa',
            'tagline'           => 'Unggul dalam Keterampilan, Berkarakter, dan Siap Kerja',
            'npsn'              => '-',
            'accreditation'     => '-',
            'founded_year'      => '2008',
            'history'           => '',
            'vision'            => '',
            'mission'           => '',
            'principal_name'    => 'Kepala Sekolah',
            'principal_title'   => 'Kepala SMK Bangun Nusa Bangsa',
            'principal_message' => '',
            'principal_photo'   => 'assets/images/placeholders/kepala-sekolah.svg',
            'facilities_json'   => '[]',
            'teachers_json'     => '[]',
            'address'           => 'Alamat Sekolah',
            'phone'             => '-',
            'email'             => 'info@smkbangunnusabangsa.sch.id',
            'whatsapp'          => '-',
            'map_embed'         => '',
            'facebook_url'      => '',
            'instagram_url'     => '',
            'youtube_url'       => '',
            'tiktok_url'        => '',
        ];
    }

    $profile = $row;
    return $profile;
}

/**
 * Mengambil daftar jurusan aktif.
 */
function get_majors(bool $onlyActive = true): array
{
    $pdo = getDB();
    $sql = 'SELECT * FROM majors';
    if ($onlyActive) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY id ASC';
    return $pdo->query($sql)->fetchAll();
}

/**
 * Mengecek apakah admin sudah login.
 */
function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

/**
 * Memaksa autentikasi admin pada halaman admin.
 */
function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('warning', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        redirect('admin/login.php');
    }
}

/**
 * Mengambil informasi admin yang sedang login.
 */
function current_admin(): ?array
{
    if (!is_admin_logged_in()) {
        return null;
    }
    return [
        'id'        => (int)$_SESSION['admin_id'],
        'username'  => $_SESSION['admin_username'] ?? '',
        'full_name' => $_SESSION['admin_name'] ?? 'Admin',
        'role'      => $_SESSION['admin_role'] ?? 'editor',
    ];
}
