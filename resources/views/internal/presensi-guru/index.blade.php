@extends('layouts.internal')

@section('title', 'Presensi Guru')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Presensi Guru</h1>
      <p>{{ $isAdmin ? 'Pantau kehadiran seluruh guru & input manual bila diperlukan' : 'Catat kehadiran harian Anda dengan validasi lokasi GPS' }}</p>
    </div>
    @if($isAdmin)
      <a href="{{ route('portal.presensi-guru.rekap') }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:bar-chart-3"></iconify-icon> Rekap Bulanan</a>
    @endif
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

@if(! $isAdmin)
  {{-- ============ TAMPILAN GURU: ABSEN MANDIRI GPS ============ --}}
  <div class="card" style="max-width:480px">
    @if($absenHariIni)
      <div style="text-align:center;padding:20px">
        <div style="font-size:40px;margin-bottom:10px;color:#16a34a;display:flex;justify-content:center"><iconify-icon icon="lucide:check-circle-2"></iconify-icon></div>
        <h3 style="margin-bottom:6px">Anda Sudah Absen Hari Ini</h3>
        <p style="color:var(--text-muted);font-size:13px">
          Jam masuk: <strong>{{ $absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '-' }}</strong> WIB
          @if($absenHariIni->jarak_meter !== null)
            · Jarak dari sekolah: <strong>{{ $absenHariIni->jarak_meter }}m</strong>
          @endif
        </p>
        <span class="pill" style="background:#e8f8f0;color:#1a7a4a;margin-top:8px;display:inline-block">{{ $absenHariIni->status }}</span>
      </div>
    @else
      <div id="absenBox" style="text-align:center;padding:20px">
        <div style="font-size:40px;margin-bottom:10px;color:var(--primary);display:flex;justify-content:center"><iconify-icon icon="lucide:map-pin"></iconify-icon></div>
        <h3 style="margin-bottom:6px">Presensi Harian</h3>
        <p style="color:var(--text-muted);font-size:13px;margin-bottom:20px">
          Presensi hanya bisa dilakukan dalam radius <strong>{{ $pengaturan->radius_meter }} meter</strong> dari sekolah.
        </p>
        <button id="btnAbsen" onclick="mulaiAbsen()" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:12px 32px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
          <iconify-icon icon="lucide:map-pin"></iconify-icon> Absen Sekarang
        </button>
        <div id="statusAbsen" style="margin-top:16px;font-size:13px"></div>
      </div>
    @endif
  </div>

  <div class="card">
    <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:calendar-days" style="color:var(--primary)"></iconify-icon> Riwayat Kehadiran Saya (30 hari terakhir)</h3></div>
    <table class="mini-table">
      <thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Status</th><th>Jarak</th><th>Keterangan</th></tr></thead>
      <tbody>
        @forelse($riwayat as $r)
          <tr>
            <td>{{ $r->tanggal->translatedFormat('d M Y') }}</td>
            <td>{{ $r->jam_masuk ? \Carbon\Carbon::parse($r->jam_masuk)->format('H:i') : '-' }}</td>
            <td>
              @php $warna = ['Hadir'=>'#1a7a4a','Izin'=>'#8a5a00','Sakit'=>'#1a5276','Alpa'=>'#8a1a1a'][$r->status] ?? '#000' @endphp
              <span class="pill" style="background:{{ $warna }}1a;color:{{ $warna }}">{{ $r->status }}</span>
            </td>
            <td>{{ $r->jarak_meter !== null ? $r->jarak_meter.'m' : '-' }}</td>
            <td>{{ $r->keterangan ?: ($r->diinput_oleh ? 'Diinput admin' : '-') }}</td>
          </tr>
        @empty
          <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada riwayat kehadiran.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <script>
  function mulaiAbsen() {
      const btn = document.getElementById('btnAbsen');
      const status = document.getElementById('statusAbsen');
      btn.disabled = true;
      status.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;color:var(--primary)"><iconify-icon icon="lucide:radio"></iconify-icon> Mengambil lokasi GPS...</span>';

      if (!navigator.geolocation) {
          status.innerHTML = '<span style="color:var(--danger)">Browser tidak mendukung GPS.</span>';
          btn.disabled = false;
          return;
      }

      navigator.geolocation.getCurrentPosition(function (pos) {
          fetch('{{ route("portal.presensi-guru.absen") }}', {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  'Accept': 'application/json',
              },
              body: JSON.stringify({
                  latitude: pos.coords.latitude,
                  longitude: pos.coords.longitude,
              }),
          })
          .then(r => r.json().then(data => ({ ok: r.ok, data })))
          .then(({ ok, data }) => {
              if (ok && data.sukses) {
                  status.innerHTML = '<span style="color:#1a7a4a;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:check-circle-2"></iconify-icon> ' + data.pesan + ' Jam ' + data.jam + ', jarak ' + data.jarak + 'm.</span>';
                  setTimeout(() => location.reload(), 1200);
              } else {
                  let pesan = data.pesan;
                  if (data.jarak !== undefined) pesan += ' (Jarak Anda: ' + data.jarak + 'm, radius diizinkan: ' + data.radius + 'm)';
                  status.innerHTML = '<span style="color:var(--danger);display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:x-circle"></iconify-icon> ' + pesan + '</span>';
                  btn.disabled = false;
              }
          })
          .catch(() => {
              status.innerHTML = '<span style="color:var(--danger)">Gagal menghubungi server. Coba lagi.</span>';
              btn.disabled = false;
          });
      }, function () {
          status.innerHTML = '<span style="color:var(--danger)">Gagal mengambil lokasi. Pastikan GPS/izin lokasi browser diaktifkan.</span>';
          btn.disabled = false;
      }, { enableHighAccuracy: true, timeout: 10000 });
  }
  </script>

