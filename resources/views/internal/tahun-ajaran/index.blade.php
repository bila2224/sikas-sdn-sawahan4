@extends('layouts.internal')

@section('title', 'Kelola Tahun Ajaran')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Tahun Ajaran</h1>
      <p>Hanya satu tahun ajaran yang bisa aktif dalam satu waktu</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px">{{ session('error') }}</div>
@endif

<div class="card">
  <div class="card-header">
    <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:calendar" style="color:var(--primary)"></iconify-icon> Daftar Tahun Ajaran</h3>
    <a class="card-link" href="{{ route('portal.tahun-ajaran.create') }}">+ Tambah Tahun Ajaran</a>
  </div>

  <table class="mini-table">
    <thead><tr><th>Tahun Ajaran</th><th>Semester</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($daftar as $ta)
        <tr>
          <td>{{ $ta->nama }}</td>
          <td>{{ $ta->semester }}</td>
          <td>
            @if($ta->status == 'aktif')
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Aktif</span>
            @else
              <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Nonaktif</span>
            @endif
          </td>
          <td>
            @if($ta->status !== 'aktif')
              <form method="POST" action="{{ route('portal.tahun-ajaran.aktifkan', $ta->id) }}" style="display:inline">
                @csrf @method('PATCH')
                <button type="submit" style="color:var(--primary);font-size:12px;background:none;border:none;cursor:pointer;padding:0;margin-right:8px">Aktifkan</button>
              </form>
              <form method="POST" action="{{ route('portal.tahun-ajaran.destroy', $ta->id) }}" style="display:inline" onsubmit="return confirm('Hapus tahun ajaran ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
              </form>
            @else
              <span style="color:var(--text-muted);font-size:12px">Sedang digunakan</span>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">Belum ada tahun ajaran.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
