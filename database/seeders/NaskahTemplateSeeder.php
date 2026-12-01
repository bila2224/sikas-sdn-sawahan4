<?php

namespace Database\Seeders;

use App\Models\Konten;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NaskahTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first() ?? User::first();
        $adminId = $admin ? $admin->id : 1;

        // Bersihkan template surat dinas lama (Berita Acara, Memo Internal, Surat Rahasia, dll)
        // agar sesuai 100% dengan dokumen resmi SDN Sawahan IV/343
        Konten::where('jenis', 'surat_template')->delete();

        // Format Kop Surat Resmi Standar SDN Sawahan IV/343 (Kop surat Sawahan 4 2026.docx)
        $kopSuratHtml = <<<'KOP'
<table style="width: 100%; border-collapse: collapse;">
  <tr>
    <td style="width: 85px; text-align: center; vertical-align: middle;">
      <img src="/images/kop-logo-surabaya.png?v=2" 
           alt="Logo Pemerintah Kota Surabaya" 
           style="height: 78px; width: auto; object-fit: contain; display: inline-block;">
    </td>
    <td style="text-align: center; vertical-align: middle; padding: 0 8px;">
      <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">PEMERINTAH KOTA SURABAYA</div>
      <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">DINAS PENDIDIKAN</div>
      <div style="font-size: 15pt; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; line-height: 1.3; color: #0288d1;">SEKOLAH DASAR NEGERI SAWAHAN IV/343</div>
      <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; margin-top: 3px; line-height: 1.3; color: #333;">
        JL. Kedung Anyar VII / 58 Telp. ( 031 ) 547 0382 SURABAYA 60251
      </div>
      <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; line-height: 1.3; color: #333;">
        Email: sdn_sawahan4@yahoo.co.id &bull; Website: sdnsawahan4sby.sch.id
      </div>
    </td>
    <td style="width: 85px; text-align: center; vertical-align: middle;">
      <img src="/images/kop-logo-sekolah.png?v=2" 
           alt="Logo SDN Sawahan IV/343" 
           style="height: 78px; width: auto; object-fit: contain; display: inline-block;">
    </td>
  </tr>
</table>
<div class="kop-divider" style="height: 2px; background: #000; margin-top: 6px;"></div>
<div class="kop-divider" style="height: 1px; background: #000; margin-top: 2px;"></div>
KOP;

        $templates = [
            // =========================================================================
            // KATEGORI 1: SURAT KETERANGAN (7 Template)
            // =========================================================================
            [
                'judul'         => 'Surat Keterangan Siswa Aktif',
                'kategori'      => 'Surat Keterangan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT KETERANGAN</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_kepsek}}</strong></td></tr>
    <tr><td style="vertical-align: top;">N I P</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nip_kepsek}}</td></tr>
    <tr><td style="vertical-align: top;">Golongan / Ruang</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Pembina Tk. I / IV b</td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV/343 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6;">Dengan ini menerangkan dengan sesungguhnya bahwa :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Siswa</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">No. Induk / NISN</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nis}} / {{nisn}}</td></tr>
    <tr><td style="vertical-align: top;">Tempat, Tanggal Lahir</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{tempat_lahir}}, {{tanggal_lahir}}</td></tr>
    <tr><td style="vertical-align: top;">Nama Orang Tua</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nama_ortu}}</td></tr>
    <tr><td style="vertical-align: top;">Alamat Siswa</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{alamat}}</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Adalah benar-benar siswa SDN Sawahan IV/343 Surabaya yang saat ini aktif duduk di kelas <strong>{{kelas}}</strong> pada Tahun Pelajaran <strong>{{tahun_ajaran}}</strong> dan berkelakuan baik.</p>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian Surat Keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala Sekolah,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],
            [
                'judul'         => 'Surat Keterangan Mengikuti Lomba',
                'kategori'      => 'Surat Keterangan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT KETERANGAN</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_kepsek}}</strong></td></tr>
    <tr><td style="vertical-align: top;">N I P</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nip_kepsek}}</td></tr>
    <tr><td style="vertical-align: top;">Pangkat / Golongan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Pembina Utama Muda / IV c</td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah</td></tr>
    <tr><td style="vertical-align: top;">Nama Sekolah</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV / 343</td></tr>
    <tr><td style="vertical-align: top;">Alamat Sekolah</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Jl. Kedung Anyar VII / 58 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6;">Menerangkan dengan sesungguhnya bahwa :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Siswa</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Tempat / Tanggal Lahir</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{tempat_lahir}}, {{tanggal_lahir}}</td></tr>
    <tr><td style="vertical-align: top;">Nama Orang Tua</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nama_ortu}}</td></tr>
    <tr><td style="vertical-align: top;">Alamat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{alamat}}</td></tr>
    <tr><td style="vertical-align: top;">NISN / No. Induk</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nisn}} / {{nis}}</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Anak tersebut di atas adalah benar-benar siswa SDN Sawahan IV/343 Surabaya yang saat ini duduk di kelas <strong>{{kelas}}</strong> pada Tahun Pelajaran <strong>{{tahun_ajaran}}</strong> yang diberikan izin serta rekomendasi untuk mengikuti kegiatan <strong>Student Swimming Competition Se-Jawa Timur</strong> pada :</p>

