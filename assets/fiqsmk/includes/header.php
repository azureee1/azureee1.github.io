<?php
/**
 * Header & Navigasi Publik
 * Membutuhkan variabel opsional: $pageTitle, $pageDesc, $activeNav
 */
require_once __DIR__ . '/functions.php';

$schoolProfile = get_school_profile();
$navMajors = get_majors(true);
$currentTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' — ' . $schoolProfile['school_name']
    : $schoolProfile['school_name'] . ' — ' . $schoolProfile['tagline'];
$currentDesc = $pageDesc ?? $schoolProfile['tagline'];
$activeNav = $activeNav ?? '';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($currentDesc) ?>">
  <title><?= e($currentTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-items">
        <span>Telp: <?= e($schoolProfile['phone']) ?></span>
        <span>Email: <a href="mailto:<?= e($schoolProfile['email']) ?>"><?= e($schoolProfile['email']) ?></a></span>
      </div>
      <div class="topbar-items">
        <span><?= e($schoolProfile['accreditation'] ?: 'SMK Unggulan') ?></span>
        <a href="<?= e(url('admin/login.php')) ?>">Login Admin</a>
      </div>
    </div>
  </div>

  <header class="navbar">
    <div class="container navbar-inner">
      <a class="brand" href="<?= e(url('index.php')) ?>">
        <!-- Ganti logo-sekolah.svg dengan logo resmi sekolah Anda -->
        <img src="<?= e(asset_url('assets/images/placeholders/logo-sekolah.svg', 'assets/images/placeholders/logo-sekolah.svg')) ?>" alt="Logo <?= e($schoolProfile['school_name']) ?>">
        <span class="brand-text">
          <span class="brand-title"><?= e($schoolProfile['school_name']) ?></span>
          <span class="brand-sub">Sekolah Menengah Kejuruan</span>
        </span>
      </a>

      <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <nav class="nav-menu" id="navMenu" aria-label="Navigasi Utama">
        <a class="nav-link <?= $activeNav === 'beranda' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>">Beranda</a>
        <a class="nav-link <?= $activeNav === 'profil' ? 'active' : '' ?>" href="<?= e(url('profil.php')) ?>">Profil Sekolah</a>

        <div class="nav-dropdown">
          <button type="button" class="nav-link nav-dropdown-toggle <?= $activeNav === 'jurusan' ? 'active' : '' ?>">
            <span>Jurusan</span>
            <span aria-hidden="true">▾</span>
          </button>
          <div class="nav-dropdown-menu">
            <a href="<?= e(url('jurusan.php')) ?>">Semua Jurusan</a>
            <?php foreach ($navMajors as $m): ?>
              <a href="<?= e(url('jurusan.php?slug=' . urlencode($m['slug']))) ?>">
                <strong><?= e($m['code']) ?></strong> — <?= e($m['name']) ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <a class="nav-link <?= $activeNav === 'berita' ? 'active' : '' ?>" href="<?= e(url('berita.php')) ?>">Berita &amp; Pengumuman</a>
        <a class="nav-link <?= $activeNav === 'galeri' ? 'active' : '' ?>" href="<?= e(url('galeri.php')) ?>">Galeri</a>
        <a class="nav-link <?= $activeNav === 'kontak' ? 'active' : '' ?>" href="<?= e(url('kontak.php')) ?>">Kontak</a>
        <a class="nav-link nav-cta <?= $activeNav === 'ppdb' ? 'active' : '' ?>" href="<?= e(url('ppdb.php')) ?>">PPDB Online</a>
      </nav>
    </div>
  </header>

  <main class="animate-on-load">
    <?php if ($flash): ?>
      <div class="container" style="margin-top: 1.25rem;">
        <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
          <?= e($flash['message']) ?>
        </div>
      </div>
    <?php endif; ?>
