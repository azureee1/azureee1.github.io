<?php
$activeNav = 'berita';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$slug = trim($_GET['slug'] ?? '');
$id = (int)($_GET['id'] ?? 0);

if ($slug !== '') {
    $stmt = $pdo->prepare(
        'SELECT n.*, a.full_name AS author_name, m.code AS major_code, m.name AS major_name
         FROM news n
         LEFT JOIN admins a ON n.admin_id = a.id
         LEFT JOIN majors m ON n.major_id = m.id
         WHERE n.slug = ? AND n.is_published = 1
         LIMIT 1'
    );
    $stmt->execute([$slug]);
} else {
    $stmt = $pdo->prepare(
        'SELECT n.*, a.full_name AS author_name, m.code AS major_code, m.name AS major_name
         FROM news n
         LEFT JOIN admins a ON n.admin_id = a.id
         LEFT JOIN majors m ON n.major_id = m.id
         WHERE n.id = ? AND n.is_published = 1
         LIMIT 1'
    );
    $stmt->execute([$id]);
}

$article = $stmt->fetch();
if (!$article) {
    http_response_code(404);
}

$pageTitle = $article ? $article['title'] : 'Berita Tidak Ditemukan';
$pageDesc = $article ? $article['excerpt'] : '';
require_once __DIR__ . '/includes/header.php';
?>

<?php if (!$article): ?>
  <section class="section">
    <div class="container">
      <div class="alert alert-warning">Berita yang Anda cari tidak ditemukan atau belum dipublikasikan.</div>
      <a href="<?= e(url('berita.php')) ?>" class="btn btn-primary">&larr; Kembali ke Daftar Berita</a>
    </div>
  </section>
<?php else: ?>
  <?php
  $relStmt = $pdo->prepare(
      'SELECT id, title, slug, category, published_at, image
       FROM news
       WHERE is_published = 1 AND id != ?
       ORDER BY published_at DESC
       LIMIT 3'
  );
  $relStmt->execute([$article['id']]);
  $relatedNews = $relStmt->fetchAll();
  ?>

  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= e(url('index.php')) ?>">Beranda</a>
        <span>/</span>
        <a href="<?= e(url('berita.php')) ?>">Berita</a>
        <span>/</span>
        <span>Detail</span>
      </nav>
      <span class="badge badge-accent" style="margin-bottom:0.6rem;"><?= e($article['category']) ?></span>
      <h1><?= e($article['title']) ?></h1>
      <p style="font-size:0.92rem; margin-top:0.5rem;">
        Dipublikasikan pada <?= e(format_tanggal($article['published_at'], true)) ?>
        <?php if (!empty($article['author_name'])): ?>
          &bull; Oleh <?= e($article['author_name']) ?>
        <?php endif; ?>
        <?php if (!empty($article['major_code'])): ?>
          &bull; Jurusan <?= e($article['major_code']) ?>
        <?php endif; ?>
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container" style="max-width: 900px;">
      <article class="form-card">
        <div style="border-radius:12px; overflow:hidden; margin-bottom:1.5rem;">
          <img src="<?= e(asset_url($article['image'], 'assets/images/placeholders/berita-1.svg')) ?>" alt="<?= e($article['title']) ?>" style="width:100%; max-height:460px; object-fit:cover;">
        </div>
        <div style="font-size:1.04rem; line-height:1.85; color:var(--text); white-space:pre-line;">
          <?= e($article['content']) ?>
        </div>
        <div style="margin-top:2rem; padding-top:1.25rem; border-top:1px solid var(--border); display:flex; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
          <a href="<?= e(url('berita.php')) ?>" class="btn btn-outline-dark">&larr; Kembali ke Berita</a>
          <a href="<?= e(url('ppdb.php')) ?>" class="btn btn-accent">Info PPDB Sekolah</a>
        </div>
      </article>
    </div>
  </section>

  <?php if (!empty($relatedNews)): ?>
    <section class="section section-alt">
      <div class="container">
        <h2 class="section-title" style="margin-bottom:1.5rem;">Berita Lainnya</h2>
        <div class="grid grid-3">
          <?php foreach ($relatedNews as $rel): ?>
            <article class="card">
              <div class="card-media">
                <img src="<?= e(asset_url($rel['image'], 'assets/images/placeholders/berita-1.svg')) ?>" alt="<?= e($rel['title']) ?>">
              </div>
              <div class="card-body">
                <div class="card-meta">
                  <span class="badge badge-accent"><?= e($rel['category']) ?></span>
                  <span><?= e(format_tanggal($rel['published_at'])) ?></span>
                </div>
                <h3 class="card-title">
                  <a href="<?= e(url('berita-detail.php?slug=' . urlencode($rel['slug']))) ?>" style="color:inherit;">
                    <?= e($rel['title']) ?>
                  </a>
                </h3>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
