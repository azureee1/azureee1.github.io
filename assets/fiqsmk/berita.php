<?php
$pageTitle = 'Berita dan Pengumuman';
$activeNav = 'berita';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();
$kategori = trim($_GET['kategori'] ?? '');
$cari = trim($_GET['q'] ?? '');

// Ambil daftar kategori unik
$categories = $pdo->query('SELECT DISTINCT category FROM news WHERE is_published = 1 ORDER BY category ASC')->fetchAll(PDO::FETCH_COLUMN);

// Bangun query berita terfilter
$sql = 'SELECT id, title, slug, category, excerpt, image, published_at FROM news WHERE is_published = 1';
$params = [];

if ($kategori !== '') {
    $sql .= ' AND category = ?';
    $params[] = $kategori;
}
if ($cari !== '') {
    $sql .= ' AND (title LIKE ? OR excerpt LIKE ? OR content LIKE ?)';
    $like = '%' . $cari . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
$sql .= ' ORDER BY published_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$newsList = $stmt->fetchAll();

// Ambil pengumuman aktif
$announcements = $pdo->query(
    'SELECT * FROM announcements
     WHERE is_active = 1
     ORDER BY FIELD(priority, "mendesak", "penting", "normal"), created_at DESC'
)->fetchAll();
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>Berita &amp; Pengumuman</span>
    </nav>
    <h1>Berita &amp; Pengumuman Sekolah</h1>
    <p>Informasi kegiatan terbaru, prestasi siswa, serta pengumuman resmi <?= e($schoolProfile['school_name']) ?>.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Pengumuman -->
    <?php if (!empty($announcements)): ?>
      <div style="margin-bottom: 2.75rem;">
        <span class="section-eyebrow">Papan Informasi</span>
        <h2 class="section-title" style="margin-bottom:1.1rem;">Pengumuman Sekolah</h2>
        <div class="grid grid-2">
          <?php foreach ($announcements as $ann): ?>
            <div class="form-card reveal" style="border-left: 4px solid <?= $ann['priority'] === 'mendesak' ? 'var(--danger)' : ($ann['priority'] === 'penting' ? 'var(--accent)' : 'var(--primary)') ?>;">
              <div class="card-meta">
                <span class="badge <?= $ann['priority'] === 'mendesak' ? 'badge-danger' : ($ann['priority'] === 'penting' ? 'badge-accent' : '') ?>">
                  <?= e(ucfirst($ann['priority'])) ?>
                </span>
                <?php if (!empty($ann['start_date'])): ?>
                  <span>Berlaku: <?= e(format_tanggal($ann['start_date'])) ?> <?= !empty($ann['end_date']) ? ' s.d. ' . e(format_tanggal($ann['end_date'])) : '' ?></span>
                <?php endif; ?>
              </div>
              <h3 class="card-title"><?= e($ann['title']) ?></h3>
              <p class="card-text" style="margin-bottom:0; white-space:pre-line;"><?= e($ann['content']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Pencarian & Filter Kategori Berita -->
    <div class="section-header" style="margin-bottom:1.25rem;">
      <div>
        <span class="section-eyebrow">Artikel &amp; Liputan</span>
        <h2 class="section-title">Daftar Berita</h2>
      </div>
      <form method="get" action="<?= e(url('berita.php')) ?>" style="display:flex; gap:0.5rem; flex-wrap:wrap;">
        <?php if ($kategori !== ''): ?>
          <input type="hidden" name="kategori" value="<?= e($kategori) ?>">
        <?php endif; ?>
        <input type="search" name="q" class="form-control" style="width:240px;" placeholder="Cari berita..." value="<?= e($cari) ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
      </form>
    </div>

    <div class="filter-bar">
      <a class="filter-pill <?= $kategori === '' ? 'active' : '' ?>" href="<?= e(url('berita.php')) ?>">Semua Kategori</a>
      <?php foreach ($categories as $cat): ?>
        <a class="filter-pill <?= $kategori === $cat ? 'active' : '' ?>" href="<?= e(url('berita.php?kategori=' . urlencode($cat))) ?>">
          <?= e($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($newsList)): ?>
      <div class="alert alert-info">Tidak ditemukan berita yang sesuai dengan filter Anda.</div>
    <?php else: ?>
      <div class="grid grid-3">
        <?php foreach ($newsList as $item): ?>
          <article class="card reveal">
            <div class="card-media">
              <img src="<?= e(asset_url($item['image'], 'assets/images/placeholders/berita-1.svg')) ?>" alt="<?= e($item['title']) ?>">
            </div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge badge-accent"><?= e($item['category']) ?></span>
                <span><?= e(format_tanggal($item['published_at'])) ?></span>
              </div>
              <h3 class="card-title">
                <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>" style="color:inherit;">
                  <?= e($item['title']) ?>
                </a>
              </h3>
              <p class="card-text"><?= e($item['excerpt']) ?></p>
              <a href="<?= e(url('berita-detail.php?slug=' . urlencode($item['slug']))) ?>" style="font-weight:700; font-size:0.92rem;">Baca selengkapnya &rarr;</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
