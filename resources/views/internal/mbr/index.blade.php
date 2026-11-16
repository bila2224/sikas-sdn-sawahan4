@extends('layouts.internal')

@section('title', 'Data Siswa GAMIS')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>🎁 Data Siswa GAMIS</h1>
      <p>Daftar siswa penerima bantuan seragam & perlengkapan sekolah (Keluarga Miskin - GAMIS) SDN Sawahan 4</p>
    </div>
    <div style="display:flex;gap:8px">
      <span class="ph-tag">📅 Tahun Ajaran {{ $tahunAjaranAktif->nama ?? '-' }}</span>
      <a href="{{ route('portal.mbr.export', request()->query()) }}" class="ph-tag" style="text-decoration:none">⬇️ Export Spreadsheet</a>
      <a href="{{ route('portal.mbr.create') }}" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Tambah Siswa GAMIS</a>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#f3e8fd;color:#6a3d9a">🎁</div>
    <div>
      <div class="sc-val">{{ $totalPenerima }}</div>
      <div class="sc-lbl">Total Siswa GAMIS</div>
      <small style="color:var(--text-muted)">Tahun Ajaran {{ $tahunAjaranAktif->nama ?? '-' }}</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">✅</div>
    <div>
      <div class="sc-val">{{ $totalUkuranLengkap }}</div>
      <div class="sc-lbl">Ukuran Sudah Lengkap</div>
      <small style="color:#c0392b">{{ $totalUkuranKosong }} belum lengkap</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;">📦</div>
    <div>
      <div class="sc-val">{{ $totalDisalurkan }}</div>
      <div class="sc-lbl">Bantuan Disalurkan</div>
      <small style="color:var(--text-muted)">{{ $totalPenerima - $totalDisalurkan }} menunggu penyaluran</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">⚠️</div>
    <div>
      <div class="sc-val">{{ $totalUkuranKosong }}</div>
      <div class="sc-lbl">Ukuran Belum Lengkap</div>
      <small style="color:#c0392b">Perlu dilengkapi guru/wali</small>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>📋 Daftar Siswa Penerima Bantuan GAMIS</h3></div>

  <form method="GET" action="{{ route('portal.mbr.index') }}" style="margin-bottom:16px">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Cari nama atau NIS siswa GAMIS..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;margin-bottom:10px">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px">
      <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Kelas (1A–6F)</option>
        @foreach(range(1, 6) as $t)
          @php $kelasTingkat = $daftarKelas->where('tingkat', $t); @endphp
          @if($kelasTingkat->isNotEmpty())
            <optgroup label="── Tingkat Kelas {{ $t }} ──">
              @foreach($kelasTingkat as $k)
                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                  Kelas {{ $k->tingkat }}{{ $k->rombel }}
                </option>
              @endforeach
            </optgroup>
          @endif
        @endforeach
      </select>
      <select name="jenis_bantuan" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Kategori</option>
        <option value="GAMIS" {{ request('jenis_bantuan') == 'GAMIS' ? 'selected' : '' }}>GAMIS</option>
        <option value="MBR" {{ request('jenis_bantuan') == 'MBR' ? 'selected' : '' }}>MBR (Lama)</option>
      </select>
      <select name="status_ukuran" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Status Ukuran</option>
        <option value="lengkap" {{ request('status_ukuran') == 'lengkap' ? 'selected' : '' }}>Lengkap</option>
        <option value="belum" {{ request('status_ukuran') == 'belum' ? 'selected' : '' }}>Belum Lengkap</option>
      </select>
      <select name="status_penyaluran" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Status Penyaluran</option>
        <option value="menunggu" {{ request('status_penyaluran') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="disalurkan" {{ request('status_penyaluran') == 'disalurkan' ? 'selected' : '' }}>Disalurkan</option>
      </select>
    </div>
  </form>

  <table class="mini-table">
    <thead>
      <tr>
        <th>Nama Siswa</th><th>Kelas</th><th>Kategori</th><th>No. Sepatu</th>
        <th>Atasan</th><th>Celana</th><th>Baju Olahraga</th><th>Topi/Dasi</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($mbr as $m)
        <tr>
          <td>
            <div style="font-weight:700">{{ $m->siswa->nama_lengkap ?? '-' }}</div>
            <small style="color:var(--text-muted)">NIS: {{ $m->siswa->nis ?? '-' }}</small>
          </td>
          <td>
            <span class="pill" style="background:#eef4ff;color:#0b4d8c;font-weight:700">
              {{ $m->siswa && $m->siswa->kelas ? 'Kelas ' . $m->siswa->kelas->tingkat . $m->siswa->kelas->rombel : '-' }}
            </span>
          </td>
          <td><span class="pill" style="background:#f3e8fd;color:#6a3d9a;font-weight:700">{{ $m->jenis_bantuan ?: 'GAMIS' }}</span></td>
          <td>{{ $m->nomor_sepatu ?: '-' }}</td>
          <td>
            {{ $m->jenis_lengan ?: '-' }}<br>
            <small style="color:var(--text-muted)">Ukuran {{ $m->ukuran_atasan ?: '-' }}</small>
          </td>
          <td>
            {{ $m->jenis_celana ?: '-' }}<br>
            <small style="color:var(--text-muted)">Ukuran {{ $m->ukuran_celana ?: '-' }}</small>
          </td>
          <td>{{ $m->ukuran_baju_olahraga ?: '-' }}</td>
          <td style="text-align:center">{{ ($m->topi_diperlukan || $m->dasi_diperlukan) ? '✅' : '-' }}</td>
          <td>
            @if($m->ukuranLengkap())
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">✅ Lengkap</span>
            @else
              <span class="pill" style="background:#fef3e2;color:#8a5a00">⚠️ Belum Lengkap</span>
            @endif
            <br>
            <span class="pill" style="background:{{ $m->status_penyaluran == 'disalurkan' ? '#e8f8f0' : '#fef3e2' }};color:{{ $m->status_penyaluran == 'disalurkan' ? '#1a7a4a' : '#8a5a00' }};margin-top:2px">
              {{ $m->status_penyaluran == 'disalurkan' ? '✅ Disalurkan' : '⏳ Menunggu' }}
            </span>
          </td>
          <td>
            <a href="{{ route('portal.mbr.edit', $m->id) }}" title="Edit Ukuran & Data" style="margin-right:6px;text-decoration:none">✏️</a>
            <form method="POST" action="{{ route('portal.mbr.destroy', $m->id) }}" style="display:inline" onsubmit="return confirm('Hapus siswa ini dari daftar penerima GAMIS?')">
              @csrf @method('DELETE')
              <button type="submit" title="Hapus dari daftar GAMIS" style="background:none;border:none;cursor:pointer;padding:0">🗑️</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="10" style="text-align:center;color:var(--text-muted)">Belum ada data siswa penerima bantuan GAMIS. Siswa yang ditandai sebagai penerima GAMIS di Data Siswa otomatis muncul di sini.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">Menampilkan {{ $mbr->count() }} dari {{ $mbr->total() }} siswa GAMIS</div>
  <div style="margin-top:8px">{{ $mbr->links() }}</div>
</div>
@endsection
