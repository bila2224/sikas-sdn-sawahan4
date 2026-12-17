# Panduan Deploy SIKAS SDN Sawahan 4 ke Hostinger

Dokumen ini menjelaskan langkah lengkap deploy aplikasi **SIKAS SDN Sawahan 4** (Laravel 11) ke **Hostinger Web Hosting** (termasuk paket **Single Web Hosting** tanpa akses SSH) maupun **VPS**, menggunakan database **MySQL/MariaDB** atau **PostgreSQL**.

---

## 1. Persiapan & Kompatibilitas Codebase

Aplikasi ini telah disesuaikan agar dapat berjalan lintas-database dan kompatibel dengan shared hosting Hostinger:

1. **Migrasi Lintas-Database (PostgreSQL & MySQL/MariaDB/SQLite):**
   Empat file migrasi berikut membaca `DB::getDriverName()` secara dinamis sehingga cukup mengubah `DB_CONNECTION` di `.env`:
   - `database/migrations/2026_07_06_000001_update_status_siswa_enum.php`
   - `database/migrations/2026_07_06_000002_redesign_mbr_table.php`
   - `database/migrations/2026_07_06_000003_redesign_prestasi_table.php`
   - `database/migrations/2026_07_09_000001_add_surat_template_to_konten_jenis.php`
2. **Storage Upload Tanpa `symlink()` (`PUBLIC_DISK_ROOT`):**
   Pada shared hosting (seperti Hostinger Single Web Hosting), fungsi PHP `symlink()` dinonaktifkan sehingga `php artisan storage:link` tidak dapat dijalankan.
   `config/filesystems.php` pada disk `public` mendukung variabel env `PUBLIC_DISK_ROOT`:
   ```php
   'public' => [
       'driver' => 'local',
       'root' => env('PUBLIC_DISK_ROOT', storage_path('app/public')),
       'url' => env('APP_URL').'/storage',
       'visibility' => 'public',
       'throw' => false,
   ],
   ```
   Dengan mengisi `PUBLIC_DISK_ROOT` ke `<PATH_DOMAIN>/public_html/storage`, seluruh file upload langsung tersimpan dan terbaca dari folder publik tanpa perlu symlink.
3. **Perbaikan Keamanan & Route:**
   - Verifikasi/tolak dokumen guru (`DokumenGuruController`) dibatasi khusus role `Admin`.
   - Input presensi manual & rekap guru (`PresensiGuruController`) dibatasi khusus role `Admin` dan `Kepala Sekolah`.
   - Redirect pengajuan izin guru (`IzinGuruController`) diarahkan ke `portal.guru.kehadiran` / `portal.izin-guru.index` (menggantikan route `portal.guru.laporan-izin` yang telah dihapus).

---

## 2. Setup di Hostinger hPanel

### A. Buat Website Kosong (PHP)
1. Buka **hPanel** → **Websites** → **Tambah Website** (atau ikuti onboarding).
2. Pilih **Setup manual** → **Buat website baru** → **Upload file PHP atau HTML** (di bagian *Untuk Pengguna Pro*) → **Buat website kosong**.
3. Pada tahap domain:
   - Jika sudah memiliki domain resmi (`.sch.id` / `.id`), masukkan domain tersebut.
   - Jika masih uji coba, klik **Gunakan domain sementara** untuk mendapatkan subdomain `*.hostingersite.com` (sudah mendukung HTTPS, yang wajib agar fitur **Presensi GPS Guru** di browser berfungsi).

### B. Cek Versi & Ekstensi PHP
Buka **Tingkat lanjut → Konfigurasi PHP**:
- Pilih **PHP 8.2** atau **PHP 8.3** (sesuai syarat `composer.json`: `^8.2`).
- Pastikan ekstensi berikut aktif: `nd_pdo_mysql` (atau `pdo_mysql`), `zip` (dipakai untuk download ZIP ijazah & template DOCX), `fileinfo`, `mbstring`, `openssl`, `gd`, `intl`.

