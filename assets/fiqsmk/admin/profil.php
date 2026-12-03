<?php
$adminTitle = 'Profil & Kontak Sekolah';
$adminNav = 'profil';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token CSRF tidak valid.';
    } else {
        $schoolName = trim((string)($_POST['school_name'] ?? ''));
        $tagline = trim((string)($_POST['tagline'] ?? ''));
        $npsn = trim((string)($_POST['npsn'] ?? ''));
        $accreditation = trim((string)($_POST['accreditation'] ?? ''));
        $history = trim((string)($_POST['history'] ?? ''));
        $vision = trim((string)($_POST['vision'] ?? ''));
        $mission = trim((string)($_POST['mission'] ?? ''));
        $principalName = trim((string)($_POST['principal_name'] ?? ''));
        $principalMessage = trim((string)($_POST['principal_message'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $whatsapp = trim((string)($_POST['whatsapp'] ?? ''));
        $mapEmbed = trim((string)($_POST['map_embed'] ?? ''));
        $facebookUrl = trim((string)($_POST['facebook_url'] ?? ''));
        $instagramUrl = trim((string)($_POST['instagram_url'] ?? ''));
        $youtubeUrl = trim((string)($_POST['youtube_url'] ?? ''));
        $tiktokUrl = trim((string)($_POST['tiktok_url'] ?? ''));

        if ($schoolName === '' || $address === '' || $email === '') {
            $errors[] = 'Nama sekolah, alamat, dan email wajib diisi.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'UPDATE school_profiles
                 SET school_name = ?, tagline = ?, npsn = ?, accreditation = ?, history = ?, vision = ?, mission = ?,
                     principal_name = ?, principal_message = ?, address = ?, phone = ?, email = ?, whatsapp = ?,
                     map_embed = ?, facebook_url = ?, instagram_url = ?, youtube_url = ?, tiktok_url = ?
                 WHERE id = 1'
            );
            $stmt->execute([
                $schoolName, $tagline, $npsn, $accreditation, $history, $vision, $mission,
                $principalName, $principalMessage, $address, $phone, $email, $whatsapp,
                $mapEmbed, $facebookUrl, $instagramUrl, $youtubeUrl, $tiktokUrl
            ]);
            set_flash('success', 'Profil & kontak sekolah berhasil diperbarui.');
            redirect('admin/profil.php');
        }
    }
}

$profile = $pdo->query('SELECT * FROM school_profiles ORDER BY id ASC LIMIT 1')->fetch();
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <ul style="margin:0 0 0 1.2rem; padding:0;">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="panel">
  <h2>Perbarui Profil, Kontak &amp; Media Sosial Sekolah</h2>
  <form method="post" action="<?= e(url('admin/profil.php')) ?>">
    <?= csrf_field() ?>
    <div class="form-grid form-grid-2">
      <div class="form-group">
        <label for="school_name">Nama Sekolah *</label>
        <input type="text" id="school_name" name="school_name" class="form-control" required value="<?= e($profile['school_name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="tagline">Tagline / Slogan</label>
        <input type="text" id="tagline" name="tagline" class="form-control" value="<?= e($profile['tagline'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="npsn">NPSN</label>
        <input type="text" id="npsn" name="npsn" class="form-control" value="<?= e($profile['npsn'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="accreditation">Akreditasi</label>
        <input type="text" id="accreditation" name="accreditation" class="form-control" value="<?= e($profile['accreditation'] ?? '') ?>">
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="history">Sejarah Sekolah</label>
        <textarea id="history" name="history" class="form-control"><?= e($profile['history'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label for="vision">Visi Sekolah</label>
        <textarea id="vision" name="vision" class="form-control"><?= e($profile['vision'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label for="mission">Misi Sekolah</label>
        <textarea id="mission" name="mission" class="form-control"><?= e($profile['mission'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label for="principal_name">Nama Kepala Sekolah</label>
        <input type="text" id="principal_name" name="principal_name" class="form-control" value="<?= e($profile['principal_name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="email">Email Resmi *</label>
        <input type="email" id="email" name="email" class="form-control" required value="<?= e($profile['email'] ?? '') ?>">
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="principal_message">Sambutan Kepala Sekolah</label>
        <textarea id="principal_message" name="principal_message" class="form-control"><?= e($profile['principal_message'] ?? '') ?></textarea>
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="address">Alamat Lengkap *</label>
        <input type="text" id="address" name="address" class="form-control" required value="<?= e($profile['address'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="phone">Telepon</label>
        <input type="text" id="phone" name="phone" class="form-control" value="<?= e($profile['phone'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="whatsapp">WhatsApp</label>
        <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="<?= e($profile['whatsapp'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="facebook_url">URL Facebook</label>
        <input type="url" id="facebook_url" name="facebook_url" class="form-control" value="<?= e($profile['facebook_url'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="instagram_url">URL Instagram</label>
        <input type="url" id="instagram_url" name="instagram_url" class="form-control" value="<?= e($profile['instagram_url'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="youtube_url">URL YouTube</label>
        <input type="url" id="youtube_url" name="youtube_url" class="form-control" value="<?= e($profile['youtube_url'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="tiktok_url">URL TikTok</label>
        <input type="url" id="tiktok_url" name="tiktok_url" class="form-control" value="<?= e($profile['tiktok_url'] ?? '') ?>">
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="map_embed">Kode Embed Peta Google Maps (&lt;iframe ...&gt;)</label>
        <textarea id="map_embed" name="map_embed" class="form-control" style="min-height:70px;"><?= e($profile['map_embed'] ?? '') ?></textarea>
      </div>
    </div>
    <div style="margin-top:1rem;">
      <button type="submit" class="btn btn-primary">Simpan Profil Sekolah</button>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
