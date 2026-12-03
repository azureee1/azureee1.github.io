<?php
$adminTitle = 'Kelola Galeri';
$adminNav = 'galeri';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();
$majors = get_majors(false);
$errors = [];
$editItem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token CSRF tidak valid.');
    } else {
        $stmt = $pdo->prepare('DELETE FROM gallery WHERE id = ?');
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        set_flash('success', 'Foto galeri berhasil dihapus.');
    }
    redirect('admin/galeri.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token CSRF tidak valid.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'Kegiatan Sekolah'));
        $majorId = ($_POST['major_id'] ?? '') !== '' ? (int)$_POST['major_id'] : null;
        $description = trim((string)($_POST['description'] ?? ''));
        $takenAt = trim((string)($_POST['taken_at'] ?? '')) ?: null;
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $existingImage = trim((string)($_POST['existing_image'] ?? ''));

        if ($title === '') $errors[] = 'Judul foto wajib diisi.';
        if ($category === '') $errors[] = 'Kategori wajib diisi.';

        $imagePath = $existingImage !== '' ? $existingImage : 'assets/images/placeholders/galeri-1.svg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = upload_image($_FILES['image'], 'galeri');
            if (!$upload['success']) {
                $errors[] = $upload['error'];
            } elseif ($upload['path'] !== null) {
                $imagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE gallery SET major_id = ?, title = ?, category = ?, description = ?, image_path = ?, taken_at = ?, is_featured = ? WHERE id = ?'
                );
                $stmt->execute([$majorId, $title, $category, $description, $imagePath, $takenAt, $isFeatured, $id]);
                set_flash('success', 'Item galeri berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO gallery (major_id, admin_id, title, category, description, image_path, taken_at, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$majorId, $admin['id'], $title, $category, $description, $imagePath, $takenAt, $isFeatured]);
                set_flash('success', 'Foto baru berhasil ditambahkan ke galeri.');
            }
            redirect('admin/galeri.php');
        }
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

$rows = $pdo->query(
    'SELECT g.*, m.code AS major_code FROM gallery g LEFT JOIN majors m ON g.major_id = m.id ORDER BY g.created_at DESC'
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
  <h2><?= $editItem ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' ?></h2>
  <form method="post" action="<?= e(url('admin/galeri.php')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">
    <input type="hidden" name="existing_image" value="<?= e($editItem['image_path'] ?? '') ?>">

    <div class="form-grid form-grid-2">
      <div class="form-group">
        <label for="title">Judul Foto *</label>
        <input type="text" id="title" name="title" class="form-control" required value="<?= e($editItem['title'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="category">Kategori *</label>
        <input type="text" id="category" name="category" class="form-control" required placeholder="Mis. TKJ, AK, TKR, Kegiatan Sekolah" value="<?= e($editItem['category'] ?? 'Kegiatan Sekolah') ?>">
      </div>

      <div class="form-group">
        <label for="major_id">Terkait Jurusan (Opsional)</label>
        <select id="major_id" name="major_id" class="form-control">
          <option value="">-- Umum --</option>
          <?php foreach ($majors as $m): ?>
            <option value="<?= (int)$m['id'] ?>" <?= (int)($editItem['major_id'] ?? 0) === (int)$m['id'] ? 'selected' : '' ?>>
              <?= e($m['code']) ?> — <?= e($m['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="taken_at">Tanggal Kegiatan</label>
        <input type="date" id="taken_at" name="taken_at" class="form-control" value="<?= e($editItem['taken_at'] ?? date('Y-m-d')) ?>">
      </div>

      <div class="form-group">
        <label for="image">File Foto (JPG/PNG/WEBP, maks 2MB)</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/*">
      </div>

      <div class="form-group" style="display:flex; justify-content:flex-end;">
        <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; margin-top:1.5rem;">
          <input type="checkbox" name="is_featured" value="1" <?= !empty($editItem['is_featured']) ? 'checked' : '' ?>>
          <span>Tampilkan di Beranda (Unggulan)</span>
        </label>
      </div>

      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="description">Keterangan Singkat</label>
        <textarea id="description" name="description" class="form-control" style="min-height:70px;"><?= e($editItem['description'] ?? '') ?></textarea>
      </div>
    </div>

    <div style="margin-top:1rem; display:flex; gap:0.5rem;">
      <button type="submit" class="btn btn-primary"><?= $editItem ? 'Simpan Perubahan' : 'Simpan ke Galeri' ?></button>
      <?php if ($editItem): ?>
        <a href="<?= e(url('admin/galeri.php')) ?>" class="btn btn-secondary">Batal</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="panel">
  <h2>Daftar Foto Galeri</h2>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Pratinjau</th>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td>
              <img src="<?= e(asset_url($r['image_path'], 'assets/images/placeholders/galeri-1.svg')) ?>" alt="<?= e($r['title']) ?>" width="84" style="border-radius:6px;">
            </td>
            <td>
              <strong><?= e($r['title']) ?></strong>
              <?php if ($r['is_featured']): ?><span class="badge badge-success">Beranda</span><?php endif; ?>
            </td>
            <td><?= e($r['category']) ?></td>
            <td><?= e($r['taken_at'] ? format_tanggal($r['taken_at']) : '-') ?></td>
            <td style="white-space:nowrap;">
              <a href="<?= e(url('admin/galeri.php?edit=' . (int)$r['id'])) ?>" class="btn btn-secondary btn-sm">Edit</a>
              <form method="post" action="<?= e(url('admin/galeri.php')) ?>" style="display:inline;" onsubmit="return confirm('Hapus foto ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
