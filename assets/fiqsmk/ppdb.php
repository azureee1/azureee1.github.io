<?php
$pageTitle = 'PPDB Online';
$activeNav = 'ppdb';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$ppdb = $pdo->query('SELECT * FROM ppdb_info ORDER BY id ASC LIMIT 1')->fetch();
$majors = get_majors(true);

$selectedMajorSlug = trim($_GET['jurusan'] ?? '');
$errors = [];
$successRegNumber = null;

$formData = [
    'major_id'        => '',
    'full_name'       => '',
    'nisn'            => '',
    'gender'          => 'L',
    'birth_place'     => '',
    'birth_date'      => '',
    'previous_school' => '',
    'phone'           => '',
    'email'           => '',
    'parent_name'     => '',
    'parent_phone'    => '',
    'address'         => '',
];

// Pre-select jurusan jika datang dari halaman jurusan
if ($selectedMajorSlug !== '') {
    foreach ($majors as $m) {
        if ($m['slug'] === $selectedMajorSlug) {
            $formData['major_id'] = (string)$m['id'];
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } elseif (empty($ppdb['is_open'])) {
        $errors[] = 'Maaf, pendaftaran PPDB saat ini sedang ditutup.';
    } else {
        foreach ($formData as $key => $val) {
            $formData[$key] = trim((string)($_POST[$key] ?? ''));
        }

        $majorId = (int)$formData['major_id'];
        $validMajorIds = array_column($majors, 'id');
        if (!in_array($majorId, $validMajorIds, true)) {
            $errors[] = 'Silakan pilih kompetensi keahlian (jurusan) yang valid.';
        }
        if (mb_strlen($formData['full_name']) < 3) {
            $errors[] = 'Nama lengkap calon siswa minimal 3 karakter.';
        }
        if (!preg_match('/^[0-9]{8,20}$/', $formData['nisn'])) {
            $errors[] = 'NISN harus berupa angka 8 hingga 20 digit.';
        }
        if (!in_array($formData['gender'], ['L', 'P'], true)) {
            $errors[] = 'Pilih jenis kelamin yang valid.';
        }
        if ($formData['birth_place'] === '' || $formData['birth_date'] === '') {
            $errors[] = 'Tempat dan tanggal lahir wajib diisi.';
        }
        if ($formData['previous_school'] === '') {
            $errors[] = 'Asal sekolah (SMP/MTs) wajib diisi.';
        }
        if (mb_strlen($formData['phone']) < 8) {
            $errors[] = 'Nomor HP/WhatsApp siswa wajib diisi dengan benar.';
        }
        if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format alamat email tidak valid.';
        }
        if ($formData['parent_name'] === '' || mb_strlen($formData['parent_phone']) < 8) {
            $errors[] = 'Nama dan nomor HP orang tua/wali wajib diisi.';
        }
        if (mb_strlen($formData['address']) < 8) {
            $errors[] = 'Alamat lengkap wajib diisi.';
        }

        if (empty($errors)) {
            $regNumber = 'PPDB-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $stmt = $pdo->prepare(
                'INSERT INTO registrations
                 (major_id, registration_number, full_name, nisn, gender, birth_place, birth_date, previous_school, phone, email, parent_name, parent_phone, address)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $majorId,
                $regNumber,
                $formData['full_name'],
                $formData['nisn'],
                $formData['gender'],
                $formData['birth_place'],
                $formData['birth_date'],
                $formData['previous_school'],
                $formData['phone'],
                $formData['email'] !== '' ? $formData['email'] : null,
                $formData['parent_name'],
                $formData['parent_phone'],
                $formData['address'],
            ]);

            $successRegNumber = $regNumber;
            // Reset form
            foreach ($formData as $k => $v) {
                $formData[$k] = $k === 'gender' ? 'L' : '';
            }
        }
    }
}

$steps = json_decode($ppdb['steps_json'] ?? '[]', true) ?: [];
$requirements = json_decode($ppdb['requirements_json'] ?? '[]', true) ?: [];
$schedule = json_decode($ppdb['schedule_json'] ?? '[]', true) ?: [];

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>PPDB</span>
    </nav>
    <span class="badge badge-accent" style="margin-bottom:0.6rem;">Tahun Ajaran <?= e($ppdb['academic_year'] ?? '2026/2027') ?></span>
    <h1><?= e($ppdb['hero_title'] ?? 'Penerimaan Peserta Didik Baru (PPDB)') ?></h1>
    <p><?= e($ppdb['description'] ?? '') ?></p>
  </div>
</section>

