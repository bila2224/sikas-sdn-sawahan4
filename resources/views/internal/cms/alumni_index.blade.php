@extends('layouts.internal')

@section('title', 'CMS - Data Alumni')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Data Alumni</h1>
      <p>Tambah, verifikasi, dan atur tampilan alumni di halaman publik</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-header">
    <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:users" style="color:var(--primary)"></iconify-icon> Daftar Alumni</h3>
    <a class="card-link" href="{{ route('portal.cms.alumni.create') }}">+ Tambah Alumni</a>
  </div>

  <form method="GET" action="{{ route('portal.cms.alumni.index') }}" style="margin-bottom:16px">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama alumni..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama</th><th>Angkatan</th><th>Sekolah Lanjutan</th><th>Jalur Masuk</th><th>Tampil di Publik</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($alumni as $a)
        <tr>
          <td>{{ $a->siswa->nama_lengkap ?? '(siswa tidak ditemukan)' }}</td>
          <td>{{ $a->angkatan }}</td>
          <td>{{ $a->sekolah_lanjut ?: '-' }}</td>
          <td><span class="pill" style="background:#e8f4fd;color:#0369a1">{{ $a->jalur_masuk ?: 'Belum diisi' }}</span></td>
          <td>
            <form method="POST" action="{{ route('portal.cms.alumni.toggle', $a->id) }}" style="display:inline">
              @csrf @method('PATCH')
              <button type="submit" class="pill" style="border:none;cursor:pointer;{{ $a->tampil_publik ? 'background:#e8f8f0;color:#1a7a4a' : 'background:#fde8e8;color:#8a1a1a' }}">
                {{ $a->tampil_publik ? 'Tampil' : 'Disembunyikan' }}
              </button>
            </form>
          </td>
          <td>
            <a href="{{ route('portal.cms.alumni.edit', $a->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="{{ route('portal.cms.alumni.destroy', $a->id) }}" style="display:inline" onsubmit="return confirm('Hapus data alumni ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada data alumni. Klik "+ Tambah Alumni" untuk mulai.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $alumni->links() }}</div>
</div>
@endsection
