@extends('layouts.internal')

@section('title', isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div><h1>{{ isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas Baru' }}</h1></div>
  </div>
</div>

<div class="card">
  <form method="POST" action="{{ isset($kelas) ? route('portal.kelas.update', $kelas->id) : route('portal.kelas.store') }}">
    @csrf
    @if(isset($kelas)) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tingkat Kelas *</label>
        <select name="tingkat" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          @foreach(range(1,6) as $t)
            <option value="{{ $t }}" {{ old('tingkat', $kelas->tingkat ?? '') == $t ? 'selected' : '' }}>Kelas {{ $t }}</option>
          @endforeach
        </select>
        @error('tingkat') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Rombel *</label>
        <input type="text" name="rombel" list="rombelOptions" value="{{ old('rombel', $kelas->rombel ?? '') }}" maxlength="5" required placeholder="Pilih A, B, C, D, E, F"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;text-transform:uppercase">
        <datalist id="rombelOptions">
          <option value="A">Rombel A</option>
          <option value="B">Rombel B</option>
          <option value="C">Rombel C</option>
          <option value="D">Rombel D</option>
          <option value="E">Rombel E</option>
          <option value="F">Rombel F</option>
        </datalist>
        @error('rombel') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Wali Kelas</label>
      <select name="wali_kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Belum ditentukan -</option>
        @foreach($daftarGuru as $g)
          <option value="{{ $g->id }}" {{ old('wali_kelas_id', $kelas->wali_kelas_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama_lengkap }}</option>
        @endforeach
      </select>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
      <select name="tahun_ajaran_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        @foreach($daftarTahunAjaran as $ta)
          <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $kelas->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : '' }}>{{ $ta->nama }} — {{ $ta->semester }} {{ $ta->status == 'aktif' ? '(aktif)' : '' }}</option>
        @endforeach
      </select>
      @error('tahun_ajaran_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="{{ route('portal.kelas.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
@endsection
