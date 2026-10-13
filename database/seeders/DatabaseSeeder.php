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

        $this->call([
            SiswaSeeder::class,
            DemoContentSeeder::class,
            NaskahTemplateSeeder::class,
        ]);
    }
}
