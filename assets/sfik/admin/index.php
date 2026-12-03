<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$pdo = getDB();
$tab = $_GET['tab'] ?? 'dashboard';
$flash = '';

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    if ($act === 'add_news') {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'Berita');
        $dept = trim($_POST['department_slug'] ?? '') ?: null;
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $image = trim($_POST['image_url'] ?? '') ?: 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80';
        $slug = slugify($title) . '-' . rand(100, 999);

        $pdo->prepare("INSERT INTO news (title, slug, category, department_slug, excerpt, content, image_url, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$title, $slug, $category, $dept, $excerpt, $content, $image, date('Y-m-d')]);
        $flash = 'Berita berhasil ditambahkan.';
        $tab = 'berita';
    }

    if ($act === 'delete_news') {
        $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([(int)$_POST['id']]);
        $flash = 'Berita berhasil dihapus.';
        $tab = 'berita';
    }

    if ($act === 'update_ppdb') {
        $pdo->prepare("UPDATE registrations SET status = ? WHERE id = ?")->execute([$_POST['status'], (int)$_POST['id']]);
        $flash = 'Status pendaftar PPDB diperbarui.';
        $tab = 'ppdb';
    }

    if ($act === 'delete_ppdb') {
        $pdo->prepare("DELETE FROM registrations WHERE id = ?")->execute([(int)$_POST['id']]);
        $flash = 'Data pendaftar dihapus.';
        $tab = 'ppdb';
    }

    if ($act === 'update_dept') {
        $pdo->prepare("UPDATE departments SET tagline = ?, description = ?, vision = ?, facilities = ?, career_prospects = ?, head_of_dept = ?, student_count = ?, lab_count = ? WHERE id = ?")
            ->execute([
                $_POST['tagline'], $_POST['description'], $_POST['vision'],
                $_POST['facilities'], $_POST['career_prospects'], $_POST['head_of_dept'],
                (int)$_POST['student_count'], (int)$_POST['lab_count'], (int)$_POST['id']
            ]);
        $flash = 'Data jurusan berhasil diperbarui.';
        $tab = 'jurusan';
    }

    if ($act === 'add_teacher') {
        $photo = trim($_POST['photo_url'] ?? '') ?: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&q=80';
        $dept = trim($_POST['department_slug'] ?? '') ?: null;
        $pdo->prepare("INSERT INTO teachers (name, nip, position, department_slug, bio, photo_url) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$_POST['name'], $_POST['nip'], $_POST['position'], $dept, $_POST['bio'], $photo]);
        $flash = 'Data guru berhasil ditambahkan.';
        $tab = 'guru';
    }

    if ($act === 'delete_teacher') {
        $pdo->prepare("DELETE FROM teachers WHERE id = ?")->execute([(int)$_POST['id']]);
        $flash = 'Data guru dihapus.';
        $tab = 'guru';
    }

    if ($act === 'delete_message') {
        $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([(int)$_POST['id']]);
        $flash = 'Pesan dihapus.';
        $tab = 'pesan';
    }

    if ($act === 'update_settings') {
        foreach (['school_name', 'school_tagline', 'school_address', 'school_phone', 'school_email', 'principal_name', 'principal_message'] as $k) {
            if (isset($_POST[$k])) {
                $pdo->prepare("INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)")->execute([$k, $_POST[$k]]);
            }
        }
        $flash = 'Pengaturan sekolah berhasil disimpan.';
        $tab = 'pengaturan';
    }
}

$settings = getSettings($pdo);
$totalPpdb = $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$totalNews = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$totalTeachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$totalMessages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

