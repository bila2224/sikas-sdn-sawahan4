@extends('layouts.internal')

@section('title', 'Edit Profil Guru')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Edit Profil: {{ $guru->nama_lengkap }}</h1>
      <p>NIP {{ $guru->nip ?? '-' }}</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="{{ route('portal.cms.guru.update', $guru->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
      @if($guru->foto)
        <img src="{{ asset('storage/' . $guru->foto) }}" style="width:72px;height:72px;border-radius:50%;object-fit:cover">
      @else
        <div style="width:72px;height:72px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:22px;color:var(--primary)">{{ strtoupper(substr($guru->nama_lengkap,0,1)) }}</div>
      @endif
      <div style="flex:1">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ganti Foto</label>
        <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        @error('foto') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jabatan</label>
        <input type="text" name="jabatan" value="{{ old('jabatan', $guru->jabatan) }}" placeholder="Wali Kelas 3A, Guru Mapel, dll"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status Kepegawaian</label>
        <select name="status_kepegawaian" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Belum ditentukan -</option>
          @foreach(['PNS','PPPK','PPPK PW','GTT','PTT'] as $status)
            <option value="{{ $status }}" {{ old('status_kepegawaian', $guru->status_kepegawaian) == $status ? 'selected' : '' }}>{{ $status }}</option>
          @endforeach
        </select>
        <small style="color:var(--text-muted)">Dipakai buat filter tab di direktori guru publik.</small>
      </div>
      <div style="grid-column:1/-1">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mapel yang Diampu</label>
        <input type="text" name="mapel" value="{{ old('mapel', $guru->mapel) }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:24px;display:flex;align-items:center;gap:8px;background:var(--primary-light);padding:12px 16px;border-radius:8px">
      <input type="checkbox" name="tampil_di_website" id="tampil_di_website" value="1" {{ old('tampil_di_website', $guru->tampil_di_website) ? 'checked' : '' }}>
      <label for="tampil_di_website" style="font-size:13px;font-weight:600">
        Tampilkan di direktori guru website publik
        <div style="font-weight:400;color:var(--text-muted);font-size:11px">Data guru tetap sama satu sumber — ini cuma atur tampil/sembunyi di halaman publik.</div>
      </label>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="{{ route('portal.cms.guru.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
@endsection
