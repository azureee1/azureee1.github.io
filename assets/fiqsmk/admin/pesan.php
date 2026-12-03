<?php
$adminTitle = 'Pesan Formulir Kontak';
$adminNav = 'pesan';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token CSRF tidak valid.');
    } else {
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'mark_read') {
            $stmt = $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?');
            $stmt->execute([$id]);
            set_flash('success', 'Pesan ditandai telah dibaca.');
        } elseif ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = ?');
            $stmt->execute([$id]);
            set_flash('success', 'Pesan berhasil dihapus.');
        }
    }
    redirect('admin/pesan.php');
}

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC')->fetchAll();
?>

<div class="panel">
  <h2>Daftar Pesan Masuk (<?= count($messages) ?>)</h2>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Pengirim</th>
          <th>Subjek &amp; Isi Pesan</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($messages)): ?>
          <tr><td colspan="5">Belum ada pesan dari formulir kontak.</td></tr>
        <?php else: ?>
          <?php foreach ($messages as $m): ?>
            <tr>
              <td>
                <strong><?= e($m['name']) ?></strong><br>
                <small><?= e($m['email']) ?></small>
                <?php if (!empty($m['phone'])): ?>
                  <br><small>Telp: <?= e($m['phone']) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <strong><?= e($m['subject']) ?></strong>
                <div style="margin-top:0.3rem; color:var(--muted); white-space:pre-line;"><?= e($m['message']) ?></div>
              </td>
              <td style="white-space:nowrap;"><?= e(format_tanggal($m['created_at'], true)) ?></td>
              <td>
                <?= $m['is_read'] ? '<span class="badge badge-success">Dibaca</span>' : '<span class="badge badge-danger">Baru</span>' ?>
              </td>
              <td style="white-space:nowrap;">
                <?php if (!$m['is_read']): ?>
                  <form method="post" action="<?= e(url('admin/pesan.php')) ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="mark_read">
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Tandai Dibaca</button>
                  </form>
                <?php endif; ?>
                <form method="post" action="<?= e(url('admin/pesan.php')) ?>" style="display:inline;" onsubmit="return confirm('Hapus pesan ini?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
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

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
