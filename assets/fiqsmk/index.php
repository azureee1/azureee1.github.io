<?php
$pageTitle = 'Beranda';
$activeNav = 'beranda';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();

// Ambil berita terbaru (3 item)
$latestNews = $pdo->query(
    'SELECT id, title, slug, category, excerpt, image, published_at
     FROM news
     WHERE is_published = 1
     ORDER BY published_at DESC
     LIMIT 3'
)->fetchAll();

// Ambil pengumuman aktif (maksimal 2 item untuk banner info)
$activeAnnouncements = $pdo->query(
    'SELECT id, title, content, priority
     FROM announcements
     WHERE is_active = 1
       AND (start_date IS NULL OR start_date <= CURDATE())
       AND (end_date IS NULL OR end_date >= CURDATE())
     ORDER BY FIELD(priority, "mendesak", "penting", "normal"), created_at DESC
     LIMIT 2'
)->fetchAll();

// Ambil galeri unggulan (6 item)
$featuredGallery = $pdo->query(
    'SELECT id, title, category, description, image_path
     FROM gallery
     ORDER BY is_featured DESC, created_at DESC
     LIMIT 6'
)->fetchAll();
?>

<!-- Hero Section -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="hero-badge">Penerimaan Peserta Didik Baru (PPDB) Dibuka</span>
      <h1><?= e($schoolProfile['school_name']) ?></h1>
      <p><?= e($schoolProfile['tagline']) ?>. Membentuk generasi terampil di bidang Teknik Komputer &amp; Jaringan, Akuntansi, dan Teknik Kendaraan Ringan.</p>
      <div class="hero-actions">
        <a href="<?= e(url('ppdb.php')) ?>" class="btn btn-accent">Daftar PPDB Sekarang</a>
        <a href="<?= e(url('profil.php')) ?>" class="btn btn-outline">Kenali Sekolah Kami</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat">
          <strong>3</strong>
          <span>Kompetensi Keahlian</span>
        </div>
        <div class="hero-stat">
          <strong><?= e($schoolProfile['founded_year'] ?: '2008') ?></strong>
          <span>Tahun Berdiri</span>
        </div>
        <div class="hero-stat">
          <strong>Praktik</strong>
          <span>Berbasis Industri</span>
        </div>
      </div>
    </div>

    <div class="hero-media">
      <img src="<?= e(asset_url('assets/images/placeholders/hero-sekolah.svg', 'assets/images/placeholders/hero-sekolah.svg')) ?>" alt="Gedung <?= e($schoolProfile['school_name']) ?>">
    </div>
  </div>
</section>

