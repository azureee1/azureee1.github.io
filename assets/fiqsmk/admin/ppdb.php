<?php
$adminTitle = 'Kelola PPDB & Pendaftar';
$adminNav = 'ppdb';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();
$errors = [];

// Update status pendaftar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_registration') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token CSRF tidak valid.');
    } else {
        $regId = (int)($_POST['reg_id'] ?? 0);
        $status = $_POST['status'] ?? 'menunggu';
        $notes = trim((string)($_POST['notes'] ?? ''));
        if (in_array($status, ['menunggu', 'diverifikasi', 'diterima', 'ditolak'], true)) {
            $stmt = $pdo->prepare('UPDATE registrations SET status = ?, notes = ? WHERE id = ?');
            $stmt->execute([$status, $notes, $regId]);
            set_flash('success', 'Status pendaftar berhasil diperbarui.');
        }
    }
    redirect('admin/ppdb.php');
}

// Hapus pendaftar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_registration') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token CSRF tidak valid.');
    } else {
        $stmt = $pdo->prepare('DELETE FROM registrations WHERE id = ?');
        $stmt->execute([(int)($_POST['reg_id'] ?? 0)]);
        set_flash('success', 'Data pendaftar berhasil dihapus.');
    }
    redirect('admin/ppdb.php');
}