<!-- Tahapan & Persyaratan -->
<section class="section">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;">
      <div class="form-card reveal">
        <span class="section-eyebrow">Alur Pendaftaran</span>
        <h2 class="section-title" style="margin-bottom:1rem;">Tahapan PPDB</h2>
        <div style="display:grid; gap:1rem;">
          <?php foreach ($steps as $st): ?>
            <div style="padding:0.9rem 1rem; border:1px solid var(--border); border-radius:10px; background:var(--bg);">
              <strong style="color:var(--navy); display:block; margin-bottom:0.2rem;"><?= e($st['step'] ?? '') ?></strong>
              <span style="font-size:0.92rem; color:var(--text-muted);"><?= e($st['detail'] ?? '') ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div style="display:grid; gap:1.5rem;">
        <div class="form-card reveal">
          <span class="section-eyebrow">Dokumen Wajib</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Persyaratan Pendaftaran</h2>
          <ul class="check-list">
            <?php foreach ($requirements as $req): ?>
              <li><?= e($req) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="form-card reveal">
          <span class="section-eyebrow">Timeline</span>
          <h2 class="section-title" style="margin-bottom:1rem;">Jadwal PPDB</h2>
          <div class="table-wrap">
            <table class="table">
              <thead>
                <tr>
                  <th>Tahap / Gelombang</th>
                  <th>Tanggal</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($schedule as $row): ?>
                  <tr>
                    <td><?= e($row['phase'] ?? '') ?></td>
                    <td><?= e($row['date'] ?? '') ?></td>
                    <td><span class="badge"><?= e($row['status'] ?? '-') ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php if (!empty($ppdb['contact_person'])): ?>
            <p style="margin:0.85rem 0 0; font-size:0.9rem; color:var(--text-muted);">
              <strong>Narahubung:</strong> <?= e($ppdb['contact_person']) ?>
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Formulir Pendaftaran -->
<section class="section section-alt" id="formulir-ppdb">
  <div class="container" style="max-width: 900px;">
    <div class="section-header">
      <div>
        <span class="section-eyebrow">Pendaftaran Daring</span>
        <h2 class="section-title">Formulir Pendaftaran Siswa Baru</h2>
        <p class="section-desc">Isi data calon peserta didik dengan lengkap dan sesuai dokumen resmi.</p>
      </div>
    </div>

    <?php if ($successRegNumber !== null): ?>
      <div class="alert alert-success" role="alert">
        <strong>Pendaftaran Berhasil Dikirim!</strong><br>
        Nomor Pendaftaran Anda: <strong style="font-size:1.1rem;"><?= e($successRegNumber) ?></strong><br>
        Silakan simpan nomor pendaftaran ini dan lakukan verifikasi berkas di sekretariat PPDB <?= e($schoolProfile['school_name']) ?>.
      </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error" role="alert">
        <strong>Terdapat kesalahan pada isian formulir:</strong>
        <ul style="margin:0.4rem 0 0 1.2rem; padding:0;">
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if (empty($ppdb['is_open'])): ?>
      <div class="alert alert-warning">
        Pendaftaran PPDB online saat ini sedang <strong>ditutup</strong>. Silakan hubungi pihak sekolah melalui halaman <a href="<?= e(url('kontak.php')) ?>">Kontak</a>.
      </div>
    <?php else: ?>
      <form class="form-card" method="post" action="<?= e(url('ppdb.php#formulir-ppdb')) ?>">
        <?= csrf_field() ?>
        <div class="form-grid form-grid-2">
          <div class="form-group" style="grid-column: 1 / -1;">
            <label for="major_id">Pilihan Kompetensi Keahlian (Jurusan) *</label>
            <select id="major_id" name="major_id" class="form-control" required>
              <option value="">-- Pilih Jurusan --</option>
              <?php foreach ($majors as $m): ?>
                <option value="<?= (int)$m['id'] ?>" <?= (string)$m['id'] === $formData['major_id'] ? 'selected' : '' ?>>
                  <?= e($m['code']) ?> — <?= e($m['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="full_name">Nama Lengkap Calon Siswa *</label>
            <input type="text" id="full_name" name="full_name" class="form-control" required value="<?= e($formData['full_name']) ?>">
          </div>

          <div class="form-group">
            <label for="nisn">NISN *</label>
            <input type="text" id="nisn" name="nisn" class="form-control" required placeholder="Contoh: 0091234567" value="<?= e($formData['nisn']) ?>">
          </div>

          <div class="form-group">
            <label for="gender">Jenis Kelamin *</label>
            <select id="gender" name="gender" class="form-control" required>
              <option value="L" <?= $formData['gender'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
              <option value="P" <?= $formData['gender'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
            </select>
          </div>

          <div class="form-group">
            <label for="previous_school">Asal Sekolah (SMP/MTs) *</label>
            <input type="text" id="previous_school" name="previous_school" class="form-control" required value="<?= e($formData['previous_school']) ?>">
          </div>

          <div class="form-group">
            <label for="birth_place">Tempat Lahir *</label>
            <input type="text" id="birth_place" name="birth_place" class="form-control" required value="<?= e($formData['birth_place']) ?>">
          </div>

          <div class="form-group">
            <label for="birth_date">Tanggal Lahir *</label>
            <input type="date" id="birth_date" name="birth_date" class="form-control" required value="<?= e($formData['birth_date']) ?>">
          </div>

          <div class="form-group">
            <label for="phone">No. HP / WhatsApp Siswa *</label>
            <input type="tel" id="phone" name="phone" class="form-control" required placeholder="08xxxxxxxxxx" value="<?= e($formData['phone']) ?>">
          </div>

          <div class="form-group">
            <label for="email">Email Siswa (Opsional)</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= e($formData['email']) ?>">
          </div>

          <div class="form-group">
            <label for="parent_name">Nama Orang Tua / Wali *</label>
            <input type="text" id="parent_name" name="parent_name" class="form-control" required value="<?= e($formData['parent_name']) ?>">
          </div>

          <div class="form-group">
            <label for="parent_phone">No. HP Orang Tua / Wali *</label>
            <input type="tel" id="parent_phone" name="parent_phone" class="form-control" required placeholder="08xxxxxxxxxx" value="<?= e($formData['parent_phone']) ?>">
          </div>

          <div class="form-group" style="grid-column: 1 / -1;">
            <label for="address">Alamat Lengkap *</label>
            <textarea id="address" name="address" class="form-control" required><?= e($formData['address']) ?></textarea>
          </div>
        </div>

        <div style="margin-top:1.25rem;">
          <button type="submit" class="btn btn-primary">Kirim Pendaftaran PPDB</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