<!-- Pengumuman Penting (Jika Ada) -->
<?php if (!empty($activeAnnouncements)): ?>
  <section class="section" style="padding: 1.75rem 0 0;">
    <div class="container">
      <div class="grid grid-2">
        <?php foreach ($activeAnnouncements as $ann): ?>
          <div class="alert <?= $ann['priority'] === 'mendesak' ? 'alert-error' : ($ann['priority'] === 'penting' ? 'alert-warning' : 'alert-info') ?>" style="margin-bottom:0;">
            <strong>Pengumuman <?= $ann['priority'] !== 'normal' ? '(' . e(ucfirst($ann['priority'])) . ')' : '' ?>:</strong>
            <?= e($ann['title']) ?>
            <div style="font-size:0.88rem; margin-top:0.25rem;"><?= e($ann['content']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- Sambutan Kepala Sekolah -->
<section class="section">
  <div class="container">
    <div class="welcome-box reveal">
      <div class="welcome-photo">
        <img src="<?= e(asset_url($schoolProfile['principal_photo'], 'assets/images/placeholders/kepala-sekolah.svg')) ?>" alt="Foto <?= e($schoolProfile['principal_name']) ?>">
      </div>
      <div>
        <span class="section-eyebrow">Sambutan Kepala Sekolah</span>
        <h2 class="section-title" style="margin-bottom:0.85rem;">Selamat Datang di <?= e($schoolProfile['school_name']) ?></h2>
        <div style="color:var(--text-muted); white-space:pre-line; margin-bottom:1.15rem;">
          <?= e($schoolProfile['principal_message']) ?>
        </div>
        <div>
          <strong style="color:var(--navy); display:block;"><?= e($schoolProfile['principal_name']) ?></strong>
          <span style="font-size:0.88rem; color:var(--text-muted);"><?= e($schoolProfile['principal_title']) ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Profil Singkat & Keunggulan Sekolah -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-eyebrow">Mengapa Memilih Kami</span>
        <h2 class="section-title">Keunggulan <?= e($schoolProfile['school_name']) ?></h2>
        <p class="section-desc">Kombinasi pembelajaran praktik, pembinaan karakter, dan kemitraan industri untuk mencetak lulusan siap bersaing.</p>
      </div>
      <a href="<?= e(url('profil.php')) ?>" class="btn btn-outline-dark">Lihat Profil Lengkap</a>
    </div>

    <div class="grid grid-4">
      <article class="card feature-card reveal">
        <div class="feature-icon">01</div>
        <h3 class="card-title">Kurikulum Relevan</h3>
        <p class="card-text">Materi kejuruan disesuaikan dengan kebutuhan dunia usaha dan dunia industri (DUDI) terkini.</p>
      </article>
      <article class="card feature-card reveal">
        <div class="feature-icon">02</div>
        <h3 class="card-title">Fasilitas Praktik</h3>
        <p class="card-text">Laboratorium komputer, simulasi akuntansi, dan bengkel otomotif untuk menunjang pembelajaran langsung.</p>
      </article>
      <article class="card feature-card reveal">
        <div class="feature-icon">03</div>
        <h3 class="card-title">Pendidik Kompeten</h3>
        <p class="card-text">Dibimbing oleh tenaga pendidik berpengalaman dan praktisi kejuruan yang berdedikasi.</p>
      </article>
      <article class="card feature-card reveal">
        <div class="feature-icon">04</div>
        <h3 class="card-title">Siap Kerja &amp; Kuliah</h3>
        <p class="card-text">Program Praktik Kerja Lapangan (PKL), uji kompetensi, dan pembinaan karier serta kewirausahaan.</p>
      </article>
    </div>
  </div>
</section>

<!-- Kompetensi Keahlian / Jurusan -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-eyebrow">Program Keahlian</span>
        <h2 class="section-title">Pilihan Jurusan Unggulan</h2>
        <p class="section-desc">Tiga kompetensi keahlian yang dirancang untuk membekali siswa dengan keterampilan profesional.</p>
      </div>
      <a href="<?= e(url('jurusan.php')) ?>" class="btn btn-outline-dark">Semua Jurusan</a>
    </div>

    <div class="grid grid-3">
      <?php foreach ($navMajors as $major): ?>
        <article class="card reveal">
          <div class="card-media">
            <img src="<?= e(asset_url($major['image'], 'assets/images/placeholders/jurusan-' . strtolower($major['slug']) . '.svg')) ?>" alt="<?= e($major['name']) ?>">
          </div>
          <div class="card-body">
            <div class="card-meta">
              <span class="badge"><?= e($major['code']) ?></span>
            </div>
            <h3 class="card-title"><?= e($major['name']) ?></h3>
            <p class="card-text"><?= e($major['summary']) ?></p>
            <a href="<?= e(url('jurusan.php?slug=' . urlencode($major['slug']))) ?>" class="btn btn-primary" style="width:100%;">Pelajari Jurusan</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Berita Terbaru -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-eyebrow">Kabar Sekolah</span>
        <h2 class="section-title">Berita &amp; Informasi Terbaru</h2>
        <p class="section-desc">Ikuti perkembangan kegiatan, prestasi siswa, dan agenda penting sekolah.</p>
      </div>
      <a href="<?= e(url('berita.php')) ?>" class="btn btn-outline-dark">Semua Berita</a>
    </div>

    <?php if (empty($latestNews)): ?>
      <div class="alert alert-info">Belum ada berita yang dipublikasikan.</div>
    <?php else: ?>
      <div class="grid grid-3">
        <?php foreach ($latestNews as $news): ?>
          <article class="card reveal">
            <div class="card-media">
              <img src="<?= e(asset_url($news['image'], 'assets/images/placeholders/berita-1.svg')) ?>" alt="<?= e($news['title']) ?>">
            </div>
            <div class="card-body">
              <div class="card-meta">
                <span class="badge badge-accent"><?= e($news['category']) ?></span>
                <span><?= e(format_tanggal($news['published_at'])) ?></span>
              </div>
              <h3 class="card-title">
                <a href="<?= e(url('berita-detail.php?slug=' . urlencode($news['slug']))) ?>" style="color:inherit;">
                  <?= e($news['title']) ?>
                </a>
              </h3>
              <p class="card-text"><?= e($news['excerpt']) ?></p>
              <a href="<?= e(url('berita-detail.php?slug=' . urlencode($news['slug']))) ?>" style="font-weight:700; font-size:0.92rem;">Baca selengkapnya &rarr;</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Galeri Kegiatan -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-eyebrow">Dokumentasi</span>
        <h2 class="section-title">Galeri Kegiatan Sekolah</h2>
        <p class="section-desc">Potret aktivitas pembelajaran praktik, upacara, dan kegiatan siswa.</p>
      </div>
      <a href="<?= e(url('galeri.php')) ?>" class="btn btn-outline-dark">Lihat Semua Galeri</a>
    </div>

    <div class="grid grid-3">
      <?php foreach ($featuredGallery as $item): ?>
        <?php $imgUrl = asset_url($item['image_path'], 'assets/images/placeholders/galeri-1.svg'); ?>
        <article
          class="card gallery-item reveal"
          data-image="<?= e($imgUrl) ?>"
          data-title="<?= e($item['title']) ?>"
          data-desc="<?= e($item['description'] ?? '') ?>"
          tabindex="0"
          role="button"
          aria-label="Perbesar foto <?= e($item['title']) ?>">
          <div class="card-media">
            <img src="<?= e($imgUrl) ?>" alt="<?= e($item['title']) ?>">
          </div>
          <div class="card-body" style="padding:1rem 1.2rem;">
            <div class="card-meta" style="margin-bottom:0.35rem;">
              <span class="badge"><?= e($item['category']) ?></span>
            </div>
            <h3 class="card-title" style="font-size:1rem; margin-bottom:0;"><?= e($item['title']) ?></h3>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Ajakan Mendaftar PPDB -->
<section class="section" style="padding-top: 1rem;">
  <div class="container">
    <div class="cta-banner reveal">
      <div>
        <h2>Siap Bergabung Bersama <?= e($schoolProfile['school_name']) ?>?</h2>
        <p>Daftarkan diri Anda secara online melalui portal PPDB. Pilih jurusan TKJ, Akuntansi, atau Teknik Kendaraan Ringan sesuai minat dan bakat Anda.</p>
      </div>
      <div style="display:flex; flex-wrap:wrap; gap:0.75rem;">
        <a href="<?= e(url('ppdb.php')) ?>" class="btn btn-accent">Daftar PPDB Online</a>
        <a href="<?= e(url('kontak.php')) ?>" class="btn btn-outline">Hubungi Panitia</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