<table style="width: 100%; margin-left: 20px; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 120px; vertical-align: top;">Hari</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;">Minggu</td></tr>
    <tr><td style="vertical-align: top;">Tanggal</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">8 November 2026</td></tr>
    <tr><td style="vertical-align: top;">Tempat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kolam Renang KONI Jawa Timur</td></tr>
</table>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala SDN Sawahan IV/343,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],
            [
                'judul'         => 'Surat Keterangan Izin',
                'kategori'      => 'Surat Keterangan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT KETERANGAN</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">NOMOR : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_kepsek}}</strong></td></tr>
    <tr><td style="vertical-align: top;">NIP</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nip_kepsek}}</td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV/343 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6;">Menerangkan dengan sesungguhnya bahwa :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Pegawai</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Hikmah Rakhmawati, S.Pd</strong></td></tr>
    <tr><td style="vertical-align: top;">NIP</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">-</td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Guru Kelas</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV/343 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Adalah benar bertugas di unit kerja SDN Sawahan IV/343 Surabaya. Sehubungan dengan yang bersangkutan akan <strong>[isi keperluan/alasan izin]</strong>, yang bersangkutan mengajukan izin terhitung mulai tanggal <strong>6 s.d. 19 November 2026</strong>.</p>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian surat keterangan ini saya buat agar diperhatikan dan dapat menjadi pertimbangan sebagaimana mestinya.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">&nbsp;</p>
            <p style="margin-bottom: 80px;">Yang mengajukan izin,</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Hikmah Rakhmawati, S.Pd</p>
            <p style="font-size: 10pt; color: #333;">NIP. -</p>
        </td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala Sekolah,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],
            [
                'judul'         => 'Surat Keterangan Pindah Sekolah (Mutasi Keluar)',
                'kategori'      => 'Surat Keterangan',
                'ukuran_kertas' => 'F4',
                'isi'           => <<<'HTML'
<div style="margin-bottom: 12px; font-size: 10pt;">
    <strong>Nomor Statistik Sekolah (NSS) : 101056001343</strong>
</div>

<div style="text-align: center; margin: 18px 0;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT KETERANGAN PINDAH SEKOLAH</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 12px; line-height: 1.6; text-align: justify;">Yang bertanda tangan di bawah ini Kepala Sekolah Dasar Negeri Sawahan IV/343, Kecamatan Sawahan Kota Surabaya, Propinsi Jawa Timur, menerangkan bahwa :</p>

<table style="width: 100%; margin-bottom: 14px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Siswa</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Nomor Induk / NISN</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nis}} / {{nisn}}</td></tr>
    <tr><td style="vertical-align: top;">Jenis Kelamin</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Perempuan / Laki-laki</td></tr>
    <tr><td style="vertical-align: top;">Murid Tingkat / Kelas</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Dasar / {{kelas}}</td></tr>
</table>

<p style="margin-bottom: 10px; line-height: 1.6;">Sesuai surat permohonan pindah sekolah oleh orang tua / wali :</p>

<table style="width: 100%; margin-bottom: 14px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Orang Tua / Wali</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_ortu}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Pekerjaan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Karyawan Swasta</td></tr>
    <tr><td style="vertical-align: top;">Alamat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{alamat}}</td></tr>
