<?php
$adminTitle = 'Dashboard Admin';
$adminNav = 'dashboard';
require_once __DIR__ . '/includes/admin-header.php';

$pdo = getDB();
$countNews = (int)$pdo->query('SELECT COUNT(*) FROM news')->fetchColumn();
$countAnn = (int)$pdo->query('SELECT COUNT(*) FROM announcements WHERE is_active = 1')->fetchColumn();
$countGallery = (int)$pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn();
$countReg = (int)$pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
$countUnreadMsg = (int)$pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

$recentRegs = $pdo->query(
    'SELECT r.registration_number, r.full_name, r.status, r.created_at, m.code AS major_code
     FROM registrations r
     JOIN majors m ON r.major_id = m.id
     ORDER BY r.created_at DESC
     LIMIT 5'
)->fetchAll();

$recentMsgs = $pdo->query(
    'SELECT id, name, subject, is_read, created_at
     FROM contact_messages
     ORDER BY created_at DESC
     LIMIT 5'
)->fetchAll();
?>

<div class="stats-grid">
  <div class="stat-card">
    <span>Total Berita</span>
    <strong><?= $countNews ?></strong>
  </div>
  <div class="stat-card">
    <span>Pengumuman Aktif</span>
    <strong><?= $countAnn ?></strong>
  </div>
  <div class="stat-card">
    <span>Foto Galeri</span>
    <strong><?= $countGallery ?></strong>
  </div>
  <div class="stat-card">
    <span>Pendaftar PPDB</span>
    <strong><?= $countReg ?></strong>
  </div>
  <div class="stat-card">
    <span>Pesan Belum Dibaca</span>
    <strong><?= $countUnreadMsg ?></strong>
  </div>
</div>

<div class="form-grid form-grid-2">
  <div class="panel">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem;">
      <h2 style="margin:0;">Pendaftar PPDB Terbaru</h2>
      <a href="<?= e(url('admin/ppdb.php')) ?>" class="btn btn-secondary btn-sm">Kelola</a>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>No. Daftar</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentRegs)): ?>
            <tr><td colspan="4">Belum ada pendaftar.</td></tr>
          <?php else: ?>
            <?php foreach ($recentRegs as $reg): ?>
              <tr>
                <td><?= e($reg['registration_number']) ?></td>
                <td><?= e($reg['full_name']) ?></td>
                <td><span class="badge"><?= e($reg['major_code']) ?></span></td>
                <td><span class="badge badge-warning"><?= e(ucfirst($reg['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem;">
      <h2 style="margin:0;">Pesan Kontak Terbaru</h2>
      <a href="<?= e(url('admin/pesan.php')) ?>" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Pengirim</th>
            <th>Subjek</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentMsgs)): ?>
            <tr><td colspan="3">Belum ada pesan masuk.</td></tr>
          <?php else: ?>
            <?php foreach ($recentMsgs as $msg): ?>
              <tr>
                <td><?= e($msg['name']) ?></td>
                <td><?= e($msg['subject']) ?></td>
                <td>
                  <?php if ($msg['is_read']): ?>
                    <span class="badge badge-success">Dibaca</span>
                  <?php else: ?>
                    <span class="badge badge-danger">Baru</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
