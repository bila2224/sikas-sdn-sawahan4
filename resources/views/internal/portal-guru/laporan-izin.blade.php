@extends('layouts.internal')

@section('title', 'Laporan & Izin')

@section('content')
@include('internal.portal-guru._tabs')

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

@if($bisaApprove)
  <div class="page-header">
    <div class="ph-row"><div><h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:bar-chart-3" style="color:var(--primary)"></iconify-icon> Laporan & Monitoring Guru</h1><p>{{ now()->translatedFormat('l, d F Y') }}</p></div></div>
  </div>

  <div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card"><div class="sc-icon" style="background:#e8f8f0;color:#16a34a"><iconify-icon icon="lucide:check-circle-2"></iconify-icon></div><div><div class="sc-val">{{ $kehadiranHariIni->where('status','Hadir')->count() }}</div><div class="sc-lbl">Guru Hadir dari {{ $daftarGuru->count() }} guru</div></div></div>
    <div class="stat-card"><div class="sc-icon" style="background:#fef3e2;color:#d97706"><iconify-icon icon="lucide:file-edit"></iconify-icon></div><div><div class="sc-val">{{ $izinPending->count() }}</div><div class="sc-lbl">Dokumen Izin Masuk (menunggu)</div></div></div>
    <div class="stat-card"><div class="sc-icon" style="background:#fde8e8;color:#dc2626"><iconify-icon icon="lucide:alert-triangle"></iconify-icon></div><div><div class="sc-val">{{ $daftarGuru->count() - $kehadiranHariIni->count() }}</div><div class="sc-lbl">Guru Tidak Hadir (tanpa keterangan)</div></div></div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="card">
      <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-list" style="color:var(--primary)"></iconify-icon> Kehadiran Guru Hari Ini</h3></div>
      <table class="mini-table">
        <thead><tr><th>Nama Guru</th><th>Jabatan</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($daftarGuru as $g)
            @php $k = $kehadiranHariIni->get($g->id) @endphp
            <tr>
              <td>{{ $g->nama_lengkap }}</td>
              <td>{{ $g->jabatan }}</td>
              <td>
                @if($k)
                  <span class="pill" style="background:{{ ['Hadir'=>'#e8f8f0','Izin'=>'#fef3e2','Sakit'=>'#e6f1fb','Alpa'=>'#fde8e8'][$k->status] }}">{{ $k->status }}</span>
                @else
                  <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Belum Presensi</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="3" style="text-align:center;color:var(--text-muted)">Belum ada data guru.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card">
      <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
        <h3 style="margin:0;display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:bar-chart-3" style="color:var(--primary)"></iconify-icon> Rekap Kehadiran {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}</h3>
        <form method="GET" action="{{ route('portal.guru.laporan-izin') }}" style="display:flex;gap:6px;align-items:center">
          <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
          <select name="bulan" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;font-weight:600;background:#fff">
            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $idx => $namaBln)
              <option value="{{ $idx + 1 }}" {{ $bulan == ($idx + 1) ? 'selected' : '' }}>{{ $namaBln }}</option>
            @endforeach
          </select>
          <select name="tahun" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;font-weight:600;background:#fff">
            @for($th = now()->year; $th >= 2000; $th--)
              <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>{{ $th }}</option>
            @endfor
          </select>
        </form>
      </div>
      <table class="mini-table">
        <thead><tr><th>Nama Guru</th><th>Hadir</th><th>Izin</th><th>Alpa</th><th>%</th></tr></thead>
        <tbody>
          @forelse($rekapGuru as $r)
            <tr>
              <td>{{ $r->guru->nama_lengkap }}</td>
              <td>{{ $r->hadir }}</td>
              <td>{{ $r->izin }}</td>
              <td>{{ $r->alpa }}</td>
              <td><span class="pill" style="background:{{ $r->persen >= 90 ? '#e8f8f0' : '#fef3e2' }};color:{{ $r->persen >= 90 ? '#1a7a4a' : '#8a5a00' }}">{{ $r->persen }}%</span></td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:file-edit" style="color:var(--primary)"></iconify-icon> Surat Izin Masuk <span class="pill" style="background:var(--primary-light);color:var(--primary)">{{ $izinPending->count() }} dokumen</span></h3></div>
    @forelse($izinPending as $i)
      <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:10px">
        <div>
          <div style="font-weight:700;font-size:13px">{{ $i->guru->nama_lengkap }}</div>
          <small style="color:var(--text-muted)">{{ $i->guru->jabatan }} · {{ $i->tgl_mulai->translatedFormat('d M Y') }} · {{ $i->jenis_izin }} — {{ \Illuminate\Support\Str::limit($i->alasan, 60) }}</small>
        </div>
        <div style="display:flex;gap:6px">
          @if($i->file_pendukung)
            <a href="{{ route('portal.izin-guru.download', $i->id) }}" style="background:#eee;color:var(--text-main);border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:paperclip"></iconify-icon> Download Surat</a>
          @endif
          <form method="POST" action="{{ route('portal.izin-guru.setujui', $i->id) }}" style="display:inline">
            @csrf @method('PATCH')
            <button type="submit" style="background:#27ae60;color:#fff;border:none;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check"></iconify-icon> Setujui</button>
          </form>
          <button type="button" onclick="document.getElementById('tolakIzin{{ $i->id }}').style.display='block'" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:x"></iconify-icon> Tolak</button>
        </div>
        <div id="tolakIzin{{ $i->id }}" style="display:none;width:100%;background:#fde8e8;border-radius:8px;padding:10px;margin-top:6px">
          <form method="POST" action="{{ route('portal.izin-guru.tolak', $i->id) }}">
            @csrf @method('PATCH')
            <textarea name="catatan_approval" placeholder="Alasan penolakan..." required rows="2" style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px;font-size:12px;margin-bottom:6px"></textarea>
            <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:5px 14px;font-size:11px;cursor:pointer">Kirim Penolakan</button>
          </form>
        </div>
      </div>
    @empty
      <p style="color:var(--text-muted);text-align:center;padding:20px">Tidak ada pengajuan izin yang menunggu.</p>
    @endforelse
  </div>

@else
  <div class="page-header">
    <div class="ph-row"><div><h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:bar-chart-3" style="color:var(--primary)"></iconify-icon> Riwayat Izin Saya</h1><p>Ajukan izin lewat tab Kehadiran → "Lapor Tidak Masuk"</p></div></div>
  </div>

  <div class="card">
    <table class="mini-table">
      <thead><tr><th>Jenis</th><th>Tanggal</th><th>Alasan</th><th>Status</th></tr></thead>
      <tbody>
        @forelse($izinSaya as $i)
          <tr>
            <td>{{ $i->jenis_izin }}</td>
            <td>{{ $i->tgl_mulai->translatedFormat('d M Y') }} - {{ $i->tgl_selesai->translatedFormat('d M Y') }}</td>
            <td>{{ \Illuminate\Support\Str::limit($i->alasan, 50) }}</td>
            <td>
              @if($i->status_approval == 'disetujui')<span class="pill" style="background:#e8f8f0;color:#1a7a4a;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check-circle-2"></iconify-icon> Disetujui</span>
              @elseif($i->status_approval == 'ditolak')<span class="pill" style="background:#fde8e8;color:#8a1a1a;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:x-circle"></iconify-icon> Ditolak</span>
              @else<span class="pill" style="background:#fef3e2;color:#8a5a00;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:clock"></iconify-icon> Menunggu</span>@endif
            </td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">Belum ada pengajuan izin.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endif
@endsection
