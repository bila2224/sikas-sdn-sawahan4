@extends('layouts.internal')

@section('title', 'CMS - Berita')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Berita</h1>
      <p>Tambah, edit, atau publikasikan berita sekolah</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-header">
    <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:newspaper" style="color:var(--primary)"></iconify-icon> Daftar Berita</h3>
    <a class="card-link" href="{{ route('portal.cms.berita.create') }}">+ Tambah Berita</a>
  </div>

  <form method="GET" action="{{ route('portal.cms.berita.index') }}" style="margin-bottom:16px">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
  </form>

  <table class="mini-table">
    <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($berita as $b)
        <tr>
          <td>{{ $b->judul }}</td>
          <td>{{ $b->kategori }}</td>
          <td>{{ $b->created_at->translatedFormat('d M Y') }}</td>
          <td>
            <form method="POST" action="{{ route('portal.cms.berita.toggle', $b->id) }}" style="display:inline">
              @csrf @method('PATCH')
              <button type="submit" class="pill" style="border:none;cursor:pointer;{{ $b->published ? 'background:#e8f8f0;color:#1a7a4a' : 'background:#fde8e8;color:#8a1a1a' }}">
                {{ $b->published ? 'Terbit' : 'Draft' }}
              </button>
            </form>
          </td>
          <td>
            <a href="{{ route('portal.cms.berita.edit', $b->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="{{ route('portal.cms.berita.destroy', $b->id) }}" style="display:inline" onsubmit="return confirm('Hapus berita ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada berita. Klik "+ Tambah Berita" untuk mulai.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $berita->links() }}</div>
</div>
@endsection
