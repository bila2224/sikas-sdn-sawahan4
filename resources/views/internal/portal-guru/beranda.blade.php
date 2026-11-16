@extends('layouts.internal')

@section('title', 'Portal Guru')

@section('content')
@include('internal.portal-guru._tabs')

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Selamat {{ now()->hour < 11 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : 'Sore') }}, {{ $guru->nama_lengkap }} 👋</h1>
      <p>{{ now()->translatedFormat('l, d F Y') }} @if($tahunAjaranAktif) — Tahun Ajaran {{ $tahunAjaranAktif->nama }} Semester {{ $tahunAjaranAktif->semester }} @endif</p>
    </div>
  </div>
</div>

<div class="card" style="background:var(--primary-deep);color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div style="display:flex;align-items:center;gap:14px">
    <div style="font-size:28px">📍</div>
    <div>
      <div style="font-weight:700">Presensi Mandiri Guru (GPS)</div>
      <span class="pill" style="background:rgba(255,255,255,.15);color:#fff">{{ $absenHariIni ? '✅ Sudah Presensi' : '⚠️ Belum Presensi Hari Ini' }}</span>
    </div>
  </div>
  <a href="{{ route('portal.guru.kehadiran') }}" style="background:#fff;color:var(--primary-deep);border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;text-decoration:none">📍 Presensi Sekarang</a>
</div>

{{-- BANNER PRESENSI SISWA KELAS BINAAN --}}
@if($kelasWali && $statusPresensiSiswaHariIni)
  <div class="card" style="background:{{ $statusPresensiSiswaHariIni->sudahInput ? '#f0faf4' : '#fff9e6' }};border:1px solid {{ $statusPresensiSiswaHariIni->sudahInput ? '#a3d9b8' : '#f0d078' }};display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;border-radius:12px">
    <div style="display:flex;align-items:center;gap:14px">
      <div style="font-size:28px">🏫</div>
      <div>
        <div style="font-weight:800;font-size:14px;color:{{ $statusPresensiSiswaHariIni->sudahInput ? '#1a7a4a' : '#8a6d00' }}">
          Presensi Siswa Kelas {{ $kelasWali->tingkat }}{{ $kelasWali->rombel }} (Kelas Binaan Anda)
        </div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">
          @if($statusPresensiSiswaHariIni->sudahInput)
            ✅ Absensi hari ini telah tercatat: 
            <strong>{{ $statusPresensiSiswaHariIni->hadir }}</strong> Hadir, 
            <strong>{{ $statusPresensiSiswaHariIni->sakit }}</strong> Sakit, 
            <strong>{{ $statusPresensiSiswaHariIni->izin }}</strong> Izin, 
            <strong>{{ $statusPresensiSiswaHariIni->alpa }}</strong> Alpha.
          @else
            ⚠️ <strong>Perhatian:</strong> Kehadiran {{ $statusPresensiSiswaHariIni->totalSiswa }} siswa Kelas {{ $kelasWali->tingkat }}{{ $kelasWali->rombel }} hari ini belum diinput.
          @endif
        </div>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="{{ route('portal.siswa.create', ['kelas_id' => $kelasWali->id]) }}" 
         style="background:#fff;color:var(--primary);border:1px solid #b9ddf5;border-radius:8px;padding:10px 14px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
        <span>➕</span> Tambah 1 Siswa
      </a>
      <a href="{{ route('portal.siswa.import.form', ['kelas_id' => $kelasWali->id]) }}" 
         style="background:#fff;color:#0b4d8c;border:1px solid #b9ddf5;border-radius:8px;padding:10px 14px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
        <span>📥</span> Import 30–40 Siswa (CSV)
      </a>
      <a href="{{ route('portal.presensi.index', ['kelas_id' => $kelasWali->id, 'tanggal' => now()->format('Y-m-d')]) }}" 
         style="background:{{ $statusPresensiSiswaHariIni->sudahInput ? '#1a7a4a' : '#e67e22' }};color:#fff;border-radius:8px;padding:10px 18px;font-size:12px;font-weight:800;text-decoration:none;box-shadow:0 2px 6px rgba(0,0,0,0.15);display:inline-flex;align-items:center">
        {{ $statusPresensiSiswaHariIni->sudahInput ? '✏️ Periksa Presensi' : '📝 Absen Siswa Sekarang →' }}
      </a>
    </div>
  </div>
@endif

