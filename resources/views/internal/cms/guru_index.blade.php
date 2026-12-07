@extends('layouts.internal')

@section('title', 'CMS - Data Guru')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Data Guru &amp; Tenaga Pendidik</h1>
      <p>Atur data kepegawaian, foto &amp; profil yang tampil di direktori publik</p>
    </div>
    <a href="{{ route('portal.cms.guru.create') }}" style="background:var(--primary);color:#fff;padding:9px 18px;border-radius:8px;text-decoration:none;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 6px rgba(2,136,209,0.25)">
      <iconify-icon icon="lucide:plus"></iconify-icon>
      <span>Tambah Guru Baru</span>
    </a>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-header">
    <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:users" style="color:var(--primary)"></iconify-icon> Daftar Guru &amp; Tenaga Pendidik</h3>
    <a href="{{ route('portal.cms.guru.create') }}" class="card-link" style="background:var(--primary-light);color:var(--primary);padding:6px 12px;border-radius:6px;text-decoration:none;font-weight:700;font-size:12px">
      + Tambah Guru
    </a>
  </div>

  <form method="GET" action="{{ route('portal.cms.guru.index') }}" style="margin-bottom:16px">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama guru..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
  </form>

  <table class="mini-table">
    <thead><tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Mapel</th><th>Tampil di Website</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($guru as $g)
        <tr>
          <td>
            @if($g->foto)
              <img src="{{ asset('storage/' . $g->foto) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover">
            @else
              <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--primary)">{{ strtoupper(substr($g->nama_lengkap,0,1)) }}</div>
            @endif
          </td>
          <td>{{ $g->nama_lengkap }}</td>
          <td>{{ $g->jabatan }}</td>
          <td>{{ $g->mapel }}</td>
          <td>
            @if($g->tampil_di_website)
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check"></iconify-icon> Tampil</span>
            @else
              <span class="pill" style="background:#f1f1f1;color:var(--text-muted);display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:x"></iconify-icon> Disembunyikan</span>
            @endif
          </td>
          <td><a href="{{ route('portal.cms.guru.edit', $g->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none">Edit Foto & Profil</a></td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada data guru.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $guru->links() }}</div>
</div>
@endsection
