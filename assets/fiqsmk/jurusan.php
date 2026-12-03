<?php
$activeNav = 'jurusan';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$slug = trim($_GET['slug'] ?? '');
$major = null;

if ($slug !== '') {
    $stmt = $pdo->prepare('SELECT * FROM majors WHERE slug = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$slug]);
    $major = $stmt->fetch();
    if (!$major) {
        http_response_code(404);
    }
}

$pageTitle = $major ? ($major['code'] . ' — ' . $major['name']) : 'Kompetensi Keahlian (Jurusan)';
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($slug === ''): ?>
  <!-- Overview Semua Jurusan -->
  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= e(url('index.php')) ?>">Beranda</a>
        <span>/</span>
        <span>Jurusan</span>
      </nav>
      <h1>Kompetensi Keahlian</h1>
      <p>Pilih program keahlian di <?= e($schoolProfile['school_name']) ?> untuk melihat kurikulum, fasilitas laboratorium, proyek siswa, dan prospek karier.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="grid grid-3">
        <?php foreach ($navMajors as $m): ?>
          <article class="card reveal">
            <div class="card-media">
              <img src="<?= e(asset_url($m['image'], 'assets/images/placeholders/jurusan-' . strtolower($m['slug']) . '.svg')) ?>" alt="<?= e($m['name']) ?>">
            </div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge"><?= e($m['code']) ?></span>
              </div>
              <h2 class="card-title"><?= e($m['name']) ?></h2>
              <p class="card-text"><?= e($m['summary']) ?></p>
              <a href="<?= e(url('jurusan.php?slug=' . urlencode($m['slug']))) ?>" class="btn btn-primary" style="width:100%;">Buka Halaman Jurusan</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif (!$major): ?>
  <!-- Jurusan Tidak Ditemukan -->
  <section class="section">
    <div class="container">
      <div class="alert alert-warning">
        <strong>Jurusan tidak ditemukan.</strong> Silakan pilih salah satu jurusan yang tersedia di bawah ini.
      </div>
      <a href="<?= e(url('jurusan.php')) ?>" class="btn btn-primary">Lihat Semua Jurusan</a>
    </div>
  </section>

<?php else: ?>
  <?php
  // Ambil galeri khusus jurusan ini
  $galStmt = $pdo->prepare('SELECT * FROM gallery WHERE major_id = ? ORDER BY is_featured DESC, created_at DESC LIMIT 6');
  $galStmt->execute([$major['id']]);
  $majorGallery = $galStmt->fetchAll();

  $competencies = split_lines($major['competencies']);
  $facilities = split_lines($major['facilities']);
  $projects = split_lines($major['student_projects']);
  $careers = split_lines($major['career_prospects']);
  ?>

  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= e(url('index.php')) ?>">Beranda</a>
        <span>/</span>
        <a href="<?= e(url('jurusan.php')) ?>">Jurusan</a>
        <span>/</span>
        <span><?= e($major['code']) ?></span>
      </nav>
      <span class="badge badge-accent" style="margin-bottom:0.6rem;">Kode Jurusan: <?= e($major['code']) ?></span>
      <h1><?= e($major['name']) ?></h1>
      <p><?= e($major['summary']) ?></p>
    </div>
  </section>

  <!-- Navigasi Cepat Antar Jurusan -->
  <section class="section" style="padding: 1.5rem 0 0;">
    <div class="container">
      <div class="filter-bar" style="margin-bottom:0;">
        <?php foreach ($navMajors as $m): ?>
          <a class="filter-pill <?= $m['slug'] === $major['slug'] ? 'active' : '' ?>" href="<?= e(url('jurusan.php?slug=' . urlencode($m['slug']))) ?>">
            <?= e($m['code']) ?> — <?= e($m['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Deskripsi & Gambar Utama Jurusan -->
  <section class="section">
    <div class="container">
      <div class="grid grid-2" style="align-items:center;">
        <div class="reveal">
          <span class="section-eyebrow">Tentang Program Keahlian</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Mengenal Jurusan <?= e($major['code']) ?></h2>
          <p style="white-space:pre-line; color:var(--text-muted); margin-bottom:1.25rem;">
            <?= e($major['description']) ?>
          </p>
          <?php if (strtoupper($major['code']) === 'AK'): ?>
            <div class="alert alert-info" style="font-size:0.88rem;">
              <strong>Catatan Penamaan:</strong> <?= e($major['short_note'] ?: 'Kepanjangan AK diset "Akuntansi" dan dapat diubah melalui Admin -> Jurusan.') ?>
            </div>
          <?php endif; ?>
          <a href="<?= e(url('ppdb.php?jurusan=' . urlencode($major['slug']))) ?>" class="btn btn-accent">Daftar Jurusan <?= e($major['code']) ?></a>
        </div>
        <div class="card reveal" style="border-radius:18px;">
          <img src="<?= e(asset_url($major['image'], 'assets/images/placeholders/jurusan-' . strtolower($major['slug']) . '.svg')) ?>" alt="<?= e($major['name']) ?>">
        </div>
      </div>
    </div>
  </section>

  <!-- Kompetensi & Fasilitas Lab -->
  <section class="section section-alt">
    <div class="container">
      <div class="grid grid-2">
        <div class="form-card reveal">
          <span class="section-eyebrow">Materi Pembelajaran</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Kompetensi yang Dipelajari</h2>
          <ul class="check-list">
            <?php foreach ($competencies as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="form-card reveal">
          <span class="section-eyebrow">Sarana Praktik</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Fasilitas &amp; Laboratorium</h2>
          <ul class="check-list">
            <?php foreach ($facilities as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Proyek Siswa & Prospek Karier -->
  <section class="section">
    <div class="container">
      <div class="grid grid-2">
        <div class="form-card reveal">
          <span class="section-eyebrow">Praktik Nyata</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Kegiatan &amp; Proyek Siswa</h2>
          <ul class="check-list">
            <?php foreach ($projects as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="form-card reveal">
          <span class="section-eyebrow">Masa Depan Lulusan</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Prospek Karier</h2>
          <ul class="check-list">
            <?php foreach ($careers as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Galeri Khusus Jurusan -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header reveal">
        <div>
          <span class="section-eyebrow">Dokumentasi Praktik</span>
          <h2 class="section-title">Galeri Jurusan <?= e($major['code']) ?></h2>
        </div>
        <a href="<?= e(url('galeri.php?kategori=' . urlencode($major['code']))) ?>" class="btn btn-outline-dark">Lihat Galeri Lainnya</a>
      </div>

      <?php if (empty($majorGallery)): ?>
        <div class="alert alert-info">Belum ada foto khusus untuk jurusan <?= e($major['code']) ?>.</div>
      <?php else: ?>
        <div class="grid grid-3">
          <?php foreach ($majorGallery as $item): ?>
            <?php $imgUrl = asset_url($item['image_path'], 'assets/images/placeholders/galeri-1.svg'); ?>
            <article class="card gallery-item reveal" data-image="<?= e($imgUrl) ?>" data-title="<?= e($item['title']) ?>" data-desc="<?= e($item['description'] ?? '') ?>" tabindex="0" role="button">
              <div class="card-media">
                <img src="<?= e($imgUrl) ?>" alt="<?= e($item['title']) ?>">
              </div>
              <div class="card-body" style="padding:1rem 1.2rem;">
                <h3 class="card-title" style="font-size:1rem; margin-bottom:0;"><?= e($item['title']) ?></h3>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
