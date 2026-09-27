@extends('layouts.internal')

@section('title', 'Kelola Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Kelas</h1>
      <p>Atur rombongan belajar dan wali kelas</p>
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
    <h3>🏫 Daftar Kelas</h3>
    <a class="card-link" href="{{ route('portal.kelas.create') }}">+ Tambah Kelas</a>
  </div>

  <table class="mini-table">
    <thead><tr><th>Kelas</th><th>Wali Kelas</th><th>Tahun Ajaran</th><th>Jumlah Siswa</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($kelas as $k)
        <tr>
          <td><strong>{{ $k->tingkat }}{{ $k->rombel }}</strong></td>
          <td>{{ $k->waliKelas->nama_lengkap ?? '- belum ditentukan -' }}</td>
          <td>{{ $k->tahunAjaran->nama }} ({{ $k->tahunAjaran->semester }})</td>
          <td>{{ $k->siswa_count }} siswa</td>
          <td>
            <a href="{{ route('portal.kelas.edit', $k->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="{{ route('portal.kelas.destroy', $k->id) }}" style="display:inline" onsubmit="return confirm('Hapus kelas ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada kelas.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
