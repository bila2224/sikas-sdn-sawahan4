@extends('layouts.internal')

@section('title', 'Dokumen Saya')

@section('content')
@include('internal.portal-guru._tabs')

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="page-header">
  <div class="ph-row"><div><h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:file-text" style="color:var(--primary)"></iconify-icon> Dokumen Saya</h1><p>Kelola dokumen administrasi pribadi — hanya kamu yang bisa mengakses ini</p></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1.2fr;gap:16px">
  <div class="card">
    <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:upload" style="color:var(--primary)"></iconify-icon> Upload Dokumen Baru</h3></div>
    <form method="POST" action="{{ route('portal.dokumen-guru.store') }}" enctype="multipart/form-data">
      @csrf
      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Dokumen</label>
        <select name="jenis_dokumen" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
          <option value="">Pilih jenis dokumen</option>
          @foreach($daftarJenis as $j)
            <option value="{{ $j }}">{{ $j }}</option>
          @endforeach
        </select>
      </div>
      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Dokumen</label>
        <input type="text" name="nama_dokumen" placeholder="Contoh: Perangkat Ajar Sem 2 Kelas 5A..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>
      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran</label>
        <select name="tahun_ajaran_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
          <option value="">- Tidak terkait -</option>
          @foreach($daftarTahunAjaran as $ta)
            <option value="{{ $ta->id }}">{{ $ta->nama }}</option>
          @endforeach
        </select>
      </div>

      <label for="fileDokumen" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:28px;text-align:center;cursor:pointer;margin-bottom:14px">
        <div style="font-size:26px;margin-bottom:6px;color:var(--primary);display:flex;justify-content:center"><iconify-icon icon="lucide:folder-up"></iconify-icon></div>
        <div style="font-size:13px;font-weight:600" id="labelFileDokumen">Klik untuk pilih file</div>
        <small style="color:var(--text-muted)">PDF, DOCX, XLSX — Maks. 10MB</small>
      </label>
      <input type="file" name="file" id="fileDokumen" accept=".pdf,.doc,.docx,.xlsx" required style="display:none"
             onchange="document.getElementById('labelFileDokumen').textContent = this.files[0]?.name || 'Klik untuk pilih file'">

      <div style="display:flex;gap:8px">
        <button type="submit" style="flex:1;background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px"><iconify-icon icon="lucide:save"></iconify-icon> Upload Dokumen</button>
        <button type="reset" style="background:#eee;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Reset</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:files" style="color:var(--primary)"></iconify-icon> Dokumen Saya ({{ $dokumen->count() }})</h3></div>
    @forelse($dokumen as $d)
      <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
        <div style="font-size:22px;color:var(--primary);display:flex"><iconify-icon icon="lucide:file-text"></iconify-icon></div>
        <div style="flex:1">
          <div style="font-size:13px;font-weight:600">{{ $d->jenis_dokumen }}{{ $d->nama_dokumen ? ' — '.$d->nama_dokumen : '' }}</div>
          <small style="color:var(--text-muted)">{{ strtoupper($d->file_type) }} · Upload: {{ $d->created_at->format('d M Y') }}
            @if($d->status_verifikasi == 'terverifikasi') · <span style="color:#1a7a4a;display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:check-circle-2"></iconify-icon> Terverifikasi</span>
            @elseif($d->status_verifikasi == 'ditolak') · <span style="color:#8a1a1a;display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:x-circle"></iconify-icon> Ditolak</span>
            @else · <span style="color:#8a5a00;display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:clock"></iconify-icon> Menunggu</span> @endif
          </small>
        </div>
        <a href="{{ route('portal.dokumen-guru.download', $d->id) }}" title="Download" style="background:var(--primary-deep);color:#fff;border-radius:6px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;text-decoration:none"><iconify-icon icon="lucide:download"></iconify-icon></a>
        <form method="POST" action="{{ route('portal.dokumen-guru.destroy', $d->id) }}" onsubmit="return confirm('Hapus dokumen ini?')">
          @csrf @method('DELETE')
          <button type="submit" title="Hapus" style="background:#fde8e8;color:var(--danger);border:none;border-radius:6px;width:32px;height:32px;cursor:pointer;display:flex;align-items:center;justify-content:center"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
        </form>
      </div>
    @empty
      <p style="color:var(--text-muted);text-align:center;padding:20px">Belum ada dokumen yang diupload.</p>
    @endforelse
  </div>
</div>
@endsection