### C. Buat Database MySQL
1. Buka menu **Database → Manajemen**.
2. Isi suffix nama database & username (misalnya `sikas`) serta password yang kuat, lalu klik **Buat**.
3. Catat nama database penuh (format `uXXXXXXXXX_sikas`), username penuh, dan password.
4. **Penting:** Untuk koneksi dari aplikasi Laravel yang di-hosting di server Hostinger yang sama, gunakan **`DB_HOST=localhost`** (bukan hostname eksternal seperti `srvXXXX.hstgr.io`, karena grant MySQL internal terikat ke `localhost`).

---

## 3. Struktur Direktori di Server

Agar file sensitif (`.env`, `vendor/`, `app/`) tidak dapat diakses dari browser, pisahkan kode Laravel di luar `public_html`:

```text
/home/<USER_HOSTINGER>/domains/<NAMA_DOMAIN>/
├── laravel/                  # Seluruh core project Laravel
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   │   ├── app/public/
│   │   ├── framework/
│   │   │   ├── cache/data/
│   │   │   ├── sessions/
│   │   │   └── views/
│   │   └── logs/
│   ├── vendor/               # Hasil composer install --no-dev
│   ├── .env
│   └── artisan
└── public_html/              # Isi folder public/ dari repo
    ├── css/
    ├── images/
    ├── storage/              # Salinan storage/app/public & target upload (PUBLIC_DISK_ROOT)
    ├── .htaccess
    └── index.php
```

---

## 4. Build Bundle Produksi di Komputer Lokal

Jalankan langkah berikut pada direktori staging terpisah di lokal (misalnya `deploy_stage`) agar repo pengembangan tidak tercampur:

1. **Salin source code** tanpa `.git`, `vendor/`, `node_modules/`, `database/database.sqlite`, `storage/logs/*.log`, `public/storage`, `bootstrap/cache/*.php`, `api/`, dan `vercel.json`.
2. **Pastikan direktori framework Laravel tersedia** (karena di-ignore oleh `.gitignore`):
   ```bash
   mkdir -p storage/framework/views storage/framework/cache/data storage/framework/sessions storage/logs bootstrap/cache
   ```
3. **Install dependency produksi saja:**
   ```bash
   composer install --no-dev --optimize-autoloader --no-interaction
   ```
4. **Pindahkan isi `public/`** ke folder `public_html/`, lalu ubah `public_html/index.php` menjadi:
   ```php
   <?php

   use Illuminate\Foundation\Application;
   use Illuminate\Http\Request;

   define('LARAVEL_START', microtime(true));

   if (file_exists($maintenance = __DIR__.'/../laravel/storage/framework/maintenance.php')) {
       require $maintenance;
   }

   require __DIR__.'/../laravel/vendor/autoload.php';

   /** @var Application $app */
   $app = require_once __DIR__.'/../laravel/bootstrap/app.php';
   $app->usePublicPath(__DIR__);

   $app->handleRequest(Request::capture());
   ```
5. **Siapkan file `laravel/.env`** (isi `<...>` sesuai kredensial server Anda):
   ```env
   APP_NAME="SIKAS SDN Sawahan 4"
   APP_ENV=production
   APP_KEY=<GENERATE_DENGAN_php_artisan_key:generate_--show>
   APP_DEBUG=false
   APP_TIMEZONE=Asia/Jakarta
   APP_URL=https://<NAMA_DOMAIN>
   APP_LOCALE=id

   LOG_CHANNEL=stack
   LOG_LEVEL=error

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=<NAMA_DATABASE>
   DB_USERNAME=<USER_DATABASE>
   DB_PASSWORD="<PASSWORD_DATABASE>"

   SESSION_DRIVER=database
   SESSION_LIFETIME=120

   CACHE_STORE=database
   QUEUE_CONNECTION=database

   FILESYSTEM_DISK=local
   PUBLIC_DISK_ROOT=/home/<USER_HOSTINGER>/domains/<NAMA_DOMAIN>/public_html/storage
   ```
6. **Compress menjadi dua arsip ZIP:**
   - `laravel.zip` (isi folder `laravel/`, termasuk file tersembunyi `.env`)
   - `public_html.zip` (isi folder `public_html/`, termasuk `.htaccess`)

