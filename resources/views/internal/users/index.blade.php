@extends('layouts.internal')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Pengguna</h1>
      <p>Kelola akun dan hak akses (role) seluruh pengguna sistem</p>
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
    <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:users" style="color:var(--primary)"></iconify-icon> Daftar Pengguna</h3>
    <a class="card-link" href="{{ route('portal.users.create') }}">+ Tambah Pengguna</a>
  </div>

  <form method="GET" action="{{ route('portal.users.index') }}" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / username..."
           style="flex:1;min-width:180px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
    <select name="role_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Role</option>
      @foreach($roles as $r)
        <option value="{{ $r->id }}" {{ request('role_id') == $r->id ? 'selected' : '' }}>{{ $r->nama_role }}</option>
      @endforeach
    </select>
    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Status</option>
      <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
      <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
    </select>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($users as $u)
        <tr>
          <td>{{ $u->nama }}</td>
          <td>{{ $u->username }}</td>
          <td><span class="pill" style="background:#e6f1fb;color:#1a5276">{{ $u->role->nama_role }}</span></td>
          <td>
            @if($u->id !== auth()->id())
              <form method="POST" action="{{ route('portal.users.toggle', $u->id) }}" style="display:inline">
                @csrf @method('PATCH')
                <button type="submit" class="pill" style="border:none;cursor:pointer;{{ $u->is_active ? 'background:#e8f8f0;color:#1a7a4a' : 'background:#fde8e8;color:#8a1a1a' }}">
                  {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                </button>
              </form>
            @else
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Aktif (Anda)</span>
            @endif
          </td>
          <td>{{ $u->last_login ? $u->last_login->diffForHumans() : 'Belum pernah login' }}</td>
          <td>
            <a href="{{ route('portal.users.edit', $u->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            @if($u->id !== auth()->id())
              <form method="POST" action="{{ route('portal.users.destroy', $u->id) }}" style="display:inline" onsubmit="return confirm('Hapus akun ini? Tindakan tidak bisa dibatalkan.')">
                @csrf @method('DELETE')
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada pengguna.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $users->links() }}</div>
</div>
@endsection
