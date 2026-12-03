// assets/js/main.js - Animations, Counters & Form Handlers

document.addEventListener('DOMContentLoaded', () => {
    // 1. Navbar scroll shadow
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (!navbar) return;
        if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // 2. Mobile Menu Toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // 3. Scroll Reveal Observer
    const reveals = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    reveals.forEach(el => revealObserver.observe(el));

    // 4. Animated Stat Counters
    const counters = document.querySelectorAll('[data-counter]');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-counter'), 10);
                const suffix = el.getAttribute('data-suffix') || '';
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 45));
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        el.textContent = target + suffix;
                        clearInterval(timer);
                    } else {
                        el.textContent = current + suffix;
                    }
                }, 25);
                counterObserver.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(c => counterObserver.observe(c));

    // 5. PPDB Registration Form AJAX
    const ppdbForm = document.getElementById('ppdb-form');
    if (ppdbForm) {
        ppdbForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = ppdbForm.querySelector('button[type="submit"]');
            const msgBox = document.getElementById('ppdb-feedback');
            const origText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Mengirim...';

            try {
                const formData = new FormData(ppdbForm);
                formData.append('action', 'ppdb');
                const res = await fetch('api/submit.php', { method: 'POST', body: formData });
                const data = await res.json();
                msgBox.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'bg-emerald-50', 'text-emerald-700');
                if (data.success) {
                    msgBox.classList.add('bg-emerald-50', 'text-emerald-700');
                    msgBox.textContent = data.message;
                    ppdbForm.reset();
                } else {
                    msgBox.classList.add('bg-red-50', 'text-red-700');
                    msgBox.textContent = data.message || 'Terjadi kesalahan.';
                }
            } catch (err) {
                msgBox.classList.remove('hidden');
                msgBox.classList.add('bg-red-50', 'text-red-700');
                msgBox.textContent = 'Gagal terhubung ke server.';
            } finally {
                btn.disabled = false;
                btn.innerHTML = origText;
            }
        });
    }

    // 6. Contact Form AJAX
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = contactForm.querySelector('button[type="submit"]');
            const msgBox = document.getElementById('contact-feedback');
            const origText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Mengirim...';

            try {
                const formData = new FormData(contactForm);
                formData.append('action', 'contact');
                const res = await fetch('api/submit.php', { method: 'POST', body: formData });
                const data = await res.json();
                msgBox.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'bg-emerald-50', 'text-emerald-700');
                if (data.success) {
                    msgBox.classList.add('bg-emerald-50', 'text-emerald-700');
                    msgBox.textContent = data.message;
                    contactForm.reset();
                } else {
                    msgBox.classList.add('bg-red-50', 'text-red-700');
                    msgBox.textContent = data.message || 'Terjadi kesalahan.';
                }
            } catch (err) {
                msgBox.classList.remove('hidden');
                msgBox.classList.add('bg-red-50', 'text-red-700');
                msgBox.textContent = 'Gagal terhubung ke server.';
            } finally {
                btn.disabled = false;
                btn.innerHTML = origText;
            }
        });
    }
});

// News Modal Helper
function openNewsModal(title, category, date, image, content) {
    const modal = document.getElementById('news-modal');
    if (!modal) return;
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-meta').textContent = `${category} • ${date}`;
    document.getElementById('modal-img').src = image;
    document.getElementById('modal-content').innerHTML = content.replace(/\n/g, '<br><br>');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeNewsModal() {
    const modal = document.getElementById('news-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
