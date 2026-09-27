<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->q . '%')
                  ->orWhere('username', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        return view('internal.users.index', [
            'users' => $query->orderBy('nama')->paginate(15)->withQueryString(),
            'roles' => Role::orderBy('nama_role')->get(),
        ]);
    }

    public function create()
    {
        return view('internal.users.form', [
            'roles' => Role::orderBy('nama_role')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:150',
            'username'  => 'required|string|max:100|unique:users,username',
            'email'     => 'nullable|email|max:150|unique:users,email',
            'password'  => 'required|string|min:6|confirmed',
            'role_id'   => 'required|exists:roles,id',
            'nip'       => 'required|string|max:30|unique:guru,nip',
            'jabatan'   => 'nullable|string|max:100',
            'mapel'     => 'nullable|string|max:100',
            'no_telepon'=> ['nullable', 'string', 'max:20', new \App\Rules\NomorHpIndonesia],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama'      => $data['nama'],
                'username'  => $data['username'],
                'email'     => $data['email'] ?? null,
                'password'  => Hash::make($data['password']),
                'role_id'   => $data['role_id'],
                'is_active' => true,
            ]);

            Guru::create([
                'user_id'      => $user->id,
                'nip'          => $data['nip'] ?? null,
                'nama_lengkap' => $data['nama'],
                'jabatan'      => $data['jabatan'] ?? null,
                'mapel'        => $data['mapel'] ?? null,
                'no_telepon'   => $data['no_telepon'] ?? null,
                'aktif'        => true,
            ]);
        });

        return redirect()->route('portal.users.index')->with('success', 'Akun berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('internal.users.form', [
            'user'  => $user->load('guru'),
            'roles' => Role::orderBy('nama_role')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:150',
            'username'  => 'required|string|max:100|unique:users,username,' . $user->id,
            'email'     => 'nullable|email|max:150|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:6|confirmed',
            'role_id'   => 'required|exists:roles,id',
            'nip'       => 'required|string|max:30|unique:guru,nip,' . optional($user->guru)->id,
            'jabatan'   => 'nullable|string|max:100',
            'mapel'     => 'nullable|string|max:100',
            'no_telepon'=> ['nullable', 'string', 'max:20', new \App\Rules\NomorHpIndonesia],
        ]);

        DB::transaction(function () use ($data, $user) {
            $userUpdate = [
                'nama'     => $data['nama'],
                'username' => $data['username'],
                'email'    => $data['email'] ?? null,
                'role_id'  => $data['role_id'],
            ];

            if (! empty($data['password'])) {
                $userUpdate['password'] = Hash::make($data['password']);
            }

            $user->update($userUpdate);

            if ($user->guru) {
                $user->guru->update([
                    'nip'          => $data['nip'] ?? null,
                    'nama_lengkap' => $data['nama'],
                    'jabatan'      => $data['jabatan'] ?? null,
                    'mapel'        => $data['mapel'] ?? null,
                    'no_telepon'   => $data['no_telepon'] ?? null,
                ]);
            } else {
                Guru::create([
                    'user_id'      => $user->id,
                    'nip'          => $data['nip'] ?? null,
                    'nama_lengkap' => $data['nama'],
                    'jabatan'      => $data['jabatan'] ?? null,
                    'mapel'        => $data['mapel'] ?? null,
                    'no_telepon'   => $data['no_telepon'] ?? null,
                    'aktif'        => true,
                ]);
            }
        });

        return redirect()->route('portal.users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function toggleActive(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        if ($user->guru) {
            $user->guru->update(['aktif' => $user->is_active]);
        }

        return back()->with('success', $user->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        try {
            DB::transaction(function () use ($user) {
                $user->guru()->delete();
                $user->delete();
            });
        } catch (QueryException $e) {
            return back()->with('error', 'Akun tidak bisa dihapus karena masih terhubung dengan data lain (surat, dokumen, dll). Gunakan nonaktifkan akun sebagai gantinya.');
        }

        return redirect()->route('portal.users.index')->with('success', 'Akun berhasil dihapus.');
    }
}
