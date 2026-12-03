<?php
/**
 * Konfigurasi Umum Aplikasi
 * Website Profil SMK Bangun Nusa Bangsa
 */

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'uploads');
define('UPLOAD_URL_PREFIX', 'assets/images/uploads/');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2 MB

/**
 * Deteksi otomatis BASE_URL agar berjalan baik di folder htdocs/nama_folder maupun root domain.
 */
if (!defined('BASE_URL')) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
    $appRoot = str_replace('\\', '/', realpath(ROOT_PATH));

    $relativePath = '';
    if ($docRoot && strpos($appRoot, $docRoot) === 0) {
        $relativePath = substr($appRoot, strlen($docRoot));
    }
    $relativePath = rtrim($relativePath, '/');
    define('BASE_URL', $scheme . '://' . $host . $relativePath);
}

/**
 * Helper untuk membentuk URL relatif terhadap root aplikasi.
 */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    if ($path === '') {
        return BASE_URL . '/';
    }
    return BASE_URL . '/' . $path;
}
