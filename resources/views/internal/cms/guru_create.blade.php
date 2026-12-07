@extends('layouts.internal')

@section('title', 'Tambah Tenaga Pendidik & Guru')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Tambah Tenaga Pendidik &amp; Guru</h1>
      <p>Buat data kepegawaian sekaligus akun login sistem &amp; profil direktori publik</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="{{ route('portal.cms.guru.store') }}" enctype="multipart/form-data">
    @csrf

    {{-- ================= BAGIAN 1: DATA AKUN & LOGIN ================= --}}
    <div style="font-size:14px;font-weight:800;margin-bottom:14px;color:var(--primary);display:flex;align-items:center;gap:8px">
      <iconify-icon icon="lucide:shield-check"></iconify-icon>
      <span>1. Informasi Akun &amp; Kredensial Login</span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lengkap *</label>
        <input type="text" name="nama" id="namaInput" value="{{ old('nama') }}" required placeholder="cth: Siti Rahayu, S.Pd."
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('nama') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Username * <small style="font-weight:400;color:var(--text-muted)">(bisa disamakan dengan NIP)</small></label>
        <input type="text" name="username" id="usernameInput" value="{{ old('username') }}" required placeholder="cth: 198507122010012015"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('username') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Email <small style="font-weight:400;color:var(--text-muted)">(opsional)</small></label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="guru@sdnsawahan4.sch.id"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('email') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Role / Hak Akses *</label>
        <select name="role_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          @foreach($roles as $r)
            <option value="{{ $r->id }}" {{ old('role_id', $roles->firstWhere('nama_role', 'Guru Biasa')->id ?? '') == $r->id ? 'selected' : '' }}>
              {{ $r->nama_role }}
            </option>
          @endforeach
        </select>
        @error('role_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Password * <small style="font-weight:400;color:var(--text-muted)">(min. 6 karakter)</small></label>
        <input type="password" name="password" required placeholder="••••••••"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('password') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Konfirmasi Password *</label>
        <input type="password" name="password_confirmation" required placeholder="••••••••"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <hr style="border:none;border-top:1px solid var(--border);margin:24px 0">

    {{-- ================= BAGIAN 2: DATA KEPEGAWAIAN & PROFIL ================= --}}
    <div style="font-size:14px;font-weight:800;margin-bottom:14px;color:var(--primary);display:flex;align-items:center;gap:8px">
      <iconify-icon icon="lucide:user-check"></iconify-icon>
      <span>2. Data Kepegawaian &amp; Tampilan Profil</span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">
          NIP (Nomor Induk Pegawai) * 
          <small style="font-weight:400;color:var(--primary)">(ID Utama Login Guru)</small>
        </label>
        <input type="text" name="nip" id="nipInput" value="{{ old('nip') }}" required placeholder="cth: 198507122010012015"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('nip') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jabatan</label>
        <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="cth: Wali Kelas 3A, Guru PJOK, Staf TU"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('jabatan') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status Kepegawaian</label>
        <select name="status_kepegawaian" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Belum ditentukan -</option>
          @foreach(['PNS','PPPK','PPPK PW','GTT','PTT'] as $status)
            <option value="{{ $status }}" {{ old('status_kepegawaian') == $status ? 'selected' : '' }}>{{ $status }}</option>
          @endforeach
        </select>
        @error('status_kepegawaian') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mapel yang Diampu</label>
        <input type="text" name="mapel" value="{{ old('mapel') }}" placeholder="cth: Tematik, Matematika, PJOK, PAI"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('mapel') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Telepon / WhatsApp</label>
        <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('no_telepon') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto Profil Resmi <small style="font-weight:400;color:var(--text-muted)">(JPG/PNG, maks 2MB)</small></label>
        <input type="file" name="foto" accept="image/*"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px;background:#fafafa">
        @error('foto') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    {{-- Toggle Tampilkan di Website --}}
    <div style="margin-bottom:24px;display:flex;align-items:center;gap:10px;background:var(--primary-light);padding:14px 18px;border-radius:10px;border:1px solid #b9ddf5">
      <input type="checkbox" name="tampil_di_website" id="tampil_di_website" value="1" {{ old('tampil_di_website', '1') == '1' ? 'checked' : '' }} style="width:18px;height:18px;cursor:pointer">
      <label for="tampil_di_website" style="font-size:13px;font-weight:700;color:#0b4d8c;cursor:pointer">
        Tampilkan di direktori guru website publik (/guru)
        <div style="font-weight:400;color:var(--text-muted);font-size:11px;margin-top:2px">
          Jika dicentang, nama dan foto guru akan otomatis muncul pada halaman direktori publik sekolah.
        </div>
      </label>
    </div>

    <div style="display:flex;gap:10px;align-items:center">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:11px 28px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 2px 6px rgba(2,136,209,0.3);display:inline-flex;align-items:center;gap:6px">
        <iconify-icon icon="lucide:save"></iconify-icon> Simpan Data Guru
      </button>
      <a href="{{ route('portal.cms.guru.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:11px 24px;font-size:13px;font-weight:700;text-decoration:none">
        Batal
      </a>
    </div>
  </form>
</div>

<script>
  // Otomatis salin NIP ke Username jika username masih kosong
  const nipInput = document.getElementById('nipInput');
  const usernameInput = document.getElementById('usernameInput');
  nipInput.addEventListener('input', function() {
    if (!usernameInput.dataset.manualEdited) {
      usernameInput.value = nipInput.value;
    }
  });
  usernameInput.addEventListener('input', function() {
    usernameInput.dataset.manualEdited = 'true';
  });
</script>
@endsection
