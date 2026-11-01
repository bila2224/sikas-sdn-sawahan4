# LAPORAN ANALISIS MENDALAM SISTEM INFORMASI SIKAS
**SIKAS — Sistem Informasi Akademik & Administrasi SDN Sawahan 4 Surabaya**

---

## 1. Ringkasan Eksekutif & Identitas Proyek

### 1.1 Gambaran Umum
**SIKAS (Sistem Informasi Keuangan/Akademik & Administrasi Sekolah)** adalah aplikasi web terintegrasi berbasis **Laravel 11** yang dirancang khusus untuk memenuhi kebutuhan operasional, tata kelola akademik, administrasi kesiswaan, kepegawaian guru, sarana prasarana, serta publikasi profil **SDN Sawahan 4 Surabaya**.

Aplikasi ini merupakan produk penggabungan dua lingkup besar Proyek Akhir (PA) Diploma 3:
1. **Lingkup Akademik & Kesiswaan (Salsabila)**: Meliputi data induk siswa, data wali murid terintegrasi, mutasi siswa, presensi harian siswa, alur kenaikan kelas otomatis, digitalisasi ijazah (termasuk kompresi ZIP), pendataan bantuan sosial MBR/GAMIS beserta atribut seragam, pencatatan prestasi siswa, sistem persuratan dinamis dengan token placeholder, serta Content Management System (CMS) portal publik.
2. **Lingkup Kepegawaian & Sarpras (Tegar)**: Meliputi portal guru terpadu, presensi mandiri guru berbasis validasi koordinat GPS (rumus Haversine), alur persetujuan perizinan/cuti guru yang tersinkronisasi otomatis dengan rekap kehadiran, unggah & verifikasi dokumen berkas guru (SKP/SK/P3K), distribusi modul ajar, dan manajemen inventaris Sarana Prasarana (Sarpras) beserta sistem sirkulasi peminjaman.

### 1.2 Profil Teknologi (Tech Stack)
* **Framework Utama**: Laravel 11.9 (PHP ^8.2)
* **Basis Data**: PostgreSQL (Driver `pdo_pgsql`)
* **Arsitektur**: Monolithic MVC (Model-View-Controller) dengan Blade Templating Engine
* **Antarmuka Pengguna (UI/UX)**:
  * Desain responsif kustom (*pure CSS* tanpa framework utility berat seperti Tailwind/Bootstrap guna menjamin kecepatan render dan stabilitas)
  * Palet warna utama: Biru Neon Sekolah (`#0EA5E9` / `#26B6F7`) selaras dengan logo resmi SDN Sawahan 4
  * Tipografi: Google Font *Plus Jakarta Sans*
* **Driver Session & Cache**: Database-driven (`sessions` dan `cache` table)
* **Kebutuhan Server Khusus**: Fitur presensi GPS memerlukan protokol aman **HTTPS** (atau `localhost` pada saat pengujian).

---

## 2. Struktur Direktori Proyek

Berikut adalah dekomposisi struktur folder proyek beserta tanggung jawab masing-masing direktori dan file penting:

