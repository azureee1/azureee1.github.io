<?php
require_once __DIR__ . '/config/db.php';

$bundle      = loadProfileBundle($pdo);
$profile     = $bundle['profile'];
$skills      = $bundle['skills'];
$projects    = $bundle['projects'];
$experiences = $bundle['experiences'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($profile['full_name']) ?> // Cyber Profile</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Orbitron:wght@600;700;800;900&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Boot Preloader -->
  <div id="preloader">
    <div class="boot-box">
      <div class="boot-header">
        <span>CYBER_OS // BOOT_SEQUENCE</span>
        <span>NODE: FIQIH-01</span>
      </div>
      <div id="boot-log" class="boot-log"></div>
      <div class="boot-progress-wrap">
        <div id="boot-bar" class="boot-progress-bar"></div>
      </div>
    </div>
  </div>

  <!-- Cyber Canvas, Grid, Scanlines & Cursor Glow -->
  <canvas id="cyber-canvas"></canvas>
  <div class="cyber-grid-overlay"></div>
  <div class="scanlines"></div>
  <div class="cursor-glow"></div>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container nav-inner">
      <a href="#home" class="brand">
        <span class="brand-bracket">[</span>
        <span>FIQIH.SEC</span>
        <span class="brand-bracket">]</span>
      </a>

      <ul id="nav-links" class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#timeline">Timeline</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="admin.php">Admin</a></li>
      </ul>

      <div class="nav-actions">
        <span class="db-pill <?= $dbConnected ? 'online' : 'demo' ?>" title="<?= $dbConnected ? 'Terhubung ke MySQL' : 'Mode Demo (Import SQL di phpMyAdmin)' ?>">
          <span class="dot-pulse"></span>
          <?= $dbConnected ? 'DB: ONLINE' : 'DB: DEMO' ?>
        </span>
        <button id="matrix-toggle" class="btn-icon" type="button">MATRIX: OFF</button>
        <button id="nav-toggle" class="nav-toggle" type="button">MENU</button>
      </div>
    </div>
  </nav>

  <?php if (!$dbConnected): ?>
  <div class="container">
    <div class="db-alert-banner">
      <span>
        <strong>[INFO DATABASE]</strong> Website berjalan dalam <em>Mode Demo</em>. Untuk mengaktifkan database MySQL, import file <code>database/fiqih_profile.sql</code> ke <strong>phpMyAdmin</strong>.
      </span>
    </div>
  </div>
  <?php endif; ?>

  <!-- Hero Section -->
  <header id="home" class="hero">
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="status-badge">
          <span class="dot-pulse"></span>
          <span><?= e($profile['status_text']) ?></span>
        </div>

        <div class="hero-kicker">// IDENTITY_VERIFIED :: <?= e($profile['handle']) ?></div>
        <h1 class="glitch" data-text="<?= e($profile['full_name']) ?>">
          <?= e($profile['full_name']) ?>
        </h1>

        <div class="typing-line">
          &gt; <span id="typed-role" class="typed-text" data-roles="<?= e($profile['roles_typing']) ?>"></span><span class="cursor-blink"></span>
        </div>

        <p class="hero-tagline"><?= e($profile['tagline']) ?></p>

        <div class="btn-row">
          <a href="#projects" class="cyber-btn cyber-btn-primary">Lihat Proyek</a>
          <a href="#contact" class="cyber-btn cyber-btn-outline">Kirim Transmisi</a>
        </div>

        <div class="hud-stats">
          <div class="hud-stat">
            <div class="hud-stat-val" data-count="<?= count($projects) ?>" data-suffix="+">0</div>
            <div class="hud-stat-lbl">Cyber Projects</div>
          </div>
          <div class="hud-stat">
            <div class="hud-stat-val" data-count="<?= count($skills) ?>">0</div>
            <div class="hud-stat-lbl">Core Modules</div>
          </div>
          <div class="hud-stat">
            <div class="hud-stat-val" data-count="99" data-suffix="%">0</div>
            <div class="hud-stat-lbl">System Uptime</div>
          </div>
        </div>
      </div>

      <!-- Holographic Profile Photo -->
      <div class="avatar-stage">
        <div id="holo-frame" class="holo-frame">
          <div class="holo-ring"></div>
          <div class="holo-ring ring-2"></div>
          <div class="holo-img-wrap">
            <img src="<?= e($profile['avatar_path']) ?>" alt="Foto Profil <?= e($profile['full_name']) ?>">
            <div class="holo-laser"></div>
            <div class="holo-hud-bar">
              <span>ID: <?= e(strtoupper($profile['handle'])) ?></span>
              <span>CLEARANCE: LVL-9</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- About & Interactive Terminal -->
  <section id="about" class="section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-tag">// 01. SYSTEM_DOSSIER</span>
        <h2 class="section-title">Tentang <span><?= e($profile['full_name']) ?></span></h2>
      </div>

      <div class="about-grid">
        <div class="cyber-panel reveal">
          <p><?= nl2br(e($profile['bio'])) ?></p>

          <div class="spec-list">
            <div class="spec-item">
              <div class="spec-label">Primary Role</div>
              <div class="spec-value"><?= e($profile['role_primary']) ?></div>
            </div>
            <div class="spec-item">
              <div class="spec-label">Location Node</div>
              <div class="spec-value"><?= e($profile['location']) ?></div>
            </div>
            <div class="spec-item">
              <div class="spec-label">Email</div>
              <div class="spec-value"><?= e($profile['email']) ?></div>
            </div>
            <div class="spec-item">
              <div class="spec-label">Database Engine</div>
              <div class="spec-value">MySQL / phpMyAdmin</div>
            </div>
          </div>
        </div>

        <!-- Interactive Terminal -->
        <div class="terminal-window reveal">
          <div class="terminal-bar">
            <div class="term-dots"><span></span><span></span><span></span></div>
            <span>root@fiqih-node:~</span>
            <span>INTERACTIVE SHELL</span>
          </div>
          <div id="term-body" class="terminal-body" data-name="<?= e($profile['full_name']) ?>" data-role="<?= e($profile['role_primary']) ?>">
            <div class="term-line ok">[SYS] Cyber Shell siap digunakan.</div>
            <div class="term-line">Ketik <strong>help</strong> lalu tekan Enter (atau coba: <em>whoami</em>, <em>skills</em>, <em>projects</em>, <em>matrix</em>).</div>
          </div>
          <div class="terminal-input-row">
            <span>fiqih@cybernode:~$</span>
            <input id="term-input" type="text" placeholder="ketik perintah..." autocomplete="off">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Skills Section -->
  <section id="skills" class="section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-tag">// 02. SKILL_MATRIX</span>
        <h2 class="section-title">Keahlian &amp; <span>Teknologi</span></h2>
      </div>

      <div id="skill-filters" class="filter-bar reveal">
        <button class="filter-btn active" data-filter="all" type="button">ALL MODULES</button>
        <button class="filter-btn" data-filter="Cyber & Network" type="button">CYBER &amp; NETWORK</button>
        <button class="filter-btn" data-filter="Web & Backend" type="button">WEB &amp; BACKEND</button>
        <button class="filter-btn" data-filter="System & Tools" type="button">SYSTEM &amp; TOOLS</button>
      </div>

      <div class="skills-grid">
        <?php foreach ($skills as $skill): ?>
        <div class="skill-card reveal" data-cat="<?= e($skill['category']) ?>">
          <div class="skill-top">
            <span class="skill-name"><?= e($skill['name']) ?></span>
            <div class="skill-meta">
              <span class="skill-tag"><?= e($skill['code_tag']) ?></span>
              <span class="skill-pct"><?= (int)$skill['level_percent'] ?>%</span>
            </div>
          </div>
          <div class="skill-track">
            <div class="skill-fill" data-level="<?= (int)$skill['level_percent'] ?>"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Projects Section -->
  <section id="projects" class="section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-tag">// 03. DEPLOYED_ARCHIVES</span>
        <h2 class="section-title">Proyek <span>Unggulan</span></h2>
      </div>

      <div id="project-filters" class="filter-bar reveal">
        <button class="filter-btn active" data-filter="all" type="button">ALL</button>
        <button class="filter-btn" data-filter="cyber" type="button">CYBER</button>
        <button class="filter-btn" data-filter="network" type="button">NETWORK</button>
        <button class="filter-btn" data-filter="web" type="button">WEB</button>
      </div>

      <div class="projects-grid">
        <?php foreach ($projects as $project): ?>
        <article class="project-card reveal" data-cat="<?= e($project['category']) ?>">
          <div>
            <div class="project-head">
              <span class="project-cat">// <?= e(strtoupper($project['category'])) ?></span>
              <span class="project-badge"><?= e($project['badge']) ?></span>
            </div>
            <h3 class="project-title"><?= e($project['title']) ?></h3>
            <p class="project-desc"><?= e($project['description']) ?></p>
          </div>
          <div>
            <div class="tech-chips">
              <?php foreach (explode(',', $project['tech_stack']) as $tech): ?>
                <?php if (trim($tech) !== ''): ?>
                  <span class="tech-chip"><?= e(trim($tech)) ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
            <div class="project-links">
              <a href="<?= e($project['demo_url']) ?>" target="_blank" rel="noopener">[ LIVE_DEMO ]</a>
              <a href="<?= e($project['repo_url']) ?>" target="_blank" rel="noopener">[ SOURCE_CODE ]</a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Experience & Education Timeline -->
  <section id="timeline" class="section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-tag">// 04. LOG_HISTORY</span>
        <h2 class="section-title">Pengalaman &amp; <span>Sertifikasi</span></h2>
      </div>

      <div class="timeline">
        <?php foreach ($experiences as $exp): ?>
        <div class="timeline-item reveal">
          <div class="timeline-meta">
            <span><?= e($exp['period']) ?></span>
            <span>TYPE: <?= e(strtoupper($exp['exp_type'])) ?></span>
          </div>
          <h3 class="timeline-title"><?= e($exp['title']) ?></h3>
          <div class="timeline-org"><?= e($exp['organization']) ?></div>
          <p><?= e($exp['description']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="section">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-tag">// 05. ENCRYPTED_UPLINK</span>
        <h2 class="section-title">Hubungi <span>Saya</span></h2>
      </div>

      <div class="contact-grid">
        <div class="cyber-panel reveal">
          <h3>Koneksi Langsung</h3>
          <p style="color: var(--text-muted); margin-top: 6px;">
            Pesan dari formulir ini akan langsung tersimpan ke tabel <code>messages</code> di database MySQL (phpMyAdmin).
          </p>

          <div class="contact-cards">
            <div class="contact-item">
              <span>EMAIL_ADDRESS</span>
              <strong><?= e($profile['email']) ?></strong>
            </div>
            <div class="contact-item">
              <span>PHONE / WHATSAPP</span>
              <strong><?= e($profile['phone']) ?></strong>
            </div>
            <div class="contact-item">
              <span>BASE_LOCATION</span>
              <strong><?= e($profile['location']) ?></strong>
            </div>
          </div>

          <div class="social-links">
            <a href="<?= e($profile['github_url']) ?>" target="_blank" rel="noopener">GITHUB</a>
            <a href="<?= e($profile['instagram_url']) ?>" target="_blank" rel="noopener">INSTAGRAM</a>
            <a href="<?= e($profile['linkedin_url']) ?>" target="_blank" rel="noopener">LINKEDIN</a>
          </div>
        </div>

        <div class="cyber-panel reveal">
          <form id="cyber-contact-form" class="cyber-form">
            <div class="form-row-2">
              <div class="form-group">
                <label for="sender_name">Nama Pengirim</label>
                <input id="sender_name" name="sender_name" type="text" placeholder="Masukkan nama Anda" required>
              </div>
              <div class="form-group">
                <label for="sender_email">Email Pengirim</label>
                <input id="sender_email" name="sender_email" type="email" placeholder="nama@email.com" required>
              </div>
            </div>
            <div class="form-group">
              <label for="subject">Subjek Transmisi</label>
              <input id="subject" name="subject" type="text" placeholder="Kolaborasi Proyek / Pertanyaan" required>
            </div>
            <div class="form-group">
              <label for="message">Isi Pesan</label>
              <textarea id="message" name="message" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
            </div>
            <button type="submit" class="cyber-btn cyber-btn-primary">Kirim Pesan ke Database</button>
            <div id="form-feedback" class="form-feedback"></div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      &copy; <?= date('Y') ?> <?= e($profile['full_name']) ?> // CYBER_PROFILE_SYSTEM &bull; Powered by PHP &amp; MySQL (phpMyAdmin)
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
