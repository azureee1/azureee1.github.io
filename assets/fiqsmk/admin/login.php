<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_admin_logged_in()) {
    redirect('admin/index.php');
}

$error = '';
$username = '';
$flash = get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name, role FROM admins WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];
                set_flash('success', 'Selamat datang kembali, ' . $admin['full_name'] . '.');
                redirect('admin/index.php');
            } else {
                $error = 'Username atau password salah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — SMK Bangun Nusa Bangsa</title>
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="login-page">
  <div class="login-card">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <img src="<?= e(asset_url('assets/images/placeholders/logo-sekolah.svg', 'assets/images/placeholders/logo-sekolah.svg')) ?>" alt="Logo Sekolah" width="56" height="56" style="margin:0 auto 0.6rem;">
      <h1 style="margin:0 0 0.25rem; font-size:1.3rem; color:var(--navy);">Login Panel Admin</h1>
      <p style="margin:0; font-size:0.88rem; color:var(--muted);">SMK Bangun Nusa Bangsa</p>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('admin/login.php')) ?>">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" class="form-control" required autofocus value="<?= e($username) ?>">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; padding:0.75rem;">Masuk ke Dashboard</button>
      </div>
    </form>

    <div style="margin-top:1.25rem; text-align:center; font-size:0.86rem;">
      <a href="<?= e(url('index.php')) ?>">&larr; Kembali ke Beranda Website</a>
    </div>
  </div>
</body>
</html>
