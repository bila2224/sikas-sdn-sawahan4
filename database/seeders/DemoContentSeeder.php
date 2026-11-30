<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\Konten;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();
        if (! $admin) {
            return;
        }

        $this->seedAlumni();
        $this->seedBerita($admin->id);
    }

    private function seedAlumni(): void
    {
        $dataAlumni = [
            ['nis' => '2019001', 'nisn' => '0123456789', 'nama' => 'Ahmad Fauzi', 'jk' => 'L', 'angkatan' => 2024, 'sekolah' => 'SMPN 3 Surabaya', 'jalur' => 'Jalur Zonasi', 'foto' => 'alumni/alumni1.jpg'],
            ['nis' => '2019002', 'nisn' => '0123456790', 'nama' => 'Siti Rahayu', 'jk' => 'P', 'angkatan' => 2024, 'sekolah' => 'SMP Al-Falah Surabaya', 'jalur' => 'Jalur Prestasi Nilai Rapor', 'foto' => 'alumni/alumni2.jpg'],
            ['nis' => '2019003', 'nisn' => '0123456791', 'nama' => 'Budi Santoso', 'jk' => 'L', 'angkatan' => 2024, 'sekolah' => 'SMPN 10 Surabaya', 'jalur' => 'Jalur Zonasi', 'foto' => null],
            ['nis' => '2018004', 'nisn' => '0123456792', 'nama' => 'Dewi Lestari', 'jk' => 'P', 'angkatan' => 2023, 'sekolah' => 'SMP YPM 1 Surabaya', 'jalur' => 'Jalur Prestasi Lomba', 'foto' => 'alumni/alumni3.jpg'],
            ['nis' => '2018005', 'nisn' => '0123456793', 'nama' => 'Rizki Pratama', 'jk' => 'L', 'angkatan' => 2023, 'sekolah' => 'SMPN 6 Surabaya', 'jalur' => 'Jalur Zonasi', 'foto' => null],
            ['nis' => '2018006', 'nisn' => '0123456794', 'nama' => 'Nur Aisyah', 'jk' => 'P', 'angkatan' => 2023, 'sekolah' => 'SMP Muhammadiyah 5', 'jalur' => 'Jalur Afirmasi (MBR)', 'foto' => null],
            ['nis' => '2017007', 'nisn' => '0123456795', 'nama' => 'Fajar Hidayat', 'jk' => 'L', 'angkatan' => 2022, 'sekolah' => 'SMPN 1 Surabaya', 'jalur' => 'Jalur Prestasi Nilai Rapor', 'foto' => null],
            ['nis' => '2017008', 'nisn' => '0123456796', 'nama' => 'Putri Amalia', 'jk' => 'P', 'angkatan' => 2022, 'sekolah' => 'SMP Negeri 5 Surabaya', 'jalur' => 'Jalur Zonasi', 'foto' => null],
        ];

        $tahunAjaran = \App\Models\TahunAjaran::where('status', 'aktif')->first();
        $kelas6Default = \App\Models\Kelas::where('tingkat', 6)->first();

        foreach ($dataAlumni as $d) {
            $siswa = Siswa::updateOrCreate(
                ['nis' => $d['nis']],
                [
                    'nisn'         => $d['nisn'],
                    'nama_lengkap' => $d['nama'],
                    'jenis_kelamin'=> $d['jk'],
                    'status'       => 'lulus',
                    'kelas_id'     => $kelas6Default?->id,
                ]
            );

            Alumni::updateOrCreate(
                ['siswa_id' => $siswa->id],
                [
                    'angkatan'      => $d['angkatan'],
                    'jalur_masuk'   => $d['jalur'],
                    'sekolah_lanjut'=> $d['sekolah'],
                    'foto'          => $d['foto'],
                    'tampil_publik' => true,
                ]
            );

            // Berikan berkas ijazah untuk 2 alumni pertama sebagai sampel
            if (in_array($d['nis'], ['2019001', '2019002']) && $tahunAjaran) {
                \App\Models\Ijazah::updateOrCreate(
                    ['siswa_id' => $siswa->id],
                    [
                        'no_ijazah'       => 'DN-05/D-SD/24/00' . substr($d['nis'], -3),
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'tgl_terbit'      => '2024-06-15',
                        'file_scan'       => 'ijazah/ijazah-sample.jpg',
                        'file_type'       => 'jpg',
                        'diupload_oleh'   => \App\Models\User::first()->id,
                    ]
                );
            }
        }
    }

    private function seedBerita(int $adminId): void
    {
        $dataBerita = [
            [
                'judul'     => 'PPDB 2025/2026 SDN Sawahan 4 Resmi Dibuka',
                'kategori'  => 'Akademik',
                'isi'       => "Penerimaan Peserta Didik Baru tahun ajaran 2025/2026 SDN Sawahan 4 resmi dibuka. Orang tua dan wali murid dapat menghubungi pihak sekolah untuk informasi lebih lanjut mengenai persyaratan dan jadwal pendaftaran.\n\nPendaftaran dibuka mulai tanggal 1 Mei 2025 dan ditutup pada 31 Mei 2025. Kuota penerimaan tahun ini sebanyak 6 rombongan belajar untuk kelas 1.",
                'tanggal'   => '2025-05-10',
            ],
            [
                'judul'     => 'Peringatan Hardiknas 2025 SDN Sawahan 4 Surabaya',
                'kategori'  => 'Peringatan Hari Besar',
                'isi'       => "SDN Sawahan 4 memperingati Hari Pendidikan Nasional 2025 dengan upacara bendera yang khidmat dan berbagai kegiatan edukatif yang melibatkan seluruh siswa, guru, dan tenaga kependidikan.\n\nDalam sambutannya, Kepala Sekolah mengajak seluruh warga sekolah untuk terus meningkatkan mutu pendidikan dan semangat belajar di tengah tantangan zaman.",
                'tanggal'   => '2025-05-02',
            ],
            [
                'judul'     => 'Juara 1 Olimpiade Matematika Tingkat Kecamatan',
                'kategori'  => 'Prestasi',
                'isi'       => "Siswa SDN Sawahan 4 berhasil meraih juara 1 dalam ajang olimpiade matematika tingkat kecamatan Sawahan. Prestasi ini membanggakan seluruh keluarga besar sekolah dan menjadi motivasi bagi siswa lainnya untuk terus berprestasi.\n\nSelamat kepada siswa dan pembimbing yang telah berjuang keras dalam mempersiapkan kompetisi ini.",
                'tanggal'   => '2025-04-20',
            ],
            [
                'judul'     => 'Program Adiwiyata Sekolah Hijau 2025',
                'kategori'  => 'Kegiatan',
                'isi'       => "SDN Sawahan 4 aktif menjalankan program Adiwiyata untuk mewujudkan sekolah berwawasan lingkungan. Siswa diajak untuk menanam pohon, memilah sampah, dan menjaga kebersihan lingkungan sekolah.\n\nProgram ini diharapkan dapat menumbuhkan kesadaran lingkungan sejak usia dini kepada seluruh peserta didik.",
                'tanggal'   => '2025-04-10',
            ],
            [
                'judul'     => 'Pentas Seni Budaya Semester Genap 2025',
                'kategori'  => 'Seni & Budaya',
                'isi'       => "Dalam rangka menutup semester genap, SDN Sawahan 4 mengadakan pentas seni budaya yang menampilkan berbagai kreativitas siswa, mulai dari tari tradisional, musik, hingga drama singkat.\n\nAcara ini disambut antusias oleh orang tua dan wali murid yang turut hadir menyaksikan penampilan putra-putri mereka.",
                'tanggal'   => '2025-04-01',
            ],
        ];

        foreach ($dataBerita as $d) {
            $berita = Konten::firstOrCreate(
                ['judul' => $d['judul']],
                [
                    'jenis'       => 'berita',
                    'kategori'    => $d['kategori'],
                    'isi'         => $d['isi'],
                    'published'   => true,
                    'dibuat_oleh' => $adminId,
                ]
            );

            // created_at/updated_at bukan mass-assignable, set manual biar tanggal beritanya masuk akal
            $berita->timestamps = false;
            $berita->forceFill([
                'created_at' => $d['tanggal'],
                'updated_at' => $d['tanggal'],
            ])->save();
        }
    }
}
