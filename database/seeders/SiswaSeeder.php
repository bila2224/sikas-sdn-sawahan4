<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliMurid;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan Tahun Ajaran
        $taAktif = TahunAjaran::firstOrCreate(
            ['nama' => '2025/2026', 'semester' => 'Ganjil'],
            ['status' => 'aktif']
        );

        $taLalu = TahunAjaran::firstOrCreate(
            ['nama' => '2024/2025', 'semester' => 'Genap'],
            ['status' => 'nonaktif']
        );

        $taDepan = TahunAjaran::firstOrCreate(
            ['nama' => '2026/2027', 'semester' => 'Ganjil'],
            ['status' => 'nonaktif']
        );

        // 2. Kaitkan 36 Guru ke 36 Kelas di Tahun Ajaran Aktif
        foreach (range(1, 6) as $t) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $r) {
                $kode = $t . $r;
                $guru = Guru::where('jabatan', 'like', "%Wali Kelas {$kode}%")->first();
                if ($guru) {
                    Kelas::where('tingkat', $t)
                        ->where('rombel', $r)
                        ->where('tahun_ajaran_id', $taAktif->id)
                        ->update(['wali_kelas_id' => $guru->id]);
                }
            }
        }

        // Ambil pemetaan kelas aktif
        $kelasMap = Kelas::where('tahun_ajaran_id', $taAktif->id)->get()->keyBy(function ($k) {
            return $k->tingkat . $k->rombel;
        });

        // Buat atau ambil kelas tahun lalu untuk riwayat (1A - 6F)
        $kelasLaluMap = [];
        foreach (range(1, 6) as $t) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $r) {
                $kl = Kelas::firstOrCreate([
                    'tingkat'         => $t,
                    'rombel'          => $r,
                    'tahun_ajaran_id' => $taLalu->id,
                ]);
                $kelasLaluMap[$t . $r] = $kl;
            }
        }

        $adminUser = User::where('username', 'admin')->first();
        $adminId = $adminUser ? $adminUser->id : null;

        // 3. Daftar Data Siswa Representatif SDN Sawahan 4
        $daftarSiswa = [
            // Kelas 1 (Siswa Baru Tahun Ini)
            [
                'nis' => '2025001', 'nisn' => '0151123401', 'nik' => '3578011201180001',
                'nama' => 'Alvino Putra Pratama', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2018-05-12',
                'alamat' => 'Jl. Banyu Urip Kidul No. 14, Surabaya',
                'kelas' => '1A', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Bambang Pratama', 'nik' => '3578010508800001', 'hubungan' => 'Ayah',
                    'no_telp' => '081234567801', 'no_wa' => '081234567801', 'pekerjaan' => 'Karyawan Swasta', 'email' => 'bambang.p@gmail.com',
                ],
                'riwayat' => [],
            ],
            [
                'nis' => '2025002', 'nisn' => '0151123402', 'nik' => '3578015502180002',
                'nama' => 'Anindya Kirana Putri', 'jk' => 'P', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2018-02-15',
                'alamat' => 'Jl. Sawahan Baru I No. 8, Surabaya',
                'kelas' => '1A', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Nurul Hidayati', 'nik' => '3578014503850002', 'hubungan' => 'Ibu',
                    'no_telp' => '081334567802', 'no_wa' => '081334567802', 'pekerjaan' => 'Wiraswasta', 'email' => 'nurul.k@gmail.com',
                ],
                'riwayat' => [],
            ],
            [
                'nis' => '2025003', 'nisn' => '0151123403', 'nik' => '3578012007180003',
                'nama' => 'Christian Alexander', 'jk' => 'L', 'agama' => 'Kristen',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2018-07-20',
                'alamat' => 'Jl. Simo Sidomulyo No. 45, Surabaya',
                'kelas' => '1B', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Hendrik Alexander', 'nik' => '3578011006790003', 'hubungan' => 'Ayah',
                    'no_telp' => '081255678903', 'no_wa' => '', // Sengaja kosong untuk tes counter WA
                    'pekerjaan' => 'Wiraswasta', 'email' => null,
                ],
                'riwayat' => [],
            ],

            // Kelas 2
            [
                'nis' => '2024001', 'nisn' => '0141123404', 'nik' => '3578011409170004',
                'nama' => 'Dimas Arya Nugraha', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2017-09-14',
                'alamat' => 'Jl. Banyu Urip Wetan No. 3, Surabaya',
                'kelas' => '2A', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Sugeng Nugraha', 'nik' => '3578010204780004', 'hubungan' => 'Ayah',
                    'no_telp' => '081298765404', 'no_wa' => '081298765404', 'pekerjaan' => 'PNS', 'email' => 'sugeng.n@surabaya.go.id',
                ],
                'riwayat' => [
                    ['kelas' => '1A', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],
            [
                'nis' => '2024002', 'nisn' => '0141123405', 'nik' => '3578016011170005',
                'nama' => 'Fadhilah Nur Aini', 'jk' => 'P', 'agama' => 'Islam',
                'tempat_lahir' => 'Gresik', 'tgl_lahir' => '2017-11-20',
                'alamat' => 'Jl. Sawahan Sarimulyo No. 12, Surabaya',
                'kelas' => '2B', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Ahmad Shodiq', 'nik' => '3578011508810005', 'hubungan' => 'Ayah',
                    'no_telp' => '081377889905', 'no_wa' => '081377889905', 'pekerjaan' => 'Pedagang', 'email' => null,
                ],
                'riwayat' => [
                    ['kelas' => '1B', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],

            // Kelas 3 (Termasuk Mutasi Masuk & Tinggal Kelas)
            [
                'nis' => '2023001', 'nisn' => '0131123406', 'nik' => '3578011803160006',
                'nama' => 'Galang Danendra', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2016-03-18',
                'alamat' => 'Jl. Kupang Segunting No. 22, Surabaya',
                'kelas' => '3A', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Dwi Danendra', 'nik' => '3578011209770006', 'hubungan' => 'Ayah',
                    'no_telp' => '081211223306', 'no_wa' => '081211223306', 'pekerjaan' => 'TNI/Polri', 'email' => 'danendra@tni.mil.id',
                ],
                'riwayat' => [
                    ['kelas' => '2A', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],
            [
                // Siswa Mutasi Masuk di Kelas 3A
                'nis' => '2025901', 'nisn' => '0131123407', 'nik' => '3578012506160007',
                'nama' => 'Hafiz Zikri Maulana', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Sidoarjo', 'tgl_lahir' => '2016-06-25',
                'alamat' => 'Jl. Banyu Urip Lor Gg. V No. 9, Surabaya',
                'kelas' => '3A', 'status' => 'mutasi_masuk',
                'is_mutasi' => true,
                'sekolah_asal' => 'SDN Kupang Gunung 1 Surabaya',
                'tanggal_mutasi' => '2025-08-10',
                'keterangan_mutasi' => 'Pindah domisili orang tua ke wilayah Sawahan',
                'wali' => [
                    'nama' => 'Maulana Malik', 'nik' => '3578011805790007', 'hubungan' => 'Ayah',
                    'no_telp' => '081244556607', 'no_wa' => '081244556607', 'pekerjaan' => 'Wiraswasta', 'email' => 'maulana.m@gmail.com',
                ],
                'riwayat' => [
                    ['kelas' => '2B', 'ta' => $taLalu->id, 'status' => 'masuk'],
                ],
            ],
            [
                // Siswa Tinggal Kelas di Kelas 3B (untuk uji badge dan filter tinggal_kelas)
                'nis' => '2022008', 'nisn' => '0131123408', 'nik' => '3578010810150008',
                'nama' => 'Ilham Wahyudi', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2015-10-08',
                'alamat' => 'Jl. Pakis Tirtosari No. 17, Surabaya',
                'kelas' => '3B', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Wahyudi Santoso', 'nik' => '3578012803750008', 'hubungan' => 'Ayah',
                    'no_telp' => '081399001108', 'no_wa' => '081399001108', 'pekerjaan' => 'Buruh', 'email' => null,
                ],
                'riwayat' => [
                    ['kelas' => '3B', 'ta' => $taAktif->id, 'status' => 'tinggal'], // Tinggal kelas di tahun aktif!
                    ['kelas' => '2B', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],

            // Kelas 4
            [
                'nis' => '2022001', 'nisn' => '0121123409', 'nik' => '3578015001150009',
                'nama' => 'Jessica Nathania', 'jk' => 'P', 'agama' => 'Katolik',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2015-01-10',
                'alamat' => 'Jl. Girilaya No. 33, Surabaya',
                'kelas' => '4A', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Stefanus Gunawan', 'nik' => '3578011211730009', 'hubungan' => 'Ayah',
                    'no_telp' => '081233445509', 'no_wa' => '081233445509', 'pekerjaan' => 'Akuntan', 'email' => 'gunawan.s@yahoo.com',
                ],
                'riwayat' => [
                    ['kelas' => '3A', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],
            [
                'nis' => '2022002', 'nisn' => '0121123410', 'nik' => '3578011204150010',
                'nama' => 'Kevin Pratama Wijaya', 'jk' => 'L', 'agama' => 'Buddha',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2015-04-12',
                'alamat' => 'Jl. Simo Gunung Baru No. 5, Surabaya',
                'kelas' => '4B', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Hendra Wijaya', 'nik' => '3578011907760010', 'hubungan' => 'Ayah',
                    'no_telp' => '081277889910', 'no_wa' => '', // Tanpa WA
                    'pekerjaan' => 'Pengusaha', 'email' => 'hendrawijaya@gmail.com',
                ],
                'riwayat' => [
                    ['kelas' => '3B', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],

            // Kelas 5
            [
                'nis' => '2021001', 'nisn' => '0111123411', 'nik' => '3578016508140011',
                'nama' => 'Lestari Ayu Wardani', 'jk' => 'P', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2014-08-25',
                'alamat' => 'Jl. Banyu Urip Jaya No. 7, Surabaya',
                'kelas' => '5A', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Sri Wardani', 'nik' => '3578016209780011', 'hubungan' => 'Ibu',
                    'no_telp' => '081388990011', 'no_wa' => '081388990011', 'pekerjaan' => 'Guru', 'email' => 'sri.wardani@gmail.com',
                ],
                'riwayat' => [
                    ['kelas' => '4A', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],
            [
                'nis' => '2021002', 'nisn' => '0111123412', 'nik' => '3578011709140012',
                'nama' => 'Muhammad Rifqi Ramadhan', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2014-09-17',
                'alamat' => 'Jl. Sawahan Barat No. 29, Surabaya',
                'kelas' => '5B', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Ramadhan Syahputra', 'nik' => '3578010502750012', 'hubungan' => 'Ayah',
                    'no_telp' => '081299887712', 'no_wa' => '081299887712', 'pekerjaan' => 'Wiraswasta', 'email' => 'syahputra.r@gmail.com',
                ],
                'riwayat' => [
                    ['kelas' => '4B', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],

            // Kelas 6 (Calon Lulusan / Siap Kenaikan Kelas & Ijazah)
            [
                'nis' => '2020001', 'nisn' => '0101123413', 'nik' => '3578012211130013',
                'nama' => 'Naufal Raihan Alamsyah', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2013-11-22',
                'alamat' => 'Jl. Kupang Prapatan No. 11, Surabaya',
                'kelas' => '6A', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Alamsyah Firdaus', 'nik' => '3578011406720013', 'hubungan' => 'Ayah',
                    'no_telp' => '081233221113', 'no_wa' => '081233221113', 'pekerjaan' => 'PNS', 'email' => 'alamsyah.f@surabaya.go.id',
                ],
                'riwayat' => [
                    ['kelas' => '5A', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],
            [
                'nis' => '2020002', 'nisn' => '0101123414', 'nik' => '3578016405130014',
                'nama' => 'Olivia Putri Maharani', 'jk' => 'P', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2013-05-24',
                'alamat' => 'Jl. Pakis Wetan No. 3, Surabaya',
                'kelas' => '6B', 'status' => 'aktif',
                'wali' => [
                    'nama' => 'Maharani Kusuma', 'nik' => '3578015507740014', 'hubungan' => 'Ibu',
                    'no_telp' => '081322334414', 'no_wa' => '081322334414', 'pekerjaan' => 'Dokter', 'email' => 'maharani.dr@gmail.com',
                ],
                'riwayat' => [
                    ['kelas' => '5B', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],

            // Siswa Mutasi Keluar
            [
                'nis' => '2023005', 'nisn' => '0131123415', 'nik' => '3578011202160015',
                'nama' => 'Panji Bagaskara', 'jk' => 'L', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2016-02-12',
                'alamat' => 'Jl. Banyu Urip Wetan Baru No. 19, Surabaya',
                'kelas' => null, 'status' => 'mutasi_keluar',
                'is_mutasi' => true,
                'sekolah_tujuan' => 'SDN Banyu Urip 2 Surabaya',
                'tanggal_mutasi' => '2025-07-28',
                'keterangan_mutasi' => 'Pindah sekolah mengikuti domisili orang tua baru',
                'wali' => [
                    'nama' => 'Bagus Bagaskara', 'nik' => '3578011001760015', 'hubungan' => 'Ayah',
                    'no_telp' => '081255443315', 'no_wa' => '081255443315', 'pekerjaan' => 'Karyawan', 'email' => null,
                ],
                'riwayat' => [
                    ['kelas' => '2A', 'ta' => $taLalu->id, 'status' => 'naik'],
                ],
            ],

            // Siswa Nonaktif
            [
                'nis' => '2023009', 'nisn' => '0131123416', 'nik' => '3578012010160016',
                'nama' => 'Qonita Salsabila', 'jk' => 'P', 'agama' => 'Islam',
                'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2016-10-20',
                'alamat' => 'Jl. Simo Hilir No. 8, Surabaya',
                'kelas' => null, 'status' => 'nonaktif',
                'keterangan_mutasi' => 'Pindah ke luar pulau mengikuti dinas orang tua',
                'wali' => [
                    'nama' => 'Samsul Arifin', 'nik' => '3578011808770016', 'hubungan' => 'Ayah',
                    'no_telp' => '081266554416', 'no_wa' => '081266554416', 'pekerjaan' => 'Wiraswasta', 'email' => null,
                ],
                'riwayat' => [],
            ],
        ];

        // Pastikan seluruh 36 kelas (1A-1F s/d 6A-6F) memiliki siswa aktif untuk presensi
        $namaSampel = [
            'L' => ['Aditya Pratama', 'Bagas Saputra', 'Bayu Anggoro', 'Candra Wijaya', 'Daffa Al-Ghifari', 'Dimas Satria', 'Fajar Ramadhan', 'Genta Buana', 'Gilang Firmansyah', 'Haikal Rabbani', 'Irfan Maulana', 'Kurniawan Dwi', 'Lukman Hakim', 'Nanda Kurnia', 'Rangga Raditya', 'Rizky Wahyu', 'Satria Bagaskara', 'Taufik Hidayat', 'Vino Alamsyah', 'Zidan Maulana'],
            'P' => ['Aisyah Putri', 'Amanda Zahra', 'Bella Safitri', 'Citra Kirana', 'Dinda Permata', 'Elsa Melinda', 'Farida Nur', 'Gita Gutawa', 'Hana Salsabila', 'Intan Nuraini', 'Jelita Maharani', 'Keisha Az-Zahra', 'Larasati Ayu', 'Meisya Clarissa', 'Nabila Syakieb', 'Putri Ayu', 'Rania Zulaikha', 'Siti Fatimah', 'Tiara Andini', 'Zahra Amelia'],
        ];

        $nisAwal = 2025100;
        foreach (range(1, 6) as $t) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $r) {
                $kodeKelas = $t . $r;
                $kelasObj = $kelasMap[$kodeKelas] ?? null;
                if (! $kelasObj) continue;

                $jumlahAda = collect($daftarSiswa)->where('kelas', $kodeKelas)->count();
                $butuh = max(0, 4 - $jumlahAda);

                for ($i = 1; $i <= $butuh; $i++) {
                    $jk = ($i % 2 === 1) ? 'L' : 'P';
                    $poolNama = $namaSampel[$jk];
                    $idxNama = ($t * 6 + ord($r) + $i) % count($poolNama);
                    $nama = $poolNama[$idxNama];
                    $nis = (string) ($nisAwal++);
                    $nisn = '0' . (18 - $t) . '11' . substr($nis, -4);

                    $daftarSiswa[] = [
                        'nis' => $nis,
                        'nisn' => $nisn,
                        'nik' => '357801' . sprintf('%02d', 10 + $i) . sprintf('%02d', 19 - $t) . '00' . substr($nis, -2),
                        'nama' => $nama . ' (' . $kodeKelas . ')',
                        'jk' => $jk,
                        'agama' => 'Islam',
                        'tempat_lahir' => 'Surabaya',
                        'tgl_lahir' => (2019 - $t) . '-0' . (($i % 8) + 1) . '-15',
                        'alamat' => 'Jl. Banyu Urip Sawahan No. ' . ($i * 7) . ', Surabaya',
                        'kelas' => $kodeKelas,
                        'status' => 'aktif',
                        'wali' => [
                            'nama' => 'Wali dari ' . $nama,
                            'nik' => '357801' . sprintf('%06d', rand(100000, 999999)),
                            'hubungan' => ($i % 2 === 1) ? 'Ayah' : 'Ibu',
                            'no_telp' => '0812' . rand(10000000, 99999999),
                            'no_wa' => '0812' . rand(10000000, 99999999),
                            'pekerjaan' => 'Karyawan Swasta',
                            'email' => null,
                        ],
                        'riwayat' => $t > 1 ? [
                            ['kelas' => ($t - 1) . $r, 'ta' => $taLalu->id, 'status' => 'naik'],
                        ] : [],
                    ];
                }
            }
        }

        // 4. Masukkan ke Database
        foreach ($daftarSiswa as $item) {
            $kelasId = null;
            if (! empty($item['kelas']) && isset($kelasMap[$item['kelas']])) {
                $kelasId = $kelasMap[$item['kelas']]->id;
            }

            $siswa = Siswa::updateOrCreate(
                ['nis' => $item['nis']],
                [
                    'nisn'              => $item['nisn'],
                    'nik'               => $item['nik'],
                    'nama_lengkap'      => $item['nama'],
                    'jenis_kelamin'     => $item['jk'],
                    'agama'             => $item['agama'],
                    'tempat_lahir'      => $item['tempat_lahir'],
                    'tanggal_lahir'     => $item['tgl_lahir'],
                    'alamat'            => $item['alamat'],
                    'kelas_id'          => $kelasId,
                    'status'            => $item['status'],
                    'is_mutasi'         => $item['is_mutasi'] ?? false,
                    'keterangan_mutasi' => $item['keterangan_mutasi'] ?? null,
                    'tanggal_mutasi'    => $item['tanggal_mutasi'] ?? null,
                    'sekolah_asal'      => $item['sekolah_asal'] ?? null,
                    'sekolah_tujuan'    => $item['sekolah_tujuan'] ?? null,
                    'created_at'        => now()->subMonths(rand(1, 10)),
                ]
            );

            // Wali Murid
            if (! empty($item['wali'])) {
                WaliMurid::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'nama_wali' => $item['wali']['nama']],
                    [
                        'nik'       => $item['wali']['nik'],
                        'hubungan'  => $item['wali']['hubungan'],
                        'no_telp'   => $item['wali']['no_telp'] ?: null,
                        'no_wa'     => $item['wali']['no_wa'] ?: null,
                        'pekerjaan' => $item['wali']['pekerjaan'],
                        'email'     => $item['wali']['email'],
                    ]
                );
            }

            // Riwayat Kelas
            if (! empty($item['riwayat'])) {
                foreach ($item['riwayat'] as $rw) {
                    $riwayatKelasId = null;
                    if (isset($rw['kelas'])) {
                        if ($rw['ta'] == $taLalu->id && isset($kelasLaluMap[$rw['kelas']])) {
                            $riwayatKelasId = $kelasLaluMap[$rw['kelas']]->id;
                        } elseif (isset($kelasMap[$rw['kelas']])) {
                            $riwayatKelasId = $kelasMap[$rw['kelas']]->id;
                        }
                    }

                    if ($riwayatKelasId) {
                        RiwayatKelas::updateOrCreate(
                            [
                                'siswa_id'        => $siswa->id,
                                'tahun_ajaran_id' => $rw['ta'],
                            ],
                            [
                                'kelas_id'      => $riwayatKelasId,
                                'status_naik'   => $rw['status'],
                                'tgl_proses'    => Carbon::now()->subMonths(6),
                                'diproses_oleh' => $adminId,
                            ]
                        );
                    }
                }
            }
        }
    }
}
