<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Portal Masuk SIKAS - SDN Sawahan IV/343 Surabaya</title>

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#0288d1",
              "primary-container": "#007abc",
              "primary-dark": "#01579b",
              "secondary": "#1860a4",
              "secondary-container": "#7ab3fd",
              "tertiary": "#16a34a",
              "tertiary-container": "#15803d",
              "adiwiyata-leaf": "#4caf50",
              "adiwiyata-light": "#e8f5e9",
              "surface-container-lowest": "#ffffff",
              "surface-container-low": "#eef4ff",
              "surface-container": "#e5eeff",
              "surface-container-high": "#dbe9ff",
              "border-ice-subtle": "#b9ddf5",
              "border-ice-medium": "#8ec6ee",
              "on-surface": "#071d31",
              "on-surface-variant": "#3f4851",
              "outline": "#707882",
              "outline-variant": "#bfc7d2",
              "error": "#ba1a1a",
              "error-container": "#ffdad6",
              "on-error-container": "#93000a",
              "primary-fixed": "#cee5ff",
              "on-primary-fixed": "#001d32"
            },
            fontFamily: {
              sans: ["Plus Jakarta Sans", "sans-serif"],
              mono: ["JetBrains Mono", "monospace"]
            }
          }
        }
      }
    </script>
    <style>
      @layer base {
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
      }
      @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-6px); }
        40%, 80% { transform: translateX(6px); }
      }
      .animate-shake {
        animation: shake 0.4s ease-in-out;
      }
    </style>
