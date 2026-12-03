document.addEventListener('DOMContentLoaded', () => {
  initPreloader();
  initCyberCanvas();
  initCursorGlow();
  initNavbar();
  initTypingEffect();
  initHoloTilt();
  initScrollReveal();
  initCounters();
  initFilters();
  initTerminal();
  initContactForm();
});

/* 1. Boot Preloader */
function initPreloader() {
  const preloader = document.getElementById('preloader');
  const logEl = document.getElementById('boot-log');
  const barEl = document.getElementById('boot-bar');
  if (!preloader || !logEl || !barEl) return;

  const lines = [
    '[OK] Mounting kernel::cyber_profile_v4...',
    '[OK] Verifying identity: FIQIH SANTOSO...',
    '[OK] Loading neural network particles & HUD...',
    '[READY] System Online. Welcome!'
  ];

  let idx = 0;
  const timer = setInterval(() => {
    if (idx < lines.length) {
      const div = document.createElement('div');
      div.textContent = lines[idx];
      logEl.appendChild(div);
      barEl.style.width = `${((idx + 1) / lines.length) * 100}%`;
      idx++;
    } else {
      clearInterval(timer);
      setTimeout(() => preloader.classList.add('hidden'), 280);
    }
  }, 210);
}

/* 2. Cyber Particle Network + Matrix Rain Canvas */
let matrixMode = false;
function initCyberCanvas() {
  const canvas = document.getElementById('cyber-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  let width = (canvas.width = window.innerWidth);
  let height = (canvas.height = window.innerHeight);

  const mouse = { x: null, y: null };
  window.addEventListener('mousemove', (e) => {
    mouse.x = e.clientX;
    mouse.y = e.clientY;
  });

  const particleCount = Math.min(75, Math.floor((width * height) / 18000));
  const particles = Array.from({ length: particleCount }, () => ({
    x: Math.random() * width,
    y: Math.random() * height,
    vx: (Math.random() - 0.5) * 0.65,
    vy: (Math.random() - 0.5) * 0.65,
    r: Math.random() * 2 + 1
  }));

  const chars = '01FIQIHCYBERSEC#$%@';
  const fontSize = 15;
  let columns = Math.floor(width / fontSize);
  let drops = Array(columns).fill(1);

  window.addEventListener('resize', () => {
    width = canvas.width = window.innerWidth;
    height = canvas.height = window.innerHeight;
    columns = Math.floor(width / fontSize);
    drops = Array(columns).fill(1);
  });

  const toggleBtn = document.getElementById('matrix-toggle');
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      matrixMode = !matrixMode;
      toggleBtn.classList.toggle('active', matrixMode);
      toggleBtn.textContent = matrixMode ? 'MATRIX: ON' : 'MATRIX: OFF';
    });
  }

  function animate() {
    if (matrixMode) {
      ctx.fillStyle = 'rgba(4, 7, 17, 0.12)';
      ctx.fillRect(0, 0, width, height);
      ctx.fillStyle = '#00ff9d';
      ctx.font = `${fontSize}px JetBrains Mono, monospace`;
      for (let i = 0; i < drops.length; i++) {
        const text = chars[Math.floor(Math.random() * chars.length)];
        ctx.fillText(text, i * fontSize, drops[i] * fontSize);
        if (drops[i] * fontSize > height && Math.random() > 0.975) {
          drops[i] = 0;
        }
        drops[i]++;
      }
    } else {
      ctx.clearRect(0, 0, width, height);
      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;
        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(0, 243, 255, 0.75)';
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const q = particles[j];
          const dx = p.x - q.x;
          const dy = p.y - q.y;
          const dist = Math.hypot(dx, dy);
          if (dist < 135) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(q.x, q.y);
            ctx.strokeStyle = `rgba(0, 243, 255, ${(1 - dist / 135) * 0.25})`;
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }

        if (mouse.x !== null) {
          const mdx = p.x - mouse.x;
          const mdy = p.y - mouse.y;
          const mdist = Math.hypot(mdx, mdy);
          if (mdist < 150) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(mouse.x, mouse.y);
            ctx.strokeStyle = `rgba(157, 78, 221, ${(1 - mdist / 150) * 0.45})`;
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }
      }
    }
    requestAnimationFrame(animate);
  }
  animate();
}

/* 3. Cursor Glow */
function initCursorGlow() {
  const glow = document.querySelector('.cursor-glow');
  if (!glow) return;
  window.addEventListener('mousemove', (e) => {
    glow.style.left = `${e.clientX}px`;
    glow.style.top = `${e.clientY}px`;
  });
}

/* 4. Navbar Mobile & Active Link */
function initNavbar() {
  const toggle = document.getElementById('nav-toggle');
  const links = document.getElementById('nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', () => links.classList.toggle('open'));
    links.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => links.classList.remove('open'));
    });
  }
}

/* 5. Typing Effect */
function initTypingEffect() {
  const target = document.getElementById('typed-role');
  if (!target) return;
  const raw = target.dataset.roles || 'Cybersecurity Enthusiast,Network Engineer,Web Developer';
  const roles = raw.split(',').map((s) => s.trim()).filter(Boolean);
  let roleIdx = 0;
  let charIdx = 0;
  let deleting = false;

  function tick() {
    const current = roles[roleIdx] || '';
    if (!deleting) {
      target.textContent = current.slice(0, charIdx + 1);
      charIdx++;
      if (charIdx === current.length) {
        deleting = true;
        setTimeout(tick, 1500);
        return;
      }
    } else {
      target.textContent = current.slice(0, charIdx - 1);
      charIdx--;
      if (charIdx === 0) {
        deleting = false;
        roleIdx = (roleIdx + 1) % roles.length;
      }
    }
    setTimeout(tick, deleting ? 45 : 80);
  }
  tick();
}

