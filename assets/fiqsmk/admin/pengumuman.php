<?php
$adminTitle = 'Kelola Pengumuman';
$adminNav = 'pengumuman';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();
$errors = [];
$editItem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token CSRF tidak valid.');
    } else {
        $stmt = $pdo->prepare('DELETE FROM announcements WHERE id = ?');
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        set_flash('success', 'Pengumuman berhasil dihapus.');
    }
    redirect('admin/pengumuman.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token CSRF tidak valid.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $content = trim((string)($_POST['content'] ?? ''));
        $priority = $_POST['priority'] ?? 'normal';
        $startDate = trim((string)($_POST['start_date'] ?? '')) ?: null;
        $endDate = trim((string)($_POST['end_date'] ?? '')) ?: null;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($title === '') $errors[] = 'Judul pengumuman wajib diisi.';
        if ($content === '') $errors[] = 'Isi pengumuman wajib diisi.';
        if (!in_array($priority, ['normal', 'penting', 'mendesak'], true)) $priority = 'normal';

        if (empty($errors)) {
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE announcements SET title = ?, content = ?, priority = ?, start_date = ?, end_date = ?, is_active = ? WHERE id = ?'
                );
                $stmt->execute([$title, $content, $priority, $startDate, $endDate, $isActive, $id]);
                set_flash('success', 'Pengumuman berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO announcements (admin_id, title, content, priority, start_date, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$admin['id'], $title, $content, $priority, $startDate, $endDate, $isActive]);
                set_flash('success', 'Pengumuman baru berhasil ditambahkan.');
            }
            redirect('admin/pengumuman.php');
        }
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM announcements WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

$rows = $pdo->query('SELECT * FROM announcements ORDER BY created_at DESC')->fetchAll();
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <ul style="margin:0 0 0 1.2rem; padding:0;">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="panel">
  <h2><?= $editItem ? 'Edit Pengumuman' : 'Tambah Pengumuman Baru' ?></h2>
  <form method="post" action="<?= e(url('admin/pengumuman.php')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">

    <div class="form-grid form-grid-2">
      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="title">Judul Pengumuman *</label>
        <input type="text" id="title" name="title" class="form-control" required value="<?= e($editItem['title'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="priority">Prioritas</label>
        <select id="priority" name="priority" class="form-control">
          <option value="normal" <?= ($editItem['priority'] ?? '') === 'normal' ? 'selected' : '' ?>>Normal</option>
          <option value="penting" <?= ($editItem['priority'] ?? '') === 'penting' ? 'selected' : '' ?>>Penting</option>
          <option value="mendesak" <?= ($editItem['priority'] ?? '') === 'mendesak' ? 'selected' : '' ?>>Mendesak</option>
        </select>
      </div>

      <div class="form-group" style="display:flex; justify-content:flex-end;">
        <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer; margin-top:1.5rem;">
          <input type="checkbox" name="is_active" value="1" <?= !isset($editItem) || !empty($editItem['is_active']) ? 'checked' : '' ?>>
          <span>Aktifkan Pengumuman</span>
        </label>
      </div>

      <div class="form-group">
        <label for="start_date">Tanggal Mulai (Opsional)</label>
        <input type="date" id="start_date" name="start_date" class="form-control" value="<?= e($editItem['start_date'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="end_date">Tanggal Selesai (Opsional)</label>
        <input type="date" id="end_date" name="end_date" class="form-control" value="<?= e($editItem['end_date'] ?? '') ?>">
      </div>

      <div class="form-group" style="grid-column: 1 / -1;">
        <label for="content">Isi Pengumuman *</label>
        <textarea id="content" name="content" class="form-control" required><?= e($editItem['content'] ?? '') ?></textarea>
      </div>
    </div>

    <div style="margin-top:1rem; display:flex; gap:0.5rem;">
      <button type="submit" class="btn btn-primary"><?= $editItem ? 'Simpan Perubahan' : 'Simpan Pengumuman' ?></button>
      <?php if ($editItem): ?>
        <a href="<?= e(url('admin/pengumuman.php')) ?>" class="btn btn-secondary">Batal</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="panel">
  <h2>Daftar Pengumuman</h2>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Judul</th>
          <th>Prioritas</th>
          <th>Periode</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><strong><?= e($r['title']) ?></strong></td>
            <td><span class="badge"><?= e(ucfirst($r['priority'])) ?></span></td>
            <td><?= e($r['start_date'] ?: '-') ?> s.d. <?= e($r['end_date'] ?: '-') ?></td>
            <td><?= $r['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-warning">Nonaktif</span>' ?></td>
            <td style="white-space:nowrap;">
              <a href="<?= e(url('admin/pengumuman.php?edit=' . (int)$r['id'])) ?>" class="btn btn-secondary btn-sm">Edit</a>
              <form method="post" action="<?= e(url('admin/pengumuman.php')) ?>" style="display:inline;" onsubmit="return confirm('Hapus pengumuman ini?');">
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
