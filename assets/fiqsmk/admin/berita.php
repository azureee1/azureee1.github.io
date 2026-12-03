<?php
$adminTitle = 'Kelola Berita';
$adminNav = 'berita';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();
$majors = get_majors(false);
$errors = [];
$editItem = null;

// Hapus berita
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token CSRF tidak valid.');
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
        $stmt->execute([$id]);
        set_flash('success', 'Berita berhasil dihapus.');
    }
    redirect('admin/berita.php');
}

// Tambah / Edit berita
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token CSRF tidak valid.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'Kegiatan Sekolah'));
        $majorId = ($_POST['major_id'] ?? '') !== '' ? (int)$_POST['major_id'] : null;
        $excerpt = trim((string)($_POST['excerpt'] ?? ''));
        $content = trim((string)($_POST['content'] ?? ''));
        $isPublished = isset($_POST['is_published']) ? 1 : 0;
        $publishedAt = trim((string)($_POST['published_at'] ?? ''));
        $existingImage = trim((string)($_POST['existing_image'] ?? ''));

        if (mb_strlen($title) < 4) $errors[] = 'Judul berita minimal 4 karakter.';
        if ($category === '') $errors[] = 'Kategori wajib diisi.';
        if ($excerpt === '') $errors[] = 'Ringkasan berita wajib diisi.';
        if ($content === '') $errors[] = 'Isi berita wajib diisi.';

        $imagePath = $existingImage !== '' ? $existingImage : 'assets/images/placeholders/berita-1.svg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = upload_image($_FILES['image'], 'berita');
            if (!$upload['success']) {
                $errors[] = $upload['error'];
            } elseif ($upload['path'] !== null) {
                $imagePath = $upload['path'];
            }
        }

        if (empty($errors)) {
            $slug = slugify($title);
            // Pastikan slug unik
            $check = $pdo->prepare('SELECT id FROM news WHERE slug = ? AND id != ?');
            $check->execute([$slug, $id]);
            if ($check->fetch()) {
                $slug .= '-' . time();
            }

            $pubDate = $publishedAt !== '' ? date('Y-m-d H:i:s', strtotime($publishedAt)) : date('Y-m-d H:i:s');

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE news SET major_id = ?, title = ?, slug = ?, category = ?, excerpt = ?, content = ?, image = ?, is_published = ?, published_at = ?
                     WHERE id = ?'
                );
                $stmt->execute([$majorId, $title, $slug, $category, $excerpt, $content, $imagePath, $isPublished, $pubDate, $id]);
                set_flash('success', 'Berita berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO news (admin_id, major_id, title, slug, category, excerpt, content, image, is_published, published_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$admin['id'], $majorId, $title, $slug, $category, $excerpt, $content, $imagePath, $isPublished, $pubDate]);
                set_flash('success', 'Berita baru berhasil ditambahkan.');
            }
            redirect('admin/berita.php');
        }
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM news WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

$allNews = $pdo->query(
    'SELECT n.*, m.code AS major_code
     FROM news n
     LEFT JOIN majors m ON n.major_id = m.id
     ORDER BY n.published_at DESC'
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
  <h2><?= $editItem ? 'Edit Berita' : 'Tambah Berita Baru' ?></h2>
  <form method="post" action="<?= e(url('admin/berita.php')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">
    <input type="hidden" name="existing_image" value="<?= e($editItem['image'] ?? '') ?>">

    <div class="form-grid form-grid-2">
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="title">Judul Berita *</label>
        <input type="text" id="title" name="title" class="form-control" required value="<?= e($editItem['title'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="category">Kategori *</label>
        <input type="text" id="category" name="category" class="form-control" required placeholder="Mis. Kegiatan Sekolah, PPDB, Prestasi" value="<?= e($editItem['category'] ?? 'Kegiatan Sekolah') ?>">
      </div>

      <div class="form-group">
        <label for="major_id">Terkait Jurusan (Opsional)</label>
        <select id="major_id" name="major_id" class="form-control">
          <option value="">-- Umum / Semua Jurusan --</option>
          <?php foreach ($majors as $m): ?>
            <option value="<?= (int)$m['id'] ?>" <?= (int)($editItem['major_id'] ?? 0) === (int)$m['id'] ? 'selected' : '' ?>>
              <?= e($m['code']) ?> — <?= e($m['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="published_at">Tanggal Publikasi</label>
        <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="<?= !empty($editItem['published_at']) ? date('Y-m-d\TH:i', strtotime($editItem['published_at'])) : date('Y-m-d\TH:i') ?>">
      </div>

      <div class="form-group">
        <label for="image">Gambar Berita (JPG/PNG/WEBP, maks 2MB)</label>
        <input type="file" id="image" name="image" class="form-control" accept="image/*">
      </div>

      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="excerpt">Ringkasan Singkat *</label>
        <textarea id="excerpt" name="excerpt" class="form-control" style="min-height:70px;" required><?= e($editItem['excerpt'] ?? '') ?></textarea>
      </div>

      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="content">Isi Lengkap Berita *</label>
        <textarea id="content" name="content" class="form-control" style="min-height:160px;" required><?= e($editItem['content'] ?? '') ?></textarea>
      </div>

      <div class="form-group" style="grid-column: 1 / -1;">
        <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
          <input type="checkbox" name="is_published" value="1" <?= !isset($editItem) || !empty($editItem['is_published']) ? 'checked' : '' ?>>
          <span>Publikasikan berita ini di website</span>
        </label>
      </div>
    </div>

    <div style="margin-top:1rem; display:flex; gap:0.5rem;">
      <button type="submit" class="btn btn-primary"><?= $editItem ? 'Simpan Perubahan' : 'Tambah Berita' ?></button>
      <?php if ($editItem): ?>
        <a href="<?= e(url('admin/berita.php')) ?>" class="btn btn-secondary">Batal</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="panel">
  <h2>Daftar Berita</h2>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($allNews as $row): ?>
          <tr>
            <td>
              <strong><?= e($row['title']) ?></strong>
              <?php if (!empty($row['major_code'])): ?>
                <span class="badge"><?= e($row['major_code']) ?></span>
              <?php endif; ?>
            </td>
            <td><?= e($row['category']) ?></td>
            <td><?= e(format_tanggal($row['published_at'])) ?></td>
            <td>
              <?= $row['is_published'] ? '<span class="badge badge-success">Terbit</span>' : '<span class="badge badge-warning">Draf</span>' ?>
            </td>
            <td style="white-space:nowrap;">
              <a href="<?= e(url('admin/berita.php?edit=' . (int)$row['id'])) ?>" class="btn btn-secondary btn-sm">Edit</a>
              <form method="post" action="<?= e(url('admin/berita.php')) ?>" style="display:inline;" onsubmit="return confirm('Hapus berita ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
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
