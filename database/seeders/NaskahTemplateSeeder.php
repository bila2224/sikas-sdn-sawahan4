<?php

namespace Database\Seeders;

use App\Models\Konten;
use App\Models\User;
use Illuminate\Database\Seeder;

class NaskahTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first() ?? User::first();
        $adminId = $admin ? $admin->id : 1;

        $templates = [
            [
                'judul'    => 'Berita Acara',
                'kategori' => 'Berita Acara',
                'isi'      => <<<'HTML'
<div style="text-align: center; margin-bottom: 20px;">
    <h3 style="margin: 0; font-size: 14pt; font-weight: 700; text-transform: uppercase;">BERITA ACARA</h3>
    <p style="margin: 3px 0 0; font-size: 11pt;">Nomor : 001/421.2/SDN.SW4-VI/X/2026</p>
    <br>
    <p style="margin: 0; font-size: 11pt; font-weight: 700;">TENTANG</p>
    <p style="margin: 4px 0 0; font-size: 11pt; font-weight: 700; text-transform: uppercase;">SERAH TERIMA BARANG DAN INVENTARIS SEKOLAH</p>
</div>

<p style="margin-bottom: 12px; line-height: 1.6;">Pada hari ini, yang bertanda tangan di bawah ini:</p>

<table style="width: 100%; margin-bottom: 14px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 120px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Dian Nurtjahjaning Pantjawati, M.Pd</strong></td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan 4 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6;">Selanjutnya disebut pihak <strong>PERTAMA</strong>.</p>

<table style="width: 100%; margin-bottom: 14px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 120px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Ahmad Fauzi</strong></td></tr>
    <tr><td style="vertical-align: top;">Jabatan</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Ketua Komite Sekolah / Mitra</td></tr>
    <tr><td style="vertical-align: top;">Unit Kerja</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">SDN Sawahan 4 Surabaya</td></tr>
</table>

<p style="margin-bottom: 16px; line-height: 1.6;">Selanjutnya disebut pihak <strong>KEDUA</strong>.</p>

<p style="margin-bottom: 16px; line-height: 1.6; text-align: justify;">Kedua belah pihak telah sepakat dan melaksanakan serah terima kegiatan/dokumen/tugas sebagaimana mestinya sesuai ketentuan yang berlaku.</p>

<p style="margin-bottom: 24px; line-height: 1.6;">Demikian Berita Acara ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

<table style="width: 100%; margin-top: 40px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 60px;">Pihak Kedua,</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Ahmad Fauzi</p>
            <p style="font-size: 10pt; color: #555;">Ketua Komite Sekolah</p>
        </td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 60px;">Pihak Pertama,</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dian Nurtjahjaning Pantjawati, M.Pd</p>
            <p style="font-size: 10pt; color: #555;">Kepala Sekolah</p>
        </td>
    </tr>
</table>

<div style="margin-top: 40px; font-size: 9pt; color: #666; border-top: 1px dashed #ccc; padding-top: 8px;">
    <p style="margin: 0;">Tembusan: 1. Dinas Pendidikan Kota Surabaya, 2. Arsip Sekolah</p>
    <p style="margin: 2px 0 0;">Konseptor: Administrator Sekolah</p>
</div>
HTML
            ],
            [
                'judul'    => 'Berita Acara (Eksternal)',
                'kategori' => 'Berita Acara',
                'isi'      => <<<'HTML'
<div style="text-align: center; margin-bottom: 20px;">
    <h3 style="margin: 0; font-size: 14pt; font-weight: 700; text-transform: uppercase;">BERITA ACARA SERAH TERIMA (EKSTERNAL)</h3>
    <p style="margin: 3px 0 0; font-size: 11pt;">Nomor : 002/421.2/SDN.SW4-VI/X/2026</p>
    <br>
    <p style="margin: 0; font-size: 11pt; font-weight: 700;">TENTANG</p>
    <p style="margin: 4px 0 0; font-size: 11pt; font-weight: 700; text-transform: uppercase;">KOORDINASI DAN SERAH TERIMA PEKERJAAN</p>
</div>

<p style="margin-bottom: 12px; line-height: 1.6;">Pada hari ini, bertempat di SDN Sawahan 4 Surabaya, kami yang bertanda tangan di bawah ini:</p>

<table style="width: 100%; margin-bottom: 14px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 140px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Dian Nurtjahjaning Pantjawati, M.Pd</strong></td></tr>
    <tr><td style="vertical-align: top;">Jabatan / Instansi</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Kepala Sekolah - SDN Sawahan 4 Surabaya</td></tr>
</table>

<p style="margin-bottom: 14px; line-height: 1.6;">Selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong>.</p>

<table style="width: 100%; margin-bottom: 14px; line-height: 1.6; border-collapse: collapse;">
    <tr><td style="width: 140px; vertical-align: top;">Nama</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Perwakilan Rekanan / Pihak Luar</strong></td></tr>
    <tr><td style="vertical-align: top;">Jabatan / Instansi</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Penyedia Jasa / Instansi Terkait</td></tr>
</table>

<p style="margin-bottom: 16px; line-height: 1.6;">Selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.</p>

<p style="margin-bottom: 16px; line-height: 1.6; text-align: justify;">PIHAK PERTAMA dan PIHAK KEDUA secara bersama-sama telah melaksanakan koordinasi dan serah terima dokumen/pekerjaan/sarana prasarana dengan rincian yang telah disepakati bersama.</p>

<p style="margin-bottom: 24px; line-height: 1.6;">Demikian Berita Acara ini dibuat dalam rangkap 2 (dua) dan memiliki kekuatan hukum yang sama bagi kedua belah pihak.</p>

<table style="width: 100%; margin-top: 40px; border-collapse: collapse;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 60px;">PIHAK KEDUA,</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">(Nama Pihak Kedua)</p>
            <p style="font-size: 10pt; color: #555;">Penyedia Jasa</p>
        </td>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p style="margin-bottom: 60px;">PIHAK PERTAMA,</p>
            <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dian Nurtjahjaning Pantjawati, M.Pd</p>
            <p style="font-size: 10pt; color: #555;">Kepala Sekolah</p>
        </td>
    </tr>
</table>

<div style="margin-top: 40px; font-size: 9pt; color: #666; border-top: 1px dashed #ccc; padding-top: 8px;">
    <p style="margin: 0;">Tembusan: 1. Dinas Pendidikan Kota Surabaya, 2. Arsip Sekolah</p>
    <p style="margin: 2px 0 0;">Konseptor: Administrator Sekolah</p>
</div>
HTML
            ],
            [
                'judul'    => 'Memo Internal',
                'kategori' => 'Nota Dinas',
                'isi'      => <<<'HTML'
<div style="text-align: center; margin-bottom: 20px;">
    <h3 style="margin: 0; font-size: 14pt; font-weight: 700; text-transform: uppercase;">MEMO INTERNAL / NOTA DINAS</h3>
    <p style="margin: 3px 0 0; font-size: 11pt;">Nomor : 003/421.2/SDN.SW4-VI/X/2026</p>
</div>

<table style="width: 100%; margin-bottom: 20px; line-height: 1.8; border-bottom: 2px solid #000; padding-bottom: 12px;">
    <tr><td style="width: 110px; font-weight: bold;">Kepada Yth.</td><td style="width: 15px;">:</td><td>Bapak/Ibu Dewan Guru & Tenaga Kependidikan</td></tr>
    <tr><td style="font-weight: bold;">Dari</td><td>:</td><td>Kepala Sekolah (Dian Nurtjahjaning Pantjawati, M.Pd)</td></tr>
    <tr><td style="font-weight: bold;">Tanggal</td><td>:</td><td>10 Oktober 2026</td></tr>
    <tr><td style="font-weight: bold;">Perihal</td><td>:</td><td><strong>Tindak Lanjut Pelaksanaan Program Sekolah</strong></td></tr>
</table>

<div style="line-height: 1.7; text-align: justify; margin-bottom: 24px;">
    <p>Sehubungan dengan pelaksanaan program kegiatan sekolah di lingkungan SDN Sawahan 4 Surabaya, bersama ini kami sampaikan hal-hal sebagai berikut:</p>
    <ol style="margin: 10px 0 10px 20px; padding: 0;">
        <li>Pelaksanaan tindak lanjut penugasan kerja sesuai jadwal yang telah ditentukan.</li>
        <li>Koordinasi kelengkapan dokumen pendukung kepada unit kerja terkait.</li>
        <li>Laporan hasil pelaksanaan kegiatan disampaikan paling lambat pada akhir pekan berjalan.</li>
    </ol>
    <p>Demikian memo internal ini disampaikan untuk menjadi perhatian dan dilaksanakan dengan sebaik-baiknya.</p>
</div>

<div style="text-align: right; margin-top: 40px;">
    <p style="margin-bottom: 60px;">Surabaya, 10 Oktober 2026<br><strong>Kepala Sekolah</strong>,</p>
    <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dian Nurtjahjaning Pantjawati, M.Pd</p>
    <p style="font-size: 10pt; color: #555;">NIP. 197005101995122001</p>
</div>

<div style="margin-top: 40px; font-size: 9pt; color: #666; border-top: 1px dashed #ccc; padding-top: 8px;">
    <p style="margin: 0;">Tembusan: Arsip Sekolah</p>
</div>
HTML
            ],
            [
                'judul'    => 'Surat Biasa',
                'kategori' => 'Surat Dinas',
                'isi'      => <<<'HTML'
<div style="margin-bottom: 20px;">
    <table style="width: 100%; line-height: 1.6;">
        <tr>
            <td style="width: 60%;">
                <table style="width: 100%;">
                    <tr><td style="width: 80px;">Nomor</td><td style="width: 10px;">:</td><td>004/421.2/SDN.SW4-VI/X/2026</td></tr>
                    <tr><td>Lampiran</td><td>:</td><td>-</td></tr>
                    <tr><td>Perihal</td><td>:</td><td><strong>Pemberitahuan Kegiatan Sekolah</strong></td></tr>
                </table>
            </td>
            <td style="width: 40%; text-align: right; vertical-align: top;">
                Surabaya, 10 Oktober 2026
            </td>
        </tr>
    </table>
</div>

<div style="margin-bottom: 20px; line-height: 1.6;">
    <p style="margin: 0;">Kepada Yth.</p>
    <p style="margin: 2px 0 0; font-weight: bold;">Bapak / Ibu Wali Murid</p>
    <p style="margin: 0; color: #444;">di Tempat</p>
</div>

<div style="line-height: 1.7; text-align: justify; margin-bottom: 24px;">
    <p>Dengan hormat,</p>
    <p>Sehubungan dengan agenda kegiatan akademik dan operasional di Sekolah Dasar Negeri Sawahan 4 Surabaya, melalui surat ini kami menginformasikan hal sebagaimana perihal di atas.</p>
    <p>Diharapkan partisipasi dan kerja sama dari pihak terkait demi kelancaran agenda yang dimaksud.</p>
    <p>Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama yang baik, kami ucapkan terima kasih.</p>
</div>

<div style="text-align: right; margin-top: 40px;">
    <p style="margin-bottom: 60px;">Kepala SDN Sawahan 4 Surabaya,</p>
    <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dian Nurtjahjaning Pantjawati, M.Pd</p>
    <p style="font-size: 10pt; color: #555;">NIP. 197005101995122001</p>
</div>

<div style="margin-top: 40px; font-size: 9pt; color: #666; border-top: 1px dashed #ccc; padding-top: 8px;">
    <p style="margin: 0;">Tembusan: 1. Pengawas Sekolah, 2. Arsip</p>
    <p style="margin: 2px 0 0;">Konseptor: Administrator Sekolah</p>
</div>
HTML
            ],
            [
                'judul'    => 'Surat Rahasia',
                'kategori' => 'Surat Rahasia',
                'isi'      => <<<'HTML'
<div style="text-align: right; margin-bottom: 10px;">
    <span style="display: inline-block; border: 2px solid #b91c1c; color: #b91c1c; font-weight: 800; padding: 4px 12px; font-size: 11pt; letter-spacing: 2px;">RAHASIA</span>
</div>

<div style="margin-bottom: 20px;">
    <table style="width: 100%; line-height: 1.6;">
        <tr>
            <td style="width: 60%;">
                <table style="width: 100%;">
                    <tr><td style="width: 80px;">Nomor</td><td style="width: 10px;">:</td><td>005/421.2/SDN.SW4-VI/X/2026</td></tr>
                    <tr><td>Sifat</td><td>:</td><td><strong style="color: #b91c1c;">RAHASIA</strong></td></tr>
                    <tr><td>Lampiran</td><td>:</td><td>1 (satu) Berkas Tertutup</td></tr>
                    <tr><td>Perihal</td><td>:</td><td><strong>Laporan Evaluasi Kedinasan Khusus</strong></td></tr>
                </table>
            </td>
            <td style="width: 40%; text-align: right; vertical-align: top;">
                Surabaya, 10 Oktober 2026
            </td>
        </tr>
    </table>
</div>

<div style="margin-bottom: 20px; line-height: 1.6;">
    <p style="margin: 0;">Kepada Yth.</p>
    <p style="margin: 2px 0 0; font-weight: bold;">Pimpinan Instansi Terkait</p>
    <p style="margin: 0; color: #444;">di Tempat</p>
</div>

<div style="line-height: 1.7; text-align: justify; margin-bottom: 24px;">
    <p>Dengan hormat,</p>
    <p>Bersama ini kami sampaikan laporan tertutup berkaitan dengan hal-hal yang bersifat kedinasan khusus pada satuan pendidikan SDN Sawahan 4 Surabaya.</p>
    <p>Mengingat sifat dokumen ini yang <strong>RAHASIA</strong>, mohon agar isi naskah dan dokumen lampiran dijaga kerahasiaannya sesuai ketentuan yang berlaku.</p>
    <p>Demikian surat rahasia ini disampaikan untuk dapat ditindaklanjuti secara seksama.</p>
</div>

<div style="text-align: right; margin-top: 40px;">
    <p style="margin-bottom: 60px;">Kepala SDN Sawahan 4 Surabaya,</p>
    <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dian Nurtjahjaning Pantjawati, M.Pd</p>
    <p style="font-size: 10pt; color: #555;">NIP. 197005101995122001</p>
</div>

<div style="margin-top: 40px; font-size: 9pt; color: #666; border-top: 1px dashed #ccc; padding-top: 8px;">
    <p style="margin: 0;">Tembusan: Arsip Rahasia</p>
</div>
HTML
            ],
            [
                'judul'    => 'Surat Rahasia Personal',
                'kategori' => 'Surat Rahasia',
                'isi'      => <<<'HTML'
<div style="text-align: right; margin-bottom: 10px;">
    <span style="display: inline-block; border: 2px solid #b91c1c; color: #b91c1c; font-weight: 800; padding: 4px 12px; font-size: 11pt; letter-spacing: 2px;">RAHASIA PRIBADI</span>
</div>

<div style="margin-bottom: 20px;">
    <table style="width: 100%; line-height: 1.6;">
        <tr>
            <td style="width: 60%;">
                <table style="width: 100%;">
                    <tr><td style="width: 80px;">Nomor</td><td style="width: 10px;">:</td><td>006/421.2/SDN.SW4-VI/X/2026</td></tr>
                    <tr><td>Sifat</td><td>:</td><td><strong style="color: #b91c1c;">RAHASIA PERSONAL</strong></td></tr>
                    <tr><td>Perihal</td><td>:</td><td><strong>Penyampaian Catatan Kedinasan</strong></td></tr>
                </table>
            </td>
            <td style="width: 40%; text-align: right; vertical-align: top;">
                Surabaya, 10 Oktober 2026
            </td>
        </tr>
    </table>
</div>

<div style="margin-bottom: 20px; line-height: 1.6;">
    <p style="margin: 0;">Kepada Yth. Saudara/i:</p>
    <p style="margin: 2px 0 0; font-weight: bold;">(Nama Pegawai / Guru)</p>
    <p style="margin: 0; color: #444;">di Tempat</p>
</div>

<div style="line-height: 1.7; text-align: justify; margin-bottom: 24px;">
    <p>Sehubungan dengan hasil evaluasi kinerja serta penegakan tata tertib kedinasan di lingkungan SDN Sawahan 4 Surabaya, pimpinan menyampaikan catatan dan instruksi khusus sebagaimana tertera dalam pokok surat ini.</p>
    <p>Diharapkan Saudara/i dapat mengindahkan arahan ini dengan penuh tanggung jawab demi kelancaran kegiatan belajar mengajar.</p>
    <p>Demikian surat ini disampaikan secara pribadi untuk dimengerti dan dilaksanakan.</p>
</div>

<div style="text-align: right; margin-top: 40px;">
    <p style="margin-bottom: 60px;">Kepala SDN Sawahan 4 Surabaya,</p>
    <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dian Nurtjahjaning Pantjawati, M.Pd</p>
    <p style="font-size: 10pt; color: #555;">NIP. 197005101995122001</p>
</div>
HTML
            ],
            [
                'judul'    => 'Surat Keterangan Siswa Aktif',
                'kategori' => 'Kesiswaan',
                'isi'      => <<<'HTML'
<div style="text-align: center; margin-bottom: 24px;">
    <h3 style="margin: 0; font-size: 14pt; font-weight: 700; text-decoration: underline;">SURAT KETERANGAN SISWA AKTIF</h3>
    <p style="margin: 4px 0 0; font-size: 11pt;">Nomor: 007/421.2/SDN.SW4-VI/X/2026</p>
</div>

<div style="line-height: 1.7; text-align: justify; margin-bottom: 16px;">
    <p>Yang bertanda tangan di bawah ini, Kepala Sekolah Dasar Negeri Sawahan 4 Surabaya, menerangkan bahwa:</p>
</div>

<table style="width: 100%; margin: 0 auto 20px; line-height: 1.8; border-collapse: collapse;">
    <tr><td style="width: 170px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td style="vertical-align: top;"><strong>Ahmad Fauzi</strong></td></tr>
    <tr><td style="vertical-align: top;">NIS / NISN</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">2019001 / 0123456789</td></tr>
    <tr><td style="vertical-align: top;">Tempat, Tanggal Lahir</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Surabaya, 12 Januari 2014</td></tr>
    <tr><td style="vertical-align: top;">Kelas</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">4A</td></tr>
    <tr><td style="vertical-align: top;">Alamat Siswa</td><td style="vertical-align: top;">:</td><td style="vertical-align: top;">Jl. Kedung Anyar VII, Sawahan, Surabaya</td></tr>
</table>

<div style="line-height: 1.7; text-align: justify; margin-bottom: 28px;">
    <p>Adalah benar-benar siswa aktif yang tercatat pada semester ini Tahun Ajaran 2025/2026 di SDN Sawahan 4 Surabaya dan berkelakuan baik.</p>
    <p>Surat keterangan ini diterbitkan untuk dipergunakan sebagai kelengkapan administrasi pengurusan beasiswa / dinas.</p>
    <p>Demikian surat keterangan ini kami buat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
</div>

<div style="text-align: right; margin-top: 40px;">
    <p style="margin-bottom: 60px;">Surabaya, 10 Oktober 2026<br>Kepala SDN Sawahan 4 Surabaya,</p>
    <p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Dian Nurtjahjaning Pantjawati, M.Pd</p>
    <p style="font-size: 10pt; color: #555;">NIP. 197005101995122001</p>
</div>
HTML
            ],
        ];

        foreach ($templates as $t) {
            Konten::updateOrCreate(
                ['judul' => $t['judul'], 'jenis' => 'surat_template'],
                [
                    'kategori'    => $t['kategori'],
                    'isi'         => $t['isi'],
                    'published'   => true,
                    'dibuat_oleh' => $adminId,
                ]
            );
        }
    }
}
