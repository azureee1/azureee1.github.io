<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$admin = current_admin();
$schoolProfile = get_school_profile();
$adminNav = $adminNav ?? '';
$adminTitle = $adminTitle ?? 'Dashboard Admin';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle) ?> — Admin <?= e($schoolProfile['school_name']) ?></title>
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body>
  <div class="admin-layout">
    <aside class="admin-sidebar">
      <div class="admin-brand">
        <img src="<?= e(asset_url('assets/images/placeholders/logo-sekolah.svg', 'assets/images/placeholders/logo-sekolah.svg')) ?>" alt="Logo" width="34" height="34">
        <span>Admin BNB</span>
      </div>
      <nav class="admin-nav" aria-label="Menu Admin">
        <a href="<?= e(url('admin/index.php')) ?>" class="<?= $adminNav === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= e(url('admin/berita.php')) ?>" class="<?= $adminNav === 'berita' ? 'active' : '' ?>">Berita</a>
        <a href="<?= e(url('admin/pengumuman.php')) ?>" class="<?= $adminNav === 'pengumuman' ? 'active' : '' ?>">Pengumuman</a>
        <a href="<?= e(url('admin/galeri.php')) ?>" class="<?= $adminNav === 'galeri' ? 'active' : '' ?>">Galeri</a>
        <a href="<?= e(url('admin/jurusan.php')) ?>" class="<?= $adminNav === 'jurusan' ? 'active' : '' ?>">Jurusan</a>
        <a href="<?= e(url('admin/ppdb.php')) ?>" class="<?= $adminNav === 'ppdb' ? 'active' : '' ?>">PPDB &amp; Pendaftar</a>
        <a href="<?= e(url('admin/pesan.php')) ?>" class="<?= $adminNav === 'pesan' ? 'active' : '' ?>">Pesan Kontak</a>
        <a href="<?= e(url('admin/profil.php')) ?>" class="<?= $adminNav === 'profil' ? 'active' : '' ?>">Profil &amp; Kontak Sekolah</a>
      </nav>
      <div style="margin-top:auto; padding-top:1rem; border-top:1px solid rgba(255,255,255,0.12); display:flex; flex-direction:column; gap:0.5rem;">
        <a href="<?= e(url('index.php')) ?>" target="_blank" style="color:#fde68a; font-size:0.88rem; font-weight:600;">Lihat Website &nearr;</a>
        <a href="<?= e(url('admin/logout.php')) ?>" style="color:#fca5a5; font-size:0.88rem; font-weight:600;">Logout</a>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <strong style="color:var(--navy); font-size:1.05rem;"><?= e($adminTitle) ?></strong>
        <div style="font-size:0.88rem; color:var(--muted);">
          Masuk sebagai <strong><?= e($admin['full_name']) ?></strong> (<?= e($admin['username']) ?>)
        </div>
      </header>
      <main class="admin-content">
        <?php if ($flash): ?>
          <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
