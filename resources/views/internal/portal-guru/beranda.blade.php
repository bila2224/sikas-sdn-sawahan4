@extends('layouts.internal')

@section('title', 'Portal Guru')

@section('content')
<div class="flex flex-col w-full gap-6">

  @include('internal.portal-guru._tabs')

  @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
      <span class="material-symbols-outlined text-emerald-600">check_circle</span>
      <div>{{ session('success') }}</div>
    </div>
  @endif

  <!-- Banner Presensi Mandiri -->
  <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0288d1] via-[#0077b6] to-[#01579b] p-6 sm:p-8 text-white shadow-md border border-[#0288d1]/30">
    <div class="absolute -right-10 -top-10 w-60 h-60 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div class="flex flex-col gap-2 max-w-2xl">
        <div class="flex items-center gap-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-[11px] uppercase tracking-wider font-bold">
            <span class="material-symbols-outlined text-sm">badge</span>
            Portal Terpadu Guru
          </span>
          @if($absenHariIni)
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-500/90 text-white text-[11px] font-bold">
              <span class="material-symbols-outlined text-sm">done_all</span> Sudah Presensi Hari Ini
            </span>
          @else
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-400 text-slate-900 text-[11px] font-bold">
              <span class="material-symbols-outlined text-sm">schedule</span> Belum Presensi Hari Ini
            </span>
          @endif
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight flex items-center gap-2">
          <span>Selamat {{ now()->hour < 11 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : 'Sore') }}, {{ $guru->nama_lengkap }}</span>
          <iconify-icon icon="lucide:hand" class="text-[#fde047] text-2xl sm:text-3xl"></iconify-icon>
        </h1>
        <p class="text-xs sm:text-sm text-sky-100">
          {{ now()->translatedFormat('l, d F Y') }} @if($tahunAjaranAktif) &bull; Tahun Ajaran <strong>{{ $tahunAjaranAktif->nama }} (Semester {{ $tahunAjaranAktif->semester }})</strong> @endif
        </p>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('portal.guru.kehadiran') }}" 
           class="flex items-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#0288d1] font-bold text-xs sm:text-sm shadow-md hover:bg-sky-50 transition-all hover:scale-[1.02]">
          <span class="material-symbols-outlined text-lg">location_on</span>
          <span>{{ $absenHariIni ? 'Buka Kalender Presensi' : 'Presensi Sekarang (GPS)' }}</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Banner Presensi Kelas Binaan-->
  @if($kelasWali && $statusPresensiSiswaHariIni)
    <div class="p-5 rounded-2xl {{ $statusPresensiSiswaHariIni->sudahInput ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }} border shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl {{ $statusPresensiSiswaHariIni->sudahInput ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }} flex items-center justify-center shrink-0 shadow-xs">
          <span class="material-symbols-outlined text-2xl">school</span>
        </div>
        <div>
          <div class="font-extrabold text-sm {{ $statusPresensiSiswaHariIni->sudahInput ? 'text-emerald-900' : 'text-amber-900' }}">
            Presensi Siswa Kelas {{ $kelasWali->tingkat }}{{ $kelasWali->rombel }} (Kelas Binaan Anda)
          </div>
          <div class="text-xs text-slate-600 mt-0.5">
            @if($statusPresensiSiswaHariIni->sudahInput)
              Absensi hari ini tercatat: <strong>{{ $statusPresensiSiswaHariIni->hadir }}</strong> Hadir, <strong>{{ $statusPresensiSiswaHariIni->sakit }}</strong> Sakit, <strong>{{ $statusPresensiSiswaHariIni->izin }}</strong> Izin, <strong>{{ $statusPresensiSiswaHariIni->alpa }}</strong> Alpha.
            @else
              Kehadiran {{ $statusPresensiSiswaHariIni->totalSiswa }} siswa Kelas {{ $kelasWali->tingkat }}{{ $kelasWali->rombel }} hari ini belum diinput.
            @endif
          </div>
        </div>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('portal.presensi.index', ['kelas_id' => $kelasWali->id, 'tanggal' => now()->format('Y-m-d')]) }}" 
           class="px-4 py-2 rounded-xl {{ $statusPresensiSiswaHariIni->sudahInput ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-amber-500 hover:bg-amber-600' }} text-white font-bold text-xs transition-colors shadow-xs">
          {{ $statusPresensiSiswaHariIni->sudahInput ? 'Periksa Presensi Siswa' : 'Absen Siswa Sekarang &rarr;' }}
        </a>
      </div>
    </div>
  @endif

  <!-- Alert Dokumen Wajib Belum Diunggah -->
  @php $belumUpload = collect($dokumenWajibStatus)->filter(fn($v) => !$v)->keys(); @endphp
  @if($belumUpload->isNotEmpty())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined text-rose-600 text-xl">warning</span>
        <span class="text-xs sm:text-sm text-rose-900">
          Anda belum mengunggah dokumen wajib: <strong class="text-rose-800">{{ $belumUpload->implode(', ') }}</strong>.
        </span>
      </div>
      <a href="{{ route('portal.guru.dokumen') }}" class="px-3.5 py-1.5 rounded-xl bg-rose-600 text-white font-bold text-xs hover:bg-rose-700 transition-colors text-center shrink-0">
        Unggah Berkas
      </a>
    </div>
  @endif

  <!-- Stat Cards Bento 4 Kolom -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="p-5 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-xs flex items-center justify-between hover:shadow-md transition-shadow">
      <div>
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Dokumen Diunggah</span>
        <div class="text-2xl sm:text-3xl font-extrabold text-slate-800 mt-1">{{ $totalDokumen }}</div>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-sky-50 text-[#0288d1] flex items-center justify-center border border-sky-100">
        <span class="material-symbols-outlined text-2xl">description</span>
      </div>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-xs flex items-center justify-between hover:shadow-md transition-shadow">
      <div>
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Belum Diunggah</span>
        <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $belumUpload->count() }}</div>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100">
        <span class="material-symbols-outlined text-2xl">pending_actions</span>
      </div>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-xs flex items-center justify-between hover:shadow-md transition-shadow">
      <div>
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Modul Ajar</span>
        <div class="text-2xl sm:text-3xl font-extrabold text-slate-800 mt-1">{{ $totalModulAjar }}</div>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
        <span class="material-symbols-outlined text-2xl">auto_stories</span>
      </div>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-xs flex items-center justify-between hover:shadow-md transition-shadow">
      <div>
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kehadiran Bulan Ini</span>
        <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1">
          {{ $rekapBulanIni['total'] > 0 ? round($rekapBulanIni['hadir']/$rekapBulanIni['total']*100) : 0 }}%
        </div>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
        <span class="material-symbols-outlined text-2xl">check_circle</span>
      </div>
    </div>
  </div>

  <!-- Status Dokumen & Rekap Kehadiran -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="p-6 rounded-3xl bg-white border border-[#b9ddf5]/70 shadow-xs flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
          <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-[#0288d1]">verified</span>
            Status Dokumen Wajib
          </h3>
          <a href="{{ route('portal.guru.dokumen') }}" class="text-xs font-bold text-[#0288d1] hover:underline flex items-center gap-1">
            <span>Kelola Dokumen</span>
            <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
        </div>
        <div class="space-y-4">
          @foreach($dokumenWajibStatus as $jenis => $sudah)
            <div class="p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/60">
              <div class="flex justify-between items-center text-xs font-semibold mb-2">
                <span class="text-slate-800 font-bold">{{ $jenis }}</span>
                <span class="inline-flex items-center gap-1 {{ $sudah ? 'text-emerald-700 bg-emerald-100/70' : 'text-amber-800 bg-amber-100/70' }} px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                  @if($sudah)
                    <span>Sudah Terunggah</span>
                    <iconify-icon icon="lucide:check" class="text-xs"></iconify-icon>
                  @else
                    <span>Belum Terunggah</span>
                  @endif
                </span>
              </div>
              <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full {{ $sudah ? 'bg-emerald-500 w-full' : 'bg-transparent w-0' }} transition-all duration-300"></div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="p-6 rounded-3xl bg-white border border-[#b9ddf5]/70 shadow-xs flex flex-col justify-between gap-6">
      <div>
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
          <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-[#0288d1]">analytics</span>
            Rekap Kehadiran Bulan Ini
          </h3>
          <a href="{{ route('portal.guru.kehadiran') }}" class="text-xs font-bold text-[#0288d1] hover:underline flex items-center gap-1">
            <span>Buka Kalender</span>
            <span class="material-symbols-outlined text-sm">calendar_month</span>
          </a>
        </div>
        <div class="grid grid-cols-3 gap-3 mb-6">
          <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-100 text-center">
            <div class="text-2xl font-extrabold text-emerald-700">{{ $rekapBulanIni['hadir'] }}</div>
            <div class="text-xs font-bold text-emerald-600 mt-0.5">Hadir</div>
          </div>
          <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-100 text-center">
            <div class="text-2xl font-extrabold text-amber-700">{{ $rekapBulanIni['izin'] }}</div>
            <div class="text-xs font-bold text-amber-600 mt-0.5">Izin/Sakit</div>
          </div>
          <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-100 text-center">
            <div class="text-2xl font-extrabold text-rose-700">{{ $rekapBulanIni['alpa'] }}</div>
            <div class="text-xs font-bold text-rose-600 mt-0.5">Alpha</div>
          </div>
        </div>
        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Akses Cepat Pengajar</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <a href="{{ route('portal.guru.kehadiran') }}" class="flex items-center gap-3 p-3 rounded-xl bg-sky-50 text-[#0288d1] font-bold text-xs hover:bg-sky-100 transition-colors border border-sky-100">
            <span class="material-symbols-outlined text-lg">my_location</span>
            <span>Presensi GPS Mandiri</span>
          </a>
          <a href="{{ route('portal.guru.modul-ajar') }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 text-slate-700 font-bold text-xs hover:bg-slate-100 transition-colors border border-slate-200">
            <span class="material-symbols-outlined text-lg">upload_file</span>
            <span>Unggah Modul Ajar</span>
          </a>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection