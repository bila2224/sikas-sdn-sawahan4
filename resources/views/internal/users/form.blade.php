@extends('layouts.internal')

@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>{{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h1>
      <p>Kelola data akun dan hak akses (role)</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="{{ isset($user) ? route('portal.users.update', $user->id) : route('portal.users.store') }}">
    @csrf
    @if(isset($user)) @method('PUT') @endif

    <div style="font-size:13px;font-weight:700;margin-bottom:12px;color:var(--primary)">Data Akun</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lengkap *</label>
        <input type="text" name="nama" value="{{ old('nama', $user->nama ?? '') }}" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('nama') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Username *</label>
        <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('username') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('email') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Role / Hak Akses *</label>
        <select name="role_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Role -</option>
          @foreach($roles as $r)
            <option value="{{ $r->id }}" {{ old('role_id', $user->role_id ?? '') == $r->id ? 'selected' : '' }}>{{ $r->nama_role }}</option>
          @endforeach
        </select>
        @error('role_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">{{ isset($user) ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password *' }}</label>
        <input type="password" id="password" name="password" {{ isset($user) ? '' : 'required' }}
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('password') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <small id="password-match-error" style="color:var(--danger); display:none; margin-top:6px; font-size:12px;">Kata sandi tidak cocok/tidak sama.</small>
      </div>
    </div>

    <div style="font-size:13px;font-weight:700;margin-bottom:12px;color:var(--primary)">Data Kepegawaian</div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">NIP * <small style="font-weight:400;color:var(--text-muted)">(dipakai untuk login)</small></label>
        <input type="text" name="nip" value="{{ old('nip', $user->guru->nip ?? '') }}" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('nip') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jabatan</label>
        <input type="text" name="jabatan" value="{{ old('jabatan', $user->guru->jabatan ?? '') }}" placeholder="Wali Kelas 3A, Admin/TU, dll"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mapel yang Diampu</label>
        <input type="text" name="mapel" value="{{ old('mapel', $user->guru->mapel ?? '') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <div id="btn-style" style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">No. Telepon</label>
      <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->guru->no_telepon ?? '') }}"
               placeholder="08xxxxxxxxxx"
             style="width:100%;max-width:300px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" id="btn-simpan" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="{{ route('portal.users.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const errorText = document.getElementById('password-match-error');
    const btnSimpan = document.getElementById('btn-simpan');

    function checkPasswordMatch() {
        if (confirmPassword.value === '') {
            errorText.style.display = 'none';
            if(btnSimpan) btnSimpan.disabled = false;
            return;
        }

        // Cek kecocokan saat pengguna mengetik
        if (password.value !== confirmPassword.value) {
            errorText.style.display = 'block';
            if(btnSimpan) btnSimpan.disabled = true; // Kunci tombol submit
        } else {
            errorText.style.display = 'none';
            if(btnSimpan) btnSimpan.disabled = false; // Buka kunci tombol
        }
    }

    password.addEventListener('input', checkPasswordMatch);
    confirmPassword.addEventListener('input', checkPasswordMatch);
});
</script>
@endsection
