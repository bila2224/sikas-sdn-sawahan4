@extends('layouts.internal')

@section('title', 'Modul Ajar Saya')

@section('content')
@include('internal.portal-guru._tabs')

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="page-header">
  <div class="ph-row"><div><h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:book-open" style="color:var(--primary)"></iconify-icon> Modul Ajar Saya</h1><p>Upload dan kelola modul ajar per mata pelajaran</p></div></div>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:upload" style="color:var(--primary)"></iconify-icon> Upload Modul Ajar Baru</h3></div>
  <form method="POST" action="{{ route('portal.guru.modul-ajar.store') }}" enctype="multipart/form-data">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:14px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mata Pelajaran</label>
        <input type="text" name="mapel" required placeholder="cth: Matematika" list="listMapel"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
        <datalist id="listMapel">
          @foreach($daftarMapel as $m)<option value="{{ $m }}">@endforeach
        </datalist>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kelas / Semester</label>
        <div style="display:flex;gap:8px">
          <select name="kelas_id" style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
            <option value="">Kelas</option>
            @foreach($daftarKelas as $k)<option value="{{ $k->id }}">{{ $k->tingkat }}{{ $k->rombel }}</option>@endforeach
          </select>
          <select name="semester" style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
            <option value="Semester 1">Semester 1</option>
            <option value="Semester 2">Semester 2</option>
          </select>
        </div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:14px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Modul</label>
        <input type="text" name="nama_modul" required placeholder="Contoh: Modul Pecahan Desimal..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Topik / Bab</label>
        <input type="text" name="topik_bab" placeholder="Bab 4 — Geometri..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <label for="fileModul" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:28px;text-align:center;cursor:pointer;margin-bottom:14px">
      <div style="font-size:26px;margin-bottom:6px;color:var(--primary);display:flex;justify-content:center"><iconify-icon icon="lucide:folder-up"></iconify-icon></div>
      <div style="font-size:13px;font-weight:600" id="labelFileModul">Klik untuk pilih file modul ajar</div>
      <small style="color:var(--text-muted)">PDF, DOCX, PPT — Maks. 20MB</small>
    </label>
    <input type="file" name="file" id="fileModul" accept=".pdf,.doc,.docx,.ppt,.pptx" required style="display:none"
           onchange="document.getElementById('labelFileModul').textContent = this.files[0]?.name || 'Klik untuk pilih file modul ajar'">

    <div style="display:flex;gap:8px">
      <button type="submit" style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:upload"></iconify-icon> Upload Modul</button>
      <button type="reset" style="background:#eee;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Batal</button>
    </div>
  </form>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:file-text" style="color:var(--primary)"></iconify-icon> Modul Ajar Saya ({{ $modulAjar->count() }})</h3></div>
  <table class="mini-table">
    <thead><tr><th>Nama Modul</th><th>Mapel</th><th>Kelas</th><th>Semester</th><th>Tgl Upload</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($modulAjar as $m)
        <tr>
          <td>{{ $m->nama_modul }}{{ $m->topik_bab ? ' — '.$m->topik_bab : '' }}</td>
          <td><span class="pill" style="background:var(--primary-light);color:var(--primary)">{{ $m->mapel }}</span></td>
          <td>{{ $m->kelas ? $m->kelas->tingkat . $m->kelas->rombel : '-' }}</td>
          <td>{{ $m->semester ?: '-' }}</td>
          <td>{{ $m->created_at->format('d M Y') }}</td>
          <td>
            <a href="{{ route('portal.guru.modul-ajar.download', $m->id) }}" title="Download" style="margin-right:10px;text-decoration:none;color:var(--primary);display:inline-flex"><iconify-icon icon="lucide:download"></iconify-icon></a>
            <form method="POST" action="{{ route('portal.guru.modul-ajar.destroy', $m->id) }}" style="display:inline" onsubmit="return confirm('Hapus modul ajar ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;color:var(--danger);display:inline-flex"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada modul ajar yang diupload.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
