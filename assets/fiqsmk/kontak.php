<?php
$pageTitle = 'Kontak Kami';
$activeNav = 'kontak';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$errors = [];
$sent = false;

$form = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'subject' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        foreach ($form as $k => $v) {
            $form[$k] = trim((string)($_POST[$k] ?? ''));
        }

        if (mb_strlen($form['name']) < 2) {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Alamat email tidak valid.';
        }
        if (mb_strlen($form['subject']) < 3) {
            $errors[] = 'Subjek pesan minimal 3 karakter.';
        }
        if (mb_strlen($form['message']) < 10) {
            $errors[] = 'Isi pesan minimal 10 karakter.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $form['name'],
                $form['email'],
                $form['phone'] !== '' ? $form['phone'] : null,
                $form['subject'],
                $form['message'],
            ]);
            $sent = true;
            $form = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>Kontak</span>
    </nav>
    <h1>Hubungi <?= e($schoolProfile['school_name']) ?></h1>
    <p>Kami siap membantu menjawab pertanyaan seputar informasi sekolah, jurusan, kerja sama industri, dan PPDB.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;">
      <!-- Informasi Kontak & Peta -->
      <div style="display:grid; gap:1.5rem;">
        <div class="form-card reveal">
          <span class="section-eyebrow">Informasi Kontak</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Alamat &amp; Layanan Informasi</h2>
          <div style="display:grid; gap:0.85rem; color:var(--text-muted);">
            <div>
              <strong style="color:var(--navy); display:block;">Alamat Sekolah</strong>
              <?= e($schoolProfile['address']) ?>
            </div>
            <div>
              <strong style="color:var(--navy); display:block;">Nomor Telepon</strong>
              <?= e($schoolProfile['phone']) ?>
            </div>
            <?php if (!empty($schoolProfile['whatsapp'])): ?>
              <div>
                <strong style="color:var(--navy); display:block;">WhatsApp</strong>
                <?= e($schoolProfile['whatsapp']) ?>
              </div>
            <?php endif; ?>
            <div>
              <strong style="color:var(--navy); display:block;">Email Resmi</strong>
              <a href="mailto:<?= e($schoolProfile['email']) ?>"><?= e($schoolProfile['email']) ?></a>
            </div>
            <div>
              <strong style="color:var(--navy); display:block;">Jam Operasional</strong>
              Senin – Jumat, pukul 07.30 – 15.30 WIB
            </div>
          </div>
        </div>

        <div class="form-card reveal">
          <span class="section-eyebrow">Lokasi Sekolah</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Peta Lokasi</h2>
          <?php if (!empty($schoolProfile['map_embed']) && strpos($schoolProfile['map_embed'], '<iframe') !== false): ?>
            <div style="border-radius:10px; overflow:hidden;">
              <?= $schoolProfile['map_embed'] ?>
            </div>
          <?php else: ?>
            <div style="background:#e2e8f0; border:2px dashed #94a3b8; border-radius:12px; padding:2.25rem 1.5rem; text-align:center; color:var(--navy);">
              <strong style="display:block; margin-bottom:0.4rem;">Placeholder Peta Lokasi Sekolah</strong>
              <p style="margin:0; font-size:0.9rem; color:var(--text-muted);">
                Sematkan kode <code>&lt;iframe&gt;</code> Google Maps melalui menu <strong>Admin &rarr; Profil Sekolah</strong> agar peta interaktif tampil di sini.
              </p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Formulir Pesan -->
      <div class="form-card reveal">
        <span class="section-eyebrow">Kirim Pesan</span>
        <h2 class="section-title" style="margin-bottom:1rem;">Formulir Kontak</h2>

        <?php if ($sent): ?>
          <div class="alert alert-success" role="alert">
            <strong>Pesan Terkirim!</strong> Terima kasih telah menghubungi kami. Tim sekolah akan segera meninjau dan membalas pesan Anda.
          </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-error" role="alert">
            <strong>Gagal mengirim pesan:</strong>
            <ul style="margin:0.4rem 0 0 1.2rem; padding:0;">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('kontak.php')) ?>">
          <?= csrf_field() ?>
          <div class="form-grid">
            <div class="form-group">
              <label for="name">Nama Lengkap *</label>
              <input type="text" id="name" name="name" class="form-control" required value="<?= e($form['name']) ?>">
            </div>

            <div class="form-group">
              <label for="email">Alamat Email *</label>
              <input type="email" id="email" name="email" class="form-control" required value="<?= e($form['email']) ?>">
            </div>

            <div class="form-group">
              <label for="phone">Nomor Telepon / WhatsApp (Opsional)</label>
              <input type="tel" id="phone" name="phone" class="form-control" value="<?= e($form['phone']) ?>">
            </div>

            <div class="form-group">
              <label for="subject">Subjek Pesan *</label>
              <input type="text" id="subject" name="subject" class="form-control" required value="<?= e($form['subject']) ?>">
            </div>

            <div class="form-group">
              <label for="message">Isi Pesan *</label>
              <textarea id="message" name="message" class="form-control" required><?= e($form['message']) ?></textarea>
            </div>

            <div>
              <button type="submit" class="btn btn-primary" style="width:100%;">Kirim Pesan Sekarang</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
