# Website Profil SMK Bangun Nusa Bangsa

Website profil sekolah berbasis **PHP, MySQL, HTML, CSS, dan JavaScript** yang responsif (mendukung ponsel, tablet, dan desktop) serta dilengkapi **Panel Admin** untuk pengelolaan konten.

## Fitur Utama

### Halaman Publik
1. **Beranda (`index.php`)**: Hero/banner utama, pengumuman aktif, sambutan kepala sekolah, profil singkat & keunggulan sekolah, daftar jurusan, berita terbaru, galeri kegiatan, dan ajakan pendaftaran PPDB.
2. **Profil Sekolah (`profil.php`)**: Sejarah, visi & misi, fasilitas, tenaga pendidik, serta identitas/informasi sekolah.
3. **Jurusan (`jurusan.php`)**:
   - **TKJ** — Teknik Komputer dan Jaringan (`jurusan.php?slug=tkj`)
   - **AK** — Akuntansi (`jurusan.php?slug=ak`, dapat diubah dengan mudah melalui Admin -> Jurusan jika kepanjangan resmi berbeda)
   - **TKR** — Teknik Kendaraan Ringan (`jurusan.php?slug=tkr`)
   - Setiap halaman memuat deskripsi, kompetensi yang dipelajari, fasilitas/laboratorium, kegiatan/proyek siswa, prospek karier, dan galeri jurusan.
4. **Berita & Pengumuman (`berita.php`, `berita-detail.php`)**: Daftar berita dengan pencarian & filter kategori, detail berita, tanggal, gambar, serta papan pengumuman.
5. **Galeri (`galeri.php`)**: Foto kegiatan sekolah responsif dengan filter kategori dan *lightbox* pratinjau.
6. **PPDB (`ppdb.php`)**: Informasi penerimaan siswa baru, tahapan, persyaratan, jadwal yang dapat diperbarui, serta formulir pendaftaran online.
7. **Kontak (`kontak.php`)**: Alamat, nomor telepon, email, placeholder peta lokasi (mendukung embed Google Maps), dan formulir pesan.

### Panel Admin (`admin/`)
- Login & Logout (`admin/login.php`, `admin/logout.php`) dengan `password_hash` / `password_verify` (bcrypt).
- Perlindungan CSRF token, escaping output XSS (`htmlspecialchars`), validasi input sisi server, dan PDO *prepared statements*.
- Pengelolaan **Berita**, **Pengumuman**, **Galeri**, **Jurusan**, **PPDB & Pendaftar**, **Pesan Kontak**, dan **Profil & Kontak Sekolah**.

---

## Struktur Folder

```text
fiqsmk/
├── index.php
├── profil.php
├── jurusan.php
├── berita.php
├── berita-detail.php
├── galeri.php
├── ppdb.php
├── kontak.php
├── database.sql
├── README.md
├── config/
│   ├── config.php
│   └── database.php
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── berita.php
│   ├── pengumuman.php
│   ├── galeri.php
│   ├── jurusan.php
│   ├── ppdb.php
│   ├── pesan.php
│   ├── profil.php
│   └── includes/
│       ├── admin-header.php
│       └── admin-footer.php
└── assets/
    ├── css/
    │   ├── style.css
    │   └── admin.css
    ├── js/
    │   └── main.js
    └── images/
        ├── placeholders/   (gambar placeholder SVG)
        └── uploads/        (lokasi gambar yang diunggah melalui Admin)
```

---

## Cara Instalasi & Menjalankan di XAMPP

1. **Salin Folder Proyek ke `htdocs`**
   - Letakkan folder proyek ini di dalam direktori `htdocs` XAMPP Anda, misalnya:
     `C:\xampp\htdocs\fiqsmk`

2. **Jalankan Apache & MySQL**
   - Buka **XAMPP Control Panel**.
   - Klik **Start** pada modul **Apache** dan **MySQL**.

3. **Buat Database & Impor `database.sql` di phpMyAdmin**
   - Buka browser dan akses `http://localhost/phpmyadmin`.
   - Klik tab **Import** (atau buat database baru bernama `smk_bangun_nusa_bangsa` terlebih dahulu, lalu pilih database tersebut dan klik **Import**).
   - Pilih file `database.sql` dari folder proyek (`fiqsmk/database.sql`).
   - Klik **Go / Kirim** untuk mengimpor struktur tabel dan data contoh.

4. **Atur Koneksi Database (Jika Diperlukan)**
   - Buka file `config/database.php`.
   - Secara default, konfigurasi sudah disesuaikan untuk XAMPP standar:
     - `DB_HOST`: `127.0.0.1`
     - `DB_NAME`: `smk_bangun_nusa_bangsa`
     - `DB_USER`: `root`
     - `DB_PASS`: `""` (kosong)

5. **Jalankan Website**
   - Buka browser dan akses:
     - Halaman Utama: `http://localhost/fiqsmk/`
     - Halaman Admin: `http://localhost/fiqsmk/admin/login.php`

### Akun Admin Contoh (Demo)
- **Username**: `admin`
- **Password**: `Admin@BNB2026`
> **Penting:** Data ini hanya akun contoh untuk pengujian lokal. Segera ubah password/data admin sebelum digunakan di lingkungan produksi.

---

## Mengganti Gambar & Logo Placeholder

Seluruh gambar awal pada folder `assets/images/placeholders/` adalah **gambar placeholder** (bukan aset resmi sekolah):
- **Logo Sekolah**: `assets/images/placeholders/logo-sekolah.svg`
- **Banner Beranda**: `assets/images/placeholders/hero-sekolah.svg`
- **Foto Kepala Sekolah**: `assets/images/placeholders/kepala-sekolah.svg`
- **Gambar Jurusan**: `jurusan-tkj.svg`, `jurusan-ak.svg`, `jurusan-tkr.svg`
- **Gambar Berita & Galeri**: `berita-1.svg` .. `berita-3.svg`, `galeri-1.svg` .. `galeri-6.svg`

Anda dapat mengganti file-file tersebut langsung di folder `assets/images/placeholders/` atau mengunggah gambar baru melalui **Panel Admin** (menu Berita, Galeri, dan Jurusan) yang otomatis tersimpan ke `assets/images/uploads/`.
