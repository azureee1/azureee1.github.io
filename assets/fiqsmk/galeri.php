<?php
$pageTitle = 'Galeri Kegiatan';
$activeNav = 'galeri';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();
$kategori = trim($_GET['kategori'] ?? '');

$categories = $pdo->query('SELECT DISTINCT category FROM gallery ORDER BY category ASC')->fetchAll(PDO::FETCH_COLUMN);

$sql = 'SELECT g.*, m.code AS major_code FROM gallery g LEFT JOIN majors m ON g.major_id = m.id';
$params = [];
if ($kategori !== '') {
    $sql .= ' WHERE g.category = ?';
    $params[] = $kategori;
}
$sql .= ' ORDER BY g.is_featured DESC, g.taken_at DESC, g.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>Galeri</span>
    </nav>
    <h1>Galeri Kegiatan Sekolah</h1>
    <p>Dokumentasi kegiatan belajar mengajar, praktik kejuruan, serta aktivitas siswa <?= e($schoolProfile['school_name']) ?>.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-bar">
      <a class="filter-pill <?= $kategori === '' ? 'active' : '' ?>" href="<?= e(url('galeri.php')) ?>">Semua Foto</a>
      <?php foreach ($categories as $cat): ?>
        <a class="filter-pill <?= $kategori === $cat ? 'active' : '' ?>" href="<?= e(url('galeri.php?kategori=' . urlencode($cat))) ?>">
          <?= e($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($items)): ?>
      <div class="alert alert-info">Belum ada foto pada kategori ini.</div>
    <?php else: ?>
      <div class="grid grid-3">
        <?php foreach ($items as $item): ?>
          <?php $imgUrl = asset_url($item['image_path'], 'assets/images/placeholders/galeri-1.svg'); ?>
          <article
            class="card gallery-item reveal"
            data-image="<?= e($imgUrl) ?>"
            data-title="<?= e($item['title']) ?>"
            data-desc="<?= e($item['description'] ?? '') ?>"
            tabindex="0"
            role="button"
            aria-label="Perbesar <?= e($item['title']) ?>">
            <div class="card-media">
              <img src="<?= e($imgUrl) ?>" alt="<?= e($item['title']) ?>">
            </div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge"><?= e($item['category']) ?></span>
                <?php if (!empty($item['taken_at'])): ?>
                  <span><?= e(format_tanggal($item['taken_at'])) ?></span>
                <?php endif; ?>
              </div>
              <h2 class="card-title" style="font-size:1.05rem;"><?= e($item['title']) ?></h2>
              <?php if (!empty($item['description'])): ?>
                <p class="card-text" style="margin-bottom:0;"><?= e($item['description']) ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