```
sikas-sdn-sawahan4/
├── .env / .env.example         # Konfigurasi lingkungan aplikasi (database, app key, url)
├── artisan                     # CLI entry-point artisan Laravel
├── composer.json / composer.lock # Definisi dependensi PHP & metadata proyek
├── SETUP.md                    # Dokumentasi panduan instalasi & catatan riwayat fitur
├── ANALISIS_PROYEK.md          # Dokumen analisis mendalam sistem (file ini)
│
├── app/                        # Inti logika backend aplikasi
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php       # Autentikasi NIP, brute-force throttling, login/logout
│   │   │   ├── Controller.php           # Base Controller Laravel
│   │   │   ├── PublicController.php     # Controller portal publik (Home, Profil, Guru, Berita, Alumni)
│   │   │   └── Internal/                # Kumpulan controller terproteksi portal internal
│   │   │       ├── CmsController.php               # Kelola konten publik (beranda, profil, warta, dll)
│   │   │       ├── DashboardController.php         # Agregasi metrik & statistik dashboard internal
│   │   │       ├── DokumenGuruController.php       # Manajemen & verifikasi dokumen kepegawaian
│   │   │       ├── IjazahController.php            # Digitalisasi scan ijazah, batch ZIP download
│   │   │       ├── IzinGuruController.php          # Workflow pengajuan & persetujuan izin guru
│   │   │       ├── KategoriSarprasController.php   # Manajemen kategori barang inventaris
│   │   │       ├── KelasController.php             # Pengelolaan rombel & alokasi wali kelas
│   │   │       ├── KenaikanKelasController.php     # Wizard 4-tahap proses kenaikan kelas
│   │   │       ├── MbrController.php               # Pengelolaan siswa MBR/GAMIS & ukuran seragam
│   │   │       ├── ModulAjarController.php         # Distribusi berkas modul ajar kurikulum
│   │   │       ├── PeminjamanSarprasController.php # Sirkulasi peminjaman sarana prasarana
│   │   │       ├── PengaturanSekolahController.php # Konfigurasi GPS titik koordinat sekolah
│   │   │       ├── PortalGuruController.php        # Controller antarmuka tab terpadu guru
│   │   │       ├── PresensiController.php          # Pencatatan presensi siswa harian & rekap
│   │   │       ├── PresensiGuruController.php      # Presensi guru berbasis geolocation GPS
│   │   │       ├── PrestasiController.php          # Pencatatan prestasi, impor/ekspor CSV
│   │   │       ├── SarprasController.php           # Master barang inventaris sarpras
│   │   │       ├── SiswaController.php             # CRUD siswa, mutasi, riwayat kelas, wali
│   │   │       ├── SuratController.php             # Generator surat, arsip, cetak/download Word
│   │   │       ├── SuratTemplateController.php     # Manajemen template surat & ekstraksi DOCX
│   │   │       ├── TahunAjaranController.php       # Pengelolaan status aktif tahun ajaran
│   │   │       ├── UserController.php              # Manajemen pengguna sistem & hak akses
│   │   │       └── WaliMuridController.php         # Manajemen wali murid tambahan
│   │   └── Middleware/
│   │       └── EnsureRole.php           # Middleware penegakan hak akses berbasis role (RBAC)
│   ├── Models/                          # 20 Eloquent Models pemetaan basis data
│   │   ├── Alumni.php, DokumenGuru.php, Guru.php, Ijazah.php, IzinGuru.php,
│   │   ├── KategoriSarpras.php, KehadiranGuru.php, Kelas.php, Konten.php,
│   │   ├── Mbr.php, ModulAjar.php, PeminjamanSarpras.php, PengaturanSekolah.php,
│   │   ├── Presensi.php, Prestasi.php, RiwayatKelas.php, Role.php,
│   │   ├── Sarpras.php, Siswa.php, Surat.php, TahunAjaran.php, User.php, WaliMurid.php
│   │   └── AppServiceProvider.php
│   └── Rules/
│       └── NomorHpIndonesia.php         # Validasi nomor telepon/WA format Indonesia (+62/08)
│
├── bootstrap/
│   ├── app.php                         # Konfigurasi bootstrap Laravel 11 & pendaftaran alias middleware
│   └── providers.php                   # Pendaftaran Service Provider
│
├── config/                             # File konfigurasi bawaan framework (database, auth, session, dll)
│
├── database/
│   ├── migrations/                     # 35 skrip migrasi database (skema tabel terinci)
│   └── seeders/
│       ├── DatabaseSeeder.php          # Seeder utama orchestrator
│       ├── RoleSeeder.php              # Inisialisasi 4 peran pengguna
│       ├── TahunAjaranSeeder.php       # Inisialisasi data tahun ajaran aktif
│       ├── KelasSeeder.php             # Inisialisasi struktur kelas 1A - 6F
│       └── DemoContentSeeder.php       # Data contoh berita dan alumni
│
├── public/                             # Direktori publik web server
│   ├── css/
│   │   ├── internal.css                # Desain antarmuka portal internal & dashboard
│   │   └── public.css                  # Desain antarmuka portal eksternal
│   ├── images/
│   │   └── logo-sekolah.png            # Aset logo resmi SDN Sawahan 4
│   ├── index.php                       # HTTP Kernel entry point
│   └── storage                         # Symlink ke storage/app/public
│
├── resources/
│   └── views/                          # Berkas template Blade
│       ├── auth/login.blade.php        # Form login NIP card modern
│       ├── errors/                     # Halaman kustom error (401, 403, 404, 419, 429, 500, 503)
│       ├── layouts/
│       │   ├── internal.blade.php      # Layout master portal internal (collapsible sidebar, responsive)
│       │   └── public.blade.php        # Layout master portal eksternal publik
│       ├── public/                     # Tampilan publik (beranda, profil, guru, berita, alumni)
│       └── internal/                   # Tampilan internal per modul (siswa, presensi, surat, sarpras, dll)
│
├── routes/
│   ├── console.php                     # Artisan console commands
│   └── web.php                         # Seluruh definisi rute (publik, autentikasi, & RBAC internal)
│
└── storage/                            # Berkas upload berkas ijazah, dokumen guru, foto, cache, logs
```

