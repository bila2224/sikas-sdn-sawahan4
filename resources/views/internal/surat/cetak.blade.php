<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $surat->no_surat }} — Cetak Naskah Dinas</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    @php
        $ukuranKertas = strtoupper($surat->isi_data['ukuran_kertas'] ?? 'A4');
        $pageSize = match($ukuranKertas) {
            'F4' => '215mm 330mm',
            'LETTER' => 'letter',
            'LEGAL' => 'legal',
            default => 'A4',
        };
    @endphp
    <style>
        @page {
            size: {{ $pageSize }};
            margin: 2cm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            background: #f1f5f9;
            margin: 0;
            padding: 24px;
        }
        .page-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 48px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-radius: 4px;
        }
        .kop {
            text-align: center;
            margin-bottom: 24px;
        }
        .kop table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop h2 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .kop h1 {
            margin: 2px 0 0;
            font-size: 15pt;
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1.3;
        }
        .kop p {
            margin: 3px 0 0;
            font-size: 9.5pt;
            font-family: Arial, sans-serif;
            line-height: 1.3;
        }
        .judul-surat {
            text-align: center;
            margin-bottom: 24px;
        }
        .judul-surat h3 {
            margin: 0;
            text-decoration: underline;
            font-size: 14pt;
            text-transform: uppercase;
            font-weight: bold;
        }
        .judul-surat p {
            margin: 4px 0 0;
            font-size: 11pt;
        }
        .isi-surat {
            text-align: justify;
        }
        .isi-surat table {
            width: 100%;
            border-collapse: collapse;
        }
        .isi-surat table td, .isi-surat table th {
            padding: 4px 6px;
        }
        .toolbar {
            max-width: 800px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .toolbar-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .toolbar button, .toolbar a {
            background: #0288d1;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all .15s;
        }
        .toolbar button:hover, .toolbar a:hover {
            opacity: .9;
        }
        .toolbar a.secondary {
            background: #fff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .toolbar a.secondary:hover {
            background: #f8fafc;
        }
        .toolbar a.word {
            background: #2b579a;
            color: #fff;
        }
        .toolbar-note {
            max-width: 800px;
            margin: 0 auto 16px;
            font-size: 11px;
            color: #64748b;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .page-container {
                max-width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
                border-radius: 0;
            }
            .toolbar, .toolbar-note {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <div class="toolbar-group">
            <button onclick="window.print()">
                <span class="material-symbols-outlined" style="font-size:18px">print</span>
                Cetak / Unduh PDF
            </button>
            <a href="{{ route('portal.surat.download-word', $surat->id) }}" class="word">
                <span class="material-symbols-outlined" style="font-size:18px">download</span>
                Unduh Word (.doc)
            </a>
            <a href="{{ route('portal.surat.edit-isi', $surat->id) }}" class="secondary">
                <span class="material-symbols-outlined" style="font-size:18px">edit</span>
                Edit di Editor Naskah
            </a>
        </div>
        <div class="toolbar-group">
            <a href="{{ route('portal.surat.index') }}" class="secondary">
                <span class="material-symbols-outlined" style="font-size:18px">arrow_back</span>
                Kembali ke Arsip
            </a>
        </div>
    </div>
    
    <p class="toolbar-note">
        <span class="material-symbols-outlined" style="font-size:16px; color:#0288d1">lightbulb</span>
        Tips: Pada kotak dialog cetak browser, pilih tujuan <strong>"Save as PDF"</strong> / <strong>"Simpan sebagai PDF"</strong> untuk mengunduh dokumen digital.
    </p>

    <div class="page-container">
        
        <!-- KOP RESMI SEKOLAH -->
        @php
            $showKop = $surat->isi_data['tampilkan_kop'] ?? true;
            $kopHtml = $surat->isi_data['kop_html'] ?? null;
        @endphp

        @if($showKop)
            <div class="kop">
                @if(!empty(trim($kopHtml)))
                    {!! $kopHtml !!}
                @else
                    <table>
                        <tr>
                            <td style="width: 85px; text-align: center; vertical-align: middle;">
                                <img src="/images/kop-logo-surabaya.png?v=2" 
                                     alt="Logo Pemerintah Kota Surabaya" 
                                     style="height: 78px; width: auto; object-fit: contain; display: block; margin: 0 auto;">
                            </td>
                            <td style="text-align: center; vertical-align: middle; padding: 0 8px;">
                                <h2>PEMERINTAH KOTA SURABAYA</h2>
                                <h2>DINAS PENDIDIKAN</h2>
                                <h1 style="color: #0288d1;">SEKOLAH DASAR NEGERI SAWAHAN IV/343</h1>
                                <p>JL. Kedung Anyar VII / 58 Telp. ( 031 ) 547 0382 SURABAYA 60251</p>
                                <p>Email: sdn_sawahan4@yahoo.co.id &bull; Website: sdnsawahan4sby.sch.id</p>
                            </td>
                            <td style="width: 85px; text-align: center; vertical-align: middle;">
                                <img src="/images/kop-logo-sekolah.png?v=2" 
                                     alt="Logo SDN Sawahan IV/343" 
                                     style="height: 78px; width: auto; object-fit: contain; display: block; margin: 0 auto;">
                            </td>
                        </tr>
                    </table>
                    <div style="height: 2px; background: #000; margin-top: 6px;"></div>
                    <div style="height: 1px; background: #000; margin-top: 2px;"></div>
                @endif
            </div>
        @endif

        <!-- ISI NASKAH SURAT DINAS -->
        <div class="isi-surat">
            {!! $surat->isi_data['isi_final'] ?? '(Isi naskah tidak ditemukan)' !!}
        </div>

    </div>

</body>
</html>
