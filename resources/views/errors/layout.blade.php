<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('kode', 'Error') - SDN Sawahan 4</title>
    <script src="https://code.iconify.design/iconify-icon/2.3.0/iconify-icon.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0e2f4b 0%, #1a5276 50%, #2e86c1 100%);
            padding: 24px;
        }
        .box {
            background: #fff;
            border-radius: 20px;
            padding: 48px 40px;
            max-width: 460px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        .icon { font-size: 56px; margin-bottom: 16px; color: #0288d1; display: flex; justify-content: center; }
        .kode {
            font-size: 13px; font-weight: 700; letter-spacing: 1px;
            color: #1a5276; background: #eaf3fb; display: inline-block;
            padding: 4px 14px; border-radius: 20px; margin-bottom: 16px;
        }
        h1 { font-size: 20px; font-weight: 800; color: #16232e; margin-bottom: 10px; }
        p { font-size: 13px; color: #5a6a78; line-height: 1.7; margin-bottom: 28px; }
        .btn {
            display: inline-block; background: #154360; color: #fff;
            padding: 12px 28px; border-radius: 10px; text-decoration: none;
            font-size: 13px; font-weight: 700;
        }
        .footer-note { margin-top: 24px; font-size: 11px; color: #a7b4bf; }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon">
            <iconify-icon icon="@yield('icon', 'lucide:alert-triangle')"></iconify-icon>
        </div>
        <div class="kode">ERROR @yield('kode', '')</div>
        <h1>@yield('judul', 'Terjadi Kesalahan')</h1>
        <p>@yield('pesan', 'Maaf, terjadi kesalahan pada sistem.')</p>
        <a href="{{ url('/') }}" class="btn"><iconify-icon icon="lucide:arrow-left" style="vertical-align:-0.15em;margin-right:4px;"></iconify-icon>Kembali ke Beranda</a>
        <div class="footer-note">SDN Sawahan 4 Surabaya — Sistem Informasi Akademik & Administrasi</div>
    </div>
</body>
</html>