---

## 3. Arsitektur Akses & Kontrol Peran (RBAC)

Sistem menerapkan prinsip **Single Authentication Gate** dengan segmentasi hak akses ketat di tingkat Router Middleware (`EnsureRole`), Controller, serta penyesuaian dinamis pada menu bilah samping (*Sidebar*).

### 3.1 Matriks Otorisasi Berdasarkan Peran

| Modul / Fitur | Admin | Guru Biasa | Guru Sarpras | Kepala Sekolah | Keterangan & Batasan |
|---|:---:|:---:|:---:|:---:|---|
| **Portal Eksternal (Publik)** | Terbuka | Terbuka | Terbuka | Terbuka | Terbuka untuk umum tanpa perlu login |
| **CMS Website Publik** | Full Akses | Tidak | Tidak | Tidak | Mengelola banner hero, visi-misi, berita, direktori |
| **Data Siswa & Wali Murid** | Full Akses | Full Akses | Tidak | Tidak | Pendaftaran siswa, input wali murid 1 layar, mutasi |
| **Presensi Siswa** | Full Akses | Full Akses | Tidak | Tidak | Input harian rombel, rekapitulasi, ekspor CSV |
| **Kenaikan Kelas** | Full Akses | Full Akses | Tidak | Tidak | Wizard 4 tahap perpindahan rombel & kelulusan |
| **Ijazah Digital** | Full Akses | Full Akses | Tidak | Tidak | Unggah scan, pratinjau browser, unduh batch ZIP |
| **Bantuan MBR/GAMIS** | Full Akses | Full Akses | Tidak | Tidak | Pendataan atribut pakaian seragam & penyaluran |
| **Prestasi Siswa** | Full Akses | Full Akses | Tidak | Tidak | CRUD prestasi, unggah multi-foto, impor/ekspor CSV |
| **Portal Guru (Pribadi)** | Full Akses | Full Akses | Tidak | Read-Only | Presensi GPS mandiri, unggah modul ajar, dokumen |
| **Persetujuan Izin Guru** | Ya | Tidak | Tidak | Ya | Menyetujui/menolak pengajuan izin cuti/sakit guru |
| **Verifikasi Dokumen Guru** | Ya | Tidak | Tidak | Tidak | Meninjau berkas kepegawaian (SKP/SK/P3K) guru |
| **Sarana Prasarana (Master)**| Full Akses | Tidak | Full Akses | Tidak | Input barang, kategori, spesifikasi, impor/ekspor |
| **Peminjaman Sarpras** | Ya | Ya | Ya | Ya | Pencatatan sirkulasi barang yang dipinjam/kembali |
| **Surat-Menyurat & Template**| Full Akses | Tidak | Tidak | Tidak | Ekstraksi DOCX, template token, unduh Word/PDF |
| **Pengaturan Rombel & TA** | Full Akses | Tidak | Tidak | Tidak | Pengelolaan kelas, wali kelas, tahun ajaran aktif |
| **Pengaturan GPS Sekolah** | Full Akses | Tidak | Tidak | Tidak | Menentukan titik koordinat & radius meter presensi |
| **Kelola Akun & Pengguna** | Full Akses | Tidak | Tidak | Tidak | Pembuatan akun, reset password, aktivasi NIP |
| **Profil Saya** | Ya | Ya | Ya | Ya | Pembaruan data kontak pribadi & ganti kata sandi |