</table>

<p style="margin-bottom: 12px; line-height: 1.6; text-align: justify;">Telah mengajukan permohonan pindah sekolah ke <strong>SDN 214</strong>, Kab. Gresik, Propinsi Jawa Timur dengan alasan <strong>Mengikuti Orang Tua</strong>.</p>

<p style="margin-bottom: 20px; line-height: 1.6; text-align: justify;">Bersama ini kami sertakan Buku Laporan Pendidikan (Rapor) yang bersangkutan dan surat permohonan pindah orang tua/wali murid.</p>

<table style="width: 100%; margin-bottom: 24px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala Sekolah,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>

<div style="border-top: 1px dashed #777; padding-top: 12px; margin-top: 16px; font-size: 10pt; line-height: 1.5;">
    <p style="font-style: italic; margin-bottom: 8px;">*) Setelah anak tersebut diterima di sekolah ini, isian di bawah ini harap diisi dan lembar kedua dikirim kembali kepada kami:</p>
    <table style="width: 100%; border-collapse: collapse;">
        <tr><td style="width: 180px;">NAMA SEKOLAH</td><td style="width: 15px;">:</td><td>............................................................</td></tr>
        <tr><td>STATUS SEKOLAH</td><td>:</td><td>Negeri / Swasta</td></tr>
        <tr><td>ALAMAT SEKOLAH</td><td>:</td><td>............................................................</td></tr>
        <tr><td>DITERIMA TANGGAL</td><td>:</td><td>............................................................</td></tr>
        <tr><td>DITERIMA DI KELAS</td><td>:</td><td>............................................................</td></tr>
    </table>
    <div style="text-align: right; margin-top: 24px;">
        <p style="margin-bottom: 50px;">Kepala Sekolah Penerima,</p>
        <p>( ............................................................ )</p>
        <p>NIP. ....................................................</p>
    </div>
</div>
HTML
            ],
            [
                'judul'         => 'Surat Keterangan Bersedia Menerima Siswa Baru',
                'kategori'      => 'Surat Keterangan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT KETERANGAN</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_kepsek}}</strong></td></tr>
    <tr><td style="vertical-align: top;">N I P</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nip_kepsek}}</td></tr>
    <tr><td style="vertical-align: top;">Golongan / Ruang</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Pembina Tk. I / IV b</td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV/ 343 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6;">Dengan ini menerangkan bahwa :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Siswa</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">NIS / NISN</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nis}} / {{nisn}}</td></tr>
    <tr><td style="vertical-align: top;">Jenis Kelamin</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Laki-laki / Perempuan</td></tr>
    <tr><td style="vertical-align: top;">Asal Sekolah</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SD Hang Tuah Ambon</td></tr>
    <tr><td style="vertical-align: top;">Alamat Sekolah Asal</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Jl. Baruna Ambon</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Berdasarkan evaluasi daya tampung dan komposisi siswa di kelas <strong>{{kelas}}</strong> pada Tahun Ajaran <strong>{{tahun_ajaran}}</strong>, maka siswa tersebut di atas <strong>dinyatakan bersedia dan dapat diterima</strong> sebagai siswa pindahan di SDN Sawahan IV/343 Surabaya.</p>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian Surat Keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala Sekolah,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],
            [
                'judul'         => 'Surat Keterangan Kesalahan di Ijazah',
                'kategori'      => 'Surat Keterangan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT KETERANGAN</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Yang bertanda tangan di bawah ini Kepala Sekolah Dasar Negeri Sawahan IV/343 Kecamatan Sawahan Kota Surabaya menerangkan bahwa :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 200px; vertical-align: top;">Ijazah Nomor Seri</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>DN-05 D/Sd/13/0012345</strong></td></tr>
    <tr><td style="vertical-align: top;">Atas Nama</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Tempat dan Tanggal Lahir</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{tempat_lahir}}, {{tanggal_lahir}}</td></tr>
    <tr><td style="vertical-align: top;">Nama Orang Tua</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nama_ortu}}</td></tr>
    <tr><td style="vertical-align: top;">NISN / No. Induk</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nisn}} / {{nis}}</td></tr>
    <tr><td style="vertical-align: top;">Tahun Pelajaran</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{tahun_ajaran}}</td></tr>
