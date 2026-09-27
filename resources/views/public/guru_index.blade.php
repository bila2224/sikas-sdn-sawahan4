@extends('layouts.public')

@section('title', 'Guru & Tenaga Kependidikan - SDN Sawahan 4')

@section('content')
<div style="background:var(--secondary);padding:40px 24px;text-align:center;margin-bottom:32px">
  <div style="color:#fff;font-size:24px;font-weight:800;margin-bottom:8px">Guru & Tenaga Kependidikan</div>
  <div style="color:rgba(255,255,255,.7);font-size:13px">Direktori Status Kepegawaian SDN Sawahan 4</div>
</div>

<div style="max-width:1200px;margin:0 auto;padding:0 24px 40px">

  <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
    @php $statusAktif = request('status', '') @endphp
    <a href="{{ route('guru.index', array_filter(['q' => request('q')])) }}"
       style="padding:8px 20px;border-radius:20px;font-size:12px;font-weight:700;text-decoration:none;{{ $statusAktif === '' ? 'background:var(--secondary);color:#fff' : 'background:#fff;color:var(--text2);border:1px solid var(--gray2)' }}">Semua</a>
    @foreach(['PNS','PPPK','PPPK PW','GTT','PTT'] as $st)
      <a href="{{ route('guru.index', array_filter(['q' => request('q'), 'status' => $st])) }}"
         style="padding:8px 20px;border-radius:20px;font-size:12px;font-weight:700;text-decoration:none;{{ $statusAktif === $st ? 'background:var(--secondary);color:#fff' : 'background:#fff;color:var(--text2);border:1px solid var(--gray2)' }}">{{ $st }}</a>
    @endforeach
  </div>

  <form method="GET" action="{{ route('guru.index') }}" style="display:flex;gap:8px;margin-bottom:24px">
    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIP..."
           style="flex:1;border:1.5px solid var(--gray2);border-radius:8px;padding:10px 14px;font-family:inherit;font-size:13px;outline:none">
    <button type="submit" style="background:var(--secondary);color:#fff;border:none;border-radius:8px;padding:10px 22px;font-size:12px;font-weight:600;cursor:pointer">🔍 Cari</button>
  </form>

  <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px">
    @forelse($guru as $g)
      <div style="border-radius:12px;overflow:hidden;border:1px solid var(--gray2)">
        <div style="background:linear-gradient(135deg,var(--sec-lt),var(--sec-mid));height:90px;display:flex;align-items:center;justify-content:center">
          @if($g->foto)
            <img src="{{ asset('storage/' . $g->foto) }}" style="width:56px;height:56px;border-radius:50%;object-fit:cover">
          @else
            <span style="font-size:28px;font-weight:800;color:var(--secondary)">{{ strtoupper(substr($g->nama_lengkap,0,1)) }}</span>
          @endif
        </div>
        <div style="background:var(--secondary);color:#fff;padding:14px 10px;text-align:center">
          <div style="font-size:12px;font-weight:700;margin-bottom:4px">{{ $g->nama_lengkap }}</div>
          <div style="font-size:10px;opacity:.65;margin-bottom:8px">NIP. {{ $g->nip ?: '—' }}</div>
          <span style="background:rgba(255,255,255,.15);font-size:9px;font-weight:700;padding:3px 10px;border-radius:10px;letter-spacing:.5px">{{ $g->status_kepegawaian ?: '-' }}</span>
        </div>
      </div>
    @empty
      <p style="color:var(--text3);grid-column:1/-1;text-align:center">Tidak ada data guru yang cocok.</p>
    @endforelse
  </div>

  <div style="margin-top:28px">{{ $guru->links() }}</div>
</div>
@endsection
