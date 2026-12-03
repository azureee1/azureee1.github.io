<?php
session_start();
require_once __DIR__ . '/config/db.php';

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'fiqihcyber2026');

$loginError = '';
$notice = '';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u === ADMIN_USER && $p === ADMIN_PASS) {
        $_SESSION['cyber_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = 'Username atau password salah.';
}

$isLoggedIn = !empty($_SESSION['cyber_admin']);

if ($isLoggedIn && $dbConnected && $pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    try {
        if ($act === 'add_skill') {
            $stmt = $pdo->prepare('INSERT INTO skills (name, category, level_percent, code_tag, sort_order) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([
                trim($_POST['name'] ?? ''),
                $_POST['category'] ?? 'Cyber & Network',
                max(1, min(100, (int)($_POST['level_percent'] ?? 80))),
                strtoupper(trim($_POST['code_tag'] ?? 'SYS')),
                (int)($_POST['sort_order'] ?? 10),
            ]);
            $notice = 'Skill berhasil ditambahkan ke database.';
        } elseif ($act === 'delete_skill') {
            $stmt = $pdo->prepare('DELETE FROM skills WHERE id = ?');
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            $notice = 'Skill dihapus.';
        } elseif ($act === 'add_project') {
            $stmt = $pdo->prepare('INSERT INTO projects (title, category, description, tech_stack, demo_url, repo_url, badge, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                trim($_POST['title'] ?? ''),
                $_POST['category'] ?? 'cyber',
                trim($_POST['description'] ?? ''),
                trim($_POST['tech_stack'] ?? 'PHP,MySQL'),
                trim($_POST['demo_url'] ?? '#'),
                trim($_POST['repo_url'] ?? '#'),
                strtoupper(trim($_POST['badge'] ?? 'DEPLOYED')),
                (int)($_POST['sort_order'] ?? 10),
            ]);
            $notice = 'Proyek berhasil ditambahkan ke database.';
        } elseif ($act === 'delete_project') {
            $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            $notice = 'Proyek dihapus.';
        } elseif ($act === 'delete_message') {
            $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            $notice = 'Pesan dihapus.';
        }
    } catch (PDOException $e) {
        $notice = 'Error: ' . $e->getMessage();
    }
}

$messages = [];
$skills = [];
$projects = [];
if ($isLoggedIn && $dbConnected && $pdo) {
    $messages = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
    $skills   = $pdo->query('SELECT * FROM skills ORDER BY sort_order ASC, id ASC')->fetchAll();
    $projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Console // Fiqih Santoso</title>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Orbitron:wght@600;700;800&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .admin-wrap { padding: 48px 0 80px; }
    .admin-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 12px; }
    .admin-grid { display: grid; gap: 26px; }
    table { width: 100%; border-collapse: collapse; font-size: 0.95rem; margin-top: 14px; }
    th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid rgba(0, 243, 255, 0.16); }
    th { font-family: var(--font-mono); font-size: 0.76rem; color: var(--cyan); text-transform: uppercase; }
    .btn-del { background: rgba(255, 42, 109, 0.16); border: 1px solid var(--pink); color: var(--pink); padding: 4px 10px; border-radius: 4px; cursor: pointer; font-family: var(--font-mono); font-size: 0.74rem; }
    .notice { padding: 12px 16px; border: 1px solid var(--green); background: rgba(0, 255, 157, 0.1); color: var(--green); border-radius: 6px; margin-bottom: 20px; font-family: var(--font-mono); font-size: 0.85rem; }
  </style>
