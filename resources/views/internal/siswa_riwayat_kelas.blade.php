@extends('layouts.internal')

@section('title', 'Riwayat Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>👥 Data Siswa</h1>
      <p>Kelola data siswa, riwayat kelas, dan proses kenaikan kelas — SDN Sawahan 4</p>
    </div>
  </div>
</div>

@include('internal._siswa_tabs')

<div class="card">
  <form method="GET" action="{{ route('portal.siswa.riwayat-kelas') }}" style="display:flex;gap:8px;margin-bottom:20px">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Cari nama atau NIS siswa..."
           style="flex:1;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <option value="">Semua Kelas</option>
      @foreach($daftarKelas as $k)
        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->tingkat }}{{ $k->rombel }}</option>
      @endforeach
    </select>
  </form>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    @forelse($siswa as $s)
      <div style="border:1px solid var(--border);border-radius:10px;padding:16px">
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:12px">
          <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:16px">🧒</div>
          <div>
            <div style="font-weight:700;font-size:14px">{{ $s->nama_lengkap }}</div>
            <small style="color:var(--text-muted)">NIS: {{ $s->nis }} · Wali: {{ optional($s->waliMurid->first())->nama_wali ?? '-' }}</small>
          </div>
        </div>

        <div style="margin-bottom:12px">
          @php
            $warnaStatus = [
              'aktif'         => ['#e8f8f0', '#1a7a4a'],
              'mutasi_masuk'  => ['#e6f1fb', '#1a5276'],
              'mutasi_keluar' => ['#fef3e2', '#8a5a00'],
              'lulus'         => ['#fde8e8', '#8a1a1a'],
              'nonaktif'      => ['#f1f1f1', '#6b7280'],
            ][$s->status] ?? ['#f1f1f1', '#6b7280'];
          @endphp
          <span class="pill" style="background:{{ $warnaStatus[0] }};color:{{ $warnaStatus[1] }}">{{ \App\Http\Controllers\Internal\SiswaController::labelStatus($s->status) }}</span>
          <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Kelas {{ $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-' }}</span>
        </div>

        <div style="position:relative;padding-left:18px;border-left:2px solid var(--border)">
          {{-- Baris kelas saat ini (kalau masih aktif di suatu kelas) --}}
          @if($s->kelas)
            <div style="position:relative;margin-bottom:14px">
              <span style="position:absolute;left:-24px;top:2px;width:10px;height:10px;border-radius:50%;background:var(--primary);border:2px solid #fff"></span>
              <div style="font-size:11px;color:var(--text-muted)">{{ optional($s->kelas->tahunAjaran)->nama }} — Sekarang</div>
              <div style="font-weight:700;font-size:13px">Kelas {{ $s->kelas->tingkat }}{{ $s->kelas->rombel }}</div>
              <div style="font-size:11px;color:var(--text-muted)">
                Wali Kelas: {{ optional($s->kelas->waliKelas)->nama_lengkap ?? '-' }} ·
                <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-size:9px">Aktif</span>
              </div>
            </div>
          @endif

          @forelse($s->riwayatKelas as $r)
            <div style="position:relative;margin-bottom:14px">
              <span style="position:absolute;left:-24px;top:2px;width:10px;height:10px;border-radius:50%;
                           background:{{ $r->status_naik == 'tinggal' ? '#e74c3c' : '#27ae60' }};border:2px solid #fff"></span>
              <div style="font-size:11px;color:var(--text-muted)">{{ optional($r->tahunAjaran)->nama }}</div>
              <div style="font-weight:700;font-size:13px">Kelas {{ $r->kelas->tingkat ?? '-' }}{{ $r->kelas->rombel ?? '' }}</div>
              <div style="font-size:11px;color:var(--text-muted)">
                Wali Kelas: {{ optional($r->kelas->waliKelas)->nama_lengkap ?? '-' }} ·
                <span class="pill" style="background:{{ $r->status_naik == 'tinggal' ? '#fde8e8' : '#e8f8f0' }};color:{{ $r->status_naik == 'tinggal' ? '#8a1a1a' : '#1a7a4a' }};font-size:9px">
                  {{ ucfirst(str_replace('_', ' ', $r->status_naik)) }}
                </span>
              </div>
            </div>
          @empty
            @unless($s->kelas)
              <div style="font-size:12px;color:var(--text-muted)">Belum ada riwayat kelas tercatat.</div>
            @endunless
          @endforelse
        </div>
      </div>
    @empty
      <p style="color:var(--text-muted);grid-column:1/-1;text-align:center">Belum ada data siswa.</p>
    @endforelse
  </div>

  <div style="margin-top:20px">{{ $siswa->links() }}</div>
</div>
@endsection
