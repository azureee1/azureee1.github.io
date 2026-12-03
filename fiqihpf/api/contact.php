<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$name    = trim((string)($data['sender_name'] ?? ''));
$email   = trim((string)($data['sender_email'] ?? ''));
$subject = trim((string)($data['subject'] ?? ''));
$message = trim((string)($data['message'] ?? ''));

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Semua field wajib diisi.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Format email tidak valid.']);
    exit;
}

if (!$dbConnected || !$pdo) {
    http_response_code(503);
    echo json_encode([
        'ok' => false,
        'message' => 'Database belum terhubung. Silakan import database/fiqih_profile.sql ke phpMyAdmin terlebih dahulu.',
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO messages (sender_name, sender_email, subject, message) VALUES (:name, :email, :subject, :message)'
    );
    $stmt->execute([
        ':name'    => mb_substr($name, 0, 100),
        ':email'   => mb_substr($email, 0, 120),
        ':subject' => mb_substr($subject, 0, 150),
        ':message' => $message,
    ]);

    echo json_encode([
        'ok'      => true,
        'message' => 'Transmisi berhasil! Pesan Anda telah tersimpan ke database MySQL.',
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Gagal menyimpan pesan ke database.']);
}
