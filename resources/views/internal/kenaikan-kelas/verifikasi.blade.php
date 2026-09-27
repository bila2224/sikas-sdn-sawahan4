@extends('layouts.internal')

@section('title', 'Verifikasi Kenaikan Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Verifikasi Data Siswa</h1>
      <p>Tahap 2 dari 4 — Tandai siswa yang tinggal kelas sesuai KKTP (default: naik kelas)</p>
    </div>
  </div>
</div>

<div style="background:#e6f1fb;color:#1a5276;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px">
  ℹ️ Siswa kelas 6 yang <strong>naik</strong> akan dinyatakan <strong>lulus</strong> dan otomatis menjadi data alumni yang tampil di halaman publik.
</div>

<form method="POST" action="{{ route('portal.kenaikan-kelas.konfirmasi') }}">
  @csrf
  <input type="hidden" name="tahun_ajaran_asal_id" value="{{ $tahunAjaranAsalId }}">
  <input type="hidden" name="tahun_ajaran_tujuan_id" value="{{ $tahunAjaranTujuanId }}">

  @forelse($kelasAsal as $kelas)
    <div class="card">
      <div class="card-header">
        <h3>{{ $kelas->tingkat }}{{ $kelas->rombel }} {{ $kelas->tingkat >= 6 ? '(Kelas Akhir)' : '' }}</h3>
        <span style="font-size:12px;color:var(--text-muted)">{{ $kelas->siswa->count() }} siswa</span>
      </div>

      @if($kelas->siswa->isEmpty())
        <div style="color:var(--text-muted);font-size:13px;padding:12px 0">Tidak ada siswa aktif di kelas ini.</div>
      @else
        <table class="mini-table">
          <thead><tr><th>NIS</th><th>Nama Siswa</th><th>Keputusan</th></tr></thead>
          <tbody>
            @foreach($kelas->siswa as $s)
              <tr>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama_lengkap }}</td>
                <td>
                  <label style="margin-right:16px;font-size:12px;color:#1a7a4a">
                    <input type="radio" name="keputusan[{{ $s->id }}]" value="naik" checked>
                    {{ $kelas->tingkat >= 6 ? 'Naik (Lulus)' : 'Naik Kelas' }}
                  </label>
                  <label style="font-size:12px;color:#8a1a1a">
                    <input type="radio" name="keputusan[{{ $s->id }}]" value="tinggal">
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

  @if($kelasAsal->isNotEmpty())
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Lanjut: Lihat Ringkasan →</button>
  @endif
</form>
@endsection
