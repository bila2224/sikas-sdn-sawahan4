<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $surat->no_surat }} - Cetak Surat</title>
    <style>
        @page { size: A4; margin: 2.5cm; }
        * { box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 13px; line-height: 1.6; color: #000; max-width: 780px; margin: 0 auto; padding: 24px; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 12px; margin-bottom: 24px; }
        .kop h2 { margin: 0; font-size: 16px; letter-spacing: .5px; }
        .kop p { margin: 2px 0 0; font-size: 11px; }
        .judul-surat { text-align: center; margin-bottom: 24px; }
        .judul-surat h3 { margin: 0; text-decoration: underline; font-size: 14px; }
        .judul-surat p { margin: 2px 0 0; font-size: 12px; }
        .isi-surat { white-space: pre-line; text-align: justify; }
        .toolbar { max-width: 780px; margin: 0 auto 16px; display: flex; gap: 10px; }
        .toolbar button, .toolbar a {
            background: #0284c7; color: #fff; border: none; border-radius: 8px;
            padding: 10px 20px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px;
            font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block;
        }
        .toolbar a.secondary { background: #eee; color: #1a2940; }
        @media print {
            .toolbar, .toolbar-note { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <button onclick="window.print()">🖨️⬇️ Unduh sebagai PDF</button>
        <a href="{{ route('portal.surat.download-word', $surat->id) }}" class="secondary" style="background:#2b579a;color:#fff">⬇️ Unduh sebagai Word (.doc)</a>
        <a href="{{ route('portal.surat.edit-isi', $surat->id) }}" class="secondary">✏️ Edit Isi Surat</a>
        <a href="{{ route('portal.surat.index') }}" class="secondary">← Kembali ke Arsip</a>
    </div>
    <p style="max-width:780px;margin:0 auto 16px;font-size:11px;color:#888" class="toolbar-note">💡 Untuk PDF: klik "Unduh sebagai PDF", lalu di kotak dialog cetak pilih tujuan <strong>"Save as PDF"</strong> / <strong>"Simpan sebagai PDF"</strong>.</p>

    <div class="kop">
        <h2>SEKOLAH DASAR NEGERI SAWAHAN 4 SURABAYA</h2>
        <p>Jl. Kedung Anyar VII/58, Kec. Sawahan, Kota Surabaya, Jawa Timur 60252 — Telp. 031-5470382</p>
        <p>Email: sdnsawahan4@gmail.com</p>
    </div>

    <div class="judul-surat">
        <h3>{{ $surat->jenis_surat }}</h3>
        <p>Nomor: {{ $surat->no_surat }}</p>
    </div>

    <div class="isi-surat">{!! $surat->isi_data['isi_final'] ?? '(Isi surat tidak ditemukan)' !!}</div>

</body>
</html>