</head>
<body class="bg-gradient-to-br from-[#eef4ff] via-[#f0f6ff] to-[#e1f0fa] text-on-surface antialiased min-h-screen">
    <main class="w-full min-h-screen flex items-center justify-center p-4 sm:p-6 md:p-8 relative overflow-hidden">
        
        <!-- Ambient Background Glows -->
        <div class="absolute -top-20 -left-16 w-80 h-80 bg-[#0288d1]/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute -bottom-16 -right-16 w-96 h-96 bg-[#29b6f6]/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-1/3 -right-20 w-64 h-64 bg-[#4caf50]/10 rounded-full blur-2xl pointer-events-none -z-10"></div>

        <div class="flex flex-col w-full max-w-xl items-center justify-center py-6">
            
            <!-- Top Controls (Kembali & Status Badge) -->
            <div class="w-full flex items-center justify-between mb-4 px-1">
                <a class="inline-flex items-center gap-2 text-primary hover:text-primary-dark transition-colors py-1.5 px-3.5 rounded-xl bg-white/85 shadow-sm backdrop-blur-sm border border-border-ice-subtle text-xs font-bold" href="<?php echo e(route('home')); ?>">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    <span>Kembali ke Beranda Sekolah</span>
                </a>
                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 border border-border-ice-subtle text-on-surface-variant font-mono text-xs shadow-sm backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-[#0288d1] animate-pulse"></span>
                    <span class="font-semibold text-primary">SIKAS v2.4 Online</span>
                </div>
            </div>

            <!-- Login Card -->
            <div class="w-full bg-white shadow-xl shadow-sky-950/5 rounded-2xl p-6 sm:p-8 relative border border-border-ice-subtle/80 backdrop-blur-sm">
                
                <!-- School Logo & Header -->
                <div class="flex flex-col items-center text-center mb-6">
                    <div class="relative mb-3">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-b from-[#eef6fc] to-[#e1f0fa] shadow-md flex items-center justify-center p-2 border-2 border-border-ice-medium/50 overflow-hidden">
                            <img alt="Logo Resmi SDN Sawahan IV/343 Surabaya" 
                                 class="w-full h-full object-contain rounded-full" 
                                 src="<?php echo e(asset('images/logo-sekolah.jpg')); ?>"
                                 onerror="this.onerror=null; this.src='<?php echo e(asset('images/logo-sekolah.png')); ?>';"/>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-7 h-7 rounded-full bg-primary flex items-center justify-center text-white shadow-md border-2 border-white" title="Terverifikasi Resmi">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">verified</span>
                        </div>
                    </div>
                    <h1 class="font-bold text-2xl text-on-surface tracking-tight">Portal SIKAS & Guru</h1>
                    <p class="text-sm text-on-surface-variant mt-1 max-w-md">
                        Sistem Informasi Kas & Administrasi SDN Sawahan IV/343 Surabaya
                    </p>
                    <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-low text-primary font-bold text-xs border border-border-ice-subtle">
                            <span class="material-symbols-outlined text-xs">shield_person</span>
                            <span>Khusus Guru, Tenaga Pendidik & Staf TU</span>
                        </div>
                        <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-adiwiyata-light text-tertiary font-bold text-xs border border-green-200 shadow-xs" title="Sekolah Berbudaya Lingkungan">
                            <span class="material-symbols-outlined text-adiwiyata-leaf text-xs" style="font-variation-settings: 'FILL' 1;">eco</span>
                            <span>Sekolah Adiwiyata Mandiri</span>
                        </div>
                    </div>
                </div>

                <!-- Error Alert Box -->
                <?php if($errors->any()): ?>
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-start gap-2.5 text-sm animate-shake shadow-xs">
                        <span class="material-symbols-outlined text-red-600 shrink-0 mt-0.5 text-lg">error</span>
                        <div class="leading-snug">
                            <span class="font-bold">Gagal Masuk:</span> <?php echo e($errors->first()); ?>

                        </div>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form class="space-y-4" method="POST" action="<?php echo e(route('login.attempt')); ?>" id="loginForm">
                    <?php echo csrf_field(); ?>
                    
                    <!-- NIP / Username Input -->
                    <div>
                        <label class="block font-semibold text-xs text-on-surface mb-1.5 uppercase tracking-wider" for="nipInput">
                            Nomor Induk Pegawai (NIP) / Username
                        </label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">badge</span>
                            <input class="w-full pl-11 pr-4 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-mono text-sm outline-none focus:bg-white focus:ring-2 focus:ring-[#0288d1] focus:border-[#0288d1] border border-border-ice-subtle/60 transition-all shadow-inner" 
                                   id="nipInput" 
                                   name="nip"
                                   placeholder="Contoh: 198001012020121001" 
                                   required 
                                   autofocus 
                                   inputmode="numeric"
                                   type="text" 
                                   value="<?php echo e(old('nip')); ?>"/>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="font-semibold text-xs text-on-surface uppercase tracking-wider" for="passwordInput">
                                Kata Sandi / Password
                            </label>
                            <a class="font-semibold text-xs text-primary hover:underline transition-colors" 
                               href="javascript:void(0)" 
                               onclick="alert('Silakan hubungi Administrator IT Sekolah di Ruang TU atau Kepala Sekolah untuk mereset kata sandi NIP Anda.')">
                                Lupa sandi?
                            </a>
                        </div>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">lock</span>
                            <input class="w-full pl-11 pr-11 py-2.5 rounded-xl bg-surface-container-low text-on-surface text-sm outline-none focus:bg-white focus:ring-2 focus:ring-[#0288d1] focus:border-[#0288d1] border border-border-ice-subtle/60 transition-all shadow-inner" 
                                   id="passwordInput" 
                                   name="password"
                                   placeholder="Masukkan kata sandi akun" 
                                   required 
                                   type="password"/>
                            <button aria-label="Tampilkan atau sembunyikan kata sandi" 
                                    class="absolute right-3 text-slate-400 hover:text-on-surface p-1 rounded transition-colors" 
                                    id="togglePassword" 
                                    onclick="togglePasswordVisibility()" 
                                    type="button">
                                <span class="material-symbols-outlined text-lg" id="eyeIcon">visibility_off</span>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me & Security Indicator -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input class="w-4 h-4 rounded text-primary focus:ring-[#0288d1] border-slate-300 bg-surface-container-low cursor-pointer" 
                                   id="rememberMe" 
                                   name="remember"
                                   type="checkbox" 
                                   value="1"/>
                            <span class="text-xs text-on-surface-variant font-medium">Ingat Saya di Perangkat Ini</span>
                        </label>
                        <span class="text-tertiary font-bold text-xs flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">lock_open</span>
                            <span>SSL 256-bit</span>
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button class="w-full py-3 px-4 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-sm shadow-md hover:shadow-lg hover:shadow-sky-500/20 transition-all flex items-center justify-center gap-2 group cursor-pointer" 
                            id="btnSubmit" 
                            type="submit">
                        <span>Masuk ke Portal SIKAS</span>
                        <span class="material-symbols-outlined text-base transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </button>
                </form>

                <!-- Security Advisory Banner -->
                <div class="mt-5 pt-3 flex items-start gap-2.5 bg-red-50/80 border border-red-100 text-red-900 p-3 rounded-xl">
                    <span class="material-symbols-outlined text-red-600 text-lg mt-0.5 shrink-0">warning</span>
                    <div class="text-xs leading-relaxed">
                        <span class="font-bold">Peringatan Keamanan:</span> 5x percobaan gagal akan membekukan akses akun selama 15 menit secara otomatis. Hubungi admin sekolah jika memerlukan reset kredensial.
                    </div>
                </div>
            </div>

            <!-- Quick Demo Credentials Box -->
            <div class="w-full bg-surface-container/70 shadow-sm rounded-2xl p-5 mt-4 border border-border-ice-subtle/50 backdrop-blur-sm">
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-border-ice-subtle/40">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">key</span>
                        <span class="font-bold text-xs text-on-surface uppercase tracking-wider">Akses Cepat Pengujian (Demo Akun)</span>
                    </div>
                    <span class="text-[10px] uppercase bg-primary-fixed text-on-primary-fixed px-2.5 py-0.5 rounded-full font-bold">Lingkungan Uji Coba</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                    <button class="flex flex-col text-left p-3 rounded-xl bg-white hover:bg-surface-ice-soft transition-all shadow-xs cursor-pointer border border-border-ice-subtle/50 hover:border-primary group" 
                            onclick="fillDemo('198001012020121001', 'Admin@123')" 
                            type="button">
                        <div class="flex items-center justify-between w-full mb-1">
                            <span class="font-bold text-xs text-primary group-hover:underline">Bendahara & TU</span>
                            <span class="material-symbols-outlined text-sm text-primary/70">account_balance_wallet</span>
                        </div>
                        <span class="font-mono text-xs text-on-surface truncate w-full font-semibold">198001012020121001</span>
                        <span class="font-mono text-[11px] text-on-surface-variant">Pass: Admin@123</span>
                    </button>
                    
                    <button class="flex flex-col text-left p-3 rounded-xl bg-white hover:bg-surface-ice-soft transition-all shadow-xs cursor-pointer border border-border-ice-subtle/50 hover:border-green-500 group" 
                            onclick="fillDemo('199203152019032001', 'Guru@123')" 
                            type="button">
                        <div class="flex items-center justify-between w-full mb-1">
                            <span class="font-bold text-xs text-tertiary group-hover:underline">Wali Kelas</span>
                            <span class="material-symbols-outlined text-sm text-tertiary/70">school</span>
                        </div>
                        <span class="font-mono text-xs text-on-surface truncate w-full font-semibold">199203152019032001</span>
                        <span class="font-mono text-[11px] text-on-surface-variant">Pass: Guru@123</span>
                    </button>
                    
                    <button class="flex flex-col text-left p-3 rounded-xl bg-white hover:bg-surface-ice-soft transition-all shadow-xs cursor-pointer border border-border-ice-subtle/50 hover:border-sky-600 group" 
                            onclick="fillDemo('197005101995122001', 'Kepsek@123')" 
                            type="button">
                        <div class="flex items-center justify-between w-full mb-1">
                            <span class="font-bold text-xs text-secondary group-hover:underline">Kepala Sekolah</span>
                            <span class="material-symbols-outlined text-sm text-secondary/70">supervisor_account</span>
                        </div>
                        <span class="font-mono text-xs text-on-surface truncate w-full font-semibold">197005101995122001</span>
                        <span class="font-mono text-[11px] text-on-surface-variant">Pass: Kepsek@123</span>
                    </button>
                </div>
                <div class="mt-3 pt-2 text-center flex items-center justify-center gap-1.5 text-on-surface-variant text-xs">
                    <span class="material-symbols-outlined text-sm text-primary">verified_user</span>
                    <span>Sistem diawasi dan terintegrasi dengan administrasi SDN Sawahan IV/343 Surabaya.</span>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="w-full mt-4 text-center">
                <p class="text-xs text-outline">
                    &copy; <?php echo e(date('Y')); ?> SDN Sawahan IV/343 Surabaya &bull; Kec. Sawahan, Kota Surabaya
                </p>
            </div>

        </div>
    </main>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = 'visibility';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = 'visibility_off';
            }
        }

        function fillDemo(nip, pass) {
            const nipInput = document.getElementById('nipInput');
            const passInput = document.getElementById('passwordInput');
            nipInput.value = nip;
            passInput.value = pass;
            
            const submitBtn = document.getElementById('btnSubmit');
            submitBtn.classList.add('ring-4', 'ring-sky-300');
            setTimeout(() => {
                submitBtn.classList.remove('ring-4', 'ring-sky-300');
            }, 500);
        }
    </script>
</body>
</html>
<<<<<<<< HEAD:storage/framework/views/b61e1ad763f99c1ca0e1b9f98a964778.php
<?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/auth/login.blade.php ENDPATH**/ ?>
========
<?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/auth/login.blade.php ENDPATH**/ ?>
>>>>>>>> 9239363adfe16a8eeae464fe9639e33e192a9a52:storage/framework/views/2517c18565041d9c93ed985c5988a6a3.php