/* 6. 3D Holographic Frame Tilt */
function initHoloTilt() {
  const frame = document.getElementById('holo-frame');
  if (!frame) return;
  frame.addEventListener('mousemove', (e) => {
    const rect = frame.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width - 0.5;
    const y = (e.clientY - rect.top) / rect.height - 0.5;
    frame.style.transform = `rotateY(${x * 16}deg) rotateX(${-y * 16}deg)`;
  });
  frame.addEventListener('mouseleave', () => {
    frame.style.transform = 'rotateY(0deg) rotateX(0deg)';
  });
}

/* 7. Scroll Reveal & Skill Bar Fill */
function initScrollReveal() {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          entry.target.querySelectorAll('.skill-fill').forEach((bar) => {
            bar.style.width = `${bar.dataset.level || 0}%`;
          });
        }
      });
    },
    { threshold: 0.14 }
  );

  document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
}

/* 8. Animated HUD Counters */
function initCounters() {
  document.querySelectorAll('[data-count]').forEach((el) => {
    const target = parseInt(el.dataset.count, 10) || 0;
    let current = 0;
    const step = Math.max(1, Math.ceil(target / 30));
    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        el.textContent = el.dataset.suffix ? `${target}${el.dataset.suffix}` : target;
        clearInterval(timer);
      } else {
        el.textContent = current;
      }
    }, 35);
  });
}

/* 9. Skill & Project Filters */
function initFilters() {
  setupFilterGroup('skill-filters', '.skill-card', 'data-cat');
  setupFilterGroup('project-filters', '.project-card', 'data-cat');
}

function setupFilterGroup(containerId, itemSelector, attr) {
  const container = document.getElementById(containerId);
  if (!container) return;
  const buttons = container.querySelectorAll('.filter-btn');
  const items = document.querySelectorAll(itemSelector);

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      buttons.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;
      items.forEach((item) => {
        const match = filter === 'all' || item.getAttribute(attr) === filter;
        item.style.display = match ? '' : 'none';
      });
    });
  });
}

/* 10. Interactive Cyber Terminal */
function initTerminal() {
  const input = document.getElementById('term-input');
  const body = document.getElementById('term-body');
  if (!input || !body) return;

  const profileName = body.dataset.name || 'Fiqih Santoso';
  const profileRole = body.dataset.role || 'Cyber Network & Web Architect';

  const appendLine = (text, cls = '') => {
    const div = document.createElement('div');
    div.className = `term-line ${cls}`;
    div.textContent = text;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
  };

  input.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter') return;
    const cmd = input.value.trim().toLowerCase();
    input.value = '';
    if (!cmd) return;

    appendLine(`fiqih@cybernode:~$ ${cmd}`, 'cmd');

    switch (cmd) {
      case 'help':
        appendLine('Perintah tersedia: whoami, skills, projects, matrix, contact, clear', 'ok');
        break;
      case 'whoami':
        appendLine(`USER: ${profileName} | ROLE: ${profileRole} | STATUS: ONLINE`, 'ok');
        break;
      case 'skills':
        appendLine('Core: Network Security, MikroTik Routing, Linux Server, PHP & MySQL, Cyber UI.', 'ok');
        document.getElementById('skills')?.scrollIntoView({ behavior: 'smooth' });
        break;
      case 'projects':
        appendLine('Membuka modul portofolio proyek...', 'ok');
        document.getElementById('projects')?.scrollIntoView({ behavior: 'smooth' });
        break;
      case 'contact':
        appendLine('Mengarahkan ke terminal komunikasi terenkripsi...', 'ok');
        document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        break;
      case 'matrix':
        document.getElementById('matrix-toggle')?.click();
        appendLine(`Matrix Rain mode: ${matrixMode ? 'ENABLED' : 'DISABLED'}`, 'ok');
        break;
      case 'clear':
        body.innerHTML = '';
        break;
      default:
        appendLine(`Command not found: '${cmd}'. Ketik 'help' untuk daftar perintah.`, 'err');
    }
  });
}

/* 11. AJAX Contact Form */
function initContactForm() {
  const form = document.getElementById('cyber-contact-form');
  const feedback = document.getElementById('form-feedback');
  if (!form || !feedback) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    feedback.className = 'form-feedback';
    feedback.textContent = '> Mengenkripsi & mengirim transmisi...';

    const payload = {
      sender_name: form.sender_name.value.trim(),
      sender_email: form.sender_email.value.trim(),
      subject: form.subject.value.trim(),
      message: form.message.value.trim()
    };

    try {
      const res = await fetch('api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const json = await res.json();
      if (json.ok) {
        feedback.className = 'form-feedback ok';
        feedback.textContent = `> [OK] ${json.message}`;
        form.reset();
      } else {
        feedback.className = 'form-feedback err';
        feedback.textContent = `> [ERR] ${json.message}`;
      }
    } catch (err) {
      feedback.className = 'form-feedback err';
      feedback.textContent = '> [ERR] Gagal menghubungi server PHP.';
    }
  });
}
