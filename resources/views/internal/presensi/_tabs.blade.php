<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-check" style="color:var(--primary)"></iconify-icon> Presensi Siswa</h1>
      <p>Input kehadiran harian, lihat rekap, dan export ke Excel — semua dalam satu halaman</p>
    </div>
  </div>
</div>

<div class="card" style="display:flex;gap:4px;padding:4px;margin-bottom:20px;max-width:400px">
  <a href="{{ route('portal.presensi.index') }}"
     style="flex:1;text-align:center;padding:9px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            {{ request()->routeIs('portal.presensi.index') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)' }}">
    <iconify-icon icon="lucide:clipboard-edit"></iconify-icon> Input Presensi
  </a>
  <a href="{{ route('portal.presensi.rekap') }}"
     style="flex:1;text-align:center;padding:9px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            {{ request()->routeIs('portal.presensi.rekap') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)' }}">
    <iconify-icon icon="lucide:bar-chart-3"></iconify-icon> Rekap & Export
  </a>
</div>