---

## 4. Analisis Mendalam Modul-Modul Fungsional

### 4.1 Modul Autentikasi & Keamanan Pengguna
* **Login Berbasis NIP**: Berbeda dari aplikasi standar yang menggunakan email/username, sistem SIKAS mengidentifikasi guru dan staf melalui **Nomor Induk Pegawai (NIP)**.
* **Mekanisme Anti Brute-Force Bertingkat**:
  * Implementasi pada `AuthController.php`.
  * Sistem menghitung percobaan gagal berturut-turut (`failed_login_attempts`).
  * Jika mencapai **5 kali kesalahan**, akun secara otomatis dijeda (*locked out*) selama **15 menit** (`locked_until`).
  * Selama akun dijeda, verifikasi kredensial ditolak langsung disertai penghitungan sisa waktu jeda dalam menit.
  * Begitu autentikasi berhasil, atribut kesalahan dan penjedaan direset ke nilai nol.
* **Penyimpanan Kredensial**: Seluruh kata sandi dienkripsi menggunakan algoritma *Bcrypt* (`Hash::make`).
* **Halaman Kesalahan Kustom**: Tersedia 7 halaman error khusus bertema sekolah pada `resources/views/errors/` untuk menangani status kode 401, 403, 404, 419, 429, 500, dan 503 tanpa mengekspos rincian trace server pada saat mode produksi.

### 4.2 Modul Data Kesiswaan & Manajemen Mutasi
* **Formulir Terpadu 1 Layar**: Data pokok siswa dan wali murid utama disimpan secara simultan dalam satu transaksi submit (`SiswaController::store`).
* **Struktur Mutasi Siswa Presisi**: Status siswa dipisah secara eksplisit menjadi `aktif`, `mutasi_masuk`, `mutasi_keluar`, `lulus`, dan `nonaktif`. Terdapat field kondisional:
  * Mutasi Masuk: Mengharuskan pengisian `sekolah_asal` dan `tanggal_mutasi`.
  * Mutasi Keluar: Mengharuskan pengisian `sekolah_tujuan` dan `tanggal_mutasi`.
* **Pelacakan Tinggal Kelas**: Terhubung dengan tabel `riwayat_kelas`. Siswa yang berstatus tinggal kelas pada tahun ajaran aktif otomatis ditandai dengan badge khusus dan dapat difilter secara instan.
* **Ekspor CSV**: Menggunakan streaming output dengan *Byte Order Mark* UTF-8 (`\xEF\xBB\xBF`) agar langsung terbaca rapi pada Microsoft Excel tanpa kendala karakter rusak.

### 4.3 Modul Kenaikan Kelas (Stateful Wizard 4 Tahap)
Modul ini menjamin integritas data perpindahan siswa antar-jenjang kelas tanpa kehilangan riwayat akademik.
* **Tahap 1 (Inisiasi)**: Memilih Tahun Ajaran Asal yang akan ditutup dan Tahun Ajaran Tujuan.
* **Tahap 2 (Verifikasi Siswa)**: Menampilkan seluruh siswa per rombongan belajar. Guru/Admin menentukan status per individu: *Naik Kelas* (default) atau *Tinggal Kelas*.
* **Tahap 3 (Konfirmasi Kritis)**: Menampilkan rekapitulasi jumlah siswa yang akan naik, tinggal, dan lulus. Pengguna diwajibkan mengetik ulang frasa keamanan: `PROSES KENAIKAN KELAS`.
* **Tahap 4 (Eksekusi Transaksi Database)**:
  * Dibungkus dalam `DB::transaction`.
  * **Siswa Kelas < 6 yang Naik**: Dipindahkan ke kelas tingkat berikutnya ($Tingkat + 1$) pada tahun ajaran tujuan. Jika rombel tujuan belum ada di database, sistem membuatnya secara otomatis (`firstOrCreate`).
  * **Siswa Kelas 6 yang Naik**: Otomatis berstatus `lulus` dan entitas `Alumni` dibuat secara otomatis sehingga langsung muncul di portal publik.
  * **Siswa Tinggal Kelas**: Tetap berada di tingkat yang sama namun dialokasikan ke kelas pada tahun ajaran baru.
  * Setiap proses mencatat snapshot pada tabel `riwayat_kelas` lengkap dengan timestamp dan ID eksekutor.

