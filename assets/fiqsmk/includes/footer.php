<?php
/**
 * Footer Publik
 */
if (!isset($schoolProfile)) {
    $schoolProfile = get_school_profile();
}
if (!isset($navMajors)) {
    $navMajors = get_majors(true);
}
?>
  </main>

  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <h3><?= e($schoolProfile['school_name']) ?></h3>
          <p style="font-size:0.92rem; line-height:1.65; margin-bottom:1rem;">
            <?= e($schoolProfile['tagline']) ?>
          </p>
          <div class="social-links">
            <?php if (!empty($schoolProfile['facebook_url'])): ?>
              <a class="social-link" href="<?= e($schoolProfile['facebook_url']) ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
            <?php endif; ?>
            <?php if (!empty($schoolProfile['instagram_url'])): ?>
              <a class="social-link" href="<?= e($schoolProfile['instagram_url']) ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
            <?php endif; ?>
            <?php if (!empty($schoolProfile['youtube_url'])): ?>
              <a class="social-link" href="<?= e($schoolProfile['youtube_url']) ?>" target="_blank" rel="noopener noreferrer">YouTube</a>
            <?php endif; ?>
            <?php if (!empty($schoolProfile['tiktok_url'])): ?>
              <a class="social-link" href="<?= e($schoolProfile['tiktok_url']) ?>" target="_blank" rel="noopener noreferrer">TikTok</a>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <h4>Navigasi</h4>
          <ul class="footer-links">
            <li><a href="<?= e(url('index.php')) ?>">Beranda</a></li>
            <li><a href="<?= e(url('profil.php')) ?>">Profil Sekolah</a></li>
            <li><a href="<?= e(url('berita.php')) ?>">Berita &amp; Pengumuman</a></li>
            <li><a href="<?= e(url('galeri.php')) ?>">Galeri Kegiatan</a></li>
            <li><a href="<?= e(url('ppdb.php')) ?>">Informasi PPDB</a></li>
            <li><a href="<?= e(url('kontak.php')) ?>">Kontak Kami</a></li>
          </ul>
        </div>

        <div>
          <h4>Kompetensi Keahlian</h4>
          <ul class="footer-links">
            <?php foreach ($navMajors as $m): ?>
              <li>
                <a href="<?= e(url('jurusan.php?slug=' . urlencode($m['slug']))) ?>">
                  <?= e($m['code']) ?> — <?= e($m['name']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h4>Kontak Sekolah</h4>
          <ul class="footer-links" style="font-size:0.9rem;">
            <li><strong>Alamat:</strong><br><?= e($schoolProfile['address']) ?></li>
            <li><strong>Telepon:</strong> <?= e($schoolProfile['phone']) ?></li>
            <?php if (!empty($schoolProfile['whatsapp'])): ?>
              <li><strong>WhatsApp:</strong> <?= e($schoolProfile['whatsapp']) ?></li>
            <?php endif; ?>
            <li><strong>Email:</strong> <a href="mailto:<?= e($schoolProfile['email']) ?>"><?= e($schoolProfile['email']) ?></a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> <?= e($schoolProfile['school_name']) ?>. Seluruh hak cipta dilindungi.</span>
        <span>Portal Informasi &amp; PPDB Sekolah</span>
      </div>
    </div>
  </footer>

  <!-- Lightbox Modal untuk Galeri -->
  <div class="lightbox" id="galleryLightbox" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="lightbox-content">
      <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Tutup pratinjau">&times;</button>
      <img id="lightboxImg" src="" alt="">
      <div class="lightbox-caption">
        <h3 id="lightboxTitle" style="margin:0 0 0.25rem; color:var(--navy);"></h3>
        <p id="lightboxDesc" style="margin:0; color:var(--text-muted); font-size:0.92rem;"></p>
      </div>
    </div>
  </div>

  <script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