@else
  {{-- ============ TAMPILAN ADMIN: REKAP HARIAN + INPUT MANUAL ============ --}}
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px">
      <form method="GET" action="{{ route('portal.presensi-guru.index') }}" style="display:flex;align-items:center;gap:8px">
        <label style="font-size:12px;font-weight:700;color:var(--text-muted)">Pilih Tanggal Presensi:</label>
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" onchange="this.form.submit()"
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600;background:#fff">
      </form>
      <div style="display:flex;gap:6px;align-items:center">
        @php
          $prevDate = $tanggal->copy()->subDay();
          $nextDate = $tanggal->copy()->addDay();
        @endphp
        @if($prevDate->year >= 2000)
          <a href="{{ route('portal.presensi-guru.index', ['tanggal' => $prevDate->format('Y-m-d')]) }}" class="ph-tag" style="text-decoration:none;font-size:11px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:chevron-left"></iconify-icon> Kemarin</a>
        @endif
        <a href="{{ route('portal.presensi-guru.index') }}" class="ph-tag" style="text-decoration:none;font-size:11px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:calendar"></iconify-icon> Hari Ini</a>
        @if($nextDate->lte(now()))
          <a href="{{ route('portal.presensi-guru.index', ['tanggal' => $nextDate->format('Y-m-d')]) }}" class="ph-tag" style="text-decoration:none;font-size:11px;display:inline-flex;align-items:center;gap:4px">Besok <iconify-icon icon="lucide:chevron-right"></iconify-icon></a>
        @endif
      </div>
    </div>

    <table class="mini-table">
      <thead><tr><th>Nama Guru</th><th>Status</th><th>Jam Masuk</th><th>Jarak</th><th>Sumber</th><th>Ubah Manual</th></tr></thead>
      <tbody>
        @forelse($daftarGuru as $g)
          @php $k = $kehadiranHariIni->get($g->id) @endphp
          <tr>
            <td>{{ $g->nama_lengkap }}</td>
            <td>
              @if($k)
                @php $warna = ['Hadir'=>'#1a7a4a','Izin'=>'#8a5a00','Sakit'=>'#1a5276','Alpa'=>'#8a1a1a'][$k->status] ?? '#000' @endphp
                <span class="pill" style="background:{{ $warna }}1a;color:{{ $warna }}">{{ $k->status }}</span>
              @else
                <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Belum Presensi</span>
              @endif
            </td>
            <td>{{ $k && $k->jam_masuk ? \Carbon\Carbon::parse($k->jam_masuk)->format('H:i') : '-' }}</td>
            <td>{{ $k && $k->jarak_meter !== null ? $k->jarak_meter.'m' : '-' }}</td>
            <td>{{ $k ? ($k->diinput_oleh ? 'Manual Admin' : 'GPS Mandiri') : '-' }}</td>
            <td>
              <form method="POST" action="{{ route('portal.presensi-guru.manual') }}" style="display:flex;gap:6px;align-items:center">
                @csrf
                <input type="hidden" name="guru_id" value="{{ $g->id }}">
                <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
                <select name="status" style="border:1px solid var(--border);border-radius:6px;padding:4px;font-size:11px">
                  <option value="Hadir" {{ $k && $k->status=='Hadir' ? 'selected' : '' }}>Hadir</option>
                  <option value="Izin" {{ $k && $k->status=='Izin' ? 'selected' : '' }}>Izin</option>
                  <option value="Sakit" {{ $k && $k->status=='Sakit' ? 'selected' : '' }}>Sakit</option>
                  <option value="Alpa" {{ $k && $k->status=='Alpa' ? 'selected' : '' }}>Alpa</option>
                </select>
                <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:6px;padding:4px 10px;font-size:11px;cursor:pointer">Set</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada data guru aktif.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endif
@endsection
