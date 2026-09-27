@extends('layouts.public')

@section('title', $berita->judul . ' - SDN Sawahan 4')

@section('content')
<div style="max-width:800px;margin:0 auto;padding:40px 24px">
  <a href="{{ route('berita.index') }}" style="font-size:12px;color:var(--third);text-decoration:none">← Kembali ke Berita</a>

  <span style="display:inline-block;margin-top:16px;background:var(--primary);color:var(--third);font-size:10px;font-weight:700;padding:3px 10px;border-radius:6px;text-transform:uppercase">{{ $berita->kategori }}</span>
  <h1 style="font-size:24px;font-weight:800;color:var(--text);margin:12px 0 6px">{{ $berita->judul }}</h1>
  <div style="font-size:12px;color:var(--text3);margin-bottom:20px">📅 {{ $berita->created_at->translatedFormat('d F Y') }}</div>

  @if($berita->gambar)
    <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="width:100%;border-radius:12px;margin-bottom:20px">
  @endif

  <div style="font-size:14px;color:var(--text2);line-height:1.9">
    {!! nl2br(e($berita->isi)) !!}
  </div>
</div>
@endsection