// Update info PPDB
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_info') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token CSRF tidak valid.';
    } else {
        $academicYear = trim((string)($_POST['academic_year'] ?? ''));
        $isOpen = isset($_POST['is_open']) ? 1 : 0;
        $heroTitle = trim((string)($_POST['hero_title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $contactPerson = trim((string)($_POST['contact_person'] ?? ''));
        $requirementsLines = split_lines((string)($_POST['requirements_text'] ?? ''));
        $stepsJson = trim((string)($_POST['steps_json'] ?? '[]'));
        $scheduleJson = trim((string)($_POST['schedule_json'] ?? '[]'));

        if ($academicYear === '' || $heroTitle === '') {
            $errors[] = 'Tahun ajaran dan judul PPDB wajib diisi.';
        }
        if (json_decode($stepsJson, true) === null) {
            $errors[] = 'Format JSON Tahapan PPDB tidak valid.';
        }
        if (json_decode($scheduleJson, true) === null) {
            $errors[] = 'Format JSON Jadwal PPDB tidak valid.';
        }

        if (empty($errors)) {
            $reqJson = json_encode($requirementsLines, JSON_UNESCAPED_UNICODE);
            $stmt = $pdo->prepare(
                'UPDATE ppdb_info SET academic_year = ?, is_open = ?, hero_title = ?, description = ?, requirements_json = ?, steps_json = ?, schedule_json = ?, contact_person = ? WHERE id = 1'
            );
            $stmt->execute([$academicYear, $isOpen, $heroTitle, $description, $reqJson, $stepsJson, $scheduleJson, $contactPerson]);
            set_flash('success', 'Informasi PPDB berhasil diperbarui.');
            redirect('admin/ppdb.php');
        }
    }
}

$ppdb = $pdo->query('SELECT * FROM ppdb_info ORDER BY id ASC LIMIT 1')->fetch();
$reqList = json_decode($ppdb['requirements_json'] ?? '[]', true) ?: [];
$reqText = implode("\n", $reqList);

$registrations = $pdo->query(
    'SELECT r.*, m.code AS major_code
     FROM registrations r
     JOIN majors m ON r.major_id = m.id
     ORDER BY r.created_at DESC'
)->fetchAll();
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <ul style="margin:0 0 0 1.2rem; padding:0;">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="panel">
  <h2>Daftar Pendaftar PPDB (<?= count($registrations) ?>)</h2>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>No. Daftar</th>
          <th>Nama &amp; NISN</th>
          <th>Jurusan</th>
          <th>Asal Sekolah &amp; Kontak</th>
          <th>Status &amp; Catatan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($registrations)): ?>
          <tr><td colspan="6">Belum ada data pendaftar PPDB.</td></tr>
        <?php else: ?>
          <?php foreach ($registrations as $reg): ?>
            <tr>
              <td>
                <strong><?= e($reg['registration_number']) ?></strong><br>
                <small style="color:var(--muted);"><?= e(format_tanggal($reg['created_at'])) ?></small>
              </td>
              <td>
                <strong><?= e($reg['full_name']) ?></strong><br>
                <small>NISN: <?= e($reg['nisn']) ?> (<?= e($reg['gender']) ?>)</small>
              </td>
              <td><span class="badge"><?= e($reg['major_code']) ?></span></td>
              <td>
                <?= e($reg['previous_school']) ?><br>
                <small>HP: <?= e($reg['phone']) ?> / Ortu: <?= e($reg['parent_phone']) ?></small>
              </td>
              <td>
                <form method="post" action="<?= e(url('admin/ppdb.php')) ?>" style="display:flex; flex-direction:column; gap:0.35rem;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update_registration">
                  <input type="hidden" name="reg_id" value="<?= (int)$reg['id'] ?>">
                  <select name="status" class="form-control" style="padding:0.3rem 0.5rem; font-size:0.82rem;">
                    <?php foreach (['menunggu', 'diverifikasi', 'diterima', 'ditolak'] as $st): ?>
                      <option value="<?= $st ?>" <?= $reg['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <input type="text" name="notes" class="form-control" style="padding:0.3rem 0.5rem; font-size:0.82rem;" placeholder="Catatan panitia" value="<?= e($reg['notes'] ?? '') ?>">
                  <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </form>
              </td>
              <td>
                <form method="post" action="<?= e(url('admin/ppdb.php')) ?>" onsubmit="return confirm('Hapus data pendaftar ini?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete_registration">
                  <input type="hidden" name="reg_id" value="<?= (int)$reg['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="panel">
  <h2>Pengaturan Informasi &amp; Jadwal PPDB</h2>
  <form method="post" action="<?= e(url('admin/ppdb.php')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_info">
    <div class="form-grid form-grid-2">
      <div class="form-group">
        <label for="academic_year">Tahun Ajaran *</label>
        <input type="text" id="academic_year" name="academic_year" class="form-control" required value="<?= e($ppdb['academic_year'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="contact_person">Narahubung PPDB</label>
        <input type="text" id="contact_person" name="contact_person" class="form-control" value="<?= e($ppdb['contact_person'] ?? '') ?>">
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="hero_title">Judul Halaman PPDB *</label>
        <input type="text" id="hero_title" name="hero_title" class="form-control" required value="<?= e($ppdb['hero_title'] ?? '') ?>">
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="description">Deskripsi Singkat</label>
        <textarea id="description" name="description" class="form-control"><?= e($ppdb['description'] ?? '') ?></textarea>
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="requirements_text">Persyaratan (satu poin per baris)</label>
        <textarea id="requirements_text" name="requirements_text" class="form-control"><?= e($reqText) ?></textarea>
      </div>
      <div class="form-group">
        <label for="steps_json">Tahapan PPDB (Format JSON)</label>
        <textarea id="steps_json" name="steps_json" class="form-control" style="font-family:monospace; font-size:0.82rem; min-height:150px;"><?= e(json_encode(json_decode($ppdb['steps_json'] ?? '[]'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></textarea>
      </div>
      <div class="form-group">
        <label for="schedule_json">Jadwal PPDB (Format JSON)</label>
        <textarea id="schedule_json" name="schedule_json" class="form-control" style="font-family:monospace; font-size:0.82rem; min-height:150px;"><?= e(json_encode(json_decode($ppdb['schedule_json'] ?? '[]'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></textarea>
      </div>
      <div class="form-group" style="grid-column: 1 / -1;">
        <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
          <input type="checkbox" name="is_open" value="1" <?= !empty($ppdb['is_open']) ? 'checked' : '' ?>>
          <span>Buka Pendaftaran PPDB Online</span>
        </label>
      </div>
    </div>
    <div style="margin-top:1rem;">
      <button type="submit" class="btn btn-primary">Simpan Informasi PPDB</button>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