</head>
<body>
  <div class="cyber-grid-overlay"></div>
  <div class="container admin-wrap">
    <div class="admin-top">
      <div>
        <span class="section-tag">// CYBER_ADMIN_CONSOLE</span>
        <h1 class="section-title">Panel <span>Fiqih Santoso</span></h1>
      </div>
      <div style="display:flex; gap:10px;">
        <a href="index.php" class="cyber-btn cyber-btn-outline">Kembali ke Profil</a>
        <?php if ($isLoggedIn): ?>
          <a href="admin.php?logout=1" class="cyber-btn cyber-btn-primary">Logout</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!$dbConnected): ?>
      <div class="cyber-panel" style="border-color: var(--amber);">
        <h3 style="color: var(--amber);">Database Belum Terhubung</h3>
        <p style="margin-top:8px;">Silakan buka <strong>phpMyAdmin</strong> (<code>http://localhost/phpmyadmin</code>) dan import file <code>database/fiqih_profile.sql</code> terlebih dahulu.</p>
      </div>
    <?php elseif (!$isLoggedIn): ?>
      <div class="cyber-panel" style="max-width:440px; margin:40px auto;">
        <h2 style="font-family:var(--font-display); margin-bottom:14px;">AUTENTIKASI ADMIN</h2>
        <?php if ($loginError): ?>
          <p style="color:var(--pink); font-family:var(--font-mono); font-size:0.84rem; margin-bottom:12px;"><?= e($loginError) ?></p>
        <?php endif; ?>
        <form method="POST" class="cyber-form">
          <input type="hidden" name="action" value="login">
          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required placeholder="admin">
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">
          </div>
          <button type="submit" class="cyber-btn cyber-btn-primary">Masuk Console</button>
          <p style="font-family:var(--font-mono); font-size:0.75rem; color:var(--text-muted);">Default: admin / fiqihcyber2026</p>
        </form>
      </div>
    <?php else: ?>
      <?php if ($notice): ?>
        <div class="notice">[SYS] <?= e($notice) ?></div>
      <?php endif; ?>

      <div class="admin-grid">
        <!-- Pesan Masuk -->
        <div class="cyber-panel">
          <h3>Pesan Masuk (<?= count($messages) ?>)</h3>
          <?php if (empty($messages)): ?>
            <p style="color:var(--text-muted); margin-top:8px;">Belum ada pesan masuk.</p>
          <?php else: ?>
            <table>
              <thead>
                <tr><th>Pengirim</th><th>Subjek</th><th>Pesan</th><th>Waktu</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                <?php foreach ($messages as $m): ?>
                <tr>
                  <td><strong><?= e($m['sender_name']) ?></strong><br><small style="color:var(--text-muted);"><?= e($m['sender_email']) ?></small></td>
                  <td><?= e($m['subject']) ?></td>
                  <td><?= e($m['message']) ?></td>
                  <td style="font-family:var(--font-mono); font-size:0.78rem;"><?= e($m['created_at']) ?></td>
                  <td>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="action" value="delete_message">
                      <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                      <button class="btn-del" type="submit">Hapus</button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>

        <!-- Tambah & Daftar Skill -->
        <div class="cyber-panel">
          <h3>Kelola Skills</h3>
          <form method="POST" class="cyber-form" style="margin-top:14px;">
            <input type="hidden" name="action" value="add_skill">
            <div class="form-row-2">
              <div class="form-group">
                <label>Nama Skill</label>
                <input type="text" name="name" required placeholder="Contoh: Wireshark Analysis">
              </div>
              <div class="form-group">
                <label>Kategori</label>
                <select name="category" style="width:100%; background:#030712; color:#fff; border:1px solid rgba(0,243,255,0.3); padding:11px; border-radius:5px;">
                  <option value="Cyber & Network">Cyber & Network</option>
                  <option value="Web & Backend">Web & Backend</option>
                  <option value="System & Tools">System & Tools</option>
                </select>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label>Level (%)</label>
                <input type="number" name="level_percent" min="1" max="100" value="85" required>
              </div>
              <div class="form-group">
                <label>Code Tag</label>
                <input type="text" name="code_tag" value="CYBER" required>
              </div>
            </div>
            <button type="submit" class="cyber-btn cyber-btn-primary">Tambah Skill</button>
          </form>

          <table>
            <thead><tr><th>Skill</th><th>Kategori</th><th>Level</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($skills as $s): ?>
              <tr>
                <td><?= e($s['name']) ?></td>
                <td><?= e($s['category']) ?></td>
                <td><?= (int)$s['level_percent'] ?>%</td>
                <td>
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete_skill">
                    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                    <button class="btn-del" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Tambah & Daftar Proyek -->
        <div class="cyber-panel">
          <h3>Kelola Proyek</h3>
          <form method="POST" class="cyber-form" style="margin-top:14px;">
            <input type="hidden" name="action" value="add_project">
            <div class="form-row-2">
              <div class="form-group">
                <label>Judul Proyek</label>
                <input type="text" name="title" required placeholder="Nama Proyek">
              </div>
              <div class="form-group">
                <label>Kategori</label>
                <select name="category" style="width:100%; background:#030712; color:#fff; border:1px solid rgba(0,243,255,0.3); padding:11px; border-radius:5px;">
                  <option value="cyber">cyber</option>
                  <option value="network">network</option>
                  <option value="web">web</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Deskripsi</label>
              <textarea name="description" rows="2" required></textarea>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label>Tech Stack (pisahkan koma)</label>
                <input type="text" name="tech_stack" value="PHP,MySQL,Cyber CSS" required>
              </div>
              <div class="form-group">
                <label>Badge</label>
                <input type="text" name="badge" value="DEPLOYED" required>
              </div>
            </div>
            <button type="submit" class="cyber-btn cyber-btn-primary">Tambah Proyek</button>
          </form>

          <table>
            <thead><tr><th>Judul</th><th>Kategori</th><th>Badge</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($projects as $pr): ?>
              <tr>
                <td><?= e($pr['title']) ?></td>
                <td><?= e($pr['category']) ?></td>
                <td><?= e($pr['badge']) ?></td>
                <td>
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete_project">
                    <input type="hidden" name="id" value="<?= (int)$pr['id'] ?>">
                    <button class="btn-del" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
