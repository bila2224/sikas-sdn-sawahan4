<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private const MAX_PERCOBAAN = 5;

    private const LAMA_PENJEDAAN_MENIT = 15;

    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('portal.dashboard');
        }

        return view('auth.login');
    }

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

    private function tujuanSesuaiPeran($user): string
    {
        return match ($user->role->nama_role) {
            'Admin'          => route('portal.dashboard'),
            'Kepala Sekolah' => route('portal.dashboard'),
            'Guru Biasa', 'Guru Sarpras' => route('portal.dashboard'),
            'Security'       => route('portal.guru.dashboard'),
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
