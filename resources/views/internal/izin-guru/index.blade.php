@extends('layouts.internal')

@section('title', 'Pengajuan Izin')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>{{ $bisaApprove ? 'Tinjau Pengajuan Izin Guru' : 'Pengajuan Izin Saya' }}</h1>
      <p>{{ $bisaApprove ? 'Setujui atau tolak permohonan izin dari seluruh guru' : 'Ajukan izin dan pantau status persetujuannya' }}</p>
    </div>
    @unless($bisaApprove)
      <a href="{{ route('portal.izin-guru.create') }}" class="ph-tag" style="text-decoration:none">+ Ajukan Izin</a>
    @endunless
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;color:#d97706;"><iconify-icon icon="lucide:clock"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalMenunggu }}</div><div class="sc-lbl">Menunggu</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;color:#16a34a;"><iconify-icon icon="lucide:check-circle-2"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalDisetujui }}</div><div class="sc-lbl">Disetujui</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;color:#dc2626;"><iconify-icon icon="lucide:x-circle"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalDitolak }}</div><div class="sc-lbl">Ditolak</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-edit" style="color:var(--primary)"></iconify-icon> {{ $bisaApprove ? 'Semua Pengajuan' : 'Riwayat Pengajuan Saya' }}</h3></div>

  @if($bisaApprove)
    <form method="GET" action="{{ route('portal.izin-guru.index') }}" style="display:flex;gap:8px;margin-bottom:16px">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama guru..."
             style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
      <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Status</option>
        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
      </select>
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
    </form>
  @endif

  <table class="mini-table">
    <thead>
      <tr>
        @if($bisaApprove)<th>Guru</th>@endif
        <th>Jenis</th><th>Tanggal</th><th>Alasan</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($izin as $i)
        <tr>
          @if($bisaApprove)<td>{{ $i->guru->nama_lengkap ?? '-' }}</td>@endif
          <td>{{ $i->jenis_izin }}</td>
          <td>{{ $i->tgl_mulai->translatedFormat('d M Y') }} - {{ $i->tgl_selesai->translatedFormat('d M Y') }} <small style="color:var(--text-muted)">({{ $i->jumlahHari() }} hari)</small></td>
          <td style="max-width:220px">{{ \Illuminate\Support\Str::limit($i->alasan, 60) }}</td>
          <td>
            @if($i->status_approval == 'disetujui')
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check-circle-2"></iconify-icon> Disetujui</span>
            @elseif($i->status_approval == 'ditolak')
              <span class="pill" style="background:#fde8e8;color:#8a1a1a;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:x-circle"></iconify-icon> Ditolak</span>
              @if($i->catatan_approval)<div style="font-size:10px;color:var(--text-muted);margin-top:2px">{{ $i->catatan_approval }}</div>@endif
            @else
              <span class="pill" style="background:#fef3e2;color:#8a5a00;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:clock"></iconify-icon> Menunggu</span>
            @endif
          </td>
          <td>
            @if($i->file_pendukung)
              <a href="{{ route('portal.izin-guru.download', $i->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Berkas</a>
            @endif

            @if($bisaApprove && $i->status_approval == 'menunggu')
              <form method="POST" action="{{ route('portal.izin-guru.setujui', $i->id) }}" style="display:inline;margin-right:8px">
                @csrf @method('PATCH')
                <button type="submit" style="color:#1a7a4a;font-size:12px;background:none;border:none;cursor:pointer;padding:0">Setujui</button>
              </form>
              <button type="button" onclick="document.getElementById('tolak{{ $i->id }}').style.display='block'" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Tolak</button>
              <div id="tolak{{ $i->id }}" style="display:none;margin-top:10px;padding:10px;background:#fde8e8;border-radius:8px">
                <form method="POST" action="{{ route('portal.izin-guru.tolak', $i->id) }}">
                  @csrf @method('PATCH')
                  <textarea name="catatan_approval" placeholder="Alasan penolakan..." required rows="2" style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px;font-size:12px;margin-bottom:6px"></textarea>
                  <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:4px 12px;font-size:11px;cursor:pointer">Kirim Penolakan</button>
                </form>
              </div>
            @endif

            @if(! $bisaApprove && $i->status_approval == 'menunggu')
              <form method="POST" action="{{ route('portal.izin-guru.destroy', $i->id) }}" style="display:inline" onsubmit="return confirm('Batalkan pengajuan izin ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Batalkan</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="{{ $bisaApprove ? 6 : 5 }}" style="text-align:center;color:var(--text-muted)">Belum ada pengajuan izin.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $izin->links() }}</div>
</div>
@endsection
