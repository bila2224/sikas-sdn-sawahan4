@extends('layouts.internal')

@section('title', isset($berita) ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>{{ isset($berita) ? 'Edit Berita' : 'Tambah Berita Baru' }}</h1>
      <p>Isi konten berita yang akan tampil di halaman publik</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="{{ isset($berita) ? route('portal.cms.berita.update', $berita->id) : route('portal.cms.berita.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($berita)) @method('PUT') @endif

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Judul Berita *</label>
      <input type="text" name="judul" value="{{ old('judul', $berita->judul ?? '') }}" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('judul') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori *</label>
        <select name="kategori" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          @foreach(['Akademik', 'Prestasi', 'Kegiatan', 'Seni & Budaya', 'Pengumuman', 'Peringatan Hari Besar', 'Ekstrakurikuler'] as $kat)
            <option value="{{ $kat }}" {{ old('kategori', $berita->kategori ?? '') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
          @endforeach
        </select>
        @error('kategori') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Gambar Berita</label>
        <input type="file" name="gambar" accept="image/*"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        @error('gambar') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        @if(isset($berita) && $berita->gambar)
          <img src="{{ asset('storage/' . $berita->gambar) }}" style="margin-top:8px;max-height:80px;border-radius:8px">
        @endif
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Isi Berita *</label>
      <textarea name="isi" rows="8" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('isi', $berita->isi ?? '') }}</textarea>
      @error('isi') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:24px;display:flex;align-items:center;gap:8px">
      <input type="checkbox" name="published" id="published" value="1" {{ old('published', $berita->published ?? true) ? 'checked' : '' }}>
      <label for="published" style="font-size:13px;font-weight:600">Publikasikan sekarang (tampil di halaman publik)</label>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="{{ route('portal.cms.berita.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
@endsection
