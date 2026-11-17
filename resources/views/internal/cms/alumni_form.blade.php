@extends('layouts.internal')

@section('title', isset($alumnus) ? 'Edit Alumni' : 'Tambah Alumni')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>{{ isset($alumnus) ? 'Edit Data Alumni' : 'Tambah Data Alumni' }}</h1>
      <p>Pilih siswa yang sudah lulus untuk dijadikan data alumni</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="{{ isset($alumnus) ? route('portal.cms.alumni.update', $alumnus->id) : route('portal.cms.alumni.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($alumnus)) @method('PUT') @endif

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Siswa *</label>
      <select name="siswa_id" required {{ isset($alumnus) ? 'disabled' : '' }} style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Siswa -</option>
        @foreach($daftarSiswa as $s)
          <option value="{{ $s->id }}" {{ old('siswa_id', $alumnus->siswa_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nis }})</option>
        @endforeach
      </select>
      @if(isset($alumnus))
        <input type="hidden" name="siswa_id" value="{{ $alumnus->siswa_id }}">
        <small style="color:var(--text-muted)">Siswa tidak bisa diganti setelah data alumni dibuat.</small>
      @endif
      @error('siswa_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Angkatan (Lulus) *</label>
        <input type="number" name="angkatan" value="{{ old('angkatan', $alumnus->angkatan ?? date('Y')) }}" required min="2000" max="{{ date('Y') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('angkatan') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Sekolah Lanjutan</label>
        <input type="text" name="sekolah_lanjut" value="{{ old('sekolah_lanjut', $alumnus->sekolah_lanjut ?? '') }}" placeholder="SMPN 5 Surabaya"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jalur Masuk SMP (Prestasi / Zonasi / dll)</label>
      <input type="text" name="jalur_masuk" list="opsiJalurMasuk" value="{{ old('jalur_masuk', $alumnus->jalur_masuk ?? '') }}" placeholder="Contoh: Jalur Zonasi / Jalur Prestasi / Jalur Afirmasi"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <datalist id="opsiJalurMasuk">
        <option value="Jalur Zonasi">
        <option value="Jalur Prestasi Nilai Rapor">
        <option value="Jalur Prestasi Lomba">
        <option value="Jalur Afirmasi (MBR)">
        <option value="Jalur Perpindahan Tugas Orang Tua">
      </datalist>
      <small style="color:var(--text-muted);display:block;margin-top:4px">Jalur seleksi saat diterima di SMP/MTs lanjutan.</small>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto (opsional)</label>
      <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      @if(isset($alumnus) && $alumnus->foto)
        <img src="{{ asset('storage/' . $alumnus->foto) }}" style="margin-top:8px;max-height:70px;border-radius:8px">
      @endif
    </div>

    <div style="margin-bottom:24px;display:flex;align-items:center;gap:8px">
      <input type="checkbox" name="tampil_publik" id="tampil_publik" value="1" {{ old('tampil_publik', $alumnus->tampil_publik ?? false) ? 'checked' : '' }}>
      <label for="tampil_publik" style="font-size:13px;font-weight:600">Tampilkan di halaman Alumni publik</label>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="{{ route('portal.cms.alumni.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
@endsection