$departments = $pdo->query("SELECT * FROM departments ORDER BY id ASC")->fetchAll();
$newsList = $pdo->query("SELECT * FROM news ORDER BY id DESC")->fetchAll();
$ppdbList = $pdo->query("SELECT * FROM registrations ORDER BY id DESC")->fetchAll();
$teachersList = $pdo->query("SELECT * FROM teachers ORDER BY id DESC")->fetchAll();
$messagesList = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?= e($settings['school_name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col md:flex-row">

<!-- Sidebar -->
<aside class="w-full md:w-64 bg-slate-950 text-slate-300 flex flex-col shrink-0">
    <div class="p-6 border-b border-slate-800 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center">BNB</div>
        <div>
            <div class="text-white font-extrabold text-sm">Admin Panel</div>
            <div class="text-xs text-slate-400"><?= e($_SESSION['admin_name'] ?? 'Admin') ?></div>
        </div>
    </div>

    <nav class="p-4 space-y-1 flex-1 text-sm font-semibold">
        <?php
        $menus = [
            'dashboard' => ['layout-dashboard', 'Dashboard'],
            'ppdb' => ['user-plus', 'Pendaftar PPDB'],
            'berita' => ['newspaper', 'Berita & Info'],
            'jurusan' => ['layers', 'Ruang Jurusan'],
            'guru' => ['users', 'Guru & Staf'],
            'pesan' => ['mail', 'Pesan Masuk'],
            'pengaturan' => ['settings', 'Pengaturan'],
        ];
        foreach ($menus as $k => [$icon, $label]):
            $active = $tab === $k ? 'bg-blue-600 text-white' : 'hover:bg-slate-900 hover:text-white';
        ?>
        <a href="?tab=<?= $k ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition <?= $active ?>">
            <i data-lucide="<?= $icon ?>" class="w-4 h-4"></i> <?= $label ?>
        </a>
        <?php endforeach; ?>
    </nav>

    <div class="p-4 border-t border-slate-800 space-y-2 text-sm">
        <a href="../index.php" target="_blank" class="flex items-center gap-2 px-4 py-2.5 rounded-xl hover:bg-slate-900 text-slate-300">
            <i data-lucide="external-link" class="w-4 h-4"></i> Lihat Website
        </a>
        <a href="logout.php" class="flex items-center gap-2 px-4 py-2.5 rounded-xl hover:bg-red-950/60 text-red-400 font-semibold">
            <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
        </a>
    </div>
</aside>

<!-- Main Content -->
<main class="flex-1 p-6 md:p-10 overflow-y-auto">
    <?php if ($flash): ?>
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <span><?= e($flash) ?></span>
            <button onclick="this.parentElement.remove()" class="text-xs">✕</button>
        </div>
    <?php endif; ?>

    <?php if ($tab === 'dashboard'): ?>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Ringkasan Sekolah</h1>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-xs font-bold uppercase text-slate-400">Pendaftar PPDB</div>
                <div class="text-3xl font-extrabold text-blue-700 mt-2"><?= $totalPpdb ?></div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-xs font-bold uppercase text-slate-400">Berita &amp; Info</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-2"><?= $totalNews ?></div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-xs font-bold uppercase text-slate-400">Guru &amp; Staf</div>
                <div class="text-3xl font-extrabold text-emerald-600 mt-2"><?= $totalTeachers ?></div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-xs font-bold uppercase text-slate-400">Pesan Masuk</div>
                <div class="text-3xl font-extrabold text-amber-600 mt-2"><?= $totalMessages ?></div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200">
            <h2 class="font-extrabold text-slate-900 mb-2">Selamat Datang di Admin Panel <?= e($settings['school_name']) ?></h2>
            <p class="text-sm text-slate-600">Gunakan menu di sebelah kiri untuk mengelola pendaftar PPDB, berita sekolah, informasi masing-masing ruang jurusan (TKJ, TKR, AK), data guru, serta pengaturan profil sekolah.</p>
        </div>

    <?php elseif ($tab === 'ppdb'): ?>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Data Pendaftar PPDB</h1>
        <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="p-4">Nama / NISN</th>
                        <th class="p-4">Asal Sekolah</th>
                        <th class="p-4">Jurusan</th>
                        <th class="p-4">Kontak</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($ppdbList as $r): ?>
                    <tr>
                        <td class="p-4">
                            <div class="font-bold text-slate-900"><?= e($r['full_name']) ?></div>
                            <div class="text-xs text-slate-500">NISN: <?= e($r['nisn']) ?></div>
                        </td>
                        <td class="p-4 text-slate-600"><?= e($r['origin_school']) ?></td>
                        <td class="p-4 font-bold uppercase text-blue-700"><?= e($r['department_slug']) ?></td>
                        <td class="p-4 text-xs text-slate-600"><?= e($r['phone']) ?></td>
                        <td class="p-4">
                            <form method="POST" class="flex items-center gap-2">
                                <input type="hidden" name="act" value="update_ppdb">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-bold">
                                    <?php foreach (['Menunggu', 'Diterima', 'Ditolak'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                        <td class="p-4">
                            <form method="POST" onsubmit="return confirm('Hapus data ini?')">
                                <input type="hidden" name="act" value="delete_ppdb">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($tab === 'berita'): ?>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Kelola Berita &amp; Pengumuman</h1>
        <div class="grid lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 h-fit">
                <h2 class="font-extrabold text-slate-900 mb-4">Tambah Berita Baru</h2>
                <form method="POST" class="space-y-3 text-sm">
                    <input type="hidden" name="act" value="add_news">
                    <input type="text" name="title" required placeholder="Judul Berita" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <div class="grid grid-cols-2 gap-3">
                        <select name="category" class="px-3.5 py-2.5 rounded-xl border border-slate-200">
                            <option value="Berita">Berita</option>
                            <option value="Pengumuman">Pengumuman</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Kegiatan">Kegiatan</option>
                        </select>
                        <select name="department_slug" class="px-3.5 py-2.5 rounded-xl border border-slate-200">
                            <option value="">Umum (Semua)</option>
                            <option value="tkj">Jurusan TKJ</option>
                            <option value="tkr">Jurusan TKR</option>
                            <option value="ak">Jurusan AK</option>
                        </select>
                    </div>
                    <input type="url" name="image_url" placeholder="URL Gambar (opsional)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <input type="text" name="excerpt" required placeholder="Ringkasan singkat..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <textarea name="content" rows="4" required placeholder="Isi lengkap berita..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"></textarea>
                    <button type="submit" class="w-full py-3 rounded-xl bg-blue-700 text-white font-bold hover:bg-blue-800">Publikasikan</button>
                </form>
            </div>
            <div class="lg:col-span-7 space-y-3">
                <?php foreach ($newsList as $n): ?>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-blue-700"><?= e($n['category']) ?> • <?= e($n['published_at']) ?></div>
                        <div class="font-bold text-slate-900"><?= e($n['title']) ?></div>
                    </div>
                    <form method="POST" onsubmit="return confirm('Hapus berita?')">
                        <input type="hidden" name="act" value="delete_news">
                        <input type="hidden" name="id" value="<?= $n['id'] ?>">
                        <button class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-bold">Hapus</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php elseif ($tab === 'jurusan'): ?>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Kelola Ruang Jurusan (TKJ, TKR, AK)</h1>
        <div class="space-y-6">
            <?php foreach ($departments as $d): ?>
            <form method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
                <input type="hidden" name="act" value="update_dept">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="font-extrabold text-lg text-slate-900"><?= e($d['code']) ?> - <?= e($d['name']) ?></h2>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-700 text-white text-xs font-bold hover:bg-blue-800">Simpan Perubahan</button>
                </div>
                <div class="grid md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <label class="text-xs font-bold text-slate-500">Ketua Jurusan</label>
                        <input type="text" name="head_of_dept" value="<?= e($d['head_of_dept']) ?>" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500">Jumlah Siswa</label>
                        <input type="number" name="student_count" value="<?= (int)$d['student_count'] ?>" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500">Jumlah Lab/Bengkel</label>
                        <input type="number" name="lab_count" value="<?= (int)$d['lab_count'] ?>" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div class="text-sm">
                    <label class="text-xs font-bold text-slate-500">Tagline</label>
                    <input type="text" name="tagline" value="<?= e($d['tagline']) ?>" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div class="grid md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <label class="text-xs font-bold text-slate-500">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200"><?= e($d['description']) ?></textarea>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500">Visi Jurusan</label>
                        <textarea name="vision" rows="3" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200"><?= e($d['vision']) ?></textarea>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500">Fasilitas (1 per baris)</label>
                        <textarea name="facilities" rows="4" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200"><?= e($d['facilities']) ?></textarea>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500">Prospek Karir (1 per baris)</label>
                        <textarea name="career_prospects" rows="4" class="w-full mt-1 px-3 py-2 rounded-xl border border-slate-200"><?= e($d['career_prospects']) ?></textarea>
                    </div>
                </div>
            </form>
            <?php endforeach; ?>
        </div>

    <?php elseif ($tab === 'guru'): ?>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Kelola Guru &amp; Staf</h1>
        <div class="grid lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 h-fit">
                <h2 class="font-extrabold text-slate-900 mb-4">Tambah Guru</h2>
                <form method="POST" class="space-y-3 text-sm">
                    <input type="hidden" name="act" value="add_teacher">
                    <input type="text" name="name" required placeholder="Nama Lengkap & Gelar" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <input type="text" name="nip" placeholder="NIP (opsional)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <input type="text" name="position" required placeholder="Jabatan (Contoh: Guru Produktif TKJ)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <select name="department_slug" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                        <option value="">Umum / Pimpinan</option>
                        <option value="tkj">TKJ</option>
                        <option value="tkr">TKR</option>
                        <option value="ak">AK</option>
                    </select>
                    <input type="url" name="photo_url" placeholder="URL Foto (opsional)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200">
                    <textarea name="bio" rows="3" required placeholder="Bio singkat..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200"></textarea>
                    <button type="submit" class="w-full py-3 rounded-xl bg-blue-700 text-white font-bold">Simpan Guru</button>
                </form>
            </div>
            <div class="lg:col-span-7 space-y-3">
                <?php foreach ($teachersList as $t): ?>
                <div class="bg-white p-4 rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <img src="<?= e($t['photo_url']) ?>" class="w-12 h-12 rounded-xl object-cover">
                        <div>
                            <div class="font-bold text-slate-900"><?= e($t['name']) ?></div>
                            <div class="text-xs text-slate-500"><?= e($t['position']) ?></div>
                        </div>
                    </div>
                    <form method="POST" onsubmit="return confirm('Hapus guru?')">
                        <input type="hidden" name="act" value="delete_teacher">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <button class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-bold">Hapus</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php elseif ($tab === 'pesan'): ?>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Pesan Masuk</h1>
        <div class="space-y-4">
            <?php if (empty($messagesList)): ?>
                <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center text-slate-500 text-sm">Belum ada pesan masuk.</div>
            <?php endif; ?>
            <?php foreach ($messagesList as $m): ?>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 flex justify-between items-start gap-4">
                <div>
                    <div class="font-bold text-slate-900"><?= e($m['subject']) ?></div>
                    <div class="text-xs text-slate-500 mb-2">Dari: <?= e($m['name']) ?> (<?= e($m['email']) ?>) • <?= e($m['created_at']) ?></div>
                    <p class="text-sm text-slate-700"><?= e($m['message']) ?></p>
                </div>
                <form method="POST">
                    <input type="hidden" name="act" value="delete_message">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <button class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>

    <?php elseif ($tab === 'pengaturan'): ?>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Pengaturan Sekolah</h1>
        <form method="POST" class="bg-white p-8 rounded-2xl border border-slate-200 max-w-3xl space-y-4 text-sm">
            <input type="hidden" name="act" value="update_settings">
            <div>
                <label class="text-xs font-bold text-slate-500">Nama Sekolah</label>
                <input type="text" name="school_name" value="<?= e($settings['school_name']) ?>" class="w-full mt-1 px-4 py-2.5 rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500">Tagline Sekolah</label>
                <input type="text" name="school_tagline" value="<?= e($settings['school_tagline']) ?>" class="w-full mt-1 px-4 py-2.5 rounded-xl border border-slate-200">
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-500">Telepon</label>
                    <input type="text" name="school_phone" value="<?= e($settings['school_phone']) ?>" class="w-full mt-1 px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500">Email</label>
                    <input type="email" name="school_email" value="<?= e($settings['school_email']) ?>" class="w-full mt-1 px-4 py-2.5 rounded-xl border border-slate-200">
                </div>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500">Alamat Sekolah</label>
                <input type="text" name="school_address" value="<?= e($settings['school_address']) ?>" class="w-full mt-1 px-4 py-2.5 rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500">Nama Kepala Sekolah</label>
                <input type="text" name="principal_name" value="<?= e($settings['principal_name']) ?>" class="w-full mt-1 px-4 py-2.5 rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-500">Sambutan Kepala Sekolah</label>
                <textarea name="principal_message" rows="4" class="w-full mt-1 px-4 py-2.5 rounded-xl border border-slate-200"><?= e($settings['principal_message']) ?></textarea>
            </div>
            <button type="submit" class="px-6 py-3 rounded-xl bg-blue-700 text-white font-bold hover:bg-blue-800">Simpan Pengaturan</button>
        </form>
    <?php endif; ?>
</main>

<script>lucide.createIcons();</script>
</body>
</html>
