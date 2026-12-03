<?php
// api/submit.php - Public Form Submission Endpoint (PPDB & Contact)
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
    exit;
}

$pdo = getDB();
$action = $_POST['action'] ?? '';

if ($action === 'ppdb') {
    $full_name = trim($_POST['full_name'] ?? '');
    $nisn = trim($_POST['nisn'] ?? '');
    $origin_school = trim($_POST['origin_school'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department_slug = trim($_POST['department_slug'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!$full_name || !$nisn || !$origin_school || !$phone || !$department_slug || !$address) {
        echo json_encode(['success' => false, 'message' => 'Mohon lengkapi semua kolom wajib.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO registrations (full_name, nisn, origin_school, phone, email, department_slug, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$full_name, $nisn, $origin_school, $phone, $email, $department_slug, $address]);

    echo json_encode([
        'success' => true,
        'message' => 'Pendaftaran PPDB berhasil dikirim! Tim panitia akan menghubungi Anda melalui WhatsApp/Telepon.'
    ]);
    exit;
}

if ($action === 'contact') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$subject || !$message) {
        echo json_encode(['success' => false, 'message' => 'Mohon isi semua kolom pesan.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $subject, $message]);

    echo json_encode([
        'success' => true,
        'message' => 'Terima kasih! Pesan Anda telah kami terima.'
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);
