# SIKAS — Sistem Informasi Akademik & Administrasi SDN Sawahan 4

Ini **project Laravel utuh** — bukan potongan file. Kamu tidak perlu bikin project baru atau copy-timpa manual. Tinggal extract, install dependency, atur database, jalankan.

## Yang Perlu Disiapkan

- PHP ≥ 8.2 dengan ekstensi `pdo_pgsql` aktif
- Composer
- PostgreSQL

(Kalau di Windows dan belum ada semuanya, cara paling gampang pakai [Laragon](https://laragon.org/) — sekali install sudah dapat PHP, Composer, dan database.)

## Cara Menjalankan

1. **Extract** file zip ini ke folder mana saja, lalu masuk ke foldernya:
   ```
   cd sikas-sdn-sawahan4
   ```

2. **Install dependency PHP** (ini yang butuh koneksi internet, mengunduh Laravel framework dkk — sekali ini saja):
   ```
   composer install
   ```

3. **Buat database PostgreSQL:**
   ```sql
   CREATE DATABASE sikas_sdn_sawahan4;
   ```

4. **Cek file `.env`** (sudah ada, tidak perlu bikin baru) — sesuaikan baris ini dengan kredensial PostgreSQL di komputermu:
   ```env
   DB_USERNAME=postgres
   DB_PASSWORD=isi_password_postgres_kamu
   ```

5. **Generate application key:**
   ```
   php artisan key:generate
   ```

6. **Migrate database + isi data awal** (bikin semua tabel + akun demo):
   ```
   php artisan migrate:fresh --seed
   ```

7. **Buat symlink storage** (wajib, biar foto/file upload bisa diakses browser):
   ```
   php artisan storage:link
   ```

8. **Jalankan servernya:**
   ```
   php artisan serve
   ```
   Buka **http://localhost:8000** di browser.

9. **Login** di `/login` — **pakai NIP, bukan username**. Ada 4 akun demo (satu per role):

   | Role | NIP | Password |
   |---|---|---|
   | Admin | `198001012020121001` | `Admin@123` |
   | Guru Biasa | `199203152019032001` | `Guru@123` |
   | Kepala Sekolah | `197005101995122001` | `Kepsek@123` |
   | Guru Sarpras | `199501012021011001` | `Sarpras@123` |

   ⚠️ Segera ganti password lewat menu **Kelola Pengguna** setelah login pertama.

10. Setelah login sebagai Admin, isi dulu konten CMS di sidebar → **Kelola Beranda** dan **Kelola Profil Sekolah** — sebelum diisi, halaman publik akan menampilkan teks default (fallback), bukan error.

## Kalau Ada Error

- **`could not find driver` atau error koneksi database** → ekstensi PHP `pdo_pgsql` belum aktif. Cek `php -m | grep pgsql`, kalau kosong aktifkan di `php.ini` (`extension=pdo_pgsql`).
- **`SQLSTATE[08006] connection refused`** → PostgreSQL belum jalan, atau `DB_HOST`/`DB_PORT` di `.env` salah.
- **`Class "..." not found`** → jalankan `composer dump-autoload`.
- **Error lain** → copy-paste pesan errornya lengkap, aku bantu telusuri.

## Cara Kerja Autentikasi (sesuai spesifikasi)

- Login menggunakan **NIP + password**, bukan username/email.
- Password di-hash dengan **bcrypt** (`Hash::make` / `Hash::check`), tidak pernah disimpan plain text.
- Sistem menghitung **percobaan gagal** (`failed_login_attempts`) di tabel `users`.
- Setelah **5x gagal berturut-turut**, akun otomatis **dijeda selama 15 menit** (`locked_until`) — selama masa jeda, login akan ditolak meski password benar, dengan pesan sisa waktu jeda.
- Begitu login berhasil, hitungan percobaan gagal & status jeda otomatis direset.
- Setelah berhasil login, sistem membaca `role` pengguna (Admin / Guru Biasa / Guru Sarpras / Kepala Sekolah) dan menyesuaikan **menu sidebar serta akses cepat di dashboard**. **Hanya ada 1 sistem login** (bukan login terpisah untuk portal eksternal dan internal) — portal eksternal 100% publik tanpa login sama sekali, sedangkan CMS Website (kelola beranda/profil/guru/berita/alumni) hanya bisa diakses lewat Dashboard Admin setelah login, **tidak ada mode edit langsung di halaman publik**.

## Yang Sudah Jadi (Iterasi ini)

**Portal Eksternal (publik):**
- Beranda (`/`) — hero, profil ringkas, guru preview, berita terkini, alumni preview
- Profil Sekolah (`/profil`) — visi & misi lengkap
- Direktori Guru (`/guru`) — dengan pencarian & filter status
- Berita (`/berita`, `/berita/{slug}`) — daftar + detail, pencarian, filter kategori
- Alumni (`/alumni`) — direktori dengan pencarian & filter angkatan
- Login (`/login`) — autentikasi ke portal internal

**Portal Internal (perlu login):**
- Dashboard — statistik real-time dari database
- Data Siswa — CRUD penuh (tambah, edit, detail, filter kelas/status, pencarian), termasuk **Wali Murid** (tambah/edit/hapus langsung dari halaman detail siswa — tanpa login sendiri, murni data pelengkap) dan **Keterangan Mutasi** (muncul otomatis saat status "Mutasi" dipilih)
- **Presensi Siswa** — input harian per kelas (Hadir/Sakit/Izin/Alpa), rekap bulanan, **export ke Excel (CSV)** dengan pilihan rentang tanggal, jenis rekap (harian/bulanan/semester), dan opsi sertakan No. WA wali murid
- Kelola Kelas (khusus Admin) — tambah/edit/hapus rombongan belajar + wali kelas
- Kelola Tahun Ajaran (khusus Admin) — tambah tahun ajaran baru, aktifkan salah satu (hanya 1 yang aktif)
- **Data MBR & Atribut Sekolah** — CRUD penerima bantuan + ukuran seragam (baju, celana, sepatu, topi, dasi), filter status aktif/nonaktif
- **Prestasi Siswa** — CRUD + upload foto sertifikat, **import massal via CSV** (dengan template unduhan), **export ke Excel/CSV**, filter jenis (Akademik/Non-Akademik) & tingkat
- **Proses Kenaikan Kelas** — alur 4 tahap (pilih tahun ajaran → verifikasi & tandai naik/tinggal per kelas → konfirmasi ketik ulang teks → eksekusi). **Siswa kelas 6 yang naik otomatis lulus dan langsung jadi data alumni yang tampil di halaman publik**, siswa lain otomatis dipindah ke kelas tingkat berikutnya (kelas tujuan dibuat otomatis kalau belum ada)
- **Ijazah Digital** — daftar siswa lulus per angkatan, status scan (sudah/belum), **upload** (PDF/JPG/PNG maks 5MB) dan **download** kapan saja, ganti/hapus berkas
- **Surat-Menyurat** (khusus Admin) — kelola template surat dengan **token placeholder format `{{token}}`** (klik tombol untuk sisip ke posisi kursor), **field custom otomatis terdeteksi** (token di luar daftar tetap seperti `{{nama_lomba}}` otomatis jadi kolom isian tambahan saat Buat Surat), buat surat baru (nomor surat otomatis), **Download Word (.doc)** + cetak/simpan PDF, arsip surat lengkap
- **CMS Website (100% khusus Admin — revisi terbaru: Guru TIDAK bisa akses CMS sama sekali)**:
  - Kelola Beranda — edit badge, judul, deskripsi hero
  - Kelola Profil Sekolah — edit deskripsi, visi, misi
  - Kelola Tenaga Pendidik — edit foto/jabatan guru mana pun + **toggle "Tampilkan di Website"** (data guru satu sumber dengan data guru internal, admin tinggal pilih tampil/sembunyikan, tidak ada input dobel)
  - Kelola Berita — CRUD lengkap + upload gambar + publish/unpublish
  - Kelola Alumni — tambah/edit/hapus alumni dari data siswa yang sudah ada, atur tampil/sembunyi di halaman publik
- Profil Saya (semua role, **bukan bagian CMS Website**) — self-service edit foto & no. telepon sendiri; tidak memberi akses ke konten website
- Kelola Pengguna & Role (khusus Admin) — tambah/edit akun, atur role, aktif/nonaktifkan, reset password, otomatis terhubung ke data kepegawaian (Guru)
- Portal Guru — placeholder (menyusul)
- Sarana Prasarana — placeholder (menyusul)

Dengan ini, **seluruh modul akademik & administrasi di proposal Salsabila sudah selesai dikerjakan.**

## Yang Masih Belum

- Testing otomatis (unit/feature test) — belum ada, tapi opsional untuk D3 (black box manual di laporan biasanya cukup)

## Bagian Tegar — Progress (100% Selesai)

- **Dokumen Guru** ✅ — guru upload dokumen (SKP/P3K/SK/Kontrak Tahunan/Lainnya) + pilih tahun ajaran terkait, status awal "menunggu verifikasi". Admin bisa **verifikasi** atau **tolak** (wajib isi alasan), guru bisa lihat status & catatan penolakan di halaman sendiri. Guru cuma bisa lihat/kelola dokumen miliknya sendiri; Admin bisa lihat & verifikasi punya semua guru dengan filter nama/jenis/status.
- **Presensi Guru + Validasi GPS** ✅ — guru absen mandiri dengan klik tombol "Absen Sekarang", browser ambil lokasi GPS, sistem hitung jarak ke titik sekolah pakai rumus Haversine. Dalam radius → tercatat Hadir otomatis (jam masuk, koordinat, jarak tersimpan). Di luar radius → ditolak dengan pesan jarak sebenarnya. Satu kali presensi per hari (unique constraint). **Admin bisa input manual** (Hadir/Izin/Sakit/Alpa) per guru per tanggal kalau lupa absen sendiri, plus rekap bulanan semua guru. Titik lokasi & radius sekolah diatur di menu **Lokasi Sekolah (GPS)** khusus Admin (default: koordinat SDN Sawahan 4, radius 100m).
- **Pengajuan Izin Guru** ✅ — guru ajukan izin (Sakit/Izin Pribadi/Cuti/Dinas Luar/Lainnya) dengan rentang tanggal, alasan, dan berkas pendukung opsional (mis. surat dokter). Disetujui/ditolak oleh **Admin atau Kepala Sekolah** (sesuai proposal, dua-duanya berwenang). **Begitu disetujui, presensi guru pada tanggal-tanggal terkait otomatis terisi status "Izin"/"Sakit"** — kecuali tanggal itu sudah tercatat "Hadir" (guru sudah absen GPS sendiri, tidak ditimpa). Guru bisa lihat riwayat pengajuan sendiri & batalkan kalau masih berstatus menunggu.
- **Sarana Prasarana** ✅ — CRUD barang (kategori, merk, kondisi Bagus/Rusak/Hilang, spesifikasi, foto, tanggal pengadaan, jumlah unit), **Kelola Kategori** (tambah/edit/hapus kategori dinamis), **Import massal CSV** (kategori baru otomatis dibuat kalau belum ada) dengan template unduhan, **Export CSV** dengan filter kondisi/kategori/tahun pengadaan, dan **Peminjaman** (catat siapa pinjam barang apa, tandai kembali, riwayat per barang). Kelola master data (tambah/edit/hapus barang & kategori, import/export) khusus **Admin & Guru Sarpras**; peminjaman bisa dicatat siapa saja yang login.

Dengan ini, **seluruh modul dari kedua proposal (Salsabila & Tegar) sudah selesai dikerjakan.**

**Dengan ini, seluruh checklist modul akademik & administrasi proposal Salsabila (14 item) sudah 100% selesai.** Sisanya murni bagian Tegar + beberapa polesan teknis kecil.

## Logo & Tema Warna

Logo asli sekolah sudah dipasang di `public/images/logo-sekolah.png` (dipakai di navbar & footer portal eksternal, serta header portal internal). Seluruh palet warna website (navbar, tombol, hero, sidebar internal, dll) sudah diganti ke **biru muda neon** (`#0EA5E9` / `#26B6F7`) sesuai warna background logo — cukup ubah nilai CSS variable di `public/css/public.css` dan `public/css/internal.css` (bagian `:root`) kalau suatu saat mau ganti nuansa lagi, tidak perlu ubah satu-satu di banyak file.

## Catatan Penting: Presensi GPS Butuh HTTPS

Browser modern **hanya mengizinkan akses lokasi GPS (`navigator.geolocation`) di halaman HTTPS atau `localhost`**. Kalau testing di `php artisan serve` (localhost), fitur ini otomatis jalan. Tapi begitu di-deploy ke hosting/VPS, **domain wajib pakai HTTPS/SSL** (bisa gratis pakai Let's Encrypt) — kalau masih HTTP biasa, browser akan menolak permintaan lokasi dan tombol "Absen Sekarang" akan selalu gagal.

## Halaman Error Kustom

Sudah dibuat halaman error bertema biru sekolah untuk kode: **401** (belum login), **403** (akses ditolak), **404** (halaman tidak ada), **419** (sesi berakhir/CSRF expired), **429** (terlalu banyak percobaan), **500** (error server), **503** (maintenance). Semuanya di `resources/views/errors/`, otomatis dipakai Laravel tanpa perlu setting tambahan — cukup pastikan `APP_DEBUG=false` di `.env` produksi supaya halaman ini yang muncul (bukan stack trace error Laravel).

## Validasi Nomor HP/WA Indonesia

Rule custom di `app/Rules/NomorHpIndonesia.php`, menerima format `08xxxxxxxxxx`, `+628xxxxxxxxxx`, atau `628xxxxxxxxxx` (10-14 digit). Dipasang di 3 tempat: No. Telepon guru (Kelola Pengguna & Profil Saya), No. Telepon & No. WhatsApp wali murid (Data Siswa). Kalau formatnya salah, muncul pesan error langsung di form — tidak lagi menerima teks bebas.

## Catatan Export Presensi & Prestasi

Export memakai format **CSV** (bukan file `.xlsx` asli) supaya **tidak perlu instal package composer tambahan** — file CSV terbuka sempurna di Excel maupun Google Sheets, jadi dijamin langsung jalan begitu project di-deploy. Kalau nanti mau upgrade ke file `.xlsx` asli (dengan styling, dsb), tinggal pasang package `maatwebsite/excel` dan aku bisa bantu sesuaikan.

## Catatan Cetak & Download Surat

Ada 2 cara mengeluarkan surat:
1. **Cetak / Simpan sebagai PDF** — halaman print-friendly di browser (`window.print()`). Kalau di dialog print pilih "Save as PDF", hasilnya jadi file PDF.
2. **Download Word (.doc)** — file **beneran ke-download langsung**, bisa dibuka & diedit di Microsoft Word. Ini pakai trik HTML-in-.doc yang didukung Word sejak lama, jadi **tidak perlu instal package composer tambahan** (seperti PHPWord) dan dijamin langsung jalan.

Kalau suatu saat perlu PDF yang bisa didownload sekali klik (bukan lewat print dialog), itu butuh package composer (`barryvdh/laravel-dompdf`) — tinggal bilang kalau mau di-upgrade ke situ.

## Pembatasan Akses per Role (Sidebar + Route, Bukan Cuma Sembunyi Doang)

Sesuai permintaan terbaru, akses dibatasi ketat per role — **baik di sidebar maupun di level route** (jadi kalau ada yang coba ketik URL langsung, tetap ditolak, bukan cuma disembunyikan doang):

| Role | Bisa Akses |
|---|---|
| **Admin** | Semua — CMS Website, Data Siswa & Akademik, Portal Guru, Sarana Prasarana, Pengaturan, Surat-Menyurat, Kelola Pengguna |
| **Guru Biasa** | **Portal Guru** + **Data Siswa & Akademik** (Presensi, Kenaikan Kelas, Ijazah, MBR, Prestasi) — **TIDAK bisa akses CMS Website atau Sarana Prasarana** |
| **Guru Sarpras** | **Cuma Sarana Prasarana** (inventaris, kategori, peminjaman) — tidak bisa akses Portal Guru, Data Siswa, atau CMS |
| **Kepala Sekolah** | Portal Guru (khusus tab Laporan & Izin buat approve/monitoring) + Profil Saya — tidak ikut modul akademik/CMS/sarpras |

Semua role tetap bisa akses **Profil Saya** (data pribadi, bukan bagian modul manapun).

⚠️ Kalau nanti ternyata ada role yang butuh akses ke lebih dari satu area (misal Guru Sarpras yang kebetulan juga ngajar dan butuh akses Portal Guru buat dirinya sendiri), kasih tau — gampang ditambah lagi.

## Portal Guru Jadi 1 Halaman Ber-Tab (Bukan Menu Sidebar Terpisah)

Sidebar sekarang cuma punya **1 link "Portal Guru"** (bukan accordion Dokumen Guru/Presensi GPS/Pengajuan Izin terpisah lagi). Begitu diklik, masuk ke halaman dengan **tab horizontal di atas**: 🏠 Beranda · 📄 Dokumen · 📚 Modul Ajar · 📅 Kehadiran · 📊 Laporan & Izin · 👤 Profil.

- **Beranda** — ringkasan pribadi: status presensi hari ini, dokumen wajib yang belum diupload, stat card (dokumen, modul ajar, % kehadiran), progress bar dokumen wajib.
- **Dokumen** — upload & kelola dokumen pribadi (form submit tetap ke controller Dokumen Guru yang sudah ada, cuma tampilannya baru).
- **Modul Ajar** — 🆕 **fitur baru sepenuhnya**, belum pernah ada sebelumnya. Guru upload modul ajar per mata pelajaran/kelas/semester (tabel `modul_ajar` baru).
- **Kehadiran** — presensi GPS mandiri (sama seperti sebelumnya) + **kalender bulanan visual** (kotak hijau/oranye/merah per tanggal) + form cepat "Lapor Tidak Masuk Hari Ini" (otomatis jadi pengajuan izin 1 hari).
- **Laporan & Izin** — **role-aware**: Admin/Kepala Sekolah lihat monitoring semua guru + rekap bulanan + approve/tolak izin (persis kayak halaman lama, cuma sekarang jadi tab). Guru Biasa/Sarpras cuma lihat riwayat izinnya sendiri (gak bisa lihat/approve punya guru lain — tetap dijaga soalnya itu kewenangan Admin/Kepsek).
- **Profil** — foto & no. telepon (sama seperti "Profil Saya" sebelumnya) + **fitur baru: ganti password sendiri** (sebelumnya cuma Admin yang bisa reset password guru).

Halaman-halaman lama (`/portal/dokumen-guru`, `/portal/presensi-guru`, `/portal/izin-guru`) **masih ada dan masih dipakai Admin** buat verifikasi/monitoring semua guru — cuma sekarang gak muncul lagi sebagai menu terpisah di sidebar guru biasa.

⚠️ **Wajib** `php artisan migrate:fresh --seed` — ada tabel baru `modul_ajar`.

## Arsip Surat: Upload Surat Lama + Filter Lengkap

- **Tetap halaman sendiri** (terpisah dari Template Surat), sesuai request kamu.
- **📤 Upload Surat Lama** — buat surat yang udah pernah dibuat manual sebelum sistem ini jalan (di Word/tulis tangan/dll), bisa ikut diarsipkan dengan upload file PDF/DOCX-nya langsung, tanpa perlu proses generate dari template.
- Kolom **Sumber** membedakan surat "🖨️ Generate Template" (dibuat lewat sistem) vs "📤 Upload Manual" (surat lama yang diupload).
- **Filter lengkap**: kategori, rentang tanggal (dengan tombol ✕ buat hapus filter cepat), pencarian nomor surat/perihal.
- **Export CSV** ngikutin filter yang aktif.
- Nomor surat di form upload **terisi otomatis** pas kategori dipilih (pola sederhana), tapi tetap bisa diedit manual kalau nomor aslinya beda.

⚠️ **Wajib** `php artisan migrate:fresh --seed` — nambah kolom `kategori`, `sumber`, `file_upload` di tabel `surat`.

## Redesain Template Surat: Kategori, Upload Docx, Editor Kaya Teks

- **Kategori Surat** — sekarang setiap template punya kategori (contoh: "Surat Keterangan Siswa Aktif", "Surat Izin Guru"). Halaman daftar nampilin kartu filter per kategori dengan jumlah template masing-masing. Kategori diinput bebas (ketik nama baru atau pilih dari yang sudah ada lewat datalist).
- **Upload Dokumen Word (.docx)** — admin bisa upload file `.docx` yang sudah ada isinya, sistem otomatis **ekstrak teksnya ke editor** (pakai `ZipArchive` bawaan PHP buat baca file docx, **tidak perlu package composer tambahan**). Isi yang diekstrak masih bisa diedit lagi sebelum disimpan.
- **Editor kaya teks (rich text)** — bukan textarea polos lagi: ada toolbar Bold/Italic/Underline, rata kiri/tengah/kanan, list, **sisip tabel**, undo/redo. Ditampilkan di atas "kertas" bergaya kop surat asli, jadi kelihatan kayak beneran nulis surat.
- **Download .docx template** — bisa download template mentahnya (masih dengan token `{{...}}` belum terisi) buat diedit manual di Word kalau perlu.

⚠️ **Catatan teknis jujur**: editor rich text ini pakai `document.execCommand` bawaan browser (bukan library seperti TinyMCE/Quill) — fungsional dan gratis tanpa dependency tambahan, tapi browser modern udah mulai deprecated API ini (masih didukung penuh di Chrome/Edge/Firefox terbaru, cuma bukan standar masa depan). Kalau nanti mau upgrade ke editor yang lebih modern, tinggal bilang.

⚠️ **Wajib** `php artisan migrate:fresh --seed` (mengikuti perubahan-perubahan sebelumnya di tabel `siswa`, `mbr`, `prestasi`).

## Redesain Data Prestasi Siswa

- **Jenis Prestasi jadi 3 opsi**: Akademik, Non-Akademik, **Olahraga** (sebelumnya cuma 2).
- **Tingkat**: "Kota" diganti jadi **"Kota/Kabupaten"** biar lebih pas buat sekolah di luar kota besar.
- **Peringkat sekarang dropdown** (Juara 1/2/3, Harapan 1/2/3, Finalis, Peserta) — sebelumnya teks bebas. Otomatis tampil ikon medali 🥇🥈🥉 di tabel.
- **Kelas dicatat independen dari kelas siswa saat ini** — field `kelas_id` baru, karena siswa bisa aja udah naik kelas sejak prestasinya dicatat. Ditampilkan sebagai angka Romawi (I-VI) sesuai mockup.
- **Foto sertifikat sekarang bisa multi-upload** (1-5 foto sekaligus), bukan cuma 1 foto.
- **4 kartu statistik baru**: Total Prestasi, Akademik, Non-Akademik, **Kab/Kota+** (jumlah prestasi tingkat Kota/Kabupaten atau lebih tinggi).
- **Export sekarang lewat modal** dengan checkbox pilih kolom sendiri (Nama Siswa, Kelas, Nama Lomba, Jenis, Tingkat, Peringkat, Tahun, Pembimbing, Keterangan) — bukan export semua kolom otomatis.

⚠️ **Wajib** `php artisan migrate:fresh --seed` ulang — banyak perubahan struktur tabel `prestasi` (kolom `kelas_id` baru, `foto_bukti` jadi array, constraint jenis & tingkat diperbarui).

## Redesain Presensi Siswa: 2 Tab, Dropdown Kelas, Modal Export

- **2 tab**: "Input Presensi" dan "Rekap & Export" — tab bar sama di kedua halaman biar kerasa 1 kesatuan (mirip pola Data Siswa).
- **Kelas sekarang dropdown** (sesuai request kamu), bukan pill 36 kelas yang makan tempat.
- **Input Presensi**: checkbox per siswa + dropdown status (Hadir/Sakit/Izin/Alpa), tombol **"✅ Semua Hadir"** dan **"↺ Reset"**, plus **counter live** (Hadir/Alpa/Sakit/Izin) yang update otomatis pas kamu klak-klik checkbox/dropdown — gak perlu submit dulu buat lihat totalnya.
- **Rekap & Export**: grid semua kelas sekaligus untuk tanggal terpilih, masing-masing nunjukin "Sudah diinput" (+ ringkasan H/S/I/A) atau "Belum diinput" (+ tombol "Input Sekarang" langsung ke kelas itu).
- **Modal Export**: pilih rentang **bulan** (bukan tanggal harian), 3 pilihan cakupan (Satu kelas tertentu / Satu tingkat kelas / Seluruh kelas 1A-6F), checkbox "Sertakan rekap per siswa" (kalau dicentang → detail per siswa; kalau tidak → cuma total per kelas).

Gak ada perubahan struktur database, jadi **cukup refresh browser** — gak perlu migrate ulang buat modul ini.

## Redesain Ijazah Digital: Preview & Download ZIP

- **Sekarang menampilkan siswa kelas 6 yang MASIH AKTIF** (belum lulus), bukan cuma yang sudah lulus — jadi guru bisa mulai scan ijazah **sebelum** proses Kenaikan Kelas dijalankan di akhir tahun ajaran. Siswa yang sudah lulus/alumni tetap muncul di angkatan terkait untuk akses histori.
- **Filter Tahun Ajaran/Angkatan** (dropdown) + **filter kelas berbentuk pill** (Semua Kelas, 6A, 6B, dst — otomatis ngikutin kelas 6 yang ada di tahun ajaran terpilih).
- **Fitur Preview** — tombol "👁️ Lihat" membuka file (PDF/JPG/PNG) langsung di tab baru **tanpa download dulu**, mirip preview Google Drive. Beda dari "⬇️ Download" yang langsung memaksa unduh file.
- **Download Semua (ZIP)** — satu tombol buat unduh semua berkas ijazah sesuai filter yang aktif, dibundel jadi 1 file `.zip`.

⚠️ **Wajib** `php artisan migrate:fresh --seed` ulang (karena perubahan sebelumnya di tabel `siswa`/`mbr` masih berlaku), dan pastikan ekstensi PHP **`zip`** aktif (`php -m | grep zip`) — dibutuhkan untuk fitur Download ZIP.

## Redesain Data MBR/GAMIS

Modul MBR dirombak total sesuai mockup baru — field-nya jauh lebih detail dari sebelumnya:
- **Jenis Bantuan** dibatasi cuma **MBR** atau **GAMIS** (sebelumnya teks bebas)
- **Ukuran dipecah per bagian**: No. Sepatu, Jenis Lengan + Ukuran Atasan, Jenis Celana + Ukuran Celana, Ukuran Baju Olahraga (terpisah dari atasan harian), Topi & Dasi (diperlukan/tidak)
- **Status Penyaluran** (Menunggu/Disalurkan) + Tanggal Penyaluran + Catatan — sebelumnya cuma ada toggle "aktif" doang
- 4 kartu statistik baru: Total Penerima, Ukuran Sudah Lengkap (dihitung otomatis dari 4 field wajib), Sudah Disalurkan, Data Ukuran Kosong
- Filter: Kelas, Jenis Bantuan, Status Ukuran (lengkap/belum), Status Penyaluran
- **Export CSV** beneran (sebelumnya cuma tombol kosong)

⚠️ **Wajib** `php artisan migrate:fresh --seed` ulang — ada migration baru yang mengganti struktur kolom tabel `mbr` (drop kolom lama, tambah kolom baru, rename `ukuran_sepatu` → `nomor_sepatu`).

## Redesain Data Siswa (3 Tab dalam 1 Halaman) & Login Card

- **Login** sekarang tampil sebagai **card putih mengambang** (bukan card gelap full-width) — ikon sekolah, judul, subtitle, input NIP & password berlabel jelas, tombol biru penuh. Tetap **tanpa fitur registrasi** (gak ada link daftar akun) — akun cuma dibuat Admin lewat Kelola Pengguna. Hint kredensial demo cuma muncul kalau `APP_ENV` bukan `production` (otomatis hilang pas di-deploy beneran).
- **Data Siswa sekarang punya 3 tab** (Data Siswa · Proses Kenaikan Kelas · Riwayat Kelas) yang saling terhubung lewat tab-bar yang sama, walau secara teknis tetap 3 halaman/route terpisah (biar wizard Kenaikan Kelas 4 tahap tetap jalan dengan benar).
- **Status siswa dipecah**: dari cuma "Mutasi" jadi **"Mutasi Masuk"** dan **"Mutasi Keluar"** — kolom `status` di database diupdate constraint-nya (lihat migration `2026_07_06_000001_update_status_siswa_enum.php`).
- Tab **Data Siswa**: 4 kartu statistik baru (Total Siswa Aktif +siswa baru, Kelas Aktif +rentang, No. WA Terdaftar +belum terdaftar, Tinggal Kelas), filter Kelas/Status/Mutasi/JK, tombol **Export** (CSV, ngikutin filter aktif), aksi ikon (✏️ Edit, 👁️ Detail, 🗑️ Hapus).
- Tab **Riwayat Kelas**: kartu timeline per siswa (kelas sekarang + riwayat kelas sebelumnya), bisa cari nama/NIS dan filter kelas.

⚠️ **Wajib** `php artisan migrate:fresh --seed` ulang karena ada perubahan constraint database (enum status siswa).

## Form Tambah/Edit Siswa Disamakan dengan Mockup (Foto, NIK, Agama, Wali Murid 1 Layar)

- **Upload foto siswa** — sekarang beneran ada input & preview-nya di form Tambah/Edit (sebelumnya kolom `foto` di database sudah ada tapi form-nya belum dibuatkan).
- **Field baru di Data Siswa**: NIK Siswa, Agama.
- **Field mutasi jadi terstruktur** — sebelumnya cuma 1 kolom teks bebas "Keterangan Mutasi". Sekarang ada **Tanggal Mutasi**, **Sekolah Asal** (khusus Mutasi Masuk), **Sekolah Tujuan** (khusus Mutasi Keluar), field-nya otomatis muncul/hilang sesuai Status Siswa yang dipilih (persis seperti mockup).
- **Data Wali Murid sekarang jadi 1 layar** dengan Data Siswa — sebelumnya wali murid cuma bisa diisi lewat halaman Detail Siswa terpisah setelah data siswa disimpan. Sekarang kolom kanan form Tambah/Edit Siswa langsung ada card "Data Wali Murid" (Nama, NIK, Hubungan, No. Telp, Pekerjaan, Email, No. WhatsApp) yang tersimpan bersamaan sekali klik "Simpan". Kalau butuh lebih dari 1 wali murid per siswa, tambahan kedua/ketiga dst tetap lewat halaman Detail Siswa.
- **Field baru di Wali Murid**: NIK, Email.
- **Filter "Tinggal Kelas"** ditambahkan di dropdown Status pada Data Siswa — karena "tinggal kelas" bukan status permanen (siswa tetap `aktif`, cuma histori "tinggal" tercatat di tabel `riwayat_kelas` pas Kenaikan Kelas), filter ini kerja dengan cek riwayat kelas tahun ajaran aktif, dan siswa yang kena tetap dapat badge "🔴 Tinggal Kelas" tambahan di tabel Data Siswa.

⚠️ **Wajib** `php artisan migrate:fresh --seed` ulang — ada 2 migration baru: nambah kolom `nik`, `agama`, `tanggal_mutasi`, `sekolah_asal`, `sekolah_tujuan` di tabel `siswa`, dan kolom `nik`, `email` di tabel `wali_murid`.

## Buat Surat: Bisa Diedit Bebas & Mulai dari Dokumen Kosong

- **Sebelumnya**: pilih template → isi field data → isi surat langsung final & tersimpan ke arsip (gak ada kesempatan cek/edit dulu). Kalau mau bikin surat yang bukan dari template, gak bisa sama sekali.
- **Sekarang**: alur "Buat Surat" jadi 3 langkah — (1) pilih **Template** ATAU **📄✨ Mulai dari Dokumen Kosong**, (2) isi data dasar (nomor surat, perihal, tanggal, ditujukan ke siapa — kalau dari template, field custom sesuai placeholder tetap otomatis muncul), (3) **Editor** — isi surat (hasil render token kalau dari template, atau kosong kalau mulai dari nol) tampil di editor rich-text yang **masih bisa ditulis ulang manual** sebelum diklik "Simpan ke Arsip".
- **Surat yang sudah diarsipkan pun bisa dibuka lagi buat diedit** — tombol "✏️ Edit Isi Surat" ada di halaman Cetak dan di daftar Arsip Surat (khusus surat hasil generate, bukan yang di-upload manual).
- **Toolbar editor surat disamakan dengan Template Surat**: sekarang ada dropdown **Ukuran Font** dan tombol **Sisip Gambar/Logo** (sebelumnya cuma ada di mockup, belum ada di kode) — gambar disisipkan langsung sebagai base64 di dalam isi surat, jadi tanpa perlu upload file terpisah, dan tetap ikut muncul di hasil PDF & Word.
- **Download tetap 2 pilihan format** — "⬇️ Unduh sebagai PDF" (buka dialog print browser, pilih "Save as PDF") dan "⬇️ Unduh sebagai Word (.doc)", sesuai keputusan teknis di poin 5 (tanpa dependency composer tambahan). Sekarang label & posisinya diperjelas biar kelihatan jelas dua pilihan yang setara.

⚠️ Tidak ada perubahan struktur database untuk bagian ini — cuma nambah route & method controller, jadi `migrate:fresh --seed` yang di atas sudah cukup.

## Perbaikan Keamanan: Halaman Detail Sarpras Sempat Bisa Diakses Semua Role

Ketemu waktu audit ulang hak akses: route detail barang (`/sarpras/{id}`) sebelumnya **tidak dikasih middleware role sama sekali** — jadi walau menunya disembunyikan di sidebar untuk Guru Biasa & Kepala Sekolah, mereka masih bisa buka halamannya kalau tahu/tebak URL-nya langsung. Sudah ditambahkan `role:Admin,Guru Sarpras` di route itu, jadi sekarang benar-benar tertutup di level backend, bukan cuma disembunyikan di tampilan. Bottom-nav mobile juga dirapikan biar link yang muncul konsisten sama sidebar per role (sebelumnya "Siswa" & "Guru" selalu muncul ke semua role termasuk Guru Sarpras, walau nanti ditolak 403 kalau diklik).



Sidebar sekarang **collapsible** — cuma nampilin menu utama dulu: **Home**, **CMS Website**, **Data Siswa**, **Portal Guru & Sarpras**, dst. Klik salah satu (yang punya ▶), sub-menunya baru "ngembang" ke bawah. Kalau kamu lagi buka halaman yang termasuk dalam satu grup (misal lagi di "Kelola Berita"), grup itu **otomatis kebuka** duluan pas halaman dimuat, jadi gak nyasar nyari menu aktifnya. Badge notifikasi merah tetap ada, baik di level grup ("Portal Guru & Sarpras") maupun di sub-menu individual ("Dokumen Guru", "Pengajuan Izin").

## Perbaikan: Preview Alumni di Beranda & Google Maps

- Preview Alumni di halaman **Beranda** sebelumnya masih pakai kartu versi lama (simpel, tanpa badge/modal). Sekarang **disamakan persis** dengan halaman `/alumni` penuh — badge angkatan, NISN, sekolah lanjutan, status Diterima, dan modal detail pas diklik.
- **Google Maps di footer sempat error** ("Invalid pb parameter") karena kode embed sebelumnya pakai data terenkripsi yang aku buat manual (gak valid). Sudah diganti pakai format embed yang lebih sederhana dan pasti valid (`maps.google.com/maps?q=lat,lng&output=embed`).

## Data Contoh (Demo Seeder)

Supaya gak buka halaman kosong pas testing, `php artisan migrate:fresh --seed` sekarang otomatis ngisi:
- **8 data Alumni** (Ahmad Fauzi, Siti Rahayu, Budi Santoso, dkk — angkatan 2022-2024) — langsung tampil & bisa diklik detail di `/alumni`
- **5 Berita** (PPDB 2025/2026, Peringatan Hardiknas, Juara Olimpiade Matematika, Program Adiwiyata, Pentas Seni Budaya) — langsung tampil & bisa "Read More" di `/berita` maupun preview di Beranda

Kalau mau tambah/ubah data contohnya, edit `database/seeders/DemoContentSeeder.php`.

## Halaman Alumni dengan Modal Detail

Kartu alumni sekarang pakai badge angkatan di pojok kanan atas, badge sekolah lanjutan, status "✅ Diterima", dan tombol "🔍 Klik untuk detail" yang membuka **modal popup** (bukan pindah halaman) berisi tabel: Nama, NIS, Cita-cita, Tahun Lulus, Melanjutkan Sekolah Di, dan status Ijazah (otomatis kebaca dari modul Ijazah Digital — kalau siswa itu sudah punya scan ijazah tersimpan, otomatis tampil "Tersedia"). Pencarian juga sudah bisa lewat NISN, bukan cuma nama.

## Berita dengan Ikon Kategori & Modal Read More

- Setiap kategori berita (Akademik, Prestasi, Kegiatan, Seni & Budaya, Pengumuman, Peringatan Hari Besar, Ekstrakurikuler) punya ikon emoji masing-masing, tampil di halaman Beranda dan halaman Semua Berita.
- **"Read More" sekarang jadi popup modal** (bukan pindah halaman) — klik langsung nampilin detail berita lengkap di overlay, sesuai mockup. Halaman detail penuh (`/berita/{slug}`) tetap ada sebagai alternatif kalau diakses langsung.
- Sidebar kategori di halaman Semua Berita nampilin jumlah berita per kategori.

## Video Profil & Filter Status Kepegawaian

- **Video Profil (YouTube)** — Admin bisa tempel link YouTube apa saja (link tonton biasa `youtube.com/watch?v=...` atau `youtu.be/...`) di menu Kelola Profil, sistem otomatis ubah jadi tampilan video di halaman Beranda. Kalau link-nya salah format atau bukan YouTube, video gak dirender (biar gak ada iframe error di halaman publik).
- **Direktori Guru dengan tab status kepegawaian** — halaman `/guru` sekarang punya tab filter (Semua/PNS/PPPK/PPPK PW/GTT/PTT) sesuai mockup. Status kepegawaian tiap guru diatur Admin lewat Kelola Tenaga Pendidik.

## Catatan Desain

- CSS portal eksternal (`public/css/public.css`) diambil langsung dari mockup asli kalian, tanpa diubah temanya.
- CSS portal internal (`public/css/internal.css`) diambil dari mockup `dashboard.html`.
- Ganti `public/images/logo-sekolah.png` dengan logo asli sekolah (saat ini belum disertakan karena base64 di mockup terlalu besar untuk disalin ulang).
