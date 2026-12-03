<?php
/**
 * Konfigurasi Koneksi Database (PDO MySQL)
 * Sesuaikan kredensial berikut jika konfigurasi MySQL XAMPP Anda berbeda.
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'smk_bangun_nusa_bangsa');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP kosong
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Koneksi Database Gagal</title>';
        echo '<style>body{font-family:system-ui,sans-serif;background:#f8fafc;color:#1e293b;padding:2rem;line-height:1.6}';
        echo '.box{max-width:640px;margin:2rem auto;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:1.5rem 2rem;box-shadow:0 4px 20px rgba(0,0,0,.05)}';
        echo 'h1{color:#b91c1c;margin-top:0;font-size:1.35rem}code{background:#f1f5f9;padding:.15rem .4rem;border-radius:4px}</style></head><body>';
        echo '<div class="box"><h1>Koneksi ke Database Gagal</h1>';
        echo '<p>Aplikasi tidak dapat terhubung ke database MySQL <code>' . htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') . '</code>.</p>';
        echo '<ol><li>Pastikan layanan <strong>Apache</strong> dan <strong>MySQL</strong> sudah berjalan di XAMPP Control Panel.</li>';
        echo '<li>Pastikan file <code>database.sql</code> sudah diimpor melalui phpMyAdmin.</li>';
        echo '<li>Periksa konfigurasi host, nama database, username, dan password di <code>config/database.php</code>.</li></ol>';
        echo '</div></body></html>';
        exit;
    }
}
