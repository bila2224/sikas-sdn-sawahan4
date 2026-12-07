@extends('layouts.internal')

@section('title', 'Rekap Presensi Guru')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Rekap Presensi Guru</h1>
      <p>Ringkasan kehadiran seluruh guru per bulan</p>
    </div>
    <a href="{{ route('portal.presensi-guru.index') }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:map-pin"></iconify-icon> Presensi Harian</a>
  </div>
</div>

<div class="card">
  <form method="GET" action="{{ route('portal.presensi-guru.rekap') }}" style="display:flex;gap:8px;margin-bottom:16px">
    <select name="bulan" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
      @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $namaBulan)
        <option value="{{ $i+1 }}" {{ $bulan == $i+1 ? 'selected' : '' }}>{{ $namaBulan }}</option>
      @endforeach
    </select>
    <select name="tahun" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
      @for($th = now()->year; $th >= 2000; $th--)
        <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>{{ $th }}</option>
      @endfor
    </select>
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama Guru</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpa</th></tr></thead>
    <tbody>
      @forelse($rekap as $r)
        <tr>
          <td>{{ $r->guru->nama_lengkap }}</td>
          <td><span class="pill" style="background:#e8f8f0;color:#1a7a4a">{{ $r->hadir }}</span></td>
          <td><span class="pill pill-amber">{{ $r->izin }}</span></td>
          <td><span class="pill" style="background:#e6f1fb;color:#1a5276">{{ $r->sakit }}</span></td>
          <td><span class="pill pill-red">{{ $r->alpa }}</span></td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
