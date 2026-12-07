@extends('layouts.internal')

@section('title', 'Verifikasi Kenaikan Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--primary);margin-bottom:4px">
        PROSES KENAIKAN KELAS &bull; TAHAP 2 DARI 4
      </div>
      <h1>Verifikasi Data Siswa</h1>
      <p>
        Dari <strong>{{ $tahunAjaranAsal->nama }} ({{ $tahunAjaranAsal->semester }})</strong>
        ke <strong>{{ $tahunAjaranTujuan->nama }} ({{ $tahunAjaranTujuan->semester }})</strong>
        &mdash; Tandai siswa yang tinggal kelas sesuai KKTP (default: naik kelas).
      </p>
    </div>
  </div>
</div>

<div style="background:#e0f2fe;color:#0369a1;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #bae6fd">
  <iconify-icon icon="lucide:info" class="text-sky-700 text-lg"></iconify-icon>
  <span>Siswa kelas 6 yang <strong>naik</strong> akan otomatis dinyatakan <strong>lulus</strong> dan tercatat sebagai data alumni yang tampil di halaman publik.</span>
</div>

<form method="POST" action="{{ route('portal.kenaikan-kelas.konfirmasi') }}">
  @csrf
  <input type="hidden" name="tahun_ajaran_asal_id" value="{{ $tahunAjaranAsalId }}">
  <input type="hidden" name="tahun_ajaran_tujuan_id" value="{{ $tahunAjaranTujuanId }}">

  @forelse($kelasAsal as $kelas)
    <div class="card" style="margin-bottom:16px">
      <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 style="margin:0;font-size:15px;font-weight:700">
          Kelas {{ $kelas->tingkat }}{{ $kelas->rombel }} {{ $kelas->tingkat >= 6 ? '(Tingkat Akhir)' : '' }}
        </h3>
        <span style="font-size:12px;color:var(--text-muted);font-weight:600">{{ $kelas->siswa->count() }} siswa</span>
      </div>

      @if($kelas->siswa->isEmpty())
        <div style="color:var(--text-muted);font-size:13px;padding:12px 0">Tidak ada siswa aktif di kelas ini.</div>
      @else
        <table class="mini-table" style="width:100%;margin-top:8px">
          <thead>
            <tr>
              <th style="width:120px">NIS</th>
              <th>Nama Siswa</th>
              <th style="width:260px">Keputusan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($kelas->siswa as $s)
              @php
                $pilihan = old("keputusan.{$s->id}", $keputusanLama[$s->id] ?? 'naik');
              @endphp
              <tr>
                <td style="font-family:monospace">{{ $s->nis }}</td>
                <td style="font-weight:600">{{ $s->nama_lengkap }}</td>
                <td>
                  <label style="margin-right:16px;font-size:12px;color:#15803d;font-weight:600;cursor:pointer">
                    <input type="radio" name="keputusan[{{ $s->id }}]" value="naik" {{ $pilihan === 'naik' ? 'checked' : '' }}>
                    {{ $kelas->tingkat >= 6 ? 'Naik (Lulus)' : 'Naik Kelas' }}
                  </label>
                  <label style="font-size:12px;color:#b91c1c;font-weight:600;cursor:pointer">
                    <input type="radio" name="keputusan[{{ $s->id }}]" value="tinggal" {{ $pilihan === 'tinggal' ? 'checked' : '' }}>
                    Tinggal Kelas
                  </label>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  @empty
    <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
      Tidak ada kelas dengan siswa aktif pada tahun ajaran ini.
    </div>
  @endforelse

  <div style="display:flex;align-items:center;gap:12px;margin-top:20px;padding-bottom:30px">
    <a href="{{ route('portal.kenaikan-kelas.start') }}" 
       style="background:#f1f5f9;color:var(--text-main);border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;border:1px solid #e2e8f0">
      <iconify-icon icon="lucide:arrow-left" class="text-base"></iconify-icon>
      Kembali ke Pemilihan Tahun
    </a>

    @if($kelasAsal->isNotEmpty())
      <button type="submit" 
              style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
        Lanjut: Lihat Ringkasan
        <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
      </button>
    @endif
  </div>
</form>
@endsection
