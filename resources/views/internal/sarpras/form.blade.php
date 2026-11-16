@extends('layouts.internal')

@section('title', isset($sarpras) ? 'Edit Barang' : 'Tambah Barang')

@section('content')
<div class="page-header">
  <div class="ph-row"><div><h1>{{ isset($sarpras) ? 'Edit Barang' : 'Tambah Barang Baru' }}</h1></div></div>
</div>

<div class="card" style="max-width:560px">
  <form method="POST" action="{{ isset($sarpras) ? route('portal.sarpras.update', $sarpras->id) : route('portal.sarpras.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($sarpras)) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori *</label>
        <select name="kategori_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Kategori -</option>
          @foreach($daftarKategori as $k)
            <option value="{{ $k->id }}" {{ old('kategori_id', $sarpras->kategori_id ?? '') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
          @endforeach
        </select>
        @error('kategori_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        <small style="color:var(--text-muted)">Belum ada kategorinya? <a href="{{ route('portal.kategori-sarpras.index') }}" target="_blank">Tambah kategori</a> dulu.</small>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Barang *</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang', $sarpras->nama_barang ?? '') }}" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('nama_barang') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Merk</label>
        <input type="text" name="merk" value="{{ old('merk', $sarpras->merk ?? '') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kondisi *</label>
        <select name="kondisi" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="Bagus" {{ old('kondisi', $sarpras->kondisi ?? 'Bagus') == 'Bagus' ? 'selected' : '' }}>Bagus</option>
          <option value="Rusak" {{ old('kondisi', $sarpras->kondisi ?? '') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
          <option value="Hilang" {{ old('kondisi', $sarpras->kondisi ?? '') == 'Hilang' ? 'selected' : '' }}>Hilang</option>
        </select>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jumlah Unit *</label>
        <input type="number" name="jumlah_unit" value="{{ old('jumlah_unit', $sarpras->jumlah_unit ?? 1) }}" required min="1"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Pengadaan</label>
      <input type="date" name="tgl_pengadaan" value="{{ old('tgl_pengadaan', isset($sarpras->tgl_pengadaan) ? $sarpras->tgl_pengadaan->format('Y-m-d') : '') }}"
             min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
             style="width:100%;max-width:220px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Spesifikasi</label>
      <textarea name="spesifikasi" rows="3" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('spesifikasi', $sarpras->spesifikasi ?? '') }}</textarea>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto Barang</label>
      <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      @if(isset($sarpras) && $sarpras->foto_path)
        <img src="{{ asset('storage/' . $sarpras->foto_path) }}" style="margin-top:8px;max-height:90px;border-radius:8px">
      @endif
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="{{ route('portal.sarpras.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
@endsection