@php $belumUpload = collect($dokumenWajibStatus)->filter(fn($v) => !$v)->keys(); @endphp
@if($belumUpload->isNotEmpty())
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <div style="color:#8a1a1a;font-size:13px">
      ⚠️ Anda belum mengupload <strong>{{ $belumUpload->implode(', ') }}</strong>. Segera lengkapi sebelum batas waktu.
    </div>
    <a href="{{ route('portal.guru.dokumen') }}" style="background:var(--primary-deep);color:#fff;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:700;text-decoration:none">Upload Sekarang</a>
  </div>
@endif

<div class="stats-grid">
  <div class="stat-card"><div class="sc-icon" style="background:#e6f1fb">📄</div><div><div class="sc-val">{{ $totalDokumen }}</div><div class="sc-lbl">Dokumen Diupload</div></div></div>
  <div class="stat-card"><div class="sc-icon" style="background:#fde8e8">⚠️</div><div><div class="sc-val">{{ $belumUpload->count() }}</div><div class="sc-lbl">Belum Diupload</div></div></div>
  <div class="stat-card"><div class="sc-icon" style="background:#e8f8f0">📚</div><div><div class="sc-val">{{ $totalModulAjar }}</div><div class="sc-lbl">Modul Ajar</div></div></div>
  <div class="stat-card"><div class="sc-icon" style="background:#e8f8f0">✅</div><div><div class="sc-val">{{ $rekapBulanIni['total'] > 0 ? round($rekapBulanIni['hadir']/$rekapBulanIni['total']*100) : 0 }}%</div><div class="sc-lbl">Kehadiran Bulan Ini</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
  <div class="card">
    <div class="card-header"><h3>📄 Status Dokumen Wajib</h3><a href="{{ route('portal.guru.dokumen') }}" class="card-link">Upload →</a></div>
    @foreach($dokumenWajibStatus as $jenis => $sudah)
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
          <span>{{ $jenis }}</span>
          <span style="color:{{ $sudah ? '#1a7a4a' : '#8a1a1a' }};font-weight:600">{{ $sudah ? 'Sudah upload ✓' : 'Belum upload' }}</span>
        </div>
        <div style="height:4px;background:#eee;border-radius:2px"><div style="height:4px;width:{{ $sudah ? '100' : '0' }}%;background:#27ae60;border-radius:2px"></div></div>
      </div>
    @endforeach
  </div>

  <div class="card">
    <div class="card-header"><h3>📅 Rekap Kehadiran</h3></div>
    <div style="display:flex;gap:10px">
      <div style="flex:1;background:#e8f8f0;border-radius:8px;padding:14px;text-align:center"><div style="font-size:22px;font-weight:800;color:#1a7a4a">{{ $rekapBulanIni['hadir'] }}</div><small>Hadir</small></div>
      <div style="flex:1;background:#fef3e2;border-radius:8px;padding:14px;text-align:center"><div style="font-size:22px;font-weight:800;color:#8a5a00">{{ $rekapBulanIni['izin'] }}</div><small>Izin</small></div>
      <div style="flex:1;background:#fde8e8;border-radius:8px;padding:14px;text-align:center"><div style="font-size:22px;font-weight:800;color:#8a1a1a">{{ $rekapBulanIni['alpa'] }}</div><small>Alpha</small></div>
    </div>

    <div class="card-header" style="margin-top:16px"><h3>⚡ Akses Cepat</h3></div>
    <div style="display:flex;flex-direction:column;gap:8px">
      <a href="{{ route('portal.guru.kehadiran') }}" style="display:block;background:var(--primary-deep);color:#fff;border-radius:8px;padding:10px;text-align:center;text-decoration:none;font-size:13px;font-weight:600">📍 Presensi Guru (GPS)</a>
      <a href="{{ route('portal.siswa.import.form') }}" style="display:block;background:#eef4ff;color:#0b4d8c;border:1px solid #b9ddf5;border-radius:8px;padding:10px;text-align:center;text-decoration:none;font-size:13px;font-weight:700">📥 Import 30–40 Siswa (CSV/Excel)</a>
      <a href="{{ route('portal.siswa.create') }}" style="display:block;background:#f5faff;color:#0288d1;border:1px solid #b9ddf5;border-radius:8px;padding:10px;text-align:center;text-decoration:none;font-size:13px;font-weight:700">➕ Tambah Siswa Baru (Manual 1 Siswa)</a>
      <a href="{{ route('portal.presensi.index') }}" style="display:block;background:#e8f8f0;color:#1a7a4a;border:1px solid #a3d9b8;border-radius:8px;padding:10px;text-align:center;text-decoration:none;font-size:13px;font-weight:700">📋 Presensi Siswa Harian</a>
    </div>
  </div>
</div>
@endsection
