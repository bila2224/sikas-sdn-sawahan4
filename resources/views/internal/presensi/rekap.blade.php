@extends('layouts.internal')

@section('title', 'Rekap Presensi')

@section('content')
@include('internal.presensi._tabs')

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <p style="font-size:12px;color:var(--text-muted);margin:0">Ringkasan kehadiran per kelas — pilih tanggal untuk melihat rekap hari tersebut</p>
    <div style="display:flex;gap:8px;align-items:center">
      <form method="GET" action="{{ route('portal.presensi.rekap') }}">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" onchange="this.form.submit()"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
      </form>
      <a href="{{ route('portal.presensi.rekap') }}" class="ph-tag" style="text-decoration:none">📅 Hari Ini</a>
      <button type="button" onclick="document.getElementById('modalExport').style.display='flex'" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:9px 16px;font-size:12px;font-weight:700;cursor:pointer">⬇️ Export Excel</button>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
  @foreach($ringkasanKelas as $r)
    <div class="card" style="margin-bottom:0">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <strong>Kelas {{ $r->kelas->tingkat }}{{ $r->kelas->rombel }}</strong>
        @if($r->sudahInput)
          <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Sudah diinput</span>
        @else
          <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Belum diinput</span>
        @endif
      </div>

      @if($r->sudahInput)
        <div style="display:flex;gap:14px;font-size:12px;color:var(--text-muted);margin-bottom:10px">
          <span>🟢 {{ $r->hadir }}</span>
          <span>🟠 {{ $r->sakit }}</span>
          <span>🔵 {{ $r->izin }}</span>
          <span>🔴 {{ $r->alpa }}</span>
        </div>
      @else
        <p style="font-size:12px;color:var(--text-muted);margin-bottom:10px">
          📩 Absensi tanggal {{ $tanggal->translatedFormat('d M Y') }} belum diinput guru kelas {{ $r->kelas->tingkat }}{{ $r->kelas->rombel }}.
        </p>
      @endif

      <a href="{{ route('portal.presensi.index', ['kelas_id' => $r->kelas->id, 'tanggal' => $tanggal->format('Y-m-d')]) }}"
         style="display:inline-block;background:{{ $r->sudahInput ? '#eee' : 'var(--primary)' }};color:{{ $r->sudahInput ? 'var(--text-main)' : '#fff' }};border-radius:8px;padding:7px 16px;font-size:12px;font-weight:600;text-decoration:none">
        {{ $r->sudahInput ? '✏️ Lihat/Ubah' : '📝 Input Sekarang' }}
      </a>
    </div>
  @endforeach
</div>

{{-- ===================== MODAL EXPORT ===================== --}}
<div id="modalExport" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.55);z-index:999;align-items:center;justify-content:center;padding:20px">
  <div style="background:#fff;border-radius:14px;max-width:460px;width:100%;padding:28px;position:relative">
    <button type="button" onclick="document.getElementById('modalExport').style.display='none'"
            style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:16px;cursor:pointer;color:var(--text-muted)">✕</button>

    <div style="font-size:16px;font-weight:800;margin-bottom:4px">⬇️ Export Rekap Absensi</div>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:20px">Pilih periode bulan dan cakupan data yang ingin diexport ke Excel</p>

    <form method="GET" action="{{ route('portal.presensi.export') }}">
      <label style="font-size:12px;font-weight:700;display:block;margin-bottom:8px">📅 Periode Rekap</label>
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
        <input type="month" name="bulan_awal" value="{{ now()->startOfYear()->format('Y-m') }}" required style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px">
        <span style="font-size:12px;color:var(--text-muted)">s/d</span>
        <input type="month" name="bulan_akhir" value="{{ now()->format('Y-m') }}" required style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px">
      </div>
      <small style="color:var(--text-muted);display:block;margin-bottom:18px">Rekap dijumlahkan dari seluruh tanggal yang sudah diinput dalam rentang bulan ini.</small>

      <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:16px">
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="cakupan" value="satu_kelas" checked onchange="toggleCakupan()"> Satu kelas tertentu
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="cakupan" value="satu_tingkat" onchange="toggleCakupan()"> Satu tingkat kelas (cth: semua Kelas 1)
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="cakupan" value="semua_kelas" onchange="toggleCakupan()"> Seluruh kelas (1A–6F)
        </label>
      </div>

      <div id="wrapPilihKelas" style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Kelas</label>
        <select name="kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
          @foreach($daftarKelas as $k)
            <option value="{{ $k->id }}">Kelas {{ $k->tingkat }}{{ $k->rombel }}</option>
          @endforeach
        </select>
      </div>

      <div id="wrapPilihTingkat" style="display:none;margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Tingkat</label>
        <select name="tingkat" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
          @foreach(range(1,6) as $t)
            <option value="{{ $t }}">Kelas {{ $t }} (semua rombel)</option>
          @endforeach
        </select>
      </div>

      <label style="display:flex;align-items:center;gap:8px;font-size:12px;margin-bottom:20px">
        <input type="checkbox" name="rekap_per_siswa" value="1" checked> Sertakan rekap per siswa (Hadir/Alpha/Sakit/Izin selama periode)
      </label>

      <div style="display:flex;justify-content:flex-end;gap:10px">
        <button type="button" onclick="document.getElementById('modalExport').style.display='none'" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Batal</button>
        <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">⬇️ Download Excel</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleCakupan() {
    const cakupan = document.querySelector('input[name="cakupan"]:checked').value;
    document.getElementById('wrapPilihKelas').style.display = cakupan === 'satu_kelas' ? 'block' : 'none';
    document.getElementById('wrapPilihTingkat').style.display = cakupan === 'satu_tingkat' ? 'block' : 'none';
}
</script>
@endsection