### 4.4 Modul Presensi Guru Berbasis Geolocation GPS
Fitur ini memadukan sensor Geolocation HTML5 peramban dengan pemrosesan matematis di backend:
* **Pengambilan Titik Koordinat**: Browser mengambil data lintang (*latitude*) dan bujur (*longitude*) saat guru menekan tombol "Absen Sekarang".
* **Validasi Rumus Haversine**:
  Implementasi pada `PengaturanSekolah::jarakDari($lat, $lng)` menghitung jarak lingkaran besar di atas permukaan bola bumi:
  $$\Delta\sigma = 2 \arcsin\left(\sqrt{\sin^2\left(\frac{\Delta\phi}{2}\right) + \cos(\phi_1)\cos(\phi_2)\sin^2\left(\frac{\Delta\lambda}{2}\right)}\right)$$
  $$d = R \cdot \Delta\sigma \quad (\text{dengan } R = 6.371.000 \text{ meter})$$
* **Ketentuan Validasi**:
  * Jarak $\le$ radius batas sekolah (default 100 meter): Presensi diterima dan status `Hadir`, koordinat, serta jam masuk tersimpan.
  * Jarak $>$ radius batas: Permintaan ditolak dengan pesan kesalahan disertai informasi jarak guru saat ini dari sekolah.
  * Satu guru hanya dapat melakukan presensi satu kali per hari (*unique constraint* database).

### 4.5 Modul Pengajuan & Sinkronisasi Izin Guru
* **Alur Pengajuan**: Guru mengajukan izin (Sakit, Cuti, Izin Pribadi, Dinas Luar) dengan rentang tanggal dan bukti lampiran berkas.
* **Otoritas Persetujuan Multi-Pihak**: Persetujuan dapat dilakukan oleh Admin maupun Kepala Sekolah.
* **Otomatisasi Status Kehadiran**:
  Ketika permohonan izin disetujui, algoritma loop tanggal pada `IzinGuruController::setujui` akan melakukan pembaruan/pembuatan data pada tabel `kehadiran_guru`:
  * Mengisi status menjadi `Sakit` atau `Izin`.
  * **Pengecualian Penting**: Jika pada tanggal tersebut guru sudah terlebih dahulu tercatat `Hadir` melalui presensi GPS, sistem tidak akan menimpa data kehadiran tersebut demi menjaga keaslian bukti absensi fisik.

### 4.6 Modul Persuratan, Ekstraksi DOCX & Ekspor Dokumen
* **Manajemen Template & Ekstraksi DOCX Native**:
  * Admin dapat membuat template surat langsung pada editor web atau mengunggah berkas Microsoft Word (`.docx`).
  * Backend menggunakan class native PHP `ZipArchive` untuk membuka berkas `.docx`, membaca struktur file XML (`word/document.xml`), lalu mengekstrak teks ke dalam antarmuka editor kaya teks tanpa memerlukan dependensi library luar pihak ketiga.
* **Sistem Token Placeholder**:
  * Format token baku: `{{nomor_surat}}`, `{{nama_siswa}}`, `{{nis}}`, `{{nisn}}`, `{{kelas}}`, `{{nama_kepsek}}`, dll.
  * Token dinamis kustom: Jika admin mengetik placeholder bebas seperti `{{nama_lomba}}`, form "Buat Surat" secara otomatis mendeteksi token tersebut dan merendernya sebagai input field tambahan baru.
