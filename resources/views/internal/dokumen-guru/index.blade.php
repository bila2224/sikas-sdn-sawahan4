@extends('layouts.internal')

@section('title', 'Dokumen Guru')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>{{ $isAdmin ? 'Verifikasi Dokumen Guru' : 'Dokumen Saya' }}</h1>
      <p>{{ $isAdmin ? 'Tinjau dan verifikasi berkas yang diunggah seluruh guru' : 'Unggah dan pantau status verifikasi dokumen kepegawaian Anda' }}</p>
    </div>
    @unless($isAdmin)
      <a href="{{ route('portal.dokumen-guru.create') }}" class="ph-tag" style="text-decoration:none">+ Unggah Dokumen</a>
    @endunless
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;color:#d97706;"><iconify-icon icon="lucide:clock"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalMenunggu }}</div><div class="sc-lbl">Menunggu Verifikasi</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;color:#16a34a;"><iconify-icon icon="lucide:check-circle-2"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalTerverifikasi }}</div><div class="sc-lbl">Terverifikasi</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;color:#dc2626;"><iconify-icon icon="lucide:x-circle"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalDitolak }}</div><div class="sc-lbl">Ditolak</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:folder" style="color:var(--primary)"></iconify-icon> {{ $isAdmin ? 'Semua Dokumen' : 'Dokumen yang Sudah Diunggah' }}</h3></div>

  <form method="GET" action="{{ route('portal.dokumen-guru.index') }}" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    @if($isAdmin)
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama guru..."
             style="flex:1;min-width:180px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
    @endif
    <select name="jenis_dokumen" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Jenis</option>
      @foreach($daftarJenis as $j)
        <option value="{{ $j }}" {{ request('jenis_dokumen') == $j ? 'selected' : '' }}>{{ $j }}</option>
      @endforeach
    </select>
    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Status</option>
      <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
      <option value="terverifikasi" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
      <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
    </select>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
  </form>

  <table class="mini-table">
    <thead>
      <tr>
        @if($isAdmin)<th>Guru</th>@endif
        <th>Jenis Dokumen</th><th>Tahun Ajaran</th><th>Tgl Upload</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($dokumen as $d)
        <tr>
          @if($isAdmin)<td>{{ $d->guru->nama_lengkap ?? '-' }}</td>@endif
          <td>{{ $d->jenis_dokumen }}{{ $d->nama_dokumen ? ' — '.$d->nama_dokumen : '' }}</td>
          <td>{{ $d->tahunAjaran->nama ?? '-' }}</td>
          <td>{{ $d->created_at->translatedFormat('d M Y') }}</td>
          <td>
            @if($d->status_verifikasi == 'terverifikasi')
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check-circle-2"></iconify-icon> Terverifikasi</span>
            @elseif($d->status_verifikasi == 'ditolak')
              <span class="pill" style="background:#fde8e8;color:#8a1a1a;display:inline-flex;align-items:center;gap:4px" title="{{ $d->catatan_verifikasi }}"><iconify-icon icon="lucide:x-circle"></iconify-icon> Ditolak</span>
            @else
              <span class="pill" style="background:#fef3e2;color:#8a5a00;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:clock"></iconify-icon> Menunggu</span>
            @endif
            @if($d->status_verifikasi == 'ditolak' && $d->catatan_verifikasi)
              <div style="font-size:10px;color:var(--text-muted);margin-top:2px">{{ $d->catatan_verifikasi }}</div>
            @endif
          </td>
          <td>
            <a href="{{ route('portal.dokumen-guru.download', $d->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Download</a>

            @if($isAdmin && $d->status_verifikasi == 'menunggu')
              <form method="POST" action="{{ route('portal.dokumen-guru.verifikasi', $d->id) }}" style="display:inline;margin-right:8px">
                @csrf @method('PATCH')
                <button type="submit" style="color:#1a7a4a;font-size:12px;background:none;border:none;cursor:pointer;padding:0">Verifikasi</button>
              </form>
              <button type="button" onclick="document.getElementById('tolak{{ $d->id }}').style.display='block'" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Tolak</button>

              <div id="tolak{{ $d->id }}" style="display:none;margin-top:10px;padding:10px;background:#fde8e8;border-radius:8px">
                <form method="POST" action="{{ route('portal.dokumen-guru.tolak', $d->id) }}">
                  @csrf @method('PATCH')
                  <textarea name="catatan_verifikasi" placeholder="Alasan penolakan..." required rows="2" style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px;font-size:12px;margin-bottom:6px"></textarea>
                  <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:4px 12px;font-size:11px;cursor:pointer">Kirim Penolakan</button>
                </form>
              </div>
            @endif

            @if(! $isAdmin || true)
              <form method="POST" action="{{ route('portal.dokumen-guru.destroy', $d->id) }}" style="display:inline" onsubmit="return confirm('Hapus dokumen ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0;margin-left:8px">Hapus</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="{{ $isAdmin ? 6 : 5 }}" style="text-align:center;color:var(--text-muted)">Belum ada dokumen.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $dokumen->links() }}</div>
</div>
@endsection
