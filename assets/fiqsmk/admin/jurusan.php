<?php
$adminTitle = 'Kelola Informasi Jurusan';
$adminNav = 'jurusan';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token CSRF tidak valid.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $shortNote = trim((string)($_POST['short_note'] ?? ''));
        $summary = trim((string)($_POST['summary'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $competencies = trim((string)($_POST['competencies'] ?? ''));
        $facilities = trim((string)($_POST['facilities'] ?? ''));
        $studentProjects = trim((string)($_POST['student_projects'] ?? ''));
        $careerProspects = trim((string)($_POST['career_prospects'] ?? ''));
        $existingImage = trim((string)($_POST['existing_image'] ?? ''));

        if ($name === '' || $summary === '' || $description === '') {
            $errors[] = 'Nama jurusan, ringkasan, dan deskripsi wajib diisi.';
        }

        $imagePath = $existingImage;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = upload_image($_FILES['image'], 'jurusan');
            if (!$upload['success']) {
                $errors[] = $upload['error'];
            } elseif ($upload['path'] !== null) {
                $imagePath = $upload['path'];
            }
        }

        if (empty($errors) && $id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE majors
                 SET name = ?, short_note = ?, summary = ?, description = ?, competencies = ?, facilities = ?, student_projects = ?, career_prospects = ?, image = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $name, $shortNote, $summary, $description, $competencies, $facilities, $studentProjects, $careerProspects, $imagePath, $id
            ]);
            set_flash('success', 'Informasi jurusan berhasil diperbarui.');
            redirect('admin/jurusan.php?edit=' . $id);
        }
    }
}

$majors = get_majors(false);
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : (int)($majors[0]['id'] ?? 0);
$editMajor = null;
foreach ($majors as $m) {
    if ((int)$m['id'] === $editId) {
        $editMajor = $m;
        break;
    }
}
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <ul style="margin:0 0 0 1.2rem; padding:0;">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="panel">
  <h2>Pilih Jurusan untuk Diedit</h2>
  <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
    <?php foreach ($majors as $m): ?>
      <a href="<?= e(url('admin/jurusan.php?edit=' . (int)$m['id'])) ?>" class="btn <?= (int)$m['id'] === $editId ? 'btn-primary' : 'btn-secondary' ?>">
        <?= e($m['code']) ?> — <?= e($m['name']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if ($editMajor): ?>
  <div class="panel">
    <h2>Edit Jurusan: <?= e($editMajor['code']) ?> — <?= e($editMajor['name']) ?></h2>
    <p style="font-size:0.88rem; color:var(--muted); margin-top:0;">
      Untuk daftar Kompetensi, Fasilitas, Proyek Siswa, dan Prospek Karier, pisahkan setiap poin dengan <strong>baris baru (Enter)</strong>.
    </p>
    <form method="post" action="<?= e(url('admin/jurusan.php?edit=' . (int)$editMajor['id'])) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$editMajor['id'] ?>">
      <input type="hidden" name="existing_image" value="<?= e($editMajor['image'] ?? '') ?>">

      <div class="form-grid form-grid-2">
        <div class="form-group">
          <label for="name">Nama / Kepanjangan Jurusan *</label>
          <input type="text" id="name" name="name" class="form-control" required value="<?= e($editMajor['name']) ?>">
        </div>

        <div class="form-group">
          <label for="short_note">Catatan Penamaan (Opsional)</label>
          <input type="text" id="short_note" name="short_note" class="form-control" value="<?= e($editMajor['short_note'] ?? '') ?>">
        </div>

        <div class="form-group" style="grid-column: 1 / -1;">
          <label for="summary">Ringkasan Singkat *</label>
          <textarea id="summary" name="summary" class="form-control" style="min-height:65px;" required><?= e($editMajor['summary']) ?></textarea>
        </div>

        <div class="form-group" style="grid-column: 1 / -1;">
          <label for="description">Deskripsi Lengkap *</label>
          <textarea id="description" name="description" class="form-control" required><?= e($editMajor['description']) ?></textarea>
        </div>

        <div class="form-group">
          <label for="competencies">Kompetensi yang Dipelajari (per baris)</label>
          <textarea id="competencies" name="competencies" class="form-control"><?= e($editMajor['competencies']) ?></textarea>
        </div>

        <div class="form-group">
          <label for="facilities">Fasilitas &amp; Laboratorium (per baris)</label>
          <textarea id="facilities" name="facilities" class="form-control"><?= e($editMajor['facilities']) ?></textarea>
        </div>

        <div class="form-group">
          <label for="student_projects">Kegiatan &amp; Proyek Siswa (per baris)</label>
          <textarea id="student_projects" name="student_projects" class="form-control"><?= e($editMajor['student_projects']) ?></textarea>
        </div>

        <div class="form-group">
          <label for="career_prospects">Prospek Karier (per baris)</label>
          <textarea id="career_prospects" name="career_prospects" class="form-control"><?= e($editMajor['career_prospects']) ?></textarea>
        </div>

        <div class="form-group" style="grid-column: 1 / -1;">
          <label for="image">Ganti Gambar Jurusan (Opsional, maks 2MB)</label>
          <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>
      </div>

      <div style="margin-top:1rem;">
        <button type="submit" class="btn btn-primary">Simpan Perubahan Jurusan</button>
      </div>
    </form>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
