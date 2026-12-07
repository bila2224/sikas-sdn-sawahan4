@extends('layouts.internal')

@section('title', 'Unggah Ijazah')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Unggah Scan Ijazah</h1>
      <p>{{ $siswa->nama_lengkap }} — NIS {{ $siswa->nis }}</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:520px">
  @if($siswa->ijazah)
    <div style="background:#e6f1fb;color:#1a5276;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
      <iconify-icon icon="lucide:file-text"></iconify-icon>
      <span>Berkas saat ini: <a href="{{ route('portal.ijazah.download', $siswa->ijazah->id) }}">Unduh ({{ strtoupper($siswa->ijazah->file_type) }})</a>.
      Mengunggah berkas baru akan menggantikan berkas ini.</span>
    </div>
  @endif

  <form method="POST" action="{{ route('portal.ijazah.upload.store', $siswa->id) }}" enctype="multipart/form-data">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Ijazah</label>
        <input type="text" name="no_ijazah" value="{{ old('no_ijazah', $siswa->ijazah->no_ijazah ?? '') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('no_ijazah') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Terbit</label>
        <input type="date" name="tgl_terbit" value="{{ old('tgl_terbit', isset($siswa->ijazah->tgl_terbit) ? $siswa->ijazah->tgl_terbit->format('Y-m-d') : '') }}"
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran Kelulusan *</label>
      <select name="tahun_ajaran_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Tahun Ajaran -</option>
        @foreach($daftarTahunAjaran as $ta)
          <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $siswa->ijazah->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : '' }}>{{ $ta->nama }} — {{ $ta->semester }}</option>
        @endforeach
      </select>
      @error('tahun_ajaran_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">File Scan Ijazah * <small style="font-weight:400;color:var(--text-muted)">(PDF/JPG/PNG, maks 5MB)</small></label>
      <input type="file" name="file_scan" accept=".pdf,.jpg,.jpeg,.png" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      @error('file_scan') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:upload"></iconify-icon> Unggah</button>
      <a href="{{ route('portal.ijazah.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
@endsection
