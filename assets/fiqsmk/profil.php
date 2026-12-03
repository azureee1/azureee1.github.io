<?php
$pageTitle = 'Profil Sekolah';
$activeNav = 'profil';
require_once __DIR__ . '/includes/header.php';

$facilities = json_decode($schoolProfile['facilities_json'] ?? '[]', true);
if (!is_array($facilities)) $facilities = [];

$teachers = json_decode($schoolProfile['teachers_json'] ?? '[]', true);
if (!is_array($teachers)) $teachers = [];

$missionLines = split_lines($schoolProfile['mission']);
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>Profil Sekolah</span>
    </nav>
    <h1>Profil <?= e($schoolProfile['school_name']) ?></h1>
    <p><?= e($schoolProfile['tagline']) ?></p>
  </div>
</section>

<!-- Informasi Umum & Sejarah -->
<section class="section">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;">
      <div class="form-card reveal">
        <span class="section-eyebrow">Sejarah Singkat</span>
        <h2 class="section-title" style="margin-bottom:1rem;">Perjalanan Sekolah</h2>
        <p style="white-space:pre-line; color:var(--text-muted); margin:0;">
          <?= e($schoolProfile['history']) ?>
        </p>
      </div>

      <div class="form-card reveal">
        <span class="section-eyebrow">Identitas Sekolah</span>
        <h2 class="section-title" style="margin-bottom:1rem;">Informasi Umum</h2>
        <div class="table-wrap">
          <table class="table">
            <tbody>
              <tr>
                <th>Nama Sekolah</th>
                <td><?= e($schoolProfile['school_name']) ?></td>
              </tr>
              <tr>
                <th>NPSN</th>
                <td><?= e($schoolProfile['npsn'] ?: '-') ?></td>
              </tr>
              <tr>
                <th>Akreditasi</th>
                <td><?= e($schoolProfile['accreditation'] ?: '-') ?></td>
              </tr>
              <tr>
                <th>Tahun Berdiri</th>
                <td><?= e($schoolProfile['founded_year'] ?: '-') ?></td>
              </tr>
              <tr>
                <th>Alamat</th>
                <td><?= e($schoolProfile['address']) ?></td>
              </tr>
              <tr>
                <th>Telepon / Email</th>
                <td><?= e($schoolProfile['phone']) ?> / <?= e($schoolProfile['email']) ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Visi & Misi -->
<section class="section section-alt">
  <div class="container">
    <div class="grid grid-2">
      <div class="form-card reveal">
        <span class="section-eyebrow">Arah &amp; Tujuan</span>
        <h2 class="section-title" style="margin-bottom:1rem;">Visi Sekolah</h2>
        <blockquote style="margin:0; padding:1.25rem; background:var(--primary-soft); border-left:4px solid var(--primary); border-radius:8px; font-size:1.05rem; font-weight:600; color:var(--navy);">
          “<?= e($schoolProfile['vision']) ?>”
        </blockquote>
      </div>

      <div class="form-card reveal">
        <span class="section-eyebrow">Langkah Strategis</span>
        <h2 class="section-title" style="margin-bottom:1rem;">Misi Sekolah</h2>
        <ul class="check-list">
          <?php foreach ($missionLines as $misi): ?>
            <li><?= e(preg_replace('/^\d+\.\s*/', '', $misi)) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Fasilitas Sekolah -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-eyebrow">Sarana &amp; Prasarana</span>
        <h2 class="section-title">Fasilitas Pendukung Pembelajaran</h2>
        <p class="section-desc">Lingkungan belajar yang lengkap untuk mendukung teori maupun praktik kejuruan.</p>
      </div>
    </div>

    <div class="grid grid-3">
      <?php foreach ($facilities as $idx => $fac): ?>
        <article class="card feature-card reveal">
          <div class="feature-icon"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></div>
          <h3 class="card-title"><?= e($fac['name'] ?? '') ?></h3>
          <p class="card-text" style="margin-bottom:0;"><?= e($fac['desc'] ?? '') ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Tenaga Pendidik -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header reveal">
      <div>
        <span class="section-eyebrow">Sumber Daya Manusia</span>
        <h2 class="section-title">Pimpinan &amp; Tenaga Pendidik</h2>
        <p class="section-desc">Daftar pimpinan dan perwakilan guru produktif/umum (data contoh yang dapat diperbarui melalui panel admin).</p>
      </div>
    </div>

    <div class="grid grid-3">
      <?php foreach ($teachers as $teacher): ?>
        <article class="card reveal">
          <div class="card-body">
            <span class="badge" style="align-self:flex-start; margin-bottom:0.6rem;"><?= e($teacher['role'] ?? 'Pendidik') ?></span>
            <h3 class="card-title"><?= e($teacher['name'] ?? '') ?></h3>
            <p class="card-text" style="margin-bottom:0;">Bidang / Mata Pelajaran: <?= e($teacher['subject'] ?? '-') ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
