<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nama_role' => 'Admin', 'deskripsi' => 'Akses penuh ke seluruh modul akademik, administrasi, dan CMS'],
            ['nama_role' => 'Guru Biasa', 'deskripsi' => 'Guru kelas / mapel, akses modul akademik siswa'],
            ['nama_role' => 'Guru Sarpras', 'deskripsi' => 'Guru pengelola sarana prasarana (khusus sistem Tegar)'],
            ['nama_role' => 'Kepala Sekolah', 'deskripsi' => 'Akses dashboard monitoring & laporan'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['nama_role' => $role['nama_role']], $role);
        }
    }
}
