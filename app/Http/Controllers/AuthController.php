<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Batas percobaan login gagal sebelum akun dijeda sementara.
     */
    private const MAX_PERCOBAAN = 5;

    /**
     * Lama penjedaan akun (menit) setelah melebihi batas percobaan.
     */
    private const LAMA_PENJEDAAN_MENIT = 15;

    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('portal.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Alur autentikasi:
     * 1. Pengguna memasukkan NIP dan password.
     * 2. Cari akun guru berdasarkan NIP, ambil akun user yang terhubung.
     * 3. Jika akun sedang dijeda (locked_until masih di masa depan), tolak.
     * 4. Verifikasi password dengan bcrypt (Hash::check).
     * 5. Jika gagal, tambah hitungan percobaan; jika mencapai batas, jedakan akun.
     * 6. Jika berhasil, reset hitungan percobaan, catat waktu login, lalu arahkan
     *    sesuai peran (Admin, Guru, Kepala Sekolah) ke portal internal.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nip'      => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $guru = Guru::with('user.role')->where('nip', $credentials['nip'])->first();

        if (! $guru || ! $guru->user) {
            return back()->withErrors(['nip' => 'NIP tidak terdaftar di sistem.'])->onlyInput('nip');
        }

        $user = $guru->user;

        if (! $user->is_active) {
            return back()->withErrors(['nip' => 'Akun Anda dinonaktifkan. Hubungi admin sekolah.'])->onlyInput('nip');
        }

        if ($user->isLocked()) {
            $sisaMenit = now()->diffInMinutes($user->locked_until) + 1;
            return back()->withErrors([
                'nip' => "Akun dijeda sementara karena terlalu banyak percobaan gagal. Coba lagi dalam {$sisaMenit} menit.",
            ])->onlyInput('nip');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            $this->catatPercobaanGagal($user);

            $sisaPercobaan = self::MAX_PERCOBAAN - $user->failed_login_attempts;

            if ($sisaPercobaan <= 0) {
                return back()->withErrors([
                    'nip' => 'Percobaan gagal melebihi batas. Akun dijeda selama ' . self::LAMA_PENJEDAAN_MENIT . ' menit.',
                ])->onlyInput('nip');
            }

            return back()->withErrors([
                'nip' => "NIP atau password salah. Sisa percobaan: {$sisaPercobaan} dari " . self::MAX_PERCOBAAN . '.',
            ])->onlyInput('nip');
        }

        // Login berhasil — reset hitungan percobaan gagal & penjedaan
        $user->forceFill([
            'failed_login_attempts' => 0,
            'locked_until'          => null,
            'last_login'            => now(),
        ])->save();

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended($this->tujuanSesuaiPeran($user));
    }

    private function catatPercobaanGagal($user): void
    {
        $percobaan = $user->failed_login_attempts + 1;

        $update = ['failed_login_attempts' => $percobaan];

        if ($percobaan >= self::MAX_PERCOBAAN) {
            $update['locked_until'] = now()->addMinutes(self::LAMA_PENJEDAAN_MENIT);
            $update['failed_login_attempts'] = 0; // reset supaya hitungan mulai baru setelah jeda selesai
        }

        $user->forceFill($update)->save();
        $user->refresh();
    }

    /**
     * Arahkan pengguna ke tampilan portal internal sesuai perannya.
     * Ketiganya memakai dashboard yang sama; konten & menu sidebar
     * menyesuaikan otomatis berdasarkan role (lihat layouts/internal.blade.php).
     */
    private function tujuanSesuaiPeran($user): string
    {
        return match ($user->role->nama_role) {
            'Admin'          => route('portal.dashboard'),
            'Kepala Sekolah' => route('portal.dashboard'),
            'Guru Biasa', 'Guru Sarpras' => route('portal.dashboard'),
            default          => route('portal.dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
