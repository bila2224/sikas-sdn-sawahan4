<div class="card" style="display:flex;gap:8px;padding:8px;margin-bottom:20px;flex-wrap:wrap">
  <a href="{{ route('portal.siswa.index') }}"
     style="flex:1;min-width:130px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            {{ request()->routeIs('portal.siswa.index', 'portal.siswa.show') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff' }}">
    <iconify-icon icon="lucide:users" class="text-lg"></iconify-icon>
    <span>Daftar Siswa</span>
  </a>
  <a href="{{ route('portal.siswa.create') }}"
     style="flex:1;min-width:140px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            {{ request()->routeIs('portal.siswa.create', 'portal.siswa.edit') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff' }}">
    <iconify-icon icon="lucide:user-plus" class="text-lg"></iconify-icon>
    <span>Tambah Siswa</span>
  </a>
  <a href="{{ route('portal.siswa.import.form') }}"
     style="flex:1;min-width:130px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            {{ request()->routeIs('portal.siswa.import.*') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff' }}">
    <iconify-icon icon="lucide:file-up" class="text-lg"></iconify-icon>
    <span>Import</span>
  </a>
  <a href="{{ route('portal.kenaikan-kelas.start') }}"
     style="flex:1;min-width:150px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            {{ request()->routeIs('portal.kenaikan-kelas.*') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff' }}">
    <iconify-icon icon="lucide:graduation-cap" class="text-lg"></iconify-icon>
    <span>Kenaikan Kelas</span>
  </a>
</div>