</table>

<p style="margin-bottom: 12px; line-height: 1.6; text-align: justify;">Terdapat pembetulan / ralat penulisan Tempat Lahir berdasarkan Kutipan Akta Kelahiran Nomor: <strong>3578-LU-02052012-0153</strong> tanggal 2 Mei 2012 yang diterbitkan oleh Dinas Kependudukan dan Pencatatan Sipil Kota Surabaya :</p>

<table style="width: 100%; margin-left: 20px; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 150px; vertical-align: top;">Semula tertulis</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;">Surabaya</td></tr>
    <tr><td style="vertical-align: top;">Menjadi / Seharusnya</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Kota Surabaya</strong></td></tr>
</table>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian Surat Keterangan ini dibuat sebagai lampiran sah yang menjadi satu kesatuan tidak terpisahkan dari Ijazah / STTB yang ada.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala Sekolah,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],
            [
                'judul'         => 'Surat Keterangan Kehilangan Ijazah',
                'kategori'      => 'Surat Keterangan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT KETERANGAN</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_kepsek}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV/ 343 Surabaya</td></tr>
    <tr><td style="vertical-align: top;">Alamat Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Jl. Kedung Anyar VII / 58 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Berdasarkan Surat Keterangan Tanda Lapor Kehilangan dari Kepolisian Sektor Dukuh Pakis dengan No. Surat : <strong>SKTLK/1543/V/2013/Dk Pakis</strong> perihal telah kehilangan dokumen Ijazah / STTB, dengan ini menerangkan bahwa :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Tempat / Tanggal Lahir</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{tempat_lahir}}, {{tanggal_lahir}}</td></tr>
    <tr><td style="vertical-align: top;">Alamat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{alamat}}</td></tr>
    <tr><td style="vertical-align: top;">Nama Orang Tua / Wali</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nama_ortu}}</td></tr>
    <tr><td style="vertical-align: top;">Jenjang Pendidikan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Sekolah Dasar (SD)</td></tr>
    <tr><td style="vertical-align: top;">Tahun Kelulusan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">1980</td></tr>
    <tr><td style="vertical-align: top;">Asal Sekolah</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan VIII/ 347 (sekarang merger menjadi SDN Sawahan IV/343 Surabaya)</td></tr>
