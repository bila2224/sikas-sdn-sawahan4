<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            TahunAjaranSeeder::class,
            KelasSeeder::class,
        ]);

        $akunDemo = [
            [
                'role'      => 'Admin',
                'nama'      => 'Administrator Sekolah',
                'username'  => 'admin',
                'nip'       => '198001012020121001',
                'password'  => 'Admin@123',
                'jabatan'   => 'Admin / TU',
            ],
            [
                'role'      => 'Guru Biasa',
                'nama'      => 'Sari Rahayu, S.Pd',
                'username'  => 'guru.sari',
                'nip'       => '199203152019032001',
                'password'  => 'Guru@123',
                'jabatan'   => 'Wali Kelas 3A',
                'mapel'     => 'Tematik',
            ],
            [
                'role'      => 'Kepala Sekolah',
                'nama'      => 'Dian Nurtjahjaning Pantjawati, M.Pd',
                'username'  => 'kepsek',
                'nip'       => '197005101995122001',
                'password'  => 'Kepsek@123',
                'jabatan'   => 'Kepala Sekolah',
            ],
            [
                'role'      => 'Guru Sarpras',
                'nama'      => 'Tegar Ramadhan, S.Kom',
                'username'  => 'guru.sarpras',
                'nip'       => '199501012021011001',
                'password'  => 'Sarpras@123',
                'jabatan'   => 'Penanggung Jawab Sarana Prasarana',
            ],
            [
                'role'      => 'Security',
                'nama'      => 'Pak Slamet',
                'username'  => 'security',
                'nip'       => '199001012022011001',
                'password'  => 'keamanan@123',
                'jabatan'   => 'Petugas Keamanan Sekolah',
            ],
        ];

        foreach ($akunDemo as $akun) {
            $role = Role::where('nama_role', $akun['role'])->first();

            $user = User::firstOrCreate(
                ['username' => $akun['username']],
                [
                    'role_id'   => $role->id,
                    'nama'      => $akun['nama'],
                    'email'     => $akun['username'] . '@sdnsawahan4.sch.id',
                    'password'  => Hash::make($akun['password']),
                    'is_active' => true,
                ]
            );

            Guru::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'          => $akun['nip'],
                    'nama_lengkap' => $akun['nama'],
                    'jabatan'      => $akun['jabatan'],
                    'mapel'        => $akun['mapel'] ?? null,
                    'aktif'        => true,
                ]
            );
        }

        // 36 Guru Wali Kelas untuk Kelas 1A-1F s/d 6A-6F
        $namaWaliKelas = [
            '1A' => 'Nurul Hidayati, S.Pd',
            '1B' => 'Budi Hartono, S.Pd',
            '1C' => 'Siti Aminah, S.Pd',
            '1D' => 'Joko Susilo, S.Pd',
            '1E' => 'Rina Wulandari, S.Pd',
            '1F' => 'Ahmad Yani, S.Pd',

            '2A' => 'Dewi Astuti, S.Pd',
            '2B' => 'Agus Setiawan, S.Pd',
            '2C' => 'Tri Wahyuni, S.Pd',
            '2D' => 'Bambang Irawan, S.Pd',
            '2E' => 'Endang Purwanti, S.Pd',
            '2F' => 'Hendra Gunawan, S.Pd',

            '3A' => 'Sari Rahayu, S.Pd',
            '3B' => 'Sri Mulyani, S.Pd',
            '3C' => 'Dian Kusuma, S.Pd',
            '3D' => 'Wahyu Hidayat, S.Pd',
            '3E' => 'Maya Safitri, S.Pd',
            '3F' => 'Eko Prasetyo, S.Pd',

            '4A' => 'Fitri Handayani, S.Pd',
            '4B' => 'Arif Rahman, S.Pd',
            '4C' => 'Ratna Juwita, S.Pd',
            '4D' => 'Danang Wicaksono, S.Pd',
            '4E' => 'Yuni Astuti, S.Pd',
            '4F' => 'Rudi Hermawan, S.Pd',

            '5A' => 'Anisa Rahmawati, S.Pd',
            '5B' => 'Surya Pratama, S.Pd',
            '5C' => 'Lilik Indrawati, S.Pd',
            '5D' => 'Agung Wibowo, S.Pd',
            '5E' => 'Kusuma Wardhani, S.Pd',
            '5F' => 'Bagus Firmansyah, S.Pd',

            '6A' => 'Slamet Riyadi, M.Pd',
            '6B' => 'Retno Palupi, S.Pd',
            '6C' => 'Wahid Hasyim, S.Pd',
            '6D' => 'Indah Permatasari, S.Pd',
            '6E' => 'Fajar Nugroho, S.Pd',
            '6F' => 'Tutik Alawiyah, S.Pd',
        ];

        $roleGuru = Role::where('nama_role', 'Guru Biasa')->first();

        $nipCounter = 2001;
        foreach ($namaWaliKelas as $kodeKelas => $namaGuru) {
            $username = $kodeKelas === '3A' ? 'guru.sari' : 'guru.' . strtolower($kodeKelas);
            $nip = '19850101201501' . $nipCounter++;

            $user = User::firstOrCreate(
                ['username' => $username],
                [
                    'role_id'   => $roleGuru->id,
                    'nama'      => $namaGuru,
                    'email'     => $username . '@sdnsawahan4.sch.id',
                    'password'  => Hash::make('Guru@123'),
                    'is_active' => true,
                ]
            );

            Guru::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nip'          => $nip,
                    'nama_lengkap' => $namaGuru,
                    'jabatan'      => 'Wali Kelas ' . $kodeKelas,
                    'mapel'        => 'Guru Kelas',
                    'aktif'        => true,
                ]
            );
        }

        $this->call([
            SiswaSeeder::class,
            DemoContentSeeder::class,
            NaskahTemplateSeeder::class,
        ]);
    }
}
