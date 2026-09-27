<div class="card" style="display:flex;gap:8px;padding:8px;margin-bottom:20px">
  <a href="{{ route('portal.siswa.index') }}"
     style="flex:1;text-align:center;padding:10px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;
            {{ request()->routeIs('portal.siswa.index') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)' }}">
    👥 Data Siswa
  </a>
  <a href="{{ route('portal.kenaikan-kelas.start') }}"
     style="flex:1;text-align:center;padding:10px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;
            {{ request()->routeIs('portal.kenaikan-kelas.*') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)' }}">
    🎓 Proses Kenaikan Kelas
  </a>
  <a href="{{ route('portal.siswa.riwayat-kelas') }}"
     style="flex:1;text-align:center;padding:10px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;
            {{ request()->routeIs('portal.siswa.riwayat-kelas') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)' }}">
    📋 Riwayat Kelas
  </a>
</div>
