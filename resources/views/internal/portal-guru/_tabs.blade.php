<div class="flex items-center gap-2 p-1.5 bg-white border border-[#b9ddf5]/70 rounded-2xl shadow-xs overflow-x-auto mb-6">
  @php
    $isSecurity = auth()->user()->hasRole('Security');

    $tabs = [
      ['route' => 'portal.guru.index', 'icon' => 'lucide:home', 'label' => 'Beranda Guru'],
      ['route' => 'portal.guru.dokumen', 'icon' => 'lucide:file-text', 'label' => 'Dokumen Kepegawaian'],
      ...($isSecurity ? [] : [
      ['route' => 'portal.guru.modul-ajar', 'icon' => 'lucide:book-open', 'label' => 'Modul Ajar'],
      ]),
      ['route' => 'portal.guru.kehadiran', 'icon' => 'lucide:calendar-check', 'label' => 'Kehadiran & Laporan Izin'],
    ];
  @endphp
  @foreach($tabs as $tab)
    @php 
      $isActive = request()->routeIs($tab['route']) || ($tab['route'] === 'portal.guru.kehadiran' && request()->routeIs('portal.guru.laporan-izin')); 
    @endphp
    <a href="{{ route($tab['route']) }}"
       class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm whitespace-nowrap transition-all {{ $isActive ? 'bg-[#0288d1] text-white shadow-sm' : 'text-slate-600 hover:text-[#0288d1] hover:bg-sky-50' }}">
      <iconify-icon icon="{{ $tab['icon'] }}" class="text-lg"></iconify-icon>
      <span>{{ $tab['label'] }}</span>
    </a>
  @endforeach
</div>