* **Opsi Output Surat**:
  1. *Cetak / PDF*: Menggunakan stylesheet media print browser (`window.print()`).
  2. *Download Microsoft Word (.doc)*: Menggunakan teknik stream HTML dengan header MIME tipe Word (`application/msword`), sehingga dokumen dapat langsung diedit di aplikasi Microsoft Word tanpa konfigurasi server tambahan.
* **Arsip Surat Terpadu**: Mengarsipkan surat hasil generate template sekaligus mendukung unggah dokumen arsip fisik/lama secara manual.

### 4.7 Modul Sarana Prasarana (Sarpras)
* **Katalog Aset Sekolah**: Pendataan aset meliputi kode barang, kategori, merk, nomor spesifikasi, kondisi (Bagus, Rusak, Hilang), jumlah unit, dan foto dokumentasi fisik.
* **Sirkulasi Peminjaman**: Pencatatan tanggal pinjam, rencana tanggal pengembalian, status aktual, serta verifikasi pengembalian barang.
* **Batch Import/Export CSV**: Menyediakan template CSV standar dan validasi pembuatan kategori otomatis saat proses import barang baru berlangsung.

### 4.8 Modul Ijazah Digital
* **Pengarsipan Digital**: Mengelola arsip scan dokumen ijazah (format PDF/JPG/PNG hingga 5MB) untuk siswa kelas 6 aktif dan seluruh alumni.
* **Pratinjau Langsung (Inline Preview)**: Menggunakan streaming header Content-Disposition `inline` sehingga browser menampilkan dokumen PDF/gambar langsung pada tab baru mirip layanan cloud drive.
* **Unduh Massal (.ZIP)**: Mengompilasi seluruh dokumen pindaian ijazah sesuai rombel/angkatan terpilih ke dalam satu berkas arsip `.zip` menggunakan modul PHP `ZipArchive`.

---

## 5. Analisis Skema Basis Data (Database Schema)

Sistem menggunakan 22 tabel relasional dalam basis data PostgreSQL `sikas_sdn_sawahan4`. Berikut adalah deskripsi struktur tabel utama:

```mermaid
erDiagram
    users ||--o{ guru : "terhubung ke"
    roles ||--o{ users : "memiliki role"
    tahun_ajaran ||--o{ kelas : "memiliki rombel"
    guru ||--o{ kelas : "menjadi wali kelas"
    kelas ||--o{ siswa : "memiliki siswa"
    siswa ||--o{ wali_murid : "memiliki wali"
    siswa ||--o{ presensi : "mencatat presensi"
    siswa ||--o{ mbr : "tercatat bantuan"
    siswa ||--o{ prestasi : "memiliki prestasi"
    siswa ||--o{ riwayat_kelas : "memiliki histori"
    siswa ||--o| alumni : "menjadi alumni saat lulus"
    siswa ||--o| ijazah : "memiliki dokumen ijazah"
    guru ||--o{ kehadiran_guru : "presensi harian GPS"
    guru ||--o{ izin_guru : "mengajukan cuti/izin"
    guru ||--o{ dokumen_guru : "mengunggah berkas SK"
    guru ||--o{ modul_ajar : "mengunggah bahan ajar"
    kategori_sarpras ||--o{ sarpras : "mengelompokkan barang"
    sarpras ||--o{ peminjaman_sarpras : "dipinjam oleh guru/pihak luar"
    konten ||--o{ surat : "template surat digunakan"
```