</table>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian Surat Keterangan ini dibuat dengan sebenarnya sebagai bukti Pengganti Ijazah / STTB Asli yang hilang agar dapat dipergunakan sebagaimana perlunya.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 40%; text-align: center; vertical-align: middle;">
            <div style="width: 90px; height: 120px; border: 1px dashed #999; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 10pt; color: #888;">
                Pas Foto<br>3 x 4
            </div>
        </td>
        <td style="width: 60%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala SDN Sawahan IV/343,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],

            // =========================================================================
            // KATEGORI 2: SURAT PERMOHONAN (1 Template)
            // =========================================================================
            [
                'judul'         => 'Surat Permohonan Pindah Sekolah',
                'kategori'      => 'Surat Permohonan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: right; margin-bottom: 16px;">
    <p style="margin: 0;">Surabaya, {{tanggal_surat}}</p>
</div>

<div style="margin-bottom: 20px;">
    <p style="margin: 0;">Kepada</p>
    <p style="margin: 2px 0 0; font-weight: 700;">Yth. Kepala SDN Sawahan IV/343 Surabaya</p>
    <p style="margin: 2px 0 0;">di Tempat</p>
</div>

<div style="text-align: center; margin: 20px 0;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT PERMOHONAN PINDAH SEKOLAH</h3>
</div>

<p style="margin-bottom: 12px; line-height: 1.6;">Dengan hormat,</p>
<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Orang Tua / Wali</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_ortu}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Alamat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{alamat}}</td></tr>
    <tr><td style="vertical-align: top;">Pekerjaan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Karyawan Swasta</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6;">Adalah orang tua / wali murid dari :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Siswa</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Nomor Induk / NISN</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nis}} / {{nisn}}</td></tr>
    <tr><td style="vertical-align: top;">Jenis Kelamin</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Laki-laki / Perempuan</td></tr>
    <tr><td style="vertical-align: top;">Murid Tingkat / Kelas</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Dasar / {{kelas}}</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Dengan ini mengajukan permohonan pindah sekolah anak kami ke <strong>SDN Petemon IX / 357</strong>, Kota Surabaya, Propinsi Jawa Timur dengan alasan <strong>Mengikuti Domisili Orang Tua</strong>.</p>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian surat permohonan ini kami sampaikan. Atas perhatian, bantuan, dan kebijaksanaan Bapak/Ibu Kepala Sekolah, kami ucapkan terima kasih.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 60px;">Hormat kami,<br>Orang Tua / Wali Murid</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_ortu}}</p>
        </td>
    </tr>
</table>
HTML
            ],

            // =========================================================================
            // KATEGORI 3: SURAT PERNYATAAN (2 Template)
            // =========================================================================
            [
                'judul'         => 'Surat Pernyataan Putus Sekolah',
                'kategori'      => 'Surat Pernyataan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT PERNYATAAN PENGUNDURAN DIRI</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<div style="margin-bottom: 20px;">
    <p style="margin: 0;">Kepada</p>
    <p style="margin: 2px 0 0; font-weight: 700;">Yth. Bapak/Ibu Kepala Sekolah SDN Sawahan IV/343 Surabaya</p>
    <p style="margin: 2px 0 0;">di Tempat</p>
</div>

<p style="margin-bottom: 12px; line-height: 1.6; text-align: justify;">Dengan hormat, saya ingin mengajukan permohonan pengunduran diri anak saya dari kegiatan belajar mengajar di sekolah ini. Adapun data anak saya sebagai berikut :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama Siswa</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_siswa}}</strong></td></tr>
    <tr><td style="vertical-align: top;">Kelas</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{kelas}}</td></tr>
    <tr><td style="vertical-align: top;">NIS / NISN</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nis}} / {{nisn}}</td></tr>
    <tr><td style="vertical-align: top;">Nama Orang Tua / Wali</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nama_ortu}}</td></tr>
    <tr><td style="vertical-align: top;">Alamat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{alamat}}</td></tr>
    <tr><td style="vertical-align: top;">No. Telepon / HP</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">081234567890</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Alasan pengunduran diri (putus sekolah) ini adalah karena :<br>
<em>Keluarga kami berpindah domisili ke luar pulau dan anak kami akan melanjutkan pendidikan di lingkungan keluarga besar.</em></p>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Saya berharap proses administrasi dan berkas kepindahan dapat berjalan lancar. Atas segala bimbingan, perhatian, serta dukungan para dewan guru selama ini, kami haturkan terima kasih yang sebesar-besarnya.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Mengetahui,</p>
            <p style="margin-bottom: 4px;">Kepala SDN Sawahan IV/343</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 80px;">Hormat saya,<br>Orang Tua / Wali Murid</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_ortu}}</p>
        </td>
    </tr>
