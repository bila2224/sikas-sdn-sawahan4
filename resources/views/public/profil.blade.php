@extends('layouts.public')

@section('title', 'Profil Sekolah - SDN Sawahan 4 Surabaya')

@section('content')
<div style="max-width:1200px;margin:0 auto;padding:40px 24px">
  <div style="font-size:22px;font-weight:800;color:var(--text);margin-bottom:24px">Profil SDN Sawahan 4</div>

  <p style="font-size:13px;color:var(--text2);line-height:1.9;margin-bottom:24px">
    {{ $profil->isi ?? 'SD Negeri Sawahan 4 merupakan sekolah dasar negeri yang berlokasi di Kecamatan Sawahan, Kota Surabaya. Berdiri sejak tahun 1970, sekolah ini telah mendidik ribuan siswa dengan tenaga pengajar profesional dan berhasil meraih Akreditasi A.' }}
  </p>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div style="background:#fff;border-radius:12px;border:1px solid var(--gray2);padding:28px 24px;text-align:center">
      <div style="font-size:15px;font-weight:700;margin-bottom:10px">Visi</div>
      <div style="width:40px;height:2px;background:var(--third);margin:0 auto 12px"></div>
      <p style="font-size:12px;color:var(--text2);line-height:1.8;text-transform:uppercase">{{ $visi }}</p>
    </div>
    <div style="background:#fff;border-radius:12px;border:1px solid var(--gray2);padding:28px 24px">
      <div style="font-size:15px;font-weight:700;margin-bottom:10px;text-align:center">Misi</div>
      <div style="width:40px;height:2px;background:var(--third);margin:0 auto 12px"></div>
      <ol style="padding-left:18px;font-size:11px;color:var(--text2);line-height:2;text-transform:uppercase">
        @foreach($misi as $poin)
          <li>{{ $poin }}</li>
        @endforeach
      </ol>
    </div>
  </div>
</div>
@endsection