### Rincian Tabel-Tabel Utama:
1. **`users`**: Menyimpan kredensial sistem, `role_id`, status aktif, `last_login`, serta pengaman `failed_login_attempts` dan `locked_until`.
2. **`roles`**: Berisi 4 role utama: `Admin`, `Guru Biasa`, `Guru Sarpras`, dan `Kepala Sekolah`.
3. **`guru`**: Data induk kepegawaian (NIP, nama lengkap, jabatan, mapel, no. telp, status kepegawaian PNS/PPPK/GTT/PTT, dan flag `tampil_di_website`).
4. **`siswa`**: Data kesiswaan lengkap (NIS, NISN, NIK, nama, jenis kelamin, agama, TTL, alamat, foto, `status` enum, info mutasi, dan `kelas_id`).
5. **`wali_murid`**: Data orang tua/wali siswa (nama, NIK, relasi Ayah/Ibu/Wali, nomor WhatsApp/telepon, pekerjaan, dan email).
6. **`kelas`**: Data rombongan belajar (tingkat 1-6, rombel A-F, relasi tahun ajaran, dan foreign key wali kelas).
7. **`tahun_ajaran`**: Entitas tahun ajaran sekolah dan status aktif (hanya 1 yang aktif serentak).
8. **`presensi`**: Absensi harian murid per rombel per tanggal dengan status Hadir, Sakit, Izin, atau Alpa.
9. **`riwayat_kelas`**: Log mutasi kelas dan kenaikan kelas siswa per tahun ajaran.
10. **`alumni`**: Entitas lulusan siswa SDN Sawahan 4 (angkatan, sekolah lanjutan, cita-cita, status publikasi).
11. **`ijazah`**: Berkas pindaian ijazah digital dan nomor seri ijazah.
12. **`mbr`**: Data penerima bantuan sosial (MBR / GAMIS) lengkap dengan rincian ukuran atribut seragam (sepatu, atasan, bawahan, baju olahraga, topi/dasi, status penyaluran).
13. **`prestasi`**: Rekam jejak prestasi siswa (akademik, non-akademik, olahraga), tingkat wilayah lomba, peringkat, dan multi-upload foto bukti (tipe data JSON).
14. **`konten`**: Tabel polimorfik CMS yang menampung artikel berita, teks hero beranda, visi-misi sekolah, serta definisi template persuratan.
15. **`surat`**: Arsip surat keluar sekolah (baik hasil render template maupun berkas unggahan surat manual).
16. **`dokumen_guru`**: Dokumen kepegawaian guru (SKP, SK, P3K, sertifikasi) beserta status approval verifikasi oleh admin.
17. **`kehadiran_guru`**: Rekap absensi guru, jam masuk, titik koordinat lintang/bujur, jarak radius meter dari sekolah, dan metode input (GPS mandiri atau manual oleh admin).
18. **`izin_guru`**: Pengajuan perizinan/cuti guru, unggahan surat pendukung, dan riwayat keputusan approval.
19. **`sarpras`**: Master data aset barang sarana prasarana sekolah, nomor kode, merk, jumlah, dan status kelayakan fisik (Bagus, Rusak, Hilang).
20. **`kategori_sarpras`**: Kategori pengelompokan barang inventaris.
21. **`peminjaman_sarpras`**: Transaksi peminjaman dan pengembalian sarana prasarana sekolah.
22. **`modul_ajar`**: Berkas bahan ajar guru yang terorganisir menurut mata pelajaran, tingkat kelas, dan semester.
23. **`pengaturan_sekolah`**: Parameter tunggal konfigurasi titik koordinat GPS SDN Sawahan 4 dan ambang batas radius presensi guru.

---

## 6. Keunggulan & Karakteristik Arsitektur (Technical Highlights)

1. **Filosofi "Zero-Bloat Dependencies"**:
   Pengembang secara cerdas menghindari penambahan library/package pihak ketiga yang berat untuk fungsi-fungsi tertentu:
   * Ekstraksi dokumen Word: Menggunakan class native PHP `ZipArchive` membaca file XML `.docx`.
   * Ekspor CSV: Menggunakan native PHP `fputcsv` dengan memory stream `php://output` dan UTF-8 BOM, tanpa membutuhkan package `maatwebsite/excel`.
   * Unduh dokumen Word: Menggunakan teknik MIME HTML-to-Word yang kompatibel penuh dengan Microsoft Word tanpa memerlukan `PHPWord`.
   * Unduh ZIP massal: Menggunakan class native PHP `ZipArchive`.
   * **Manfaat**: Sistem memiliki *footprint* ringan, tidak rentan terhadap isu deprecation dependensi, dan proses deployment ke server hosting menjadi sangat ringkas.

