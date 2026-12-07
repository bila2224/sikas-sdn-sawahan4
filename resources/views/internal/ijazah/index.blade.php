@extends('layouts.internal')

@section('title', 'Ijazah Digital')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:award" style="color:var(--primary)"></iconify-icon> Ijazah Digital</h1>
      <p>Scan ijazah asli siswa kelas 6, lalu guru bisa mengunduhnya kapan saja</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card">
  <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Kelulusan / Angkatan:</label>
  <form method="GET" action="{{ route('portal.ijazah.index') }}" id="formAngkatan">
    <select name="angkatan" onchange="this.form.submit()" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:14px;font-weight:700;margin-bottom:16px">
      @foreach($daftarTahunAjaran as $ta)
        <option value="{{ $ta->id }}" {{ optional($tahunAjaranTerpilih)->id == $ta->id ? 'selected' : '' }}>Angkatan {{ $ta->nama }}</option>
      @endforeach
    </select>
  </form>

  <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:10px">Pilih Kelas</div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a href="{{ route('portal.ijazah.index', array_merge(request()->except('kelas'), ['kelas' => 'semua'])) }}"
       style="padding:8px 18px;border-radius:20px;font-size:12px;font-weight:700;text-decoration:none;
              {{ ! request('kelas') || request('kelas') == 'semua' ? 'background:var(--primary);color:#fff' : 'background:#fff;border:1px solid var(--border);color:var(--text-main)' }}">
      Semua Kelas
    </a>
    @foreach($daftarRombel as $rombel)
      <a href="{{ route('portal.ijazah.index', array_merge(request()->except('kelas'), ['kelas' => $rombel])) }}"
         style="padding:8px 18px;border-radius:20px;font-size:12px;font-weight:700;text-decoration:none;
                {{ request('kelas') == $rombel ? 'background:var(--primary);color:#fff' : 'background:#fff;border:1px solid var(--border);color:var(--text-main)' }}">
        6{{ $rombel }}
      </a>
    @endforeach
  </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
  <div class="stat-card" style="justify-content:center;text-align:center">
    <div>
      <div class="sc-val" style="color:var(--text-main)">{{ $totalLulus }}</div>
      <div class="sc-lbl">Total Siswa</div>
    </div>
  </div>
  <div class="stat-card" style="justify-content:center;text-align:center">
    <div>
      <div class="sc-val" style="color:#1a7a4a">{{ $totalSudahScan }}</div>
      <div class="sc-lbl">Sudah Discan</div>
    </div>
  </div>
  <div class="stat-card" style="justify-content:center;text-align:center">
    <div>
      <div class="sc-val" style="color:#c0782e">{{ $totalBelumScan }}</div>
      <div class="sc-lbl">Belum Discan</div>
    </div>
  </div>
</div>

<div class="card">
  <form method="GET" action="{{ route('portal.ijazah.index') }}" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center">
    @if(request('angkatan'))<input type="hidden" name="angkatan" value="{{ request('angkatan') }}">@endif
    @if(request('kelas'))<input type="hidden" name="kelas" value="{{ request('kelas') }}">@endif

    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <option value="">Semua Status</option>
      <option value="sudah" {{ request('status') == 'sudah' ? 'selected' : '' }}>Sudah Discan</option>
      <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Discan</option>
    </select>

    <div style="position:relative;flex:1;min-width:200px">
      <iconify-icon icon="lucide:search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:15px;pointer-events:none"></iconify-icon>
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / NISN..."
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px 10px 36px;font-family:inherit;font-size:13px">
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>

    <a href="{{ route('portal.ijazah.download-zip', request()->query()) }}" style="background:#c0392b;color:#fff;border-radius:8px;padding:10px 16px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;gap:6px">
      <iconify-icon icon="lucide:archive"></iconify-icon> Download Semua (ZIP)
    </a>
  </form>

  <table class="mini-table">
    <thead><tr><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th>Status Scan</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($siswaLulus as $s)
        <tr>
          <td>{{ $s->nisn }}</td>
          <td>{{ $s->nama_lengkap }}</td>
          <td>{{ $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : ($s->alumni->angkatan ?? '-') . ' (Alumni)' }}</td>
          <td>
            @if($s->ijazah)
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check-circle-2"></iconify-icon> Sudah Discan</span>
            @else
              <span class="pill" style="background:#fef3e2;color:#8a5a00;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:clock"></iconify-icon> Belum Discan</span>
            @endif
          </td>
          <td>
            @if($s->ijazah)
              <a href="{{ route('portal.ijazah.preview', $s->ijazah->id) }}" target="_blank" style="background:#eee;color:var(--text-main);border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none;margin-right:6px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:eye"></iconify-icon> Lihat</a>
              <a href="{{ route('portal.ijazah.upload.form', $s->id) }}" style="background:#eee;color:var(--text-main);border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none;margin-right:6px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:refresh-cw"></iconify-icon> Ganti Scan</a>
              <a href="{{ route('portal.ijazah.download', $s->ijazah->id) }}" style="background:var(--primary);color:#fff;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:download"></iconify-icon> Download</a>
            @else
              <a href="{{ route('portal.ijazah.upload.form', $s->id) }}" style="background:var(--primary);color:#fff;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:upload"></iconify-icon> Upload Scan</a>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada siswa pada angkatan/kelas ini.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $siswaLulus->links() }}</div>
</div>
@endsection
