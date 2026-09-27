<div class="card" style="display:flex;gap:4px;padding:4px;margin-bottom:20px;overflow-x:auto">
  @php
    $tabs = [
      ['route' => 'portal.guru.index', 'icon' => '🏠', 'label' => 'Beranda'],
      ['route' => 'portal.guru.dokumen', 'icon' => '📄', 'label' => 'Dokumen'],
      ['route' => 'portal.guru.modul-ajar', 'icon' => '📚', 'label' => 'Modul Ajar'],
      ['route' => 'portal.guru.kehadiran', 'icon' => '📅', 'label' => 'Kehadiran'],
      ['route' => 'portal.guru.laporan-izin', 'icon' => '📊', 'label' => 'Laporan & Izin'],
      ['route' => 'portal.guru.profil', 'icon' => '👤', 'label' => 'Profil'],
    ];
  @endphp
  @foreach($tabs as $tab)
    <a href="{{ route($tab['route']) }}"
       style="flex-shrink:0;padding:9px 16px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;white-space:nowrap;
              {{ request()->routeIs($tab['route']) ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)' }}">
      {{ $tab['icon'] }} {{ $tab['label'] }}
    </a>
  @endforeach
</div>
