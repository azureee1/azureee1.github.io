<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pdo = getDB();
$settings = getSettings($pdo);
$slug = $_GET['slug'] ?? 'tkj';

$stmt = $pdo->prepare("SELECT * FROM departments WHERE slug = ?");
$stmt->execute([$slug]);
$dept = $stmt->fetch();

if (!$dept) {
    header('Location: index.php');
    exit;
}

$allDepts = $pdo->query("SELECT slug, code, name, accent_color FROM departments ORDER BY id ASC")->fetchAll();

$tStmt = $pdo->prepare("SELECT * FROM teachers WHERE department_slug = ?");
$tStmt->execute([$slug]);
$deptTeachers = $tStmt->fetchAll();

$nStmt = $pdo->prepare("SELECT * FROM news WHERE department_slug = ? ORDER BY published_at DESC LIMIT 3");
$nStmt->execute([$slug]);
$deptNews = $nStmt->fetchAll();

$facilities = array_filter(array_map('trim', explode("\n", $dept['facilities'])));
$careers = array_filter(array_map('trim', explode("\n", $dept['career_prospects'])));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Jurusan <?= e($dept['code']) ?> - <?= e($settings['school_name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="antialiased bg-slate-50">

<!-- Navbar -->
<nav id="navbar" class="navbar-glass fixed top-0 inset-x-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-700 text-white flex items-center justify-center font-extrabold">BNB</div>
            <span class="font-extrabold text-slate-900"><?= e($settings['school_name']) ?></span>
        </a>
        <div class="flex items-center gap-2 sm:gap-3">
            <?php foreach ($allDepts as $d): ?>
                <a href="jurusan.php?slug=<?= e($d['slug']) ?>"
                   class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition <?= $d['slug'] === $dept['slug'] ? 'text-white shadow-md' : 'text-slate-600 hover:bg-slate-100' ?>"
                   style="<?= $d['slug'] === $dept['slug'] ? 'background:' . e($d['accent_color']) : '' ?>">
                    <?= e($d['code']) ?>
                </a>
            <?php endforeach; ?>
            <a href="index.php#ppdb" class="hidden sm:inline-flex px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition">
                Daftar PPDB
            </a>
        </div>
    </div>
</nav>

<!-- Department Hero -->
<header class="pt-32 pb-20 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, <?= e($dept['accent_color']) ?> 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <a href="index.php" class="inline-flex items-center gap-2 text-xs font-bold text-white/80 hover:text-white mb-6">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Beranda
        </a>
        <div class="grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 text-xs font-extrabold uppercase tracking-wider">
                    <i data-lucide="<?= e($dept['icon']) ?>" class="w-4 h-4"></i> Ruang Jurusan <?= e($dept['code']) ?>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight"><?= e($dept['name']) ?></h1>
                <p class="text-lg text-white/90 max-w-2xl"><?= e($dept['tagline']) ?></p>
            </div>
            <div class="lg:col-span-4 grid grid-cols-2 gap-4">
                <div class="bg-white/15 backdrop-blur-md rounded-2xl p-5 text-center border border-white/20">
                    <div class="text-3xl font-extrabold"><?= (int)$dept['student_count'] ?></div>
                    <div class="text-xs text-white/80 mt-1">Siswa Aktif</div>
                </div>
                <div class="bg-white/15 backdrop-blur-md rounded-2xl p-5 text-center border border-white/20">
                    <div class="text-3xl font-extrabold"><?= (int)$dept['lab_count'] ?></div>
                    <div class="text-xs text-white/80 mt-1">Lab / Bengkel</div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Main Content -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-12">
    <!-- Profil & Visi -->
    <div class="grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 bg-white rounded-3xl p-8 border border-slate-200 shadow-sm reveal">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-4">Tentang Jurusan <?= e($dept['code']) ?></h2>
            <p class="text-slate-600 leading-relaxed mb-6"><?= e($dept['description']) ?></p>
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100">
                <div class="text-xs font-extrabold uppercase mb-1" style="color: <?= e($dept['accent_color']) ?>">Visi Program Keahlian</div>
                <p class="text-sm text-slate-700 font-medium leading-relaxed"><?= e($dept['vision']) ?></p>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl p-8 border border-slate-200 shadow-sm reveal">
            <h3 class="text-xl font-extrabold text-slate-900 mb-4">Ketua Program Keahlian</h3>
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white font-extrabold text-xl" style="background: <?= e($dept['accent_color']) ?>">
                    <?= e($dept['code']) ?>
                </div>
                <div>
                    <div class="font-extrabold text-slate-900"><?= e($dept['head_of_dept']) ?></div>
                    <div class="text-xs text-slate-500">Kepala Jurusan <?= e($dept['code']) ?></div>
                </div>
            </div>
            <?php if (!empty($deptTeachers)): ?>
                <div class="space-y-3 border-t border-slate-100 pt-4">
                    <?php foreach ($deptTeachers as $t): ?>
                        <div class="flex items-center gap-3">
                            <img src="<?= e($t['photo_url']) ?>" alt="<?= e($t['name']) ?>" class="w-11 h-11 rounded-xl object-cover">
                            <div>
                                <div class="text-sm font-bold text-slate-800"><?= e($t['name']) ?></div>
                                <div class="text-xs text-slate-500"><?= e($t['position']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Fasilitas & Prospek Karir -->
    <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm reveal">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white" style="background: <?= e($dept['accent_color']) ?>">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900">Fasilitas Ruang &amp; Praktik</h3>
            </div>
            <ul class="space-y-3">
                <?php foreach ($facilities as $f): ?>
                <li class="flex items-center gap-3 text-sm text-slate-700 bg-slate-50 px-4 py-3 rounded-xl">
                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" style="color: <?= e($dept['accent_color']) ?>"></i>
                    <span><?= e($f) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm reveal">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white" style="background: <?= e($dept['accent_color']) ?>">
                    <i data-lucide="briefcase" class="w-5 h-5"></i>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900">Prospek Karir Lulusan</h3>
            </div>
            <ul class="space-y-3">
                <?php foreach ($careers as $c): ?>
                <li class="flex items-center gap-3 text-sm text-slate-700 bg-slate-50 px-4 py-3 rounded-xl">
                    <i data-lucide="sparkles" class="w-4 h-4 shrink-0" style="color: <?= e($dept['accent_color']) ?>"></i>
                    <span><?= e($c) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- Berita Jurusan -->
    <?php if (!empty($deptNews)): ?>
    <div class="reveal">
        <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Kegiatan &amp; Prestasi <?= e($dept['code']) ?></h3>
        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($deptNews as $n): ?>
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm">
                <img src="<?= e($n['image_url']) ?>" alt="<?= e($n['title']) ?>" class="w-full h-44 object-cover">
                <div class="p-6">
                    <div class="text-xs text-slate-400 font-semibold mb-1"><?= date('d M Y', strtotime($n['published_at'])) ?></div>
                    <h4 class="font-extrabold text-slate-900 mb-2"><?= e($n['title']) ?></h4>
                    <p class="text-xs text-slate-600"><?= e($n['excerpt']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</main>

<script src="assets/js/main.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