---

## 5. Upload, Migrasi, & Seeding

### Jika Paket Mendukung SSH (Premium / Business / VPS)
1. Upload dan extract `laravel.zip` ke `domains/<NAMA_DOMAIN>/laravel/` dan `public_html.zip` ke `domains/<NAMA_DOMAIN>/public_html/` (hapus `default.php` bawaan Hostinger terlebih dahulu).
2. Login SSH lalu jalankan:
   ```bash
   cd ~/domains/<NAMA_DOMAIN>/laravel
   php artisan migrate --force
   php artisan db:seed --force
   cp -rn storage/app/public/* ../public_html/storage/
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

### Jika Paket Tanpa SSH (Single Web Hosting)
1. Di **File Manager hPanel**:
   - Buat folder `laravel` di `/domains/<NAMA_DOMAIN>/`, upload & extract `laravel.zip` tepat di dalamnya (pastikan tidak bersarang di `laravel/laravel/`), lalu hapus `laravel.zip`.
   - Buka `/domains/<NAMA_DOMAIN>/public_html/`, hapus `default.php`, upload & extract `public_html.zip` tepat di dalamnya, lalu hapus `public_html.zip`.
2. Buat skrip inisialisasi satu kali di `public_html/_setup_once.php` dengan token acak untuk menjalankan `Artisan::call('migrate', ['--force' => true])`, `Artisan::call('db:seed', ['--force' => true])`, menyalin `../laravel/storage/app/public` ke `./storage`, menjalankan `config:cache`/`route:cache`/`view:cache`, lalu menghapus dirinya sendiri (`@unlink(__FILE__)`).
3. Akses `https://<NAMA_DOMAIN>/_setup_once.php?token=<TOKEN_ACAK>` satu kali melalui browser dan pastikan output JSON mengembalikan `"ok": true` dan `"self_deleted": true`.
   *(Jika gagal terhapus otomatis, segera hapus file `_setup_once.php` secara manual lewat File Manager.)*

---

## 6. Verifikasi & Keamanan Pasca-Deploy

1. Cek halaman publik: `/`, `/profil`, `/guru`, `/berita`, `/alumni`.
2. Pastikan gambar pada `/storage/...` tampil normal (tidak 404).
3. Uji login Admin di `/login` dengan akun seeder (`DatabaseSeeder.php`) lalu pastikan `/portal/dashboard` terbuka.
4. **Wajib sebelum penggunaan operasional:**
   - Ganti password seluruh akun demo seeder (`Admin`, `Kepala Sekolah`, `Guru Kelas`, `Guru Sarpras`, `Security`).
   - Pastikan `APP_DEBUG=false` di `laravel/.env`.
   - Saat mengganti temporary domain ke domain resmi (`.sch.id` / `.id`), perbarui `APP_URL` dan `PUBLIC_DISK_ROOT` di `laravel/.env`, lalu hapus cache di `laravel/bootstrap/cache/config.php` (atau jalankan ulang `php artisan config:cache`).

---

## 7. Troubleshooting Umum

| Gejala | Penyebab | Solusi |
| :--- | :--- | :--- |
| `Please provide a valid cache path` | Folder `storage/framework/views` belum ada setelah clone | Buat folder `storage/framework/{views,cache/data,sessions}` |
| `Access denied for user ...@'<IPv6>'` | `DB_HOST` memakai hostname eksternal (`srvXXXX.hstgr.io`) | Ubah `DB_HOST=localhost` di `.env` (dan apit `DB_PASSWORD` dengan tanda kutip jika ada `#`) |
| `Call to undefined function symlink()` | `symlink()` dinonaktifkan di shared hosting | Gunakan `PUBLIC_DISK_ROOT` di `.env` yang menunjuk ke `public_html/storage` |
| Gambar `/storage/...` 404 | File `storage/app/public` belum disalin ke `public_html/storage` | Salin isi `laravel/storage/app/public/` ke `public_html/storage/` |
