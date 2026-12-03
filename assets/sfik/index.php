<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pdo = getDB();
$settings = getSettings($pdo);
$departments = $pdo->query("SELECT * FROM departments ORDER BY id ASC")->fetchAll();
$news = $pdo->query("SELECT * FROM news ORDER BY published_at DESC LIMIT 6")->fetchAll();
$teachers = $pdo->query("SELECT * FROM teachers ORDER BY id ASC LIMIT 4")->fetchAll();

$totalStudents = 0;
foreach ($departments as $d) {
    $totalStudents += (int)$d['student_count'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($settings['school_name']) ?> - Portal Resmi Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="antialiased">

<!-- Navbar -->
<nav id="navbar" class="navbar-glass fixed top-0 inset-x-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Brand -->
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-blue-700 text-white flex items-center justify-center font-extrabold text-lg shadow-lg shadow-blue-700/30 group-hover:scale-105 transition">
                    BNB
                </div>
                <div>
                    <div class="font-extrabold text-slate-900 text-lg leading-tight"><?= e($settings['school_name']) ?></div>
                    <div class="text-xs text-slate-500 font-medium">Sekolah Menengah Kejuruan</div>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-700">
                <a href="#beranda" class="hover:text-blue-700 transition">Beranda</a>
                <div class="relative group">
                    <button class="flex items-center gap-1 hover:text-blue-700 transition py-2">
                        Jurusan <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </button>
                    <div class="absolute left-0 top-full w-64 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 translate-y-2 group-hover:translate-y-0">
                        <?php foreach ($departments as $dept): ?>
                        <a href="jurusan.php?slug=<?= e($dept['slug']) ?>" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition">
                            <span class="w-9 h-9 rounded-lg flex items-center justify-center text-white text-xs font-bold" style="background: <?= e($dept['accent_color']) ?>">
                                <?= e($dept['code']) ?>
                            </span>
                            <div>
                                <div class="font-bold text-slate-800 text-xs"><?= e($dept['name']) ?></div>
                                <div class="text-[11px] text-slate-500">Ruang Jurusan <?= e($dept['code']) ?></div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="#berita" class="hover:text-blue-700 transition">Berita</a>
                <a href="#guru" class="hover:text-blue-700 transition">Guru</a>
                <a href="#ppdb" class="hover:text-blue-700 transition">PPDB</a>
                <a href="#kontak" class="hover:text-blue-700 transition">Kontak</a>
            </div>

            <!-- CTA & Admin -->
            <div class="hidden md:flex items-center gap-3">
                <a href="admin/login.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 transition flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-blue-700"></i> Admin
                </a>
                <a href="#ppdb" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-lg shadow-blue-700/25 transition">
                    Daftar PPDB
                </a>
            </div>

            <!-- Mobile Button -->
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 px-4 py-4 space-y-2 shadow-lg">
        <a href="#beranda" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
        <div class="px-3 py-1 text-xs font-bold uppercase text-slate-400">Ruang Jurusan</div>
        <?php foreach ($departments as $dept): ?>
            <a href="jurusan.php?slug=<?= e($dept['slug']) ?>" class="block px-5 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <?= e($dept['code']) ?> - <?= e($dept['name']) ?>
            </a>
        <?php endforeach; ?>
        <a href="#berita" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-slate-50">Berita</a>
        <a href="#guru" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-slate-50">Guru & Staf</a>
        <a href="#ppdb" class="block px-3 py-2 rounded-lg font-semibold text-blue-700 bg-blue-50">Daftar PPDB Online</a>
        <a href="admin/login.php" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-slate-50">Admin Panel</a>
    </div>
</nav>

<!-- Hero Section -->
<section id="beranda" class="hero-section pt-32 pb-24 lg:pt-40 lg:pb-32 text-white">
    <div class="hero-blob w-96 h-96 bg-blue-400 -top-20 -left-20"></div>
    <div class="hero-blob w-80 h-80 bg-amber-400 bottom-0 right-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-amber-300 text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                    PPDB Tahun Ajaran 2026/2027 Dibuka
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight">
                    Membangun Generasi <span class="text-amber-400">Vokasi</span> Siap Kerja &amp; Berprestasi
                </h1>
                <p class="text-lg text-blue-100 max-w-2xl leading-relaxed">
                    <?= e($settings['school_tagline']) ?>. Temukan bakat dan keahlianmu bersama 3 program keahlian unggulan: <strong>TKJ</strong>, <strong>TKR</strong>, dan <strong>AK</strong>.
                </p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="#jurusan" class="px-7 py-4 rounded-2xl bg-amber-400 text-slate-900 font-extrabold hover:bg-amber-300 transition shadow-xl shadow-amber-400/20 flex items-center gap-2">
                        Jelajahi Jurusan <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                    <a href="#ppdb" class="px-7 py-4 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-bold transition backdrop-blur-sm">
                        Daftar Sekarang
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-white/20 float-card">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80" alt="Siswa SMK Bangun Nusa Bangsa" class="w-full h-80 lg:h-96 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-amber-300 font-bold uppercase">Terakreditasi A</div>
                            <div class="text-white font-bold text-lg">Kurikulum Merdeka &amp; Industri</div>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center">
                            <i data-lucide="award" class="w-6 h-6 text-amber-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Bar -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-16">
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 text-center">
                <div class="text-3xl font-extrabold text-white" data-counter="<?= $totalStudents ?>" data-suffix="+">0</div>
                <div class="text-xs text-blue-100 mt-1 font-medium">Siswa Aktif</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 text-center">
                <div class="text-3xl font-extrabold text-amber-300" data-counter="3">0</div>
                <div class="text-xs text-blue-100 mt-1 font-medium">Jurusan Unggulan</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 text-center">
                <div class="text-3xl font-extrabold text-white" data-counter="10">0</div>
                <div class="text-xs text-blue-100 mt-1 font-medium">Lab &amp; Bengkel Praktik</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 text-center">
                <div class="text-3xl font-extrabold text-emerald-300" data-counter="95" data-suffix="%">0</div>
                <div class="text-xs text-blue-100 mt-1 font-medium">Lulusan Terserap Kerja</div>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-slate-100 grid md:grid-cols-12 gap-8 items-center reveal">
            <div class="md:col-span-4">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&q=80" alt="Kepala Sekolah" class="w-full h-72 object-cover rounded-2xl shadow-md">
            </div>
            <div class="md:col-span-8 space-y-4">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase">Sambutan Kepala Sekolah</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">Mewujudkan Lulusan Kompeten &amp; Berakhlak Mulia</h2>
                <p class="text-slate-600 leading-relaxed"><?= e($settings['principal_message']) ?></p>
                <div class="pt-2">
                    <div class="font-bold text-slate-900"><?= e($settings['principal_name']) ?></div>
                    <div class="text-sm text-slate-500">Kepala <?= e($settings['school_name']) ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Ruang Jurusan -->
<section id="jurusan" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wider">Program Keahlian</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-3">3 Ruang Jurusan Unggulan</h2>
            <p class="text-slate-600 mt-3">Setiap jurusan memiliki ruang khusus, laboratorium/bengkel berstandar industri, serta kurikulum yang disesuaikan dengan kebutuhan dunia kerja.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($departments as $idx => $dept): ?>
            <div class="dept-card bg-white rounded-3xl border border-slate-200 p-8 flex flex-col justify-between reveal reveal-delay-<?= $idx + 1 ?>">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-lg" style="background: <?= e($dept['accent_color']) ?>">
                            <i data-lucide="<?= e($dept['icon']) ?>" class="w-7 h-7"></i>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-slate-100 text-slate-700">
                            Jurusan <?= e($dept['code']) ?>
                        </span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 mb-2"><?= e($dept['name']) ?></h3>
                    <p class="text-sm font-semibold mb-3" style="color: <?= e($dept['accent_color']) ?>"><?= e($dept['tagline']) ?></p>
                    <p class="text-slate-600 text-sm leading-relaxed mb-6"><?= e(mb_strimwidth($dept['description'], 0, 150, '...')) ?></p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div class="text-xs text-slate-500 font-semibold">
                        <span class="text-slate-900 font-bold"><?= (int)$dept['student_count'] ?></span> Siswa • <span class="text-slate-900 font-bold"><?= (int)$dept['lab_count'] ?></span> Lab
                    </div>
                    <a href="jurusan.php?slug=<?= e($dept['slug']) ?>" class="inline-flex items-center gap-1.5 text-sm font-bold hover:gap-2.5 transition-all" style="color: <?= e($dept['accent_color']) ?>">
                        Masuk Ruang <?= e($dept['code']) ?> <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Berita & Pengumuman -->
<section id="berita" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4 reveal">
            <div>
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase">Informasi Terkini</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-3">Berita &amp; Pengumuman</h2>
            </div>
            <p class="text-slate-600 text-sm max-w-md">Ikuti perkembangan prestasi siswa, agenda sekolah, dan informasi PPDB terbaru.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($news as $n): ?>
            <article class="news-card bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm flex flex-col justify-between reveal">
                <div>
                    <div class="relative h-52 overflow-hidden">
                        <img src="<?= e($n['image_url']) ?>" alt="<?= e($n['title']) ?>" class="w-full h-full object-cover">
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-white/90 backdrop-blur-sm text-slate-900">
                            <?= e($n['category']) ?>
                        </span>
                    </div>
                    <div class="p-6">
                        <div class="text-xs text-slate-400 font-semibold mb-2"><?= date('d M Y', strtotime($n['published_at'])) ?></div>
                        <h3 class="font-extrabold text-lg text-slate-900 mb-2 line-clamp-2"><?= e($n['title']) ?></h3>
                        <p class="text-sm text-slate-600 line-clamp-3"><?= e($n['excerpt']) ?></p>
                    </div>
                </div>
                <div class="px-6 pb-6">
                    <button onclick='openNewsModal(<?= json_encode($n["title"]) ?>, <?= json_encode($n["category"]) ?>, <?= json_encode(date("d M Y", strtotime($n["published_at"]))) ?>, <?= json_encode($n["image_url"]) ?>, <?= json_encode($n["content"]) ?>)'
                        class="text-sm font-bold text-blue-700 hover:text-blue-800 inline-flex items-center gap-1">
                        Baca Selengkapnya <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Tenaga Pendidik -->
<section id="guru" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase">Tenaga Pendidik</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-3">Pimpinan &amp; Ketua Jurusan</h2>
            <p class="text-slate-600 mt-3">Dibimbing langsung oleh pendidik profesional dan praktisi bersertifikat industri.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($teachers as $t): ?>
            <div class="bg-slate-50 rounded-3xl p-6 text-center border border-slate-100 hover:shadow-lg transition reveal">
                <img src="<?= e($t['photo_url']) ?>" alt="<?= e($t['name']) ?>" class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 shadow-md">
                <h3 class="font-extrabold text-slate-900 text-base"><?= e($t['name']) ?></h3>
                <div class="text-xs font-bold text-blue-700 mt-1 mb-3"><?= e($t['position']) ?></div>
                <p class="text-xs text-slate-600 leading-relaxed"><?= e($t['bio']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PPDB Online -->
<section id="ppdb" class="py-24 bg-gradient-to-br from-blue-900 via-blue-800 to-slate-900 text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white text-slate-900 rounded-3xl p-8 md:p-12 shadow-2xl reveal">
            <div class="text-center max-w-xl mx-auto mb-8">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase">PPDB Online 2026/2027</span>
                <h2 class="text-3xl font-extrabold mt-3">Formulir Pendaftaran Siswa Baru</h2>
                <p class="text-sm text-slate-600 mt-2">Isi data calon siswa dengan benar. Data akan langsung masuk ke sistem Admin PPDB sekolah.</p>
            </div>

            <div id="ppdb-feedback" class="hidden p-4 rounded-xl text-sm font-semibold mb-6"></div>

            <form id="ppdb-form" class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="full_name" required placeholder="Contoh: Ahmad Dani" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">NISN *</label>
                    <input type="text" name="nisn" required placeholder="10 digit NISN" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Asal Sekolah (SMP/MTs) *</label>
                    <input type="text" name="origin_school" required placeholder="Contoh: SMPN 1 Harapan" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">No. WhatsApp / HP *</label>
                    <input type="text" name="phone" required placeholder="0812xxxxxxxx" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Email</label>
                    <input type="email" name="email" placeholder="email@contoh.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Pilihan Jurusan *</label>
                    <select name="department_slug" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm bg-white">
                        <option value="">-- Pilih Jurusan --</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= e($dept['slug']) ?>"><?= e($dept['code']) ?> - <?= e($dept['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Alamat Lengkap *</label>
                    <textarea name="address" rows="3" required placeholder="Alamat tempat tinggal saat ini..." class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm"></textarea>
                </div>
                <div class="md:col-span-2 text-center pt-2">
                    <button type="submit" class="px-8 py-4 rounded-2xl bg-blue-700 hover:bg-blue-800 text-white font-extrabold text-sm shadow-xl shadow-blue-700/25 transition">
                        Kirim Pendaftaran PPDB
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Kontak -->
<section id="kontak" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5 space-y-6 reveal">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase">Hubungi Kami</span>
                <h2 class="text-3xl font-extrabold text-slate-900">Ada Pertanyaan Seputar Sekolah?</h2>
                <p class="text-slate-600 text-sm leading-relaxed">Silakan hubungi kami melalui informasi di bawah ini atau kirim pesan langsung melalui formulir.</p>
                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-blue-700 shrink-0 mt-0.5"></i>
                        <span class="text-slate-700"><?= e($settings['school_address']) ?></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5 text-blue-700 shrink-0"></i>
                        <span class="text-slate-700"><?= e($settings['school_phone']) ?></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 text-blue-700 shrink-0"></i>
                        <span class="text-slate-700"><?= e($settings['school_email']) ?></span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white rounded-3xl p-8 border border-slate-200 shadow-sm reveal">
                <div id="contact-feedback" class="hidden p-4 rounded-xl text-sm font-semibold mb-4"></div>
                <form id="contact-form" class="space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <input type="text" name="name" required placeholder="Nama Anda" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                        <input type="email" name="email" required placeholder="Email Anda" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                    </div>
                    <input type="text" name="subject" required placeholder="Subjek Pesan" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm">
                    <textarea name="message" rows="4" required placeholder="Tulis pesan Anda di sini..." class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:outline-none text-sm"></textarea>
                    <button type="submit" class="px-6 py-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <div class="text-white font-extrabold text-lg"><?= e($settings['school_name']) ?></div>
            <div class="text-xs mt-1">&copy; <?= date('Y') ?> <?= e($settings['school_name']) ?>. Seluruh hak cipta dilindungi.</div>
        </div>
        <div class="flex flex-wrap gap-6 text-xs font-semibold">
            <a href="jurusan.php?slug=tkj" class="hover:text-white transition">Ruang TKJ</a>
            <a href="jurusan.php?slug=tkr" class="hover:text-white transition">Ruang TKR</a>
            <a href="jurusan.php?slug=ak" class="hover:text-white transition">Ruang AK</a>
            <a href="admin/login.php" class="hover:text-white transition">Admin Panel</a>
        </div>
    </div>
</footer>

<!-- News Detail Modal -->
<div id="news-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4" onclick="if(event.target===this) closeNewsModal()">
    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
        <div class="relative">
            <img id="modal-img" src="" alt="" class="w-full h-64 object-cover">
            <button onclick="closeNewsModal()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/90 text-slate-900 flex items-center justify-center font-bold shadow-lg hover:bg-white">✕</button>
        </div>
        <div class="p-8">
            <div id="modal-meta" class="text-xs font-bold text-blue-700 uppercase mb-2"></div>
            <h3 id="modal-title" class="text-2xl font-extrabold text-slate-900 mb-4"></h3>
            <div id="modal-content" class="text-slate-600 text-sm leading-relaxed"></div>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
