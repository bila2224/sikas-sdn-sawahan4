@extends('layouts.internal')

@section('title', 'Unggah Dokumen')

@section('content')
<div class="page-header">
  <div class="ph-row"><div><h1>Unggah Dokumen Baru</h1></div></div>
</div>

<div class="card" style="max-width:520px">
  <form method="POST" action="{{ route('portal.dokumen-guru.store') }}" enctype="multipart/form-data">
    @csrf

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Dokumen *</label>
      <select name="jenis_dokumen" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Jenis -</option>
        @foreach($daftarJenis as $j)
          <option value="{{ $j }}" {{ old('jenis_dokumen') == $j ? 'selected' : '' }}>{{ $j }}</option>
        @endforeach
      </select>
      @error('jenis_dokumen') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama/Keterangan Dokumen <small style="font-weight:400;color:var(--text-muted)">(opsional, terutama untuk "Dokumen Lainnya")</small></label>
      <input type="text" name="nama_dokumen" value="{{ old('nama_dokumen') }}" placeholder="Contoh: Sertifikat Pelatihan Kurikulum Merdeka"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran</label>
      <select name="tahun_ajaran_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Tidak terkait tahun ajaran tertentu -</option>
        @foreach($daftarTahunAjaran as $ta)
          <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>{{ $ta->nama }} — {{ $ta->semester }}</option>
        @endforeach
      </select>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">File * <small style="font-weight:400;color:var(--text-muted)">(PDF/Word/JPG/PNG, maks 5MB)</small></label>
      <input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      @error('file') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:upload"></iconify-icon> Unggah Dokumen</button>
    <a href="{{ route('portal.dokumen-guru.index') }}" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
@endsection