2. **Konsistensi Data Berbasis Transaksi Atomik**:
   Operasi kompleks seperti kenaikan kelas seluruh sekolah dieksekusi di dalam penutup `DB::transaction`. Jika terjadi kegagalan sistem pada satu entitas siswa, seluruh proses dibatalkan otomatis (*rollback*), mencegah kondisi inkonsistensi data.

3. **Perlindungan Akses Berlapis (Defense in Depth)**:
   Keamanan otorisasi tidak hanya bertumpu pada penyembunyian menu di antarmuka pengguna (*view rendering*), melainkan dikunci rapat pada lapisan routing Laravel via middleware `EnsureRole`. Upaya penembusan manual via pengetikan URL langsung akan dihadang dengan HTTP Status Code 403 Forbidden.

4. **Kepatuhan Terhadap Standar Lokal Indonesia**:
   Tersedianya custom validation rule `NomorHpIndonesia` yang memastikan nomor kontak wali murid dan guru selalu tersimpan dalam format telekomunikasi seluler Indonesia (+62 atau 08) dengan panjang karakter valid.

---

## 7. Evaluasi Teknis & Rekomendasi Peningkatan

Meskipun sistem telah berstatus **100% selesai dan siap pakai**, terdapat beberapa catatan teknis dan rekomendasi untuk pengembangan berkelanjutan di masa depan:

1. **Pengujian Otomatis (*Automated Testing*)**:
   Saat ini direktori pengujian `tests/` belum dimanfaatkan untuk unit testing maupun feature testing. Sangat disarankan menambahkan Feature Test (Pest PHP atau PHPUnit) minimal untuk menguji:
   * Alur login dan jeda brute-force lockout 5x.
   * Perhitungan rumus Haversine presensi GPS.
   * Transaksi kenaikan kelas dan kelulusan siswa.
2. **Keamanan Berkas Unggahan Privat**:
   Saat ini berkas scan ijazah digital dan dokumen kepegawaian guru tersimpan pada direktori `public/storage/` yang secara teknis dapat diakses publik apabila URL file diketahui.
   * **Rekomendasi**: Memindahkan berkas sensitif ke disk `local` privat non-publik, kemudian menyajikannya melalui controller khusus menggunakan rute unduh terproteksi otentikasi (*signed URLs* atau *controller stream download*).
3. **Modernisasi Editor Kaya Teks Persuratan**:
   Editor teks surat saat ini menggunakan browser API bawaan `document.execCommand`. Meskipun bekerja dengan baik di Chrome, Edge, dan Firefox masa kini, standar W3C telah menandai API ini sebagai *deprecated*.
   * **Rekomendasi**: Mengganti implementasi editor di masa depan dengan library modern berbasis modular seperti *Quill.js* atau *Tiptap*.
4. **Penerapan HTTPS di Lingkungan Produksi**:
   Kebutuhan presensi GPS mengandalkan API peramban `navigator.geolocation` yang diwajibkan oleh seluruh web browser modern berjalan di atas protokol terenkripsi (HTTPS). Pada saat implementasi di hosting/VPS sekolah, instalasi sertifikat SSL (misal: Let's Encrypt) adalah kewajiban mutlak.

---

## 8. Kesimpulan Analisis

Folder proyek **`sikas-sdn-sawahan4`** berisi aplikasi web sistem informasi sekolah yang **sangat lengkap, matang, dan terstruktur rapi**. Seluruh modul yang direncanakan dalam proposal Proyek Akhir (baik modul akademik Salsabila maupun modul kepegawaian & sarpras Tegar) telah diimplementasikan secara komprehensif tanpa menyisakan modul *placeholder*.

Arsitektur kode menerapkan kaidah standar framework Laravel modern (Laravel 11), pemisahan peran yang tegas (*Role-Based Access Control*), skema basis data PostgreSQL yang normal dan terindeks dengan baik, serta penyelesaian teknis yang efisien tanpa beban dependensi berlebih. Sistem ini siap diuji coba dan diimplementasikan secara nyata di SDN Sawahan 4 Surabaya.