</table>
HTML
            ],
            [
                'judul'         => 'Surat Pernyataan Bebas Aset BMD Pensiun',
                'kategori'      => 'Surat Pernyataan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">SURAT PERNYATAAN</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Sri Gunawati, S.Pd</strong></td></tr>
    <tr><td style="vertical-align: top;">Pangkat / Golongan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Penata / III c</td></tr>
    <tr><td style="vertical-align: top;">N I P</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">196610031987022003</td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Guru Kelas</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV/343 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Dengan ini saya menyatakan bahwa <strong>tidak pernah membawa atau memiliki aset Barang Milik Daerah (BMD) serta tidak menempati tanah dan bangunan di SDN Sawahan IV/343</strong> yang merupakan aset milik Pemerintah Kota Surabaya setelah purna tugas saya sebagai Aparatur Sipil Negara (ASN) di lingkungan Pemerintah Kota Surabaya terhitung mulai tanggal <strong>1 November 2026</strong>.</p>

<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Dan apabila pernyataan saya tersebut di atas tidak sesuai, maka saya bersedia bertanggung jawab sesuai dengan ketentuan hukum yang berlaku.</p>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian surat pernyataan ini saya buat tanpa ada paksaan dari pihak manapun dan dapat dipergunakan sebagaimana mestinya.</p>

<table style="width: 100%; margin-top: 30px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Mengetahui,</p>
            <p style="margin-bottom: 50px;">Pengurus Barang Sekolah</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Mudjiati, S.Pd</p>
            <p style="font-size: 10pt; color: #333;">NIP. 196811292008012011</p>
        </td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin-bottom: 50px;">Yang Menyatakan,</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Sri Gunawati, S.Pd</p>
            <p style="font-size: 10pt; color: #333;">NIP. 196610031987022003</p>
        </td>
    </tr>
    <tr>
        <td style="padding-top: 24px; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Mengetahui,</p>
            <p style="margin-bottom: 4px;">Kepala SDN Sawahan IV/343</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
        <td style="padding-top: 24px; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Mengetahui,</p>
            <p style="margin-bottom: 80px;">Pengawas SDN Sawahan IV/343</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dra. Sri Khotami, M.M</p>
            <p style="font-size: 10pt; color: #333;">NIP. 196706061987032002</p>
        </td>
    </tr>
</table>
HTML
            ],

            // =========================================================================
            // KATEGORI 4: SURAT TUGAS (1 Template)
            // =========================================================================
            [
                'judul'         => 'Surat Tugas Guru',
                'kategori'      => 'Surat Tugas',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 1px;">S U R A T &nbsp; T U G A S</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<p style="margin-bottom: 14px; line-height: 1.6;">Yang bertanda tangan di bawah ini :</p>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 180px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>{{nama_kepsek}}</strong></td></tr>
    <tr><td style="vertical-align: top;">N I P</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">{{nip_kepsek}}</td></tr>
    <tr><td style="vertical-align: top;">Pangkat / Gol. Ruang</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Pembina Utama Muda / IV c</td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan IV/343 Surabaya</td></tr>
    <tr><td style="vertical-align: top;">Alamat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Jl. Kedung Anyar VII / 58 Surabaya</td></tr>
</table>

<div style="text-align: center; margin: 18px 0 14px;">
    <strong style="font-size: 11pt; letter-spacing: 2px;">MENUGASKAN :</strong>
</div>

<table style="width: 100%; margin-bottom: 18px; border-collapse: collapse; border: 1px solid #333;" border="1">
    <thead>
        <tr style="background-color: #f1f5f9; text-align: center;">
            <th style="padding: 6px; width: 40px; border: 1px solid #333;">NO</th>
            <th style="padding: 6px; border: 1px solid #333;">NAMA</th>
            <th style="padding: 6px; width: 180px; border: 1px solid #333;">NIP</th>
            <th style="padding: 6px; width: 140px; border: 1px solid #333;">JABATAN</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding: 6px; text-align: center; border: 1px solid #333;">1</td>
            <td style="padding: 6px; border: 1px solid #333;"><strong>Rizki Amaliyah, S.Pd</strong></td>
            <td style="padding: 6px; text-align: center; border: 1px solid #333;">199212082020122002</td>
            <td style="padding: 6px; text-align: center; border: 1px solid #333;">Guru Kelas</td>
        </tr>
    </tbody>
</table>

<table style="width: 100%; margin-bottom: 16px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 130px; vertical-align: top;">Untuk Tugas</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;">Mengikuti Kegiatan <strong>&ldquo;Workshop Merancang Pembelajaran Berbasis STEM bagi Guru&rdquo;</strong></td></tr>
    <tr><td style="vertical-align: top;">Hari / Tanggal</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Sabtu, 21 November 2026</td></tr>
    <tr><td style="vertical-align: top;">Waktu</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">08.00 WIB s.d. Selesai</td></tr>
    <tr><td style="vertical-align: top;">Tempat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SMP Negeri 13 Surabaya</td></tr>
</table>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian surat tugas ini dibuat untuk dilaksanakan dengan penuh rasa tanggung jawab serta melaporkan hasil pelaksanaannya kepada Kepala Sekolah.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Dikeluarkan di : Surabaya<br>Pada tanggal : {{tanggal_surat}}</p>
            <p style="margin-bottom: 4px;">Kepala Sekolah,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],

            // =========================================================================
            // KATEGORI 5: SURAT PENGANTAR (1 Template)
            // =========================================================================
            [
                'judul'         => 'Surat Pengantar Berkas ke Dinas Pendidikan',
                'kategori'      => 'Surat Pengantar',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<table style="width: 100%; margin-bottom: 16px; border-collapse: collapse;">
    <tr>
        <td style="width: 55%;"></td>
        <td style="width: 45%;">
            <p style="margin: 0;">Surabaya, {{tanggal_surat}}</p>
            <p style="margin: 12px 0 2px;">Kepada</p>
            <p style="margin: 0; font-weight: 700;">Yth. Kepala Dinas Pendidikan Kota Surabaya</p>
            <p style="margin: 2px 0 0;">di -</p>
            <p style="margin: 2px 0 0; font-weight: 700;">SURABAYA</p>
        </td>
    </tr>
</table>

<div style="text-align: center; margin: 18px 0 20px;">
    <h3 style="margin: 0; font-size: 13pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; letter-spacing: 2px;">S U R A T &nbsp; P E N G A N T A R</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor : {{nomor_surat}}</p>
</div>

<table style="width: 100%; margin-bottom: 24px; border-collapse: collapse; border: 1px solid #333;" border="1">
    <thead>
        <tr style="background-color: #f1f5f9; text-align: center;">
            <th style="padding: 8px; width: 40px; border: 1px solid #333;">NO</th>
            <th style="padding: 8px; border: 1px solid #333;">JENIS BERKAS / URAIAN</th>
            <th style="padding: 8px; width: 110px; border: 1px solid #333;">BANYAKNYA</th>
            <th style="padding: 8px; width: 220px; border: 1px solid #333;">KETERANGAN</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding: 10px; text-align: center; vertical-align: top; border: 1px solid #333;">1.</td>
            <td style="padding: 10px; vertical-align: top; border: 1px solid #333;">
                <p style="margin: 0 0 6px;"><strong>Berkas Pengajuan Pensiun / Kenaikan Pangkat atas nama :</strong></p>
                <p style="margin: 2px 0;">Nama : <strong>Sri Hari Wahyurini, S.Pd</strong></p>
                <p style="margin: 2px 0;">NIP : 196703152023212001</p>
                <p style="margin: 2px 0;">Pangkat / Gol. : Penata / III c</p>
                <p style="margin: 2px 0;">Jabatan : Guru Kelas</p>
            </td>
            <td style="padding: 10px; text-align: center; vertical-align: top; border: 1px solid #333;">1 (satu) Bendel</td>
            <td style="padding: 10px; vertical-align: top; border: 1px solid #333;">Dikirim dengan hormat untuk mendapatkan penyelesaian dan perhatian lebih lanjut. Terima kasih.</td>
        </tr>
    </tbody>
</table>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">Diterima tanggal : ........................</p>
            <p style="margin-bottom: 80px;">Yang Menerima,</p>
            <p style="margin-bottom: 2px;">( ............................................................ )</p>
            <p style="font-size: 10pt; color: #333;">NIP. ....................................................</p>
        </td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 6px;">&nbsp;</p>
            <p style="margin-bottom: 4px;">Kepala SDN Sawahan IV/343 Surabaya,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],

            // =========================================================================
            // KATEGORI 6: SURAT UNDANGAN (1 Template)
            // =========================================================================
            [
                'judul'         => 'Surat Undangan Wali Murid',
                'kategori'      => 'Surat Undangan',
                'ukuran_kertas' => 'A4',
                'isi'           => <<<'HTML'
<table style="width: 100%; margin-bottom: 16px; line-height: 1.5; border-collapse: collapse;">
    <tr>
        <td style="width: 110px; vertical-align: top;">Nomor</td>
        <td style="width: 15px; vertical-align: top;">:</td>
        <td style="vertical-align: top;">{{nomor_surat}}</td>
        <td style="text-align: right; vertical-align: top;">Surabaya, {{tanggal_surat}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top;">Sifat</td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">Sangat Penting</td>
        <td rowspan="3" style="text-align: left; padding-left: 40px; vertical-align: top;">
            Kepada<br>
            <strong>Yth. Bapak / Ibu Wali Murid Kelas {{kelas}}</strong><br>
            SDN Sawahan IV/343 Surabaya<br>
            di Tempat
        </td>
    </tr>
    <tr>
        <td style="vertical-align: top;">Lampiran</td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;">-</td>
    </tr>
    <tr>
        <td style="vertical-align: top;">Perihal</td>
        <td style="vertical-align: top;">:</td>
        <td style="vertical-align: top;"><strong>Undangan Sosialisasi Kegiatan Sekolah</strong></td>
    </tr>
</table>

<p style="margin-top: 20px; margin-bottom: 12px; line-height: 1.6;">Dengan hormat,</p>
<p style="margin-bottom: 14px; line-height: 1.6; text-align: justify;">Mengharap kehadiran Bapak / Ibu Orang Tua / Wali Murid SDN Sawahan IV/343 Surabaya pada :</p>

<table style="width: 100%; margin-left: 20px; margin-bottom: 16px; line-height: 1.7; border-collapse: collapse;">
    <tr><td style="width: 120px; vertical-align: top;">Hari</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;">Rabu</td></tr>
    <tr><td style="vertical-align: top;">Tanggal</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">14 Mei 2026</td></tr>
    <tr><td style="vertical-align: top;">Pukul</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">11.30 WIB s.d. Selesai</td></tr>
    <tr><td style="vertical-align: top;">Tempat</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Perpustakaan SDN Sawahan IV/343 Surabaya</td></tr>
    <tr><td style="vertical-align: top;">Acara</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Sosialisasi Program Pembelajaran & Kegiatan Tengah Semester</td></tr>
</table>

<p style="margin-bottom: 16px; line-height: 1.6; font-size: 11pt; color: #444;">
    <em>Catatan : Mengingat pentingnya acara, dimohon hadir tepat waktu dan tidak diwakilkan.</em>
</p>

<p style="margin-bottom: 24px; line-height: 1.6; text-align: justify;">Demikian atas kehadiran, perhatian, serta kerja sama yang baik dari Bapak/Ibu wali murid, kami sampaikan terima kasih.</p>

<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%;"></td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 4px;">Kepala SDN Sawahan IV/343,</p>
            <img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>
            <p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>
        </td>
    </tr>
</table>
HTML
            ],
        ];

        foreach ($templates as $t) {
            Konten::create([
                'judul'         => $t['judul'],
                'slug'          => Str::slug($t['judul']),
                'jenis'         => 'surat_template',
                'kategori'      => $t['kategori'],
                'ukuran_kertas' => $t['ukuran_kertas'] ?? 'A4',
                'kop_html'      => $kopSuratHtml,
                'isi'           => $t['isi'],
                'published'     => true,
                'dibuat_oleh'   => $adminId,
            ]);
        }
    }
}
