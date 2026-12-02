<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Undangan Digital Sendiri | D'Karsa Builder</title>
    <meta name="description" content="Buat undangan pernikahan, khitanan, dan acara digital secara mandiri, cepat, dan mudah dengan D'Karsa.">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Beau+Rivage&family=Cinzel:wght@600;700;800&family=Great+Vibes&family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        cinzel: ['"Cinzel"', 'serif'],
                        cursive: ['"Beau Rivage"', '"Great Vibes"', 'cursive'],
                        script: ['"Alex Brush"', 'cursive'],
                        lora: ['"Lora"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: '#f97316',
                        accent: '#ea580c',
                        gold: '#f59e0b',
                        ink: '#1b1416',
                        ink2: '#55474b',
                        ink3: '#75686c',
                        blush: '#fff8f3',
                        sunk: '#fef3ec',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #1b1416; background-color: #fffcfc; }
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }
        .font-cinzel { font-family: 'Cinzel', Georgia, serif; }
        .font-cursive { font-family: 'Beau Rivage', 'Great Vibes', cursive; }
        .font-script { font-family: 'Alex Brush', cursive; }
        .font-lora { font-family: 'Lora', Georgia, serif; }

        .step-panel { display: none; }
        .step-panel.active { display: block; animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .step-pill.active { background-color: #f97316; color: #ffffff; border-color: #f97316; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.25); }
        .step-pill.completed { background-color: #fff8f3; color: #ea580c; border-color: #f97316; }

        /* ========================================================
           GLOBAL BUTTON ANIMATIONS (Seluruh Tombol di Builder)
        ======================================================== */
        button, .btn, a.btn, input[type="button"], input[type="submit"], .step-pill, [role="button"] {
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.2s ease,
                        background-color 0.2s ease,
                        border-color 0.2s ease,
                        color 0.2s ease !important;
            will-change: transform;
        }
        button:hover:not(:disabled), .btn:hover:not(:disabled), a.btn:hover, input[type="button"]:hover, input[type="submit"]:hover, [role="button"]:hover {
            transform: translateY(-1.5px);
        }
        button:active:not(:disabled), .btn:active:not(:disabled), a.btn:active, input[type="button"]:active, input[type="submit"]:active, [role="button"]:active {
            transform: translateY(1px) scale(0.97) !important;
        }

        /* Primary action button shimmer & pulse */
        .btn-brand, #btnSubmit, #btnNext, #kdContrastFix, .bg-brand:is(button, a) {
            position: relative;
            overflow: hidden;
        }
        .btn-brand::after, #btnSubmit::after, #btnNext::after, #kdContrastFix::after {
            content: "";
            position: absolute;
            top: -50%;
            left: -60%;
            width: 40%;
            height: 200%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: rotate(25deg);
            animation: btnShine 4s ease-in-out infinite;
            pointer-events: none;
        }
        @keyframes btnShine {
            0% { transform: translateX(-150%) rotate(25deg); }
            20%, 100% { transform: translateX(350%) rotate(25deg); }
        }

        #kdContrastFix {
            animation: bounceContrast 2.4s ease-in-out infinite;
        }
        @keyframes bounceContrast {
            0%, 100% { transform: scale(1); box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
            50% { transform: scale(1.04); box-shadow: 0 6px 18px rgba(245, 158, 11, 0.55); }
        }

        /* ========================================================
           PREMIUM & MULTI-THEME AMBIENT ANIMATIONS
        ======================================================== */
        @keyframes seal-pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 4px 16px rgba(183, 88, 115, 0.4), inset 0 2px 4px rgba(255,255,255,0.4); }
            50% { transform: scale(1.07); box-shadow: 0 8px 24px rgba(183, 88, 115, 0.7), inset 0 2px 4px rgba(255,255,255,0.6); }
        }
        .animate-seal-pulse { animation: seal-pulse 2.2s ease-in-out infinite; }

        @keyframes shine-sweep {
            0% { transform: translateX(-150%); }
            45%, 100% { transform: translateX(250%); }
        }
        .animate-shine { animation: shine-sweep 3s ease-in-out infinite; }

        @keyframes ambient-fall {
            0% { transform: translate3d(0, -20px, 0) rotate(0deg); opacity: 0; }
            12% { opacity: 0.85; }
            85% { opacity: 0.85; }
            100% { transform: translate3d(var(--sway, 25px), 620px, 0) rotate(360deg); opacity: 0; }
        }

        @keyframes gold-sparkle {
            0%, 100% { opacity: 0.2; transform: scale(0.85); }
            50% { opacity: 0.95; transform: scale(1.15); }
        }

        @keyframes pulse-glow-purple {
            0%, 100% { border-color: #a855f7; box-shadow: 0 0 16px rgba(168, 85, 247, 0.35); }
            50% { border-color: #f43f5e; box-shadow: 0 0 26px rgba(244, 63, 94, 0.55); }
        }
        .animate-pulse-glow { animation: pulse-glow-purple 2.5s ease-in-out infinite; }

        /* ========================================================
           PREVIEW THEME STYLING PRESETS (Comprehensive for Tiers)
        ======================================================== */
        /* 1. Floral Wreath (Tier Basic - Minimalist) */
        .theme-floral-wreath { background-color: #fcfbfa; color: #2d4a3e; font-family: 'Playfair Display', Georgia, serif; }
        .theme-floral-wreath .theme-card { background-color: rgba(255, 255, 255, 0.9); border-color: #d1ded5; color: #2d4a3e; }
        .theme-floral-wreath .theme-accent { color: #5a7d65; }
        .theme-floral-wreath .theme-border { border-color: #d1ded5; }

        /* 2. Rose Romance / Wildflower Pink (Tier Premium) */
        .theme-rose-romance { background-color: #fdf6f3; color: #4a2c35; font-family: 'Playfair Display', Georgia, serif; }
        .theme-rose-romance .theme-card { background-color: #ffffff; border-color: #f6d2dc; color: #4a2c35; }
        .theme-rose-romance .theme-accent { color: #b75873; }
        .theme-rose-romance .theme-border { border-color: #f6d2dc; }

        /* 3. Javanese Royal Keraton (Tier Eksklusif) */
        .theme-javanese-royal { background-color: #17110c; color: #f7eedb; font-family: 'Cinzel', Georgia, serif; }
        .theme-javanese-royal .theme-card { background-color: #241b14; border-color: #8c6d2d; color: #f7eedb; }
        .theme-javanese-royal .theme-accent { color: #d4af37; }
        .theme-javanese-royal .theme-border { border-color: #8c6d2d; }

        /* 4. Batak Heritage (Tier Eksklusif) */
        .theme-batak-heritage { background-color: #1e0e13; color: #fef3c7; font-family: 'Playfair Display', serif; }
        .theme-batak-heritage .theme-card { background-color: #2e151c; border-color: #92400e; color: #fef3c7; }
        .theme-batak-heritage .theme-accent { color: #f59e0b; }
        .theme-batak-heritage .theme-border { border-color: #92400e; }

        /* 5. Green Mosque Harmony (Tier Premium) */
        .theme-green-mosque { background-color: #0d281c; color: #f0fdf4; font-family: 'Playfair Display', serif; }
        .theme-green-mosque .theme-card { background-color: #153b2a; border-color: #047857; color: #f0fdf4; }
        .theme-green-mosque .theme-accent { color: #e5c07b; }
        .theme-green-mosque .theme-border { border-color: #047857; }

        /* 6. Snow White Modern Editorial (Tier Eksklusif) */
        .theme-snow-white { background-color: #f8fafc; color: #0f172a; font-family: 'Cinzel', sans-serif; }
        .theme-snow-white .theme-card { background-color: #ffffff; border-color: #e2e8f0; color: #0f172a; }
        .theme-snow-white .theme-accent { color: #475569; }
        .theme-snow-white .theme-border { border-color: #cbd5e1; }

        /* 7. Golden Birthday / Wisuda Emas (Tier Eksklusif) */
        .theme-golden-birthday { background-color: #0a0a0a; color: #ffffff; font-family: 'Cinzel', sans-serif; }
        .theme-golden-birthday .theme-card { background-color: #171717; border-color: #b45309; color: #ffffff; }
        .theme-golden-birthday .theme-accent { color: #fbbf24; }
        .theme-golden-birthday .theme-border { border-color: #b45309; }

        /* 8. Little Prince (Tier Basic) */
        .theme-little-prince { background-color: #fffdf7; color: #451a03; font-family: 'Plus Jakarta Sans', sans-serif; }
        .theme-little-prince .theme-card { background-color: #ffffff; border-color: #fde68a; color: #451a03; }
        .theme-little-prince .theme-accent { color: #d97706; }
        .theme-little-prince .theme-border { border-color: #fde68a; }

        /* 9. Khitan Berkah (Tier Premium) */
        .theme-khitan-berkah { background-color: #f0fdfa; color: #134e4a; font-family: 'Playfair Display', serif; }
        .theme-khitan-berkah .theme-card { background-color: #ffffff; border-color: #99f6e4; color: #134e4a; }
        .theme-khitan-berkah .theme-accent { color: #0d9488; }
        .theme-khitan-berkah .theme-border { border-color: #99f6e4; }

        /* 10. Baby Pastel Aqiqah (Tier Premium) */
        .theme-baby-aqiqah { background-color: #fffaf5; color: #4c0519; font-family: 'Playfair Display', serif; }
        .theme-baby-aqiqah .theme-card { background-color: #ffffff; border-color: #fecdd3; color: #4c0519; }
        .theme-baby-aqiqah .theme-accent { color: #f43f5e; }
        .theme-baby-aqiqah .theme-border { border-color: #fecdd3; }

        /* 11. Ketupat Raya Silaturahmi (Tier Basic) */
        .theme-ketupat-raya { background-color: #f4f9f6; color: #14532d; font-family: 'Playfair Display', serif; }
        .theme-ketupat-raya .theme-card { background-color: #ffffff; border-color: #bbf7d0; color: #14532d; }
        .theme-ketupat-raya .theme-accent { color: #16a34a; }
        .theme-ketupat-raya .theme-border { border-color: #bbf7d0; }

        /* 12. Syukuran Rumah (Tier Basic) */
        .theme-syukuran-rumah { background-color: #faf6f0; color: #451a03; font-family: 'Playfair Display', serif; }
        .theme-syukuran-rumah .theme-card { background-color: #ffffff; border-color: #fed7aa; color: #451a03; }
        .theme-syukuran-rumah .theme-accent { color: #b45309; }
        .theme-syukuran-rumah .theme-border { border-color: #fed7aa; }

        /* 13. Tahlilan Khusyuk (Tier Basic) */
        .theme-tahlilan-khusyuk { background-color: #0f172a; color: #f8fafc; font-family: 'Playfair Display', serif; }
        .theme-tahlilan-khusyuk .theme-card { background-color: #1e293b; border-color: #334155; color: #f8fafc; }
        .theme-tahlilan-khusyuk .theme-accent { color: #94a3b8; }
        .theme-tahlilan-khusyuk .theme-border { border-color: #334155; }

        /* 14. Reuni Akbar (Tier Premium) */
        .theme-reuni-akbar { background-color: #f8fafc; color: #0f172a; font-family: 'Plus Jakarta Sans', sans-serif; }
        .theme-reuni-akbar .theme-card { background-color: #ffffff; border-color: #bfdbfe; color: #0f172a; }
        .theme-reuni-akbar .theme-accent { color: #2563eb; }
        .theme-reuni-akbar .theme-border { border-color: #bfdbfe; }

        /* 15. Custom VIP (Tier Kustom) */
        .theme-custom-vip { background-color: #180f28; color: #f3e8ff; font-family: 'Playfair Display', serif; }
        .theme-custom-vip .theme-card { background-color: #26163f; border-color: #7e22ce; color: #f3e8ff; }
        .theme-custom-vip .theme-accent { color: #c084fc; }
        .theme-custom-vip .theme-border { border-color: #7e22ce; }

        /* Strict mobile-friendly overflow protection */
        html, body {
            max-width: 100vw;
            overflow-x: hidden;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between antialiased overflow-x-hidden w-full max-w-full">

    {{-- TOP NAVBAR --}}
    <header id="nav-wrapper" class="w-full h-16 sm:h-20 relative">
        <div id="nav" aria-label="Navigasi utama" class="fixed top-0 left-0 right-0 z-50 w-full bg-white/95 backdrop-blur-xl border-b border-orange-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-3 sm:gap-4">
                {{-- Logo Brand --}}
                <a href="{{ route('invitation.index') }}" class="inline-flex items-center gap-2 sm:gap-3 group shrink-0 min-w-0" title="Kembali ke Beranda D'Karsa">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo D'Karsa" class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl object-cover shadow-sm border border-orange-200 group-hover:scale-105 transition duration-300 shrink-0">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="font-serif font-black text-lg sm:text-xl text-ink group-hover:text-orange-600 transition tracking-tight">D'Karsa</span>
                            <span class="hidden sm:inline-block text-[9px] font-extrabold uppercase tracking-widest text-orange-700 bg-orange-100/90 px-2 py-0.5 rounded-full">Builder</span>
                        </div>
                        <span class="text-[9px] sm:text-[10px] uppercase font-bold tracking-wider sm:tracking-widest text-ink3 block truncate">Digital Platform</span>
                    </div>
                </a>

                {{-- Top Bar Quick Actions: Reset, Preview, and Home --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <button type="button" onclick="resetFormToTemplateDefaults()" class="hidden sm:inline-flex px-3.5 py-2 rounded-xl text-xs font-bold text-ink2 hover:text-rose-600 hover:bg-rose-50/70 border border-ink/10 transition items-center gap-1.5 whitespace-nowrap" title="Kembalikan semua isian ke data bawaan template">
                        <span>🔄</span> <span class="hidden md:inline">Reset</span> <span>Default</span>
                    </button>
                    {{-- Preview button: hidden on mobile device view because floating Live Preview button is already active at the bottom right --}}
                    <button type="button" onclick="openPreviewModal()" class="hidden sm:inline-flex px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-extrabold text-white bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600 hover:from-orange-600 hover:to-amber-600 shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:-translate-y-0.5 active:translate-y-0 transition items-center gap-1.5 whitespace-nowrap" title="Buka Live Preview">
                        <span>👁️</span> <span>Preview</span>
                    </button>
                    <a href="{{ route('invitation.index') }}" class="px-3 sm:px-3.5 py-2 rounded-xl text-xs font-bold text-ink2 hover:text-orange-600 hover:bg-orange-50/70 border border-ink/10 transition inline-flex items-center gap-1 whitespace-nowrap" title="Kembali ke Beranda">
                        <span>←</span> <span class="hidden md:inline">Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- MAIN BUILDER CONTAINER --}}
    <main class="max-w-4xl w-full mx-auto px-4 py-8 sm:py-12 flex-1">
        
        {{-- Intro Banner --}}
        <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
            <span class="inline-block px-3.5 py-1 rounded-full bg-brand/10 text-brand text-xs font-bold uppercase tracking-widest">
                ✨ Self-Service Invitation Maker
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-ink leading-tight">
                Buat Undangan Digital Anda Sendiri
            </h1>
            <p class="text-xs sm:text-sm text-ink2">
                Isi formulir bertahap di bawah ini untuk menghasilkan undangan digital yang elegan, lengkap dengan musik, foto, jadwal acara, maps, dan amplop digital.
            </p>
        </div>

        {{-- Progress Bar & Stepper Tabs --}}
        <div class="bg-white rounded-3xl p-3 sm:p-5 shadow-sm border border-ink/10 mb-8">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3 text-xs font-bold text-ink2 px-1">
                <div class="flex items-center gap-2">
                    <span id="stepTitleDisplay">Langkah 1 dari 6: Kategori &amp; Info Utama</span>
                    <span id="autoSaveIndicator" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 transition-all opacity-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span id="autoSaveText">Draf tersimpan otomatis</span>
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" id="btnClearDraftManual" onclick="confirmResetDraft()" class="hidden text-[11px] text-ink3 hover:text-rose-600 font-semibold transition items-center gap-1" title="Hapus draf tersimpan dan reset formulir">
                        <span>🗑️</span> <span>Bersihkan Draf</span>
                    </button>
                    <span id="stepPercentDisplay" class="text-brand font-bold">16% Selesai</span>
                </div>
            </div>
            
            <div class="w-full h-2 rounded-full bg-sunk overflow-hidden mb-4">
                <div id="progressBar" class="h-full bg-brand rounded-full transition-all duration-300" style="width: 16%;"></div>
            </div>

            <div class="flex items-center justify-between gap-1 overflow-x-auto pb-1 text-center" style="scrollbar-width: thin;">
                <button type="button" onclick="goToStep(1)" id="stepBtn1" class="step-pill active px-3 py-1.5 rounded-full text-xs font-bold border border-ink/15 transition flex items-center gap-1 shrink-0">
                    <span>1.</span> <span>Kategori</span>
                </button>
                <button type="button" onclick="goToStep(2)" id="stepBtn2" class="step-pill px-3 py-1.5 rounded-full text-xs font-bold border border-ink/15 transition flex items-center gap-1 shrink-0 text-ink2">
                    <span>2.</span> <span id="stepPill2Text">Mempelai</span>
                </button>
                <button type="button" onclick="goToStep(3)" id="stepBtn3" class="step-pill px-3 py-1.5 rounded-full text-xs font-bold border border-ink/15 transition flex items-center gap-1 shrink-0 text-ink2">
                    <span>3.</span> <span id="stepPill3Text">Orang Tua</span>
                </button>
                <button type="button" onclick="goToStep(4)" id="stepBtn4" class="step-pill px-3 py-1.5 rounded-full text-xs font-bold border border-ink/15 transition flex items-center gap-1 shrink-0 text-ink2">
                    <span>4.</span> Acara
                </button>
                <button type="button" onclick="goToStep(5)" id="stepBtn5" class="step-pill px-3 py-1.5 rounded-full text-xs font-bold border border-ink/15 transition flex items-center gap-1 shrink-0 text-ink2">
                    <span>5.</span> Amplop
                </button>
                <button type="button" onclick="goToStep(6)" id="stepBtn6" class="step-pill px-3 py-1.5 rounded-full text-xs font-bold border border-ink/15 transition flex items-center gap-1 shrink-0 text-ink2">
                    <span>6.</span> Galeri &amp; Kontak
                </button>
            </div>
        </div>

        {{-- DRAFT RECOVERY BANNER --}}
        <div id="draftRecoveryBanner" class="hidden mb-6 p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-amber-50 via-orange-50 to-amber-50 border border-amber-300 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 transition-all">
            <div class="flex items-start sm:items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-500 text-white grid place-items-center text-xl shrink-0 shadow-sm">
                    📝
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <b class="text-sm font-bold text-ink">Draf Pemesanan Sebelumnya Ditemukan</b>
                        <span id="draftTimeAgoBadge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 border border-amber-300">
                            Tersimpan baru saja
                        </span>
                    </div>
                    <p id="draftSavedSummaryText" class="text-xs text-ink2 mt-0.5 leading-relaxed">
                        Kami menemukan data formulir yang belum sempat Anda selesaikan. Ingin memulihkan data draf tersebut ke formulir?
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto w-full sm:w-auto">
                <button type="button" onclick="restoreDraftData()" class="flex-1 sm:flex-initial px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-1.5 cursor-pointer">
                    <span>⚡ Pulihkan Draf</span>
                </button>
                <button type="button" onclick="discardDraftData()" class="px-3.5 py-2 rounded-full bg-white hover:bg-rose-50 text-ink2 hover:text-rose-600 font-bold text-xs border border-ink/20 shadow-sm transition flex items-center justify-center gap-1 cursor-pointer" title="Hapus draf lama dan mulai dari awal">
                    <span>Buang</span>
                </button>
            </div>
        </div>

        {{-- Validation Errors Display --}}
        @if (isset($errors) && $errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-800 text-xs space-y-1">
                <b class="font-bold block">Mohon periksa kembali inputan Anda:</b>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $rawCat = request('category', 'Pernikahan');
            $rawSub = request('sub_category');

            // 15-minute time slots (00:00 to 23:45 WIB)
            $timeSlots = [];
            for ($h = 0; $h < 24; $h++) {
                for ($m = 0; $m < 60; $m += 15) {
                    $hh = str_pad($h, 2, '0', STR_PAD_LEFT);
                    $mm = str_pad($m, 2, '0', STR_PAD_LEFT);
                    $timeSlots[] = [
                        'val' => "{$hh}:{$mm} WIB",
                        'short' => "{$hh}:{$mm}",
                        'label' => "{$hh}.{$mm} WIB",
                        'mins' => $h * 60 + $m
                    ];
                }
            }

            // ========================================================
            // 6 BAB KATEGORI UNDANGAN DIGITAL BESERTA SUB-BAB LENGKAP
            // ========================================================
            // Bab & sub-bab diturunkan dari katalog harga (docs/template-pricing-catalog.json)
            // supaya jumlah sub-pilihan selalu akurat dengan jumlah template sebenarnya.
            $pricingCatalog = [];
            $catalogFile = base_path('docs/template-pricing-catalog.json');
            if (is_file($catalogFile)) {
                $pricingCatalog = json_decode((string) file_get_contents($catalogFile), true) ?: [];
            }

            $chapterMeta = [
                'Pernikahan' => ['id' => 'pernikahan', 'number' => 1, 'title' => 'Undangan Pernikahan', 'badge' => 'Prioritas Utama', 'icon' => '💍', 'desc' => 'Pernikahan adat, minimalis modern, elegan floral & internasional'],
                'Ulang Tahun' => ['id' => 'ultah', 'number' => 2, 'title' => 'Undangan Ulang Tahun', 'badge' => 'Pesta Ceria', 'icon' => '🎂', 'desc' => 'Ulang tahun anak, remaja, sweet seventeen, dewasa & karakter'],
                'Aqiqah' => ['id' => 'aqiqah', 'number' => 3, 'title' => 'Undangan Aqiqah dan Kelahiran', 'badge' => 'Buah Hati', 'icon' => '👶', 'desc' => 'Aqiqah, kelahiran, tasmiyah & khitanan'],
                'Keagamaan' => ['id' => 'keagamaan', 'number' => 4, 'title' => 'Undangan Keagamaan', 'badge' => 'Syiar', 'icon' => '🕌', 'desc' => 'Pengajian, tasyakuran, maulid, bukber, safar haji & halal bihalal'],
                'Wisuda' => ['id' => 'wisuda', 'number' => 5, 'title' => 'Undangan Wisuda dan Kelulusan', 'badge' => 'Prestasi', 'icon' => '🎓', 'desc' => 'Wisuda kuliah, kelulusan sekolah & syukuran keluarga'],
                'Acara Formal' => ['id' => 'formal', 'number' => 6, 'title' => 'Undangan Acara Formal', 'badge' => 'Korporat', 'icon' => '🏢', 'desc' => 'Seminar, gathering, grand opening, peluncuran produk & komunitas'],
            ];

            $categoryChapters = [];
            foreach ($chapterMeta as $catName => $meta) {
                $subs = [];
                $counts = [];
                foreach ($pricingCatalog as $catalogItem) {
                    if (($catalogItem['l1_name'] ?? '') !== $meta['title']) {
                        continue;
                    }
                    $subName = $catalogItem['l2_subbab'] ?? '';
                    if ($subName === '') {
                        continue;
                    }
                    if (!in_array($subName, $subs, true)) {
                        $subs[] = $subName;
                    }
                    $counts[$subName] = ($counts[$subName] ?? 0) + 1;
                }
                $meta['sub_categories'] = $subs;
                $meta['sub_counts'] = $counts;
                $meta['total_templates'] = array_sum($counts);
                $meta['default_sub'] = $subs[0] ?? '';
                $categoryChapters[$catName] = $meta;
            }

            // Mapping keyword lama/URL ke 6 Bab Utama & Sub-Bab
            $catMap = [
                'pernikahan'   => ['cat' => 'Pernikahan', 'sub' => 'Pernikahan adat Jawa, Sunda, Minang, dan lainnya'],
                'wedding'      => ['cat' => 'Pernikahan', 'sub' => 'Pernikahan adat Jawa, Sunda, Minang, dan lainnya'],
                'ultah'        => ['cat' => 'Ulang Tahun', 'sub' => 'Sweet seventeen'],
                'ulang tahun'  => ['cat' => 'Ulang Tahun', 'sub' => 'Sweet seventeen'],
                'birthday'     => ['cat' => 'Ulang Tahun', 'sub' => 'Sweet seventeen'],
                'aqiqah'       => ['cat' => 'Aqiqah', 'sub' => 'Aqiqah anak'],
                'akikah'       => ['cat' => 'Aqiqah', 'sub' => 'Aqiqah anak'],
                'khitan'       => ['cat' => 'Aqiqah', 'sub' => 'Tasyakuran khitanan'],
                'khitanan'     => ['cat' => 'Aqiqah', 'sub' => 'Tasyakuran khitanan'],
                'keagamaan'    => ['cat' => 'Keagamaan', 'sub' => 'Pengajian'],
                'pengajian'    => ['cat' => 'Keagamaan', 'sub' => 'Pengajian'],
                'halalbihalal' => ['cat' => 'Keagamaan', 'sub' => 'Halal bihalal'],
                'halal bihalal'=> ['cat' => 'Keagamaan', 'sub' => 'Halal bihalal'],
                'tahlilan'     => ['cat' => 'Keagamaan', 'sub' => 'Doa bersama & tahlilan'],
                'tahlil'       => ['cat' => 'Keagamaan', 'sub' => 'Doa bersama & tahlilan'],
                'haul'         => ['cat' => 'Keagamaan', 'sub' => 'Doa bersama & tahlilan'],
                'syukuran'     => ['cat' => 'Keagamaan', 'sub' => 'Tasyakuran'],
                'wisuda'       => ['cat' => 'Wisuda', 'sub' => 'Wisuda kuliah'],
                'kelulusan'    => ['cat' => 'Wisuda', 'sub' => 'Kelulusan sekolah'],
                'formal'       => ['cat' => 'Acara Formal', 'sub' => 'Seminar dan workshop'],
                'acara formal' => ['cat' => 'Acara Formal', 'sub' => 'Seminar dan workshop'],
                'seminar'      => ['cat' => 'Acara Formal', 'sub' => 'Seminar dan workshop'],
                'gathering'    => ['cat' => 'Acara Formal', 'sub' => 'Rapat dan gathering perusahaan'],
            ];

            $matchedCat = $catMap[strtolower(trim($rawCat))] ?? null;
            if ($matchedCat) {
                $selectedCat = $matchedCat['cat'];
                $selectedSubCat = $rawSub ?: $matchedCat['sub'];
            } else {
                $selectedCat = isset($categoryChapters[$rawCat]) ? $rawCat : 'Pernikahan';
                $selectedSubCat = $rawSub ?: ($categoryChapters[$selectedCat]['default_sub'] ?? 'Pernikahan adat Jawa, Sunda, Minang, dan lainnya');
            }
            $selectedTheme = request('theme');
            $selectedPackage = request('package');

            $categoryGalleryConfigs = [
                'Pernikahan' => [
                    'title' => 'Galeri Prewedding & Musik',
                    'desc' => 'Lengkapi undangan dengan foto-foto prewedding kenangan dan lagu romantis favorit.',
                    'label' => 'Upload Foto Galeri (Prewedding)',
                    'sub' => 'Bisa pilih beberapa foto prewedding atau momen bahagia sekaligus',
                    'step5Desc' => 'Berikan kemudahan bagi para tamu undangan yang ingin mengirimkan kado pernikahan secara cashless.',
                ],
                'Ulang Tahun' => [
                    'title' => 'Galeri Foto Ultah & Musik Pesta',
                    'desc' => 'Lengkapi undangan dengan koleksi foto terbaik yang berulang tahun dan lagu pesta yang ceria.',
                    'label' => 'Upload Foto Galeri (Foto Seru & Momen Ultah)',
                    'sub' => 'Bisa pilih beberapa foto terbaik dari masa ke masa',
                    'step5Desc' => 'Berikan kemudahan bagi sahabat dan keluarga yang ingin mengirimkan kado ulang tahun secara cashless.',
                ],
                'Aqiqah' => [
                    'title' => 'Galeri Foto Buah Hati & Musik',
                    'desc' => 'Lengkapi undangan dengan potret manis sang buah hati dan alunan musik hangat penuh kasih sayang.',
                    'label' => 'Upload Foto Galeri (Buah Hati / Momen Khitan)',
                    'sub' => 'Bisa pilih beberapa foto manis tumbuh kembang buah hati atau momen syukuran khitan',
                    'step5Desc' => 'Berikan kemudahan bagi kerabat yang ingin mengirimkan hadiah / kado untuk sang buah hati atau tali asih syukuran.',
                ],
                'Keagamaan' => [
                    'title' => 'Dokumentasi Syiar & Alunan Doa',
                    'desc' => 'Lengkapi undangan dengan dokumentasi silaturahmi, foto kenangan, dan alunan doa syahdu.',
                    'label' => 'Upload Foto Dokumentasi / Kenangan Acara',
                    'sub' => 'Bisa pilih beberapa foto kebersamaan keluarga, jamaah, atau kenangan almarhum',
                    'step5Desc' => 'Fasilitasi tanda kasih, sedekah jariyah, partisipasi konsumsi, atau tali asih silaturahmi.',
                ],
                'Wisuda' => [
                    'title' => 'Galeri Foto Wisuda & Musik',
                    'desc' => 'Lengkapi undangan dengan dokumentasi wisuda, foto toga, dan alunan musik kenangan masa studi.',
                    'label' => 'Upload Foto Wisuda & Momen Kelulusan',
                    'sub' => 'Bisa pilih beberapa foto wisuda, foto toga, atau foto bersama sahabat & keluarga',
                    'step5Desc' => 'Berikan kemudahan bagi keluarga dan teman yang ingin mengirimkan hadiah / kado wisuda secara cashless.',
                ],
                'Acara Formal' => [
                    'title' => 'Dokumentasi Acara & Audio Pengiring',
                    'desc' => 'Lengkapi undangan dengan foto pembicara, dokumentasi kegiatan, atau logo institusi & sponsor.',
                    'label' => 'Upload Foto Dokumentasi Acara / Poster',
                    'sub' => 'Bisa pilih beberapa foto kegiatan, foto venue, atau logo pendukung',
                    'step5Desc' => 'Fasilitasi kemudahan untuk registrasi tiket, tanda partisipasi, atau hadiah mitra bisnis.',
                ],
            ];
            $currentGalConf = $categoryGalleryConfigs[$selectedCat] ?? $categoryGalleryConfigs['Pernikahan'];

            $allTemplates = \App\Services\TemplateManager::getCatalogThemes();
            $waMode = app(\App\Services\WhatsAppBulkSender::class)->mode();

            // Resolve initial template based on query parameters or category
            $currentTemplate = null;
            if ($selectedTheme) {
                $candidate = collect($allTemplates)->firstWhere('name', $selectedTheme);
                if (!$candidate) {
                    $resolvedKey = \App\Services\TemplateManager::resolveKey($selectedTheme, $selectedCat, $selectedSubCat);
                    $candidate = collect($allTemplates)->firstWhere('key', $resolvedKey);
                }
                // Verify candidate matches the active category
                if ($candidate && \App\Services\TemplateManager::matchesCategory($candidate, $selectedCat, $selectedSubCat)) {
                    $currentTemplate = $candidate;
                }
            }
            if (!$currentTemplate) {
                $currentTemplate = \App\Services\TemplateManager::getDefaultThemeForCategory($selectedCat, $selectedSubCat) ?: $allTemplates[0];
            }
            $selectedTheme = $currentTemplate['name'];
            if (!$selectedPackage) {
                $selectedPackage = $currentTemplate['package_val'];
            }

            // Picker cepat di atas kartu template: desain yang cocok dengan bab & sub-bab terpilih.
            $catalogByKey = collect($pricingCatalog)->keyBy('template_key');
            $chapterNumber = collect($chapterMeta)->map(fn ($m) => $m['number'])->all();
            $quickTemplates = collect($allTemplates)->map(function ($tpl) use ($catalogByKey, $chapterNumber) {
                $row = $catalogByKey[$tpl['template_key'] ?? $tpl['key'] ?? ''] ?? [];

                return [
                    'name' => $tpl['name'],
                    'img' => $tpl['img'] ?? '',
                    'tier' => $tpl['tier'] ?? '',
                    'price' => $tpl['price'] ?? '',
                    'badge' => $tpl['badge'] ?? '',
                    'cat' => $tpl['category_label'] ?? '',
                    'bab' => $chapterNumber[$tpl['category_label'] ?? ''] ?? 0,
                    'sub' => $row['l2_subbab'] ?? '',
                    'style' => $row['l3_style'] ?? '',
                    'color' => $row['l4_color_name'] ?? '',
                ];
            })->values()->all();
        @endphp

        @if($selectedTheme || $selectedPackage)
            <div id="selectedThemeBanner" class="mb-6 p-3.5 sm:p-4 rounded-2xl bg-brand/10 border border-brand/20 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <span class="text-xl sm:text-2xl shrink-0">✨</span>
                    <div class="min-w-0">
                        <b class="text-xs font-bold text-ink block leading-tight truncate">Pilihan Desain / Paket Terpilih</b>
                        <span id="selectedThemeBannerText" class="text-xs text-brand font-semibold block truncate">
                            Tema: {{ $selectedTheme }} • {{ $selectedPackage }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="openTemplateModal()" class="px-3 py-1 rounded-full text-xs font-bold bg-white text-ink hover:text-brand border border-ink/15 shadow-sm transition cursor-pointer">
                        Ganti Desain
                    </button>
                    <button type="button" onclick="openPreviewModal()" class="hidden sm:inline-flex px-3 py-1 rounded-full text-xs font-bold bg-brand text-white hover:bg-accent shadow-sm transition cursor-pointer">
                        Preview
                    </button>
                </div>
            </div>
        @endif

        {{-- BUILDER FORM --}}
        <form action="{{ route('invitation.store') }}" method="POST" enctype="multipart/form-data" id="invitationBuilderForm" novalidate class="bg-white rounded-3xl p-6 sm:p-8 shadow-md border border-brand/15">
            @csrf
            <input type="hidden" name="selected_theme" id="selectedThemeInput" value="{{ $selectedTheme }}">
            <input type="hidden" name="sub_category" id="hiddenSubCategoryInput" value="{{ $selectedSubCat }}">
            <input type="hidden" name="groom_photo_base64" id="groomPhotoBase64">
            <input type="hidden" name="bride_photo_base64" id="bridePhotoBase64">
            <input type="hidden" name="cover_photo_base64" id="coverPhotoBase64">
            <input type="hidden" name="gallery_photos_base64" id="galleryPhotosBase64">

            {{-- ========================================================
                 LANGKAH 1: KATEGORI (BAB & SUB-BAB) & INFO UTAMA
            ======================================================== --}}
            <div id="stepPanel1" class="step-panel active space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Langkah 1</span>
                    <h2 class="font-serif text-2xl font-bold text-ink">Bab &amp; Sub-Bab Kategori Acara</h2>
                    <p class="text-xs text-ink2 mt-1">Pilih bab kategori acara utama dan tentukan sub-pilihan spesifik sesuai konsep perayaan Anda.</p>
                </div>

                {{-- ========================================================
                     PILIHAN BAB & SUB-BAB KATEGORI (BERDASARKAN STRUKTUR BAB)
                ======================================================== --}}
                <div class="space-y-4">
                    <!-- 1. Header Bab -->
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink2">
                            1. Pilih Bab Kategori Undangan *
                        </label>
                        <span class="text-[11px] text-brand font-semibold">6 Bab Kategori</span>
                    </div>

                    <!-- 6 Bab Grid Cards -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" id="chapterCategoryGrid">
                        @foreach($categoryChapters as $catKey => $chapter)
                            <label class="cursor-pointer group">
                                <input type="radio" name="category" value="{{ $catKey }}" class="peer sr-only" 
                                       {{ $selectedCat === $catKey ? 'checked' : '' }} 
                                       onchange="onSelectCategoryChapter('{{ $catKey }}')">
                                <div class="p-3.5 rounded-2xl border-2 border-ink/15 bg-white group-hover:border-brand/40 peer-checked:border-brand peer-checked:bg-blush peer-checked:shadow-sm transition h-full flex flex-col justify-between relative overflow-hidden">
                                    <div>
                                        <div class="flex items-center justify-between gap-1 mb-1.5">
                                            <span class="text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $chapter['badge'] === 'Prioritas Utama' ? 'bg-brand text-white' : 'bg-sunk text-ink2' }}">
                                                Bab {{ $chapter['number'] }}
                                            </span>
                                            @if(!empty($chapter['badge']) && $chapter['badge'] === 'Prioritas Utama')
                                                <span class="text-[9px] font-bold text-brand flex items-center gap-0.5">
                                                    ★ Prioritas
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-xl shrink-0">{{ $chapter['icon'] }}</span>
                                            <b class="text-xs font-bold text-ink leading-tight block">{{ $chapter['title'] }}</b>
                                        </div>
                                        <p class="text-[10px] text-ink3 line-clamp-2 leading-relaxed">
                                            {{ $chapter['desc'] }}
                                        </p>
                                    </div>
                                    <div class="mt-2.5 pt-2 border-t border-ink/10 flex items-center justify-between text-[10px] text-ink3">
                                        <span class="font-medium">{{ count($chapter['sub_categories']) }} Sub • {{ $chapter['total_templates'] }} Template</span>
                                        <span class="text-brand font-bold text-xs opacity-0 peer-checked:opacity-100 transition">✓ Terpilih</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <!-- 2. Sub-Bab Selection Box (Dropdown) -->
                    <div id="subCategoryContainer" class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-sunk/80 via-blush/60 to-white border-2 border-brand/20 shadow-sm space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-brand/10 text-brand grid place-items-center text-xs font-bold">📋</span>
                                    <label for="subCategorySelect" class="text-xs font-bold text-ink uppercase tracking-wider">
                                        2. Pilih Sub-Bab / Spesifikasi Acara *
                                    </label>
                                </div>
                                <p class="text-[11px] text-ink2 mt-0.5" id="subCategoryHelperText">
                                    Pilih sub-kategori spesifik untuk perayaan <b id="subCatChapterNameDisplay" class="text-brand">{{ $categoryChapters[$selectedCat]['title'] ?? 'Undangan' }}</b>:
                                </p>
                            </div>
                            
                            <span id="activeSubCatBadge" class="self-start sm:self-auto text-[10px] font-bold px-3 py-1 rounded-full bg-white border border-brand/30 text-brand shadow-xs">
                                ✓ {{ $selectedSubCat }}
                            </span>
                        </div>

                        <!-- Dropdown Selector -->
                        <div class="relative">
                            <select name="sub_category" id="subCategorySelect" onchange="onSubCategoryChange(this.value)"
                                    class="w-full rounded-xl border border-ink/20 px-3.5 py-3 text-xs sm:text-sm font-semibold bg-white text-ink focus:outline-none focus:ring-2 focus:ring-brand shadow-sm cursor-pointer appearance-none pr-10">
                                @if(isset($categoryChapters[$selectedCat]))
                                    @foreach($categoryChapters[$selectedCat]['sub_categories'] as $subItem)
                                        <option value="{{ $subItem }}" {{ $selectedSubCat === $subItem ? 'selected' : '' }}>
                                            {{ $subItem }} ({{ $categoryChapters[$selectedCat]['sub_counts'][$subItem] ?? 0 }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-ink2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Gaya Desain & Tema Warna (L3 & L4) --}}
                <div id="styleColorContainer" class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-white via-blush/40 to-sunk/70 border-2 border-brand/20 shadow-sm space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand/10 text-brand grid place-items-center text-xs font-bold">🎨</span>
                            <label class="text-xs font-bold text-ink uppercase tracking-wider">
                                3. Pilih Gaya Desain &amp; Tema Warna Template *
                            </label>
                        </div>
                        <span id="styleCountBadge" class="self-start sm:self-auto text-[10px] font-bold px-3 py-1 rounded-full bg-white border border-brand/30 text-brand shadow-xs">0 Gaya • 0 Warna</span>
                    </div>
                    <div id="stylePills" class="flex flex-wrap gap-2"></div>
                    <div id="colorSwatches" class="grid grid-cols-1 sm:grid-cols-2 gap-2"></div>
                    <button type="button" onclick="selectCustomStyle()" id="customStyleBtn"
                            class="w-full min-h-[44px] rounded-xl border-2 border-dashed border-purple-300 bg-purple-50/70 text-purple-800 text-[11px] font-bold uppercase tracking-wider hover:bg-purple-100 transition">
                        🎨 Request Warna &amp; Gaya Kustom (Rp280.000)
                    </button>
                    <p id="styleHelperText" class="text-[11px] text-ink3 leading-relaxed">
                        Pilih gaya lalu warna. Paket harga di bawah akan menyesuaikan otomatis sesuai kompleksitas desain.
                    </p>
                </div>

                {{-- Pilihan Paket & Tingkat Desain --}}
                <div class="space-y-2 pt-2 border-t border-ink/10">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Pilih Paket &amp; Tingkat Desain *</label>
                        <span class="text-[11px] text-brand font-semibold">4 Pilihan Tingkat</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="selected_package" value="Paket Basic - Rp50.000" class="peer sr-only"
                                   {{ str_contains(strtolower($selectedPackage ?? ''), 'basic') || (!$selectedPackage && !request('theme')) ? 'checked' : '' }}
                                   onchange="onPackageSelect(this.value)">
                            <div id="pkgCard-basic" data-tier="basic" class="pkg-card p-3.5 rounded-2xl border-2 border-ink/15 bg-white text-center peer-checked:border-emerald-500 peer-checked:bg-emerald-50/50 transition h-full flex flex-col justify-between relative">
                                <div>
                                    <span class="text-xs font-bold text-emerald-800 block">🟢 Basic</span>
                                    <b class="text-sm font-bold text-ink block mt-0.5">Rp50.000</b>
                                    <span class="text-[10px] text-ink3 block mt-1">Desain Standar / Biasa</span>
                                </div>
                                <span class="text-[9px] font-bold text-emerald-700 bg-emerald-100 rounded-full py-0.5 px-2 mt-2">Paling Hemat</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="selected_package" value="Paket Premium - Rp110.000" class="peer sr-only"
                                   {{ str_contains(strtolower($selectedPackage ?? ''), 'premium') ? 'checked' : '' }}
                                   onchange="onPackageSelect(this.value)">
                            <div id="pkgCard-premium" data-tier="premium" class="pkg-card p-3.5 rounded-2xl border-2 border-ink/15 bg-white text-center peer-checked:border-blue-500 peer-checked:bg-blue-50/50 transition h-full flex flex-col justify-between relative">
                                <div>
                                    <span class="text-xs font-bold text-blue-800 block">🔵 Premium</span>
                                    <b class="text-sm font-bold text-ink block mt-0.5">Rp110.000</b>
                                    <span class="text-[10px] text-ink3 block mt-1">Desain Modern &amp; Elegan</span>
                                </div>
                                <span class="text-[9px] font-bold text-blue-700 bg-blue-100 rounded-full py-0.5 px-2 mt-2">+ Amplop Digital</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="selected_package" value="Paket Eksklusif - Rp180.000" class="peer sr-only"
                                   {{ str_contains(strtolower($selectedPackage ?? ''), 'eksklusif') ? 'checked' : '' }}
                                   onchange="onPackageSelect(this.value)">
                            <div id="pkgCard-eksklusif" data-tier="eksklusif" class="pkg-card p-3.5 rounded-2xl border-2 border-ink/15 bg-white text-center peer-checked:border-brand peer-checked:bg-rose-50/50 transition h-full flex flex-col justify-between relative">
                                <div>
                                    <span class="text-xs font-bold text-brand block">🔴 Eksklusif</span>
                                    <b class="text-sm font-bold text-ink block mt-0.5">Rp180.000</b>
                                    <span class="text-[10px] text-ink3 block mt-1">Desain 3D &amp; Adat</span>
                                </div>
                                <span class="text-[9px] font-bold text-white bg-brand rounded-full py-0.5 px-2 mt-2">Tamu Tanpa Batas</span>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="selected_package" value="Paket Kustom - Rp280.000" class="peer sr-only"
                                   {{ str_contains(strtolower($selectedPackage ?? ''), 'kustom') || str_contains(strtolower($selectedPackage ?? ''), 'luxury') ? 'checked' : '' }}
                                   onchange="onPackageSelect(this.value)">
                            <div id="pkgCard-kustom" data-tier="kustom" class="pkg-card p-3.5 rounded-2xl border-2 border-ink/15 bg-white text-center peer-checked:border-purple-500 peer-checked:bg-purple-50/50 transition h-full flex flex-col justify-between relative">
                                <div>
                                    <span class="text-xs font-bold text-purple-800 block">✨ Kustom</span>
                                    <b class="text-sm font-bold text-ink block mt-0.5">Rp280.000</b>
                                    <span class="text-[10px] text-ink3 block mt-1">Request Desain Bebas</span>
                                </div>
                                <span class="text-[9px] font-bold text-purple-700 bg-purple-100 rounded-full py-0.5 px-2 mt-2">Full Request 1-on-1</span>
                            </div>
                        </label>
                    </div>

                    {{-- Dynamic Custom Request Box (appears if Kustom is chosen) --}}
                    <div id="customRequestBox" class="{{ str_contains(strtolower($selectedPackage ?? ''), 'kustom') || str_contains(strtolower($selectedPackage ?? ''), 'luxury') ? '' : 'hidden' }} mt-3 p-4 rounded-2xl bg-purple-50/80 border border-purple-200 space-y-2">
                        <div class="flex items-center justify-between">
                            <b class="text-xs font-bold text-purple-900 flex items-center gap-1.5">
                                <span>🎨</span> Request Konsep Desain Sesuai Keinginan Anda
                            </b>
                            <span class="text-[10px] font-bold text-purple-700 bg-purple-100 px-2.5 py-0.5 rounded-full">Paket Kustom VIP</span>
                        </div>
                        <p class="text-[11px] text-purple-800 leading-relaxed">
                            Jelaskan konsep tema, kombinasi warna impian, ornamen adat langka, animasi latar, atau sertakan tautan referensi (Pinterest/Canva/Instagram) yang Anda inginkan:
                        </p>
                        <textarea name="custom_design_request" id="customDesignRequestInput" rows="2"
                                  placeholder="Contoh: Saya ingin tema perpaduan adat Bugis & modern dengan warna terracotta gold, ada animasi daun gugur, dan layout cover sinematik..."
                                  class="w-full rounded-xl border border-purple-300 p-3 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('custom_design_request') }}</textarea>
                        <input type="hidden" name="custom_design" id="customDesignHidden" value="{{ old('custom_design') }}">
                    </div>

                    {{-- ============ STUDIO DESAIN KUSTOM (paket Rp280.000) ============ --}}
                    <div id="kustomDesignStudio" class="hidden mt-3 p-4 rounded-2xl bg-white border-2 border-purple-300 space-y-4">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <b class="text-xs font-bold text-purple-900 flex items-center gap-1.5">
                                <span>🎛️</span> Studio Kustomisasi Desain
                            </b>
                            <button type="button" onclick="resetKustomStudio()"
                                    class="px-3 py-1.5 rounded-full bg-purple-100 text-purple-800 text-[10px] font-bold hover:bg-purple-200">
                                🔄 Reset ke Desain Bawaan Template
                            </button>
                        </div>

                        {{-- 1. Warna --}}
                        <div class="space-y-2">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">1. Palet &amp; Warna</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <label class="space-y-1 block">
                                    <span class="block text-[10px] text-ink3 font-semibold">Latar Halaman (cBg)</span>
                                    <input type="color" id="kdColorBg" name="cBg" data-kustom="cBg" value="#F3F8FC" class="kustom-color w-full h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" aria-label="Latar Belakang (cBg)">
                                </label>
                                <label class="space-y-1 block">
                                    <span class="block text-[10px] text-ink3 font-semibold">Kartu (cCard)</span>
                                    <input type="color" id="kdColorCard" name="cCard" data-kustom="cCard" value="#FFFFFF" class="kustom-color w-full h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" aria-label="Permukaan Kartu (cCard)">
                                </label>
                                <label class="space-y-1 block">
                                    <span class="block text-[10px] text-ink3 font-semibold">Aksen / Ornamen (cAcc)</span>
                                    <input type="color" id="kdColorAccent" name="cAcc" data-kustom="cAcc" value="#1D6FA5" class="kustom-color w-full h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" aria-label="Aksen dan Ornamen (cAcc)">
                                </label>
                                <label class="space-y-1 block">
                                    <span class="block text-[10px] text-ink3 font-semibold">Teks Utama (cTxt)</span>
                                    <input type="color" id="kdColorText" name="cTxt" data-kustom="cTxt" value="#102A43" class="kustom-color w-full h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" aria-label="Teks Utama (cTxt)">
                                </label>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span id="kdContrastBadge" class="hidden text-[10px] font-bold text-amber-800 bg-amber-100 px-2.5 py-1 rounded-full">
                                    ⚠️ Kontras teks terlalu rendah
                                </span>
                                <button type="button" id="kdContrastFix" onclick="fixKustomContrast()"
                                        class="hidden px-3 py-1.5 rounded-full bg-amber-500 text-white text-[10px] font-bold hover:bg-amber-600 active:scale-95 transition">
                                    Perbaiki Kontras Otomatis
                                </button>
                            </div>
                            <p id="kdContrastNote" class="hidden text-[10px] font-semibold text-emerald-700"></p>
                        </div>

                        {{-- 2. Gerbang --}}
                        <div class="grid sm:grid-cols-2 gap-3">
                            <label class="space-y-1 block">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">2. Model Gerbang</span>
                                <select id="kdGate" class="kustom-input w-full rounded-xl border border-ink/20 px-3 py-2 text-[11px] font-semibold bg-white">
                                    <option value="">Ikut template</option>
                                    <option value="gunungan">Adat Jawa — Gebyok &amp; Gunungan</option>
                                    <option value="arch">Adat Sunda / Melengkung</option>
                                    <option value="candi">Adat Nusantara — Candi Bentar</option>
                                    <option value="mihrab">Islami — Mihrab</option>
                                    <option value="straight">Minimalis / Straight</option>
                                </select>
                            </label>
                            <label class="space-y-1 block">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">4a. Pasangan Font</span>
                                <select id="kdFont" class="kustom-input w-full rounded-xl border border-ink/20 px-3 py-2 text-[11px] font-semibold bg-white">
                                    <option value="">Ikut template</option>
                                    <option value="heritage">Royal Heritage Serif</option>
                                    <option value="script">Romantic Script</option>
                                    <option value="editorial">Modern Editorial</option>
                                    <option value="islamic">Islamic Classic</option>
                                </select>
                            </label>
                            <label class="space-y-1 block">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">3a. Bentuk Partikel</span>
                                <select id="kdParticle" class="kustom-input w-full rounded-xl border border-ink/20 px-3 py-2 text-[11px] font-semibold bg-white">
                                    <option value="">Ikut template</option>
                                    <option value="jasmine">Kuntum Melati</option>
                                    <option value="petal">Kelopak Mawar</option>
                                    <option value="firefly">Kunang-Kunang</option>
                                    <option value="diamond">Serpihan Songket</option>
                                    <option value="frangipani">Bunga Kamboja</option>
                                    <option value="bokeh">Bokeh Lembut</option>
                                    <option value="star">Bintang Islami</option>
                                    <option value="sakura">Sakura</option>
                                    <option value="off">Nonaktif</option>
                                </select>
                            </label>
                            <label class="space-y-1 block">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">3b. Intensitas Efek</span>
                                <select id="kdIntensity" class="kustom-input w-full rounded-xl border border-ink/20 px-3 py-2 text-[11px] font-semibold bg-white">
                                    <option value="0.7">Halus (0.7x)</option>
                                    <option value="1" selected>Seimbang (1.0x)</option>
                                    <option value="1.4">Dramatis (1.4x)</option>
                                </select>
                            </label>
                            <label class="space-y-1 block">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">4b. Bingkai Potret</span>
                                <select id="kdFrame" class="kustom-input w-full rounded-xl border border-ink/20 px-3 py-2 text-[11px] font-semibold bg-white">
                                    <option value="">Ikut template</option>
                                    <option value="gunungan">Gunungan</option>
                                    <option value="siger">Siger</option>
                                    <option value="bagonjong">Bagonjong</option>
                                    <option value="arch">Lengkung Klasik</option>
                                    <option value="oval">Oval</option>
                                    <option value="pill">Pil Modern</option>
                                    <option value="octagon">Oktagon Art-Deco</option>
                                    <option value="rect">Persegi</option>
                                </select>
                            </label>
                            <label class="space-y-1 block">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">6. Overlay Foto Sampul</span>
                                <input type="range" id="kdOverlay" min="20" max="85" value="55" class="kustom-input w-full">
                                <span class="block text-[10px] text-ink3"><b id="kdOverlayValue">55</b>% peredupan</span>
                            </label>
                        </div>

                        {{-- 5. Seksi --}}
                        <div class="space-y-1">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">5. Seksi yang Ditampilkan</span>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
                                @foreach(['story' => 'Kisah Perjalanan', 'gallery' => 'Galeri Foto', 'dresscode' => 'Dresscode', 'gift' => 'Amplop Digital', 'wishes' => 'Ucapan & Doa'] as $hideKey => $hideLabel)
                                    <label class="flex items-center gap-1.5 text-[11px] text-ink2 font-semibold">
                                        <input type="checkbox" class="kustom-section" value="{{ $hideKey }}" checked>
                                        {{ $hideLabel }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- 7. Label Tombol Gerbang --}}
                        <div class="space-y-1">
                            <label class="space-y-1 block">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-purple-800">7. Label Tombol Gerbang (cBtn)</span>
                                <input type="text" id="kdGateLabel" name="cBtn" data-kustom="cBtn" class="kustom-input w-full rounded-xl border border-ink/20 px-3 py-2 text-[11px] font-semibold" placeholder="Buka Undangan">
                            </label>
                        </div>
                    </div>
                </div>
                <div class="space-y-3 pt-5 mt-3 border-t border-ink/10">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Desain Sesuai Kategori Terpilih</label>
                        <span id="quickTemplateCount" class="text-[10px] font-bold text-brand bg-brand/10 px-2.5 py-1 rounded-full whitespace-nowrap">— desain</span>
                    </div>
                    <div class="rounded-2xl border border-ink/10 bg-sunk/45 p-2.5 sm:p-3">
                        <div id="quickTemplateStrip" class="flex gap-3 overflow-x-auto pb-2 px-0.5 snap-x [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"></div>
                    </div>
                    <p class="text-[10px] leading-relaxed text-ink3 px-1" id="quickTemplateHint">Geser untuk melihat desain lain pada bab &amp; sub-bab yang sama.</p>
                </div>

                {{-- Template Desain Aktif Card (Bisa diganti kapan saja via modal & dipreview) --}}
                <div class="space-y-3 pt-5 mt-4 border-t border-ink/10">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Template Desain Terpilih *</label>
                    </div>

                    <div id="activeTemplateCard" class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-brand/5 via-blush to-amber-50/40 border-2 border-brand/20 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <div class="relative w-16 h-20 sm:w-20 sm:h-24 rounded-xl overflow-hidden shadow-md border border-brand/20 shrink-0 bg-sunk">
                                <img id="activeTemplateImg" src="{{ $currentTemplate['img'] }}" alt="{{ $currentTemplate['name'] }}" class="w-full h-full object-cover">
                                <span class="absolute top-1 right-1 w-5 h-5 rounded-full bg-brand text-white text-[10px] grid place-items-center font-bold shadow">
                                    ✓
                                </span>
                            </div>
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span id="activeTemplateBadge" class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-brand text-white">
                                        {{ $currentTemplate['badge'] }}
                                    </span>
                                    <span id="activeTemplatePrice" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white border border-ink/15 text-ink">
                                        {{ $currentTemplate['price'] }}
                                    </span>
                                </div>
                                <h3 id="activeTemplateTitle" class="font-serif text-lg sm:text-xl font-bold text-ink leading-tight">
                                    {{ $currentTemplate['name'] }}
                                </h3>
                                <p id="activeTemplateDesc" class="text-[11px] text-ink2 line-clamp-2 max-w-md">
                                    {{ $currentTemplate['desc'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto justify-end shrink-0">
                            <button type="button" onclick="openTemplateModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-ink hover:text-brand bg-white hover:bg-sunk transition flex items-center gap-1.5 border border-ink/15 shadow-sm">
                                <span>🎨</span> <span>Ganti Template</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Judul / Event Heading --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink2">
                        Judul / Kata Pembuka (Event Heading)
                    </label>
                    <input type="text" name="event_heading" id="eventHeadingInput" value="{{ old('event_heading') }}"
                           placeholder="Contoh: WALIMATUL 'URSY"
                           class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                    
                    {{-- Quick Chip Selectors: menyesuaikan bab yang dipilih --}}
                    <div class="flex flex-wrap gap-1.5 pt-1" id="headingPresets">
                        <span class="text-[11px] text-ink3 self-center mr-1">Pilihan Cepat:</span>
                        <span class="text-[11px] text-ink3">Pilih bab dulu untuk melihat preset judul.</span>
                    </div>
                </div>

                {{-- Tanggal Pernikahan / Acara Utama --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Tanggal Hari-H Acara *</label>
                            <span class="text-[10px] font-semibold text-brand bg-brand/10 px-2 py-0.5 rounded-full">Tanggal Utama</span>
                        </div>
                        <input type="date" name="wedding_date" id="weddingDateInput" value="{{ old('wedding_date') }}" required
                               class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        <p class="text-[10px] text-ink3">Tanggal ini otomatis menjadi patokan hitung mundur dan mengisi seluruh jadwal acara.</p>
                    </div>

                    {{-- URL Slug Kustom --}}
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Tautan Khusus (Slug Link)</label>
                        <div class="flex items-center rounded-2xl border border-ink/20 overflow-hidden focus-within:ring-2 focus-within:ring-brand">
                            <span class="bg-sunk px-3 py-3 text-[11px] font-mono text-ink3 border-r border-ink/10">/undangan/</span>
                            <input type="text" name="slug" id="slugInput" value="{{ old('slug') }}" placeholder="Contoh: rizky-amanda"
                                   class="w-full px-3 py-3 text-xs font-semibold focus:outline-none">
                        </div>
                        <p id="slugHint" class="text-[10px] text-ink3">Biarkan kosong untuk otomatis dibuat dari nama tokoh / mempelai.</p>
                    </div>
                </div>

                {{-- Foto Cover Utama --}}
                <div class="space-y-2 pt-2 border-t border-ink/10">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Foto Sampul Depan (Cover Photo)</label>
                    <div class="flex flex-col sm:flex-row items-center gap-4 p-4 rounded-2xl bg-sunk/50 border border-ink/10">
                        <div class="w-24 h-24 rounded-2xl bg-white border border-ink/15 overflow-hidden shrink-0 shadow-sm grid place-items-center">
                            <img id="coverPreviewImg" src="https://images.unsplash.com/photo-1519741497674-611481863552?w=400" class="w-full h-full object-cover" alt="Preview Cover">
                        </div>
                        <div class="space-y-1.5 flex-1">
                            <input type="file" name="cover_photo" id="coverPhotoInput" accept="image/*" onchange="previewImageFile(this, 'coverPreviewImg')"
                                   class="block w-full text-xs text-ink3 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand file:text-white hover:file:bg-accent cursor-pointer">
                            <p class="text-[10px] text-ink3">Format JPG, PNG, atau WEBP (Maksimal 5 MB). Foto ini akan menjadi latar belakang amplop pembuka.</p>
                        </div>
                    </div>
                </div>

                {{-- Kutipan / Ayat / Doa --}}
                <div class="space-y-1.5 pt-2 border-t border-ink/10">
                    <label id="quoteSectionLabel" class="block text-xs font-bold uppercase tracking-wider text-ink2">Kutipan Ayat Suci / Kata Mutiara (Quote)</label>
                    <textarea name="quote" id="quoteInput" rows="3"
                              placeholder="Tuliskan kutipan ayat suci, mutiara kata, atau doa restu (Contoh: QS. Ar-Rum: 21)..."
                              class="w-full rounded-2xl border border-ink/20 p-4 text-xs focus:outline-none focus:ring-2 focus:ring-brand leading-relaxed">{{ old('quote') }}</textarea>

                    <div id="quoteQuickChips" class="flex flex-wrap gap-1.5 pt-1">
                        <span class="text-[11px] text-ink3 self-center mr-1">Contoh Teks Cepat:</span>
                        <button type="button" onclick="setQuote('islamic')" class="px-2.5 py-1 rounded-full bg-sunk hover:bg-brand/10 text-[11px] font-semibold text-ink2">QS. Ar-Rum: 21</button>
                        <button type="button" onclick="setQuote('christian')" class="px-2.5 py-1 rounded-full bg-sunk hover:bg-brand/10 text-[11px] font-semibold text-ink2">1 Korintus 13:4-7</button>
                        <button type="button" onclick="setQuote('general')" class="px-2.5 py-1 rounded-full bg-sunk hover:bg-brand/10 text-[11px] font-semibold text-ink2">Puisi Romantis</button>
                    </div>

                    {{-- Pustaka kutipan: pilih dari daftar atau acak --}}
                    <div class="flex items-center gap-1.5 pt-1.5">
                        <div class="relative flex-1 min-w-0">
                            <select id="quoteLibrarySelect" onchange="applyLibraryQuote(this.value)"
                                    class="w-full rounded-xl border border-ink/20 px-3 py-2 text-[11px] font-semibold bg-white text-ink focus:outline-none focus:ring-2 focus:ring-brand appearance-none pr-8 cursor-pointer">
                                <option value="">Pustaka kutipan…</option>
                            </select>
                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-ink3 text-[10px]">▾</span>
                        </div>
                        <button type="button" onclick="randomQuote()"
                                class="shrink-0 px-3 py-2 rounded-xl bg-ink text-white text-[11px] font-bold hover:bg-ink/90 flex items-center gap-1">
                            <span>🎲</span> Acak
                        </button>
                    </div>
                </div>
            </div>

            {{-- ========================================================
                 LANGKAH 2: INFORMASI TOKOH / MEMPELAI / YANG BERSANGKUTAN
            ======================================================== --}}
            <div id="stepPanel2" class="step-panel space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Langkah 2</span>
                    <h2 id="step2Title" class="font-serif text-2xl font-bold text-ink">Profil Mempelai</h2>
                    <p id="step2Desc" class="text-xs text-ink2 mt-1">Masukkan nama, gelar, urutan keluarga, dan foto masing-masing pihak.</p>
                </div>

                {{-- Urutan Tampil --}}
                <div id="displayOrderContainer" class="p-3.5 rounded-2xl bg-sunk/60 border border-ink/10 flex items-center justify-between gap-4">
                    <span id="displayOrderLabel" class="text-xs font-bold text-ink">Urutan Tampilan di Undangan:</span>
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="radio" name="display_order" value="groom_first" checked class="text-brand focus:ring-brand">
                            <span id="labelOrderFirst">Pria Dulu</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="radio" name="display_order" value="bride_first" class="text-brand focus:ring-brand">
                            <span id="labelOrderSecond">Wanita Dulu</span>
                        </label>
                    </div>
                </div>

                {{-- Tokoh / Pihak 1 (Groom / Yang Bersangkutan / Almarhum) --}}
                <div class="p-5 rounded-3xl bg-blush/60 border border-brand/20 space-y-4">
                    <b class="text-sm font-bold text-brand flex items-center gap-2">
                        <span id="labelGroomTitle">🤵 Mempelai Pria</span>
                    </b>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label id="labelGroomNick" class="block text-xs font-bold uppercase tracking-wider text-ink2">Nama Panggilan *</label>
                            <input type="text" name="groom_name" id="groomNameInput" value="{{ old('groom_name') }}" required oninput="autoSuggestSlug()"
                                   placeholder="Contoh: Rizky"
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>

                        <div class="space-y-1.5">
                            <label id="labelGroomFull" class="block text-xs font-bold uppercase tracking-wider text-ink2">Nama Lengkap &amp; Gelar</label>
                            <input type="text" name="groom_fullname" id="groomFullNameInput" value="{{ old('groom_fullname') }}"
                                   placeholder="Contoh: Rizky Pratama, S.Kom."
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label id="labelGroomExtra" class="block text-xs font-bold uppercase tracking-wider text-ink2">Urutan Anak (Birth Order)</label>
                            <input type="text" name="groom_birth_order" id="groomBirthOrderInput" value="{{ old('groom_birth_order') }}"
                                   placeholder="Contoh: Putra Pertama / Putra Kedua / Putra Bungsu"
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>

                        <div class="space-y-1.5">
                            <label id="labelGroomPhoto" class="block text-xs font-bold uppercase tracking-wider text-ink2">Upload Foto Pria</label>
                            <div class="flex items-center gap-3">
                                <img id="groomPreviewImg" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200" class="w-12 h-12 rounded-full object-cover border border-ink/20 shrink-0 shadow-sm">
                                <div class="flex-1 space-y-1">
                                    <input type="file" name="groom_photo" id="groomPhotoInput" accept="image/*" onchange="previewImageFile(this, 'groomPreviewImg')"
                                           class="block w-full text-xs text-ink3 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand/10 file:text-brand hover:file:bg-brand hover:file:text-white cursor-pointer">
                                    <div class="flex items-center justify-between gap-2 pt-0.5">
                                        <p class="text-[10px] text-ink3">Maksimal 5 MB</p>
                                        <button type="button" onclick="resetUploadedPhoto('groom', 'groomPhotoInput', 'groomPreviewImg', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200')" class="text-[10px] text-ink3 hover:text-brand underline cursor-pointer">Reset ke foto bawaan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tokoh / Pihak 2 (Bride / Pendamping / Ahli Waris) --}}
                <div class="p-5 rounded-3xl bg-blush/60 border border-brand/20 space-y-4">
                    <b class="text-sm font-bold text-brand flex items-center gap-2">
                        <span id="labelBrideTitle">👰 Mempelai Wanita</span>
                    </b>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label id="labelBrideNick" class="block text-xs font-bold uppercase tracking-wider text-ink2">Nama Panggilan *</label>
                            <input type="text" name="bride_name" id="brideNameInput" value="{{ old('bride_name') }}" oninput="autoSuggestSlug()"
                                   placeholder="Contoh: Amanda"
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>

                        <div class="space-y-1.5">
                            <label id="labelBrideFull" class="block text-xs font-bold uppercase tracking-wider text-ink2">Nama Lengkap &amp; Gelar</label>
                            <input type="text" name="bride_fullname" id="brideFullNameInput" value="{{ old('bride_fullname') }}"
                                   placeholder="Contoh: Amanda Putri Sastro, S.E."
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label id="labelBrideExtra" class="block text-xs font-bold uppercase tracking-wider text-ink2">Urutan Anak (Birth Order)</label>
                            <input type="text" name="bride_birth_order" id="brideBirthOrderInput" value="{{ old('bride_birth_order') }}"
                                   placeholder="Contoh: Putri Kedua / Putri Bungsu / Putri Tunggal"
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>

                        <div class="space-y-1.5">
                            <label id="labelBridePhoto" class="block text-xs font-bold uppercase tracking-wider text-ink2">Upload Foto Wanita</label>
                            <div class="flex items-center gap-3">
                                <img id="bridePreviewImg" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200" class="w-12 h-12 rounded-full object-cover border border-ink/20 shrink-0 shadow-sm">
                                <div class="flex-1 space-y-1">
                                    <input type="file" name="bride_photo" id="bridePhotoInput" accept="image/*" onchange="previewImageFile(this, 'bridePreviewImg')"
                                           class="block w-full text-xs text-ink3 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand/10 file:text-brand hover:file:bg-brand hover:file:text-white cursor-pointer">
                                    <div class="flex items-center justify-between gap-2 pt-0.5">
                                        <p class="text-[10px] text-ink3">Maksimal 5 MB</p>
                                        <button type="button" onclick="resetUploadedPhoto('bride', 'bridePhotoInput', 'bridePreviewImg', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200')" class="text-[10px] text-ink3 hover:text-brand underline cursor-pointer">Reset ke foto bawaan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ========================================================
                 LANGKAH 3: KELUARGA & ORANG TUA / AHLI WARIS
            ======================================================== --}}
            <div id="stepPanel3" class="step-panel space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Langkah 3</span>
                    <h2 id="step3Title" class="font-serif text-2xl font-bold text-ink">Informasi Orang Tua &amp; Keluarga</h2>
                    <p id="step3Desc" class="text-xs text-ink2 mt-1">Informasi kedua orang tua yang mengundang dan memberikan restu.</p>
                </div>

                {{-- Keluarga 1 --}}
                <div class="p-5 rounded-3xl bg-white border border-ink/15 shadow-sm space-y-4">
                    <b id="family1Title" class="text-xs font-bold uppercase tracking-wider text-ink block">Keluarga Mempelai Pria</b>
                    
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label id="family1FatherLabel" class="block text-xs font-semibold text-ink2">Nama Ayah</label>
                            <input type="text" name="groom_father" id="groomFatherInput" value="{{ old('groom_father') }}"
                                   placeholder="Contoh: Bapak Bambang Sudiro"
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>

                        <div class="space-y-1.5">
                            <label id="family1MotherLabel" class="block text-xs font-semibold text-ink2">Nama Ibu</label>
                            <input type="text" name="groom_mother" id="groomMotherInput" value="{{ old('groom_mother') }}"
                                   placeholder="Contoh: Ibu Endang Sulastri"
                                   class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label id="family1CityLabel" class="block text-xs font-semibold text-ink2">Kota Asal / Domisili Keluarga Pria</label>
                        <input type="text" name="groom_city" id="groomCityInput" value="{{ old('groom_city') }}"
                               placeholder="Contoh: Jakarta Selatan / Surabaya"
                               class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                    </div>
                </div>

                {{-- Keluarga 2 / Hubungan Masyarakat & Narahubung --}}
                <div class="p-5 rounded-3xl bg-white border border-ink/15 shadow-sm space-y-4">
                    <b id="family2Title" class="text-xs font-bold uppercase tracking-wider text-ink block">Keluarga Mempelai Wanita</b>
                    
                    <div class="grid sm:grid-cols-2 gap-4">
                        {{-- Kolom / Kontak 1 --}}
                        <div class="space-y-3">
                            <div class="space-y-1.5">
                                <label id="family2FatherLabel" class="block text-xs font-semibold text-ink2">Nama Ayah</label>
                                <input type="text" name="bride_father" id="brideFatherInput" value="{{ old('bride_father') }}"
                                       placeholder="Contoh: Bapak Ir. Suryo Broto"
                                       class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                            </div>

                            <div id="contactPhone1Wrap" class="hidden space-y-1.5">
                                <label id="contactPhone1Label" class="block text-xs font-semibold text-ink2">Nomor HP / WhatsApp CP 1</label>
                                <input type="tel" name="cp_phone_1" id="cpPhone1Input" value="{{ old('cp_phone_1') }}"
                                       inputmode="tel" placeholder="Contoh: 0812 3456 7890"
                                       class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                            </div>
                        </div>

                        {{-- Kolom / Kontak 2 --}}
                        <div class="space-y-3">
                            <div class="space-y-1.5">
                                <label id="family2MotherLabel" class="block text-xs font-semibold text-ink2">Nama Ibu</label>
                                <input type="text" name="bride_mother" id="brideMotherInput" value="{{ old('bride_mother') }}"
                                       placeholder="Contoh: Ibu Dewi Anggraini"
                                       class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                            </div>

                            <div id="contactPhone2Wrap" class="hidden space-y-1.5">
                                <label id="contactPhone2Label" class="block text-xs font-semibold text-ink2">Nomor HP / WhatsApp CP 2</label>
                                <input type="tel" name="cp_phone_2" id="cpPhone2Input" value="{{ old('cp_phone_2') }}"
                                       inputmode="tel" placeholder="Contoh: 0857 1111 2233"
                                       class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                            </div>
                        </div>
                    </div>

                    <div id="family2CityWrap" class="space-y-1.5">
                        <label id="family2CityLabel" class="block text-xs font-semibold text-ink2">Kota Asal / Domisili Keluarga Wanita</label>
                        <input type="text" name="bride_city" id="brideCityInput" value="{{ old('bride_city') }}"
                               placeholder="Contoh: Bandung / Yogyakarta"
                               class="w-full rounded-2xl border border-ink/20 px-4 py-3 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                    </div>
                </div>
            </div>

            {{-- ========================================================
                 LANGKAH 4: RANGKAIAN ACARA (AKAD & RESEPSI)
            ======================================================== --}}
            <div id="stepPanel4" class="step-panel space-y-6">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Langkah 4</span>
                        <h2 class="font-serif text-2xl font-bold text-ink">Jadwal &amp; Lokasi Acara</h2>
                        <p class="text-xs text-ink2 mt-1">Atur jadwal rangkaian acara (Akad Nikah, Resepsi, Syukuran, dll) beserta peta lokasi.</p>
                    </div>
                    <button type="button" onclick="addNewEventCard()" class="px-4 py-2 bg-brand/10 hover:bg-brand text-brand hover:text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-sm active:scale-95">
                        <span class="text-sm font-extrabold">+</span> Tambah Acara Baru
                    </button>
                </div>

                {{-- Hidden dynamic inputs container for standard form submission --}}
                <div id="hiddenEventsInputsContainer"></div>

                {{-- Pengaturan Tanggal & Waktu Rangkaian Acara --}}
                <div class="p-4 rounded-3xl bg-brand/5 border border-brand/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand text-white grid place-items-center text-base shrink-0 shadow-sm shadow-brand/20">
                            📅
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="text-xs font-bold text-ink">Pengaturan Tanggal &amp; Waktu Acara</p>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-brand/10 text-brand border border-brand/20 flex items-center gap-1">
                                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand"></span>
                                    Tanggal Mandiri Per Acara
                                </span>
                            </div>
                            <p class="text-[11px] text-ink2 mt-0.5" id="eventDateSyncSummary">
                                Tanggal Hari-H: <strong class="text-brand font-bold" id="linkedWeddingDateDisplay">Belum dipilih di Langkah 1</strong>. Anda bebas mengatur tanggal yang sama atau berbeda untuk masing-masing acara.
                            </p>
                        </div>
                    </div>
                    <button type="button" onclick="applyWeddingDateToAllEvents()" class="px-3.5 py-2 bg-white hover:bg-brand/10 text-brand border border-brand/30 rounded-2xl text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer shadow-xs active:scale-95 shrink-0" title="Klik untuk menyamakan tanggal semua acara dengan tanggal Hari-H">
                        <span>⚡</span> Samakan Semua ke Tanggal Hari-H
                    </button>
                </div>

                {{-- Events List Container --}}
                <div id="eventsListContainer" class="space-y-4">
                    {{-- Acara 1 --}}
                    <div class="event-card-item p-5 rounded-3xl bg-sunk/60 border border-ink/15 space-y-4 relative transition-all" data-event-index="1">
                        <div class="flex items-center justify-between">
                            <b class="text-sm font-bold text-ink flex items-center gap-1.5">
                                <span class="event-header-label" id="event1HeaderTitle">💍 Acara 1: Akad Nikah / Pemberkatan</span>
                            </b>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white text-brand border border-brand/20 event-badge">Acara Utama</span>
                                <button type="button" onclick="removeEventCard(this)" class="btn-remove-event text-xs text-ink3 hover:text-red-500 font-semibold p-1 transition hidden cursor-pointer" title="Hapus Acara Ini">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Nama Acara</label>
                                <input type="text" name="event_1_title" id="event1TitleInput" value="{{ old('event_1_title') }}"
                                       placeholder="Contoh: Akad Nikah / Doa Bersama"
                                       class="event-title-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                            </div>
                            <div class="space-y-1 event-date-col">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-semibold text-ink2">Tanggal Acara</label>
                                    <button type="button" onclick="copyWeddingDateToCard(this)" class="text-[10px] text-brand hover:underline font-semibold cursor-pointer" title="Terapkan tanggal Hari-H ke acara ini">Gunakan Hari-H</button>
                                </div>
                                <input type="date" name="event_1_date" id="event1DateInput" value="{{ old('event_1_date') }}"
                                       onchange="onEventDateChanged(this)" oninput="onEventDateChanged(this)"
                                       class="event-date-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white cursor-pointer transition-all">
                                <div class="event-date-preview text-[10px] text-ink2 font-medium mt-1"></div>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Waktu (Mulai - Selesai)</label>
                                <div class="grid grid-cols-2 gap-1.5 items-center">
                                    <div class="relative">
                                        <select name="event_1_start_time" onchange="handleStartTimeChange(this.closest('.event-card-item'))"
                                                class="event-start-input w-full appearance-none rounded-2xl border border-ink/20 px-2.5 py-2.5 pr-6 text-xs font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-brand cursor-pointer transition">
                                            @foreach($timeSlots as $slot)
                                                <option value="{{ $slot['val'] }}" {{ (old('event_1_start_time', '08:00 WIB') === $slot['val'] || old('event_1_start_time') === $slot['short']) ? 'selected' : '' }}>{{ $slot['label'] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-ink3">
                                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <select name="event_1_end_time" onchange="handleEndTimeChange(this.closest('.event-card-item'))"
                                                class="event-end-input w-full appearance-none rounded-2xl border border-ink/20 px-2.5 py-2.5 pr-6 text-xs font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-brand cursor-pointer transition">
                                            <option value="Selesai" {{ old('event_1_end_time') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            @foreach($timeSlots as $slot)
                                                <option value="{{ $slot['val'] }}" {{ (old('event_1_end_time', '10:00 WIB') === $slot['val'] || old('event_1_end_time') === $slot['short']) ? 'selected' : '' }}>{{ $slot['label'] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-ink3">
                                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Nama Tempat / Gedung</label>
                                <input type="text" name="event_1_venue" id="event1VenueInput" value="{{ old('event_1_venue') }}"
                                       placeholder="Contoh: Masjid Agung Al-Azhar"
                                       class="event-venue-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Tautan Google Maps</label>
                                <input type="text" inputmode="url" name="event_1_maps_url" value="{{ old('event_1_maps_url') }}"
                                       placeholder="Contoh: https://maps.app.goo.gl/..."
onblur="normalizeMapsLink(this)"
                                       class="event-maps-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-ink2">Alamat Lengkap</label>
                            <input type="text" name="event_1_address" value="{{ old('event_1_address') }}"
                                   placeholder="Contoh: Jl. Sisingamangaraja No. 1, Kebayoran Baru, Jakarta Selatan"
                                   class="event-address-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                        </div>

                        <div class="space-y-1 sm:col-span-3">
                            <label class="block text-xs font-semibold text-ink2">Dresscode Acara (Opsional)</label>
                            <input type="text" name="event_1_dresscode" id="event1Dresscode" value="{{ old('event_1_dresscode') }}"
                                   placeholder="Contoh: Batik Lengan Panjang / Kebaya Putih &amp; Sage Green"
                                   class="event-dresscode-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                        <div class="space-y-1 sm:col-span-3">
                            <label class="block text-xs font-semibold text-ink2">Warna Dresscode</label>
                            <div class="flex items-center gap-2 flex-wrap">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#1D6FA5" aria-label="Warna dresscode 1">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#C9A050" aria-label="Warna dresscode 2">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#FFFFFF" aria-label="Warna dresscode 3">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#2A2A26" aria-label="Warna dresscode 4">
                                <span class="text-[10px] text-ink3">Pilih sampai 4 warna</span>
                            </div>
                        </div>
                    </div>

                    {{-- Acara 2 --}}
                    <div class="event-card-item p-5 rounded-3xl bg-blush/60 border border-brand/20 space-y-4 relative transition-all" data-event-index="2">
                        <div class="flex items-center justify-between">
                            <b class="text-sm font-bold text-brand flex items-center gap-1.5">
                                <span class="event-header-label" id="event2HeaderTitle">🎉 Acara 2: Resepsi Pernikahan / Tasyakuran</span>
                            </b>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white text-ink2 border border-ink/15 event-badge">Acara Pendukung</span>
                                <button type="button" onclick="removeEventCard(this)" class="btn-remove-event text-xs text-red-500 hover:text-red-700 font-semibold p-1 transition cursor-pointer" title="Hapus Acara Ini">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Nama Acara</label>
                                <input type="text" name="event_2_title" id="event2TitleInput" value="{{ old('event_2_title') }}"
                                       placeholder="Contoh: Resepsi Pernikahan / Ramah Tamah"
                                       class="event-title-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                            </div>
                            <div class="space-y-1 event-date-col">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-semibold text-ink2">Tanggal Acara</label>
                                    <button type="button" onclick="copyWeddingDateToCard(this)" class="text-[10px] text-brand hover:underline font-semibold cursor-pointer" title="Terapkan tanggal Hari-H ke acara ini">Gunakan Hari-H</button>
                                </div>
                                <input type="date" name="event_2_date" id="event2DateInput" value="{{ old('event_2_date') }}"
                                       onchange="onEventDateChanged(this)" oninput="onEventDateChanged(this)"
                                       class="event-date-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white cursor-pointer transition-all">
                                <div class="event-date-preview text-[10px] text-ink2 font-medium mt-1"></div>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Waktu (Mulai - Selesai)</label>
                                <div class="grid grid-cols-2 gap-1.5 items-center">
                                    <div class="relative">
                                        <select name="event_2_start_time" onchange="handleStartTimeChange(this.closest('.event-card-item'))"
                                                class="event-start-input w-full appearance-none rounded-2xl border border-ink/20 px-2.5 py-2.5 pr-6 text-xs font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-brand cursor-pointer transition">
                                            @foreach($timeSlots as $slot)
                                                <option value="{{ $slot['val'] }}" {{ (old('event_2_start_time', '11:00 WIB') === $slot['val'] || old('event_2_start_time') === $slot['short']) ? 'selected' : '' }}>{{ $slot['label'] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-ink3">
                                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <select name="event_2_end_time" onchange="handleEndTimeChange(this.closest('.event-card-item'))"
                                                class="event-end-input w-full appearance-none rounded-2xl border border-ink/20 px-2.5 py-2.5 pr-6 text-xs font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-brand cursor-pointer transition">
                                            <option value="Selesai" {{ old('event_2_end_time') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            @foreach($timeSlots as $slot)
                                                <option value="{{ $slot['val'] }}" {{ (old('event_2_end_time', '14:00 WIB') === $slot['val'] || old('event_2_end_time') === $slot['short']) ? 'selected' : '' }}>{{ $slot['label'] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-ink3">
                                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Nama Tempat / Ballroom</label>
                                <input type="text" name="event_2_venue" id="event2VenueInput" value="{{ old('event_2_venue') }}"
                                       placeholder="Contoh: Grand Ballroom Menara 165"
                                       class="event-venue-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-ink2">Tautan Google Maps</label>
                                <input type="text" inputmode="url" name="event_2_maps_url" value="{{ old('event_2_maps_url') }}"
                                       placeholder="Contoh: https://maps.app.goo.gl/..."
onblur="normalizeMapsLink(this)"
                                       class="event-maps-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-ink2">Alamat Lengkap</label>
                            <input type="text" name="event_2_address" value="{{ old('event_2_address') }}"
                                   placeholder="Contoh: Jl. TB Simatupang Kav. 1, Cilandak Timur, Jakarta Selatan"
                                   class="event-address-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                        </div>

                        <div class="space-y-1 sm:col-span-3">
                            <label class="block text-xs font-semibold text-ink2">Dresscode Acara (Opsional)</label>
                            <input type="text" name="event_2_dresscode" id="event2Dresscode" value="{{ old('event_2_dresscode') }}"
                                   placeholder="Contoh: Batik Lengan Panjang / Kebaya Putih &amp; Sage Green"
                                   class="event-dresscode-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                        <div class="space-y-1 sm:col-span-3">
                            <label class="block text-xs font-semibold text-ink2">Warna Dresscode</label>
                            <div class="flex items-center gap-2 flex-wrap">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#1D6FA5" aria-label="Warna dresscode 1">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#C9A050" aria-label="Warna dresscode 2">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#FFFFFF" aria-label="Warna dresscode 3">
                                <input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="#2A2A26" aria-label="Warna dresscode 4">
                                <span class="text-[10px] text-ink3">Pilih sampai 4 warna</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Add Event Button --}}
                <button type="button" onclick="addNewEventCard()" class="w-full py-3.5 px-4 border-2 border-dashed border-brand/40 hover:border-brand rounded-2xl text-brand font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 bg-brand/5 hover:bg-brand/10 transition active:scale-[0.99] cursor-pointer">
                    <span class="text-base font-extrabold">+</span> Tambah Rangkaian Acara Baru
                </button>
            </div>

            {{-- ========================================================
                 LANGKAH 5: AMPLOP DIGITAL & KADO
            ======================================================== --}}
            <div id="stepPanel5" class="step-panel space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Langkah 5</span>
                    <h2 id="step5Title" class="font-serif text-2xl font-bold text-ink">Amplop Digital &amp; Tanda Kasih</h2>
                    <p id="step5Desc" class="text-xs text-ink2 mt-1">{{ $currentGalConf['step5Desc'] }}</p>
                </div>

                {{-- Rekening 1 --}}
                <div class="p-5 rounded-3xl bg-white border border-ink/15 shadow-sm space-y-4">
                    <b id="bankTitle1" class="text-xs font-bold uppercase tracking-wider text-ink block">Rekening Bank 1 (Utama)</b>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-ink2">Pilihan Bank / e-Wallet</label>
                            <select name="bank_name_1" class="w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                                <option value="BCA" selected>Bank BCA</option>
                                <option value="Mandiri">Bank Mandiri</option>
                                <option value="BRI">Bank BRI</option>
                                <option value="BNI">Bank BNI</option>
                                <option value="BSI">Bank BSI (Syariah)</option>
                                <option value="Jago">Bank Jago</option>
                                <option value="Dana">Dana</option>
                                <option value="GoPay">GoPay</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-ink2">Nomor Rekening</label>
                            <input type="text" name="bank_account_1" value="{{ old('bank_account_1') }}" placeholder="Contoh: 1234567890"
                                   class="w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                        <div class="space-y-1">
                            <label id="bankHolderLabel1" class="block text-xs font-semibold text-ink2">Atas Nama Pemilik</label>
                            <input type="text" name="bank_holder_1" id="bankHolderInput1" value="{{ old('bank_holder_1') }}" placeholder="Contoh: Rizky Pratama"
                                   class="w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                    </div>
                </div>

                {{-- Rekening 2 --}}
                <div class="p-5 rounded-3xl bg-white border border-ink/15 shadow-sm space-y-4">
                    <b id="bankTitle2" class="text-xs font-bold uppercase tracking-wider text-ink block">Rekening Bank 2 (Opsional)</b>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-ink2">Pilihan Bank / e-Wallet</label>
                            <select name="bank_name_2" class="w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                                <option value="Mandiri" selected>Bank Mandiri</option>
                                <option value="BCA">Bank BCA</option>
                                <option value="BRI">Bank BRI</option>
                                <option value="BNI">Bank BNI</option>
                                <option value="BSI">Bank BSI (Syariah)</option>
                                <option value="Dana">Dana</option>
                                <option value="GoPay">GoPay</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-ink2">Nomor Rekening</label>
                            <input type="text" name="bank_account_2" value="{{ old('bank_account_2') }}" placeholder="Contoh: 987654321000"
                                   class="w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                        <div class="space-y-1">
                            <label id="bankHolderLabel2" class="block text-xs font-semibold text-ink2">Atas Nama Pemilik</label>
                            <input type="text" name="bank_holder_2" id="bankHolderInput2" value="{{ old('bank_holder_2') }}" placeholder="Contoh: Amanda Putri Sastro"
                                   class="w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                    </div>
                </div>

                {{-- Alamat Kado Fisik --}}
                <div class="p-5 rounded-3xl bg-sunk/50 border border-ink/15 space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Alamat Pengiriman Kado Fisik (Opsional)</label>
                    <textarea name="gift_address" rows="2" placeholder="Contoh: Jl. Bahagia Indah No. 12, Kebayoran Baru, Jakarta Selatan (Penerima: Rizky / 0812-3456-7890)"
                              class="w-full rounded-2xl border border-ink/20 p-3 text-xs focus:outline-none focus:ring-2 focus:ring-brand">{{ old('gift_address') }}</textarea>
                    <p class="text-[10px] text-ink3">Tamu dapat mengirim paket hadiah langsung ke alamat ini.</p>
                </div>

                {{-- Cerita Perjalanan (timeline) --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Cerita Perjalanan (Opsional)</label>
                    <textarea name="story" id="storyInput" rows="4"
                              placeholder="Satu baris = satu momen.&#10;Format: Tahun | Judul | Cerita&#10;Contoh:&#10;2022 | Awal Bertemu | Pertemuan pertama di kampus saat acara seminar.&#10;2025 | Lamaran | Keluarga besar berkumpul membawa cincin."
                              class="w-full rounded-2xl border border-ink/20 p-3 text-xs focus:outline-none focus:ring-2 focus:ring-brand">{{ old('story', $currentTemplate['story'] ?? '') }}</textarea>
                    <p class="text-[10px] text-ink3">Kalau dikosongkan, template memakai contoh cerita bawaan. Pisahkan dengan tanda <b>|</b>.</p>
                </div>

                {{-- Pesan Terima Kasih --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink2">Pesan Terima Kasih / Penutup</label>
                    <textarea name="thank_you_note" rows="2" placeholder="Contoh: Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu kepada kami."
                              class="w-full rounded-2xl border border-ink/20 p-3 text-xs focus:outline-none focus:ring-2 focus:ring-brand">{{ old('thank_you_note') }}</textarea>
                </div>
            </div>

            {{-- ========================================================
                 LANGKAH 6: GALERI & REVIEW
            ======================================================== --}}
            <div id="stepPanel6" class="step-panel space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-1">Langkah 6</span>
                    <h2 id="step6Title" class="font-serif text-2xl font-bold text-ink">{{ $currentGalConf['title'] }}</h2>
                    <p id="step6Desc" class="text-xs text-ink2 mt-1">{{ $currentGalConf['desc'] }}</p>
                </div>

                {{-- Pilihan Musik Latar: pustaka atau unggah sendiri --}}
                <div class="p-5 rounded-3xl bg-white border border-ink/15 shadow-sm space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <b id="musicSectionLabel" class="text-xs font-bold uppercase tracking-wider text-ink block">Musik Latar</b>
                        <span class="text-[10px] font-bold text-brand">MP3 / WAV / M4A · maks 10 MB</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="music_source" value="library" class="peer sr-only" checked onchange="switchMusicSource('library')">
                            <span class="flex items-center justify-center min-h-[42px] rounded-xl border-2 border-ink/15 text-[11px] font-bold text-ink2 peer-checked:border-brand peer-checked:bg-blush peer-checked:text-brand transition">🎵 Pilih dari Pustaka</span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="music_source" value="upload" class="peer sr-only" onchange="switchMusicSource('upload')">
                            <span class="flex items-center justify-center min-h-[42px] rounded-xl border-2 border-ink/15 text-[11px] font-bold text-ink2 peer-checked:border-brand peer-checked:bg-blush peer-checked:text-brand transition">⬆️ Unggah File Sendiri</span>
                        </label>
                    </div>

                    <div id="musicLibraryBox" class="space-y-2">
                        <div class="relative">
                            <input id="musicSearch" type="search" placeholder="Cari musik…" oninput="filterMusicLibrary(this.value)"
                                   class="w-full rounded-2xl border border-ink/20 pl-8 pr-3 py-2.5 text-[11px] font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[11px] text-ink3">⌕</span>
                        </div>

                        <div id="musicLibraryList" class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-[264px] overflow-y-auto pr-1">
                            @foreach($musicLibrary as $i => $track)
                                <label class="music-card cursor-pointer" data-name="{{ mb_strtolower($track['label'].' '.$track['mood']) }}">
                                    <input type="radio" name="music_url" value="{{ $track['file'] }}" class="peer sr-only"
                                           @checked($track['file'] === 'wedding-melody.wav' || ($i === 0 && ! in_array('wedding-melody.wav', array_column($musicLibrary, 'file'), true)))>
                                    <span class="flex items-center gap-2 rounded-xl border-2 border-ink/12 px-2.5 py-2 peer-checked:border-brand peer-checked:bg-blush transition">
                                        <span class="text-base leading-none">♫</span>
                                        <span class="min-w-0 flex-1">
                                            <b class="block text-[11px] font-bold text-ink truncate">{{ $track['label'] }}</b>
                                            <small class="block text-[9.5px] font-semibold uppercase tracking-wider text-ink3">{{ $track['mood'] }}</small>
                                        </span>
                                        <button type="button" onclick="event.preventDefault(); playMusicTrack('{{ $track['url'] }}')"
                                                class="shrink-0 w-7 h-7 rounded-full bg-ink/85 text-white text-[10px] grid place-items-center hover:bg-ink">▶</button>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p id="musicLibraryEmpty" class="hidden text-[11px] text-ink3">Tidak ada musik yang cocok.</p>
                        <audio id="musicLibPreview" controls class="w-full hidden" style="height:36px;"></audio>
                    </div>

                    <div id="musicUploadBox" class="hidden space-y-2">
                        <input type="file" name="music_file" id="musicFileInput" accept="audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4,audio/x-m4a,audio/ogg" onchange="onMusicFileChange(this)"
                               class="w-full rounded-2xl border border-dashed border-ink/25 px-4 py-3 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-[11px] file:font-bold file:text-white">
                        <p id="musicFileName" class="text-[11px] text-ink3">Belum ada file dipilih.</p>
                        <audio id="musicPreview" controls class="w-full hidden" style="height:36px;"></audio>
                    </div>

                    <div class="pt-2 border-t border-ink/10">
                        <label class="space-y-1 block">
                            <span class="block text-xs font-semibold text-ink2">Mulai Detik Ke- (Audio Start Offset)</span>
                            <input type="number" name="audio_start" id="audioStartInput" min="0" max="600" value="{{ old('audio_start', 0) }}"
                                   class="w-full sm:w-48 rounded-xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand"
                                   placeholder="0">
                            <span class="block text-[10px] text-ink3">Mulai putar audio dari detik ke- (misal 15 untuk langsung melewati intro).</span>
                        </label>
                    </div>

                    <p class="text-[10px] text-ink3">Musik diputar otomatis saat tamu menekan tombol "Buka Undangan". Untuk format WAV, gunakan file di bawah 10 MB agar cepat dimuat.</p>
                </div>

                {{-- Upload Galeri Foto (Multiple Upload, Incremental, Reorder & Management) --}}
                <div class="p-5 rounded-3xl bg-sunk/50 border border-ink/15 space-y-3.5">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <div>
                            <b id="galleryUploadLabel" class="text-xs font-bold uppercase tracking-wider text-ink block">{{ $currentGalConf['label'] }}</b>
                            <span id="galleryUploadSub" class="text-[11px] text-ink3">{{ $currentGalConf['sub'] }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span id="galleryCountBadge" class="hidden px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-brand text-white shadow-xs">
                                0 Foto Terpilih
                            </span>
                            <button type="button" id="btnClearGallery" onclick="confirmResetGallery()" class="hidden text-[11px] text-rose-600 hover:text-rose-700 font-semibold underline cursor-pointer">
                                ↺ Kosongkan Galeri
                            </button>
                        </div>
                    </div>

                    {{-- Drag & Drop Upload Dropzone --}}
                    <div id="galleryDropzone"
                         onclick="triggerGalleryFileInput()"
                         ondragover="handleGalleryDragOver(event)"
                         ondragleave="handleGalleryDragLeave(event)"
                         ondrop="handleGalleryDrop(event)"
                         class="relative rounded-2xl border-2 border-dashed border-brand/40 bg-white/80 hover:bg-brand/5 hover:border-brand transition p-5 sm:p-6 text-center cursor-pointer group shadow-2xs">
                        
                        <input type="file" id="galleryPhotosInput" name="gallery_photos[]" multiple accept="image/jpeg,image/png,image/webp" onchange="handleGalleryFilesInput(this, true)" class="sr-only">
                        <input type="file" id="gallerySingleReplaceInput" accept="image/jpeg,image/png,image/webp" onchange="handleReplaceFileSelected(this)" class="sr-only">

                        <div class="flex flex-col items-center justify-center gap-2 pointer-events-none">
                            <div class="w-12 h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                                📸
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm font-bold text-ink group-hover:text-brand transition">
                                    Pilih Beberapa Foto Sekaligus <span class="font-normal text-ink3 sm:inline hidden">• atau seret ke sini</span>
                                </p>
                                <p class="text-[10.5px] text-ink3 mt-0.5">
                                    Format JPG, PNG, atau WEBP (Maksimal 5 MB per foto). Foto otomatis dioptimasi &amp; tajam.
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold bg-brand text-white group-hover:bg-accent transition shadow-xs mt-1">
                                <span>📁</span> <span>Buka File Foto</span>
                            </span>
                        </div>

                        {{-- Processing Indicator Spinner --}}
                        <div id="galleryProcessingIndicator" class="hidden absolute inset-0 bg-white/95 backdrop-blur-xs rounded-2xl flex flex-col items-center justify-center gap-2 z-20">
                            <span class="animate-spin text-2xl">⏳</span>
                            <span id="galleryProcessingText" class="text-xs font-bold text-brand">Mengoptimasi &amp; memproses foto...</span>
                        </div>
                    </div>

                    {{-- Action Bar: Add More incrementally --}}
                    <div id="galleryAddMoreContainer" class="hidden flex items-center justify-between gap-2 pt-1 border-t border-ink/10">
                        <p class="text-[11px] text-ink3 font-medium flex items-center gap-1">
                            <span>💡</span> <span>Gunakan tombol <b>◀</b> <b>▶</b> pada kartu untuk mengatur urutan susunan foto di undangan.</span>
                        </p>
                        <button type="button" onclick="triggerGalleryFileInput()" class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-brand border border-brand/30 hover:bg-brand hover:text-white shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                            <span>+</span>
                            <span>Tambah Foto Lagi</span>
                        </button>
                    </div>

                    {{-- Gallery Preview Thumbnails Grid --}}
                    <div id="galleryPreviews" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 pt-1">
                        {{-- Injected dynamically --}}
                    </div>
                </div>

                {{-- Opsi Tampilkan di Portofolio / Katalog Publik --}}
                <div class="p-4 rounded-2xl bg-white border border-brand/20 flex items-center justify-between gap-3">
                    <div>
                        <b class="text-xs font-bold text-ink block">Tampilkan juga di Galeri Katalog Desain Beranda?</b>
                        <p class="text-[10.5px] text-ink3">Opsi ini memungkinkan undangan Anda dipamerkan sebagai contoh desain di halaman depan D'Karsa.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" name="is_in_catalog" value="1" class="sr-only peer">
                        <div class="w-11 h-6 bg-ink/20 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand"></div>
                    </label>
                </div>

                {{-- Data Kontak Pemesan (Wajib Diisi untuk Verifikasi & ACC) --}}
                <div class="p-5 rounded-3xl bg-amber-50/80 border-2 border-amber-300/80 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-lg shrink-0 shadow-sm">
                            📱
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <b class="text-sm font-bold text-amber-950">Data Kontak Pemesan (Wajib Diisi)</b>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-200 text-amber-900 uppercase tracking-wide">Penting</span>
                            </div>
                            <p class="text-xs text-amber-800 mt-0.5 leading-relaxed">
                                Nomor WhatsApp aktif ini digunakan oleh <b>Admin D'Karsa</b> untuk memverifikasi data, meng-ACC, dan mengirimkan link undangan digital resmi Anda setelah disetujui.
                            </p>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3 pt-1">
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-amber-950">Nama Lengkap Pemesan *</label>
                            <input type="text" name="customer_name" id="customerNameInput" required value="{{ old('customer_name') }}"
                                   placeholder="Contoh: Rizky Kurniawan / Ibu Endang"
                                   class="w-full rounded-2xl border border-amber-300 bg-white px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-amber-950">Nomor WhatsApp Aktif *</label>
                            <input type="tel" name="customer_phone" id="customerPhoneInput" required value="{{ old('customer_phone') }}"
                                   placeholder="Contoh: 081234567890 atau 6281234567890"
                                   class="w-full rounded-2xl border border-amber-300 bg-white px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                            <p class="text-[10px] text-amber-800/90 leading-snug">Nomor ini juga menjadi tujuan tombol <b>“Kirim ke Pemberi Undangan”</b> saat tamu mengonfirmasi RSVP di undangan.</p>
                        </div>
                    </div>
                </div>

                {{-- Pembayaran & Aktivasi Instan via Midtrans --}}
                <div class="p-5 rounded-3xl bg-gradient-to-br from-emerald-50 via-teal-50 to-white border border-emerald-300 space-y-2 text-center shadow-sm">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 text-2xl mx-auto shadow-inner">
                        💳
                    </div>
                    <h4 class="font-serif text-lg font-bold text-emerald-900">Aktivasi Instan &amp; Pembayaran Midtrans</h4>
                    <p class="text-xs text-emerald-800 max-w-lg mx-auto leading-relaxed">
                        Setelah menekan tombol di bawah, Anda akan diarahkan ke halaman pembayaran <b>Midtrans Payment Gateway</b> (QRIS, GoPay, ShopeePay, Virtual Account Bank). Begitu pembayaran selesai diverifikasi, undangan Anda <b>langsung aktif seketika tanpa perlu menunggu ACC admin</b> dan siap disebarkan!
                    </p>
                </div>

                {{-- Tombol uji: cek data pelanggan tanpa membuka pembayaran --}}
                <div class="text-center space-y-1.5">
                    <button type="button" onclick="testCustomerInput()"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border-2 border-dashed border-ink/25 text-[11px] font-bold text-ink2 hover:border-brand hover:text-brand transition">
                        <span>🧪</span> Tes Input Data Pelanggan
                    </button>
                    <p class="text-[10px] text-ink3">Melihat data yang akan dikirim pelanggan — tanpa membuka pembayaran Midtrans.</p>
                </div>
            </div>

            {{-- STEPPER NAVIGATION BUTTONS --}}
            <div class="mt-8 pt-5 border-t border-ink/10 flex items-center justify-between gap-3">
                <button type="button" id="prevBtn" onclick="prevStep()" class="px-5 py-3 rounded-full text-xs font-bold border border-ink/20 text-ink2 hover:bg-sunk transition flex items-center gap-1.5 opacity-0 pointer-events-none">
                    <span>←</span> Sebelumnya
                </button>

                <div class="flex items-center gap-3">
                    <button type="button" id="nextBtn" onclick="nextStep()" class="px-7 py-3 rounded-full text-xs font-bold bg-brand hover:bg-accent text-white shadow-lg transition flex items-center gap-1.5">
                        <span>Lanjut</span> <span>→</span>
                    </button>

                    <button type="submit" id="submitBtn" class="hidden px-8 py-3 rounded-full text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg transition flex items-center gap-2">
                        <span>💳 Lanjut ke Pembayaran Midtrans (Aktivasi Instan)</span> <span>→</span>
                    </button>
                </div>
            </div>

        </form>

    </main>

    {{-- FOOTER --}}
    <footer class="py-6 px-4 text-center text-xs text-ink3 border-t border-ink/10 bg-white">
        <p>&copy; {{ date('Y') }} D'Karsa Digital Invitation Platform. Seluruh Hak Cipta Dilindungi.</p>
    </footer>

    <!-- ========================================================
         FLOATING NOTIFICATION TOAST
    ======================================================== -->
    <div id="dkarsaToastNotification" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 transform -translate-y-24 opacity-0 pointer-events-none transition-all duration-300 max-w-md w-11/12 sm:w-auto shadow-2xl rounded-2xl bg-ink text-white px-5 py-3.5 flex items-center gap-3 border border-white/10">
        <span id="toastIcon" class="text-xl">✨</span>
        <span id="toastMessage" class="text-xs sm:text-sm font-semibold text-white/95">Notifikasi</span>
    </div>

    <!-- ========================================================
         FLOATING ACTION BUTTON (Selalu Muncul di Pojok Kanan Bawah)
    ======================================================== -->
    <div id="floatingPreviewBtn" class="fixed bottom-5 right-5 z-40">
        <button type="button" onclick="openPreviewModal()" class="group px-4 py-3 rounded-full bg-brand hover:bg-accent text-white font-bold text-xs sm:text-sm shadow-xl hover:shadow-2xl hover:scale-105 active:scale-95 transition-all flex items-center gap-2 border-2 border-white">
            <span class="text-base animate-pulse">👁️</span>
            <span>Live Preview</span>
            <span class="hidden sm:inline text-white/80 font-normal">| D'Karsa</span>
        </button>
    </div>

    <!-- ========================================================
         MODAL TES INPUT PELANGGAN (tanpa pembayaran)
    ======================================================== -->
    <div id="testInputModal" class="fixed inset-0 z-[60] hidden bg-black/70 p-3 sm:p-6 overflow-y-auto" onclick="if(event.target===this)closeTestInput()">
        <div class="mx-auto w-full max-w-lg my-6 rounded-3xl bg-white shadow-2xl border border-ink/10 overflow-hidden">
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-ink/10 bg-sunk/60">
                <div>
                    <h3 class="font-serif text-lg font-bold text-ink">Tes Input Data Pelanggan</h3>
                    <p id="testInputSummary" class="text-[11px] text-ink3">Memeriksa isian formulir…</p>
                </div>
                <button type="button" onclick="closeTestInput()" class="w-9 h-9 rounded-full bg-white border border-ink/15 text-ink2 hover:text-brand">✕</button>
            </div>
            <div id="testInputBody" class="px-5 py-4 space-y-2 text-[11.5px]"></div>
            <div class="px-5 py-3 border-t border-ink/10 bg-sunk/40 flex flex-wrap items-center justify-between gap-2">
                <p class="text-[10px] text-ink3 leading-snug max-w-[190px]">
                    Undangan tes ini <b>sementara</b> — dibuat dari data formulir, tanpa pembayaran. Bisa dihapus kapan saja.
                </p>
                <div class="flex items-center gap-2 ml-auto">
                    <button type="button" onclick="openTestInvitation()"
                            class="px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold flex items-center gap-1.5">
                        <span>↗</span> Buka Undangan Tes
                    </button>
                    <button type="button" onclick="closeTestInput()" class="px-5 py-2 rounded-full bg-ink text-white text-[11px] font-bold">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         MODAL PILIH TEMPLATE (Matching Screenshot 1)
    ======================================================== -->
    <div id="templateModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm p-2 sm:p-4 md:p-6 flex items-center justify-center">
        <div class="relative w-full max-w-5xl bg-white rounded-3xl shadow-2xl border border-ink/10 overflow-hidden flex flex-col max-h-[92vh] animate-in fade-in duration-200">
            <!-- Modal Header -->
            <div class="p-4 sm:p-6 border-b border-ink/10 flex items-center justify-between bg-white shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <span id="modalActiveCategoryIcon" class="w-10 h-10 rounded-2xl bg-brand/10 text-brand grid place-items-center text-lg font-bold shrink-0">🎨</span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-serif text-lg sm:text-2xl font-bold text-ink">Pilih Template Undangan</h3>
                            <span id="modalActiveCategoryBadge" class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-brand/10 text-brand border border-brand/20">
                                Kategori Aktif: {{ $categoryChapters[$selectedCat]['title'] ?? $selectedCat }}
                            </span>
                        </div>
                        <p id="modalCategorySubtitle" class="text-xs text-ink3 mt-0.5 truncate">
                            Menampilkan seluruh koleksi template khusus untuk kategori yang sedang aktif.
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeTemplateModal()" class="w-9 h-9 rounded-full bg-sunk hover:bg-brand/10 text-ink2 hover:text-brand transition grid place-items-center text-lg font-bold shrink-0 cursor-pointer" title="Tutup Modal">
                    ✕
                </button>
            </div>

            <!-- Filter Controls (Scoped to Active Category) -->
            <div class="px-4 sm:px-6 py-3 bg-sunk/40 border-b border-ink/10 space-y-2.5 shrink-0">
                <!-- Search Box & Count -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs text-ink3">
                            🔍
                        </span>
                        <input type="text"
                               id="modalTemplateSearchInput"
                               oninput="onModalSearchChange(this.value)"
                               placeholder="Cari desain template di kategori ini..."
                               class="w-full pl-8 pr-8 py-1.5 rounded-full text-xs bg-white border border-ink/15 text-ink placeholder:text-ink3 focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition">
                        <button type="button"
                                id="modalTemplateSearchClear"
                                onclick="clearModalSearch()"
                                class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-xs text-ink3 hover:text-ink cursor-pointer font-bold">
                            ✕
                        </button>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-2 text-[11px] text-ink2 shrink-0">
                        <span class="inline-flex items-center gap-1.5 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Tersedia <b id="modalVisibleCount" class="text-brand font-extrabold">0</b> desain
                        </span>
                    </div>
                </div>

                <!-- Tier Filter Chips (Basic, Premium, Eksklusif, Kustom) -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-ink3 shrink-0 mr-1">Tingkat Paket:</span>
                    <button type="button" onclick="filterModalTier('semua', this)" class="modal-tier-chip px-3 py-1 rounded-full text-xs font-bold transition bg-ink text-white shadow-sm shrink-0 cursor-pointer">Semua Paket</button>
                    <button type="button" onclick="filterModalTier('basic', this)" class="modal-tier-chip px-3 py-1 rounded-full text-xs font-bold transition bg-white text-emerald-800 border border-emerald-300 hover:bg-emerald-50 shrink-0 cursor-pointer">🟢 Basic (Rp50k)</button>
                    <button type="button" onclick="filterModalTier('premium', this)" class="modal-tier-chip px-3 py-1 rounded-full text-xs font-bold transition bg-white text-blue-800 border border-blue-300 hover:bg-blue-50 shrink-0 cursor-pointer">🔵 Premium (Rp110k)</button>
                    <button type="button" onclick="filterModalTier('eksklusif', this)" class="modal-tier-chip px-3 py-1 rounded-full text-xs font-bold transition bg-white text-rose-800 border border-rose-300 hover:bg-rose-50 shrink-0 cursor-pointer">🔴 Eksklusif (Rp180k)</button>
                    <button type="button" onclick="filterModalTier('kustom', this)" class="modal-tier-chip px-3 py-1 rounded-full text-xs font-bold transition bg-white text-purple-800 border border-purple-300 hover:bg-purple-50 shrink-0 cursor-pointer">✨ Kustom VIP</button>
                </div>
            </div>

            <!-- Templates Grid Container -->
            <div class="p-4 sm:p-6 overflow-y-auto flex-1 bg-sunk/20" style="scrollbar-width: thin;">
                <!-- Empty State when filter has no results -->
                <div id="modalEmptyState" class="hidden text-center py-12 px-4 bg-white rounded-2xl border-2 border-dashed border-ink/15 my-4">
                    <span class="text-3xl block mb-2">🔍</span>
                    <h4 class="font-serif text-lg font-bold text-ink">Tidak Ada Desain yang Sesuai</h4>
                    <p id="modalEmptyStateDesc" class="text-xs text-ink3 mt-1 max-w-md mx-auto">
                        Tidak ditemukan template yang cocok dengan filter atau kata kunci pencarian Anda pada kategori ini.
                    </p>
                    <div class="mt-4 flex items-center justify-center gap-2">
                        <button type="button" onclick="resetModalFilters()" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand text-white shadow-sm hover:bg-accent transition cursor-pointer">
                            ↺ Reset Filter Desain
                        </button>
                    </div>
                </div>

                <div id="modalTemplatesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($allTemplates as $tmpl)
                        <div class="modal-template-card group relative bg-white rounded-2xl border-2 transition-all duration-200 overflow-hidden shadow-sm hover:shadow-md flex flex-col justify-between {{ $selectedTheme === $tmpl['name'] ? 'border-brand ring-2 ring-brand/30' : 'border-ink/10' }}"
                             data-name="{{ $tmpl['name'] }}"
                             data-category="{{ $tmpl['category'] }}"
                             data-subcat="{{ $tmpl['sub_category'] ?? '' }}"
                             data-tier="{{ $tmpl['tier'] }}"
                             data-tiers="{{ implode(',', array_keys($tmpl['tiers'] ?? [$tmpl['tier'] => []])) }}"
                             data-price="{{ $tmpl['price'] }}"
                             data-package="{{ $tmpl['package_val'] }}"
                             data-eventcat="{{ $tmpl['category_label'] }}"
                             data-img="{{ $tmpl['img'] }}"
                             data-themeclass="{{ $tmpl['theme_css'] }}"
                             data-skin="{{ $tmpl['skin'] }}"
                             data-badge="{{ $tmpl['badge'] }}"
                             data-templatekey="{{ $tmpl['template_key'] ?? 'chibi-red' }}"
                             data-desc="{{ $tmpl['desc'] }}">

                            <div>
                                <!-- Image Thumbnail -->
                                <div class="relative aspect-[4/3] bg-sunk overflow-hidden">
                                    <img src="{{ $tmpl['img'] }}" alt="{{ $tmpl['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                                    <!-- Circular Pink Checkmark (Matching Screenshot 1) -->
                                    <div class="template-check-badge absolute top-3 right-3 w-7 h-7 rounded-full bg-brand text-white shadow-lg grid place-items-center text-sm font-bold border-2 border-white transition-transform {{ $selectedTheme === $tmpl['name'] ? 'scale-100' : 'scale-0' }}">
                                        ✓
                                    </div>

                                    <!-- Overlay Badges -->
                                    <div class="absolute bottom-2.5 left-2.5 right-2.5 flex items-center justify-between text-[10px] font-bold text-white">
                                        <span class="px-2 py-0.5 rounded-full bg-black/60 backdrop-blur-sm border border-white/20">
                                            {{ $tmpl['badge'] }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full bg-brand/90 backdrop-blur-sm shadow">
                                            {{ $tmpl['price'] }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Content -->
                                <div class="p-4 space-y-1">
                                    <h4 class="font-serif text-base font-bold text-ink group-hover:text-brand transition leading-tight">
                                        {{ $tmpl['name'] }}
                                    </h4>
                                    <p class="text-xs text-ink3 line-clamp-2 leading-relaxed">
                                        {{ $tmpl['desc'] }}
                                    </p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="p-4 pt-0 grid grid-cols-2 gap-2 mt-2">
                                <button type="button" onclick="selectTemplate('{{ $tmpl['name'] }}', false)" class="btn-select-tmpl py-2 px-3 rounded-xl text-xs font-bold transition text-center flex items-center justify-center gap-1 {{ $selectedTheme === $tmpl['name'] ? 'bg-brand text-white' : 'bg-sunk/60 text-ink2 border border-ink/20 hover:border-brand hover:text-brand' }}">
                                    <span>{{ $selectedTheme === $tmpl['name'] ? '✓ Terpilih' : 'Pilih Template' }}</span>
                                </button>
                                <button type="button" onclick="previewSpecificTemplate('{{ $tmpl['name'] }}')" class="py-2 px-3 rounded-xl text-xs font-bold text-white bg-ink hover:bg-brand transition text-center flex items-center justify-center gap-1 shadow-sm">
                                    <span>👁️ Preview</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 sm:p-5 border-t border-ink/10 bg-white flex items-center justify-between shrink-0">
                <button type="button" onclick="closeTemplateModal()" class="px-5 py-2.5 rounded-full text-xs font-bold text-ink2 hover:text-ink bg-sunk hover:bg-ink/10 transition">
                    Tutup / Batal
                </button>
                <button type="button" onclick="closeTemplateModal()" class="px-6 py-2.5 rounded-full text-xs font-bold text-white bg-brand hover:bg-accent transition shadow-md shadow-brand/25 flex items-center gap-1.5">
                    <span>✓</span> <span>Gunakan Template Terpilih</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================
         MODAL LIVE PREVIEW (Smartphone Frame - Matching Screenshot 2)
    ======================================================== -->
    <div id="livePreviewModal" class="fixed inset-0 z-[60] hidden bg-black/80 backdrop-blur-md p-2 sm:p-4 overflow-y-auto overscroll-contain flex flex-col items-center justify-center" style="display: none;" onclick="if(event.target === this) closePreviewModal();">
        <div class="min-h-full flex flex-col items-center justify-center my-auto w-full max-w-xl py-2">
            <!-- Floating Preview Top Bar -->
            <div class="w-full max-w-xl mx-auto mb-3 flex items-center justify-between gap-2 px-2 text-white">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-white/10 grid place-items-center text-sm">📱</span>
                    <div>
                        <b class="text-xs sm:text-sm font-bold block leading-tight">Live Smartphone Preview</b>
                        <span id="prevCurrentThemeLabel" class="text-[10px] text-white/70 block">Tema: {{ $selectedTheme }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap justify-end">
                    <!-- Use this template button (shown when previewing specific template demo) -->
                    <button type="button" id="btnUseTemplateFromPreview" class="hidden px-3.5 py-1.5 rounded-full text-xs font-bold bg-brand hover:bg-accent text-white transition shadow flex items-center gap-1">
                        <span>✓</span> <span>Gunakan Template Ini</span>
                    </button>

                    <!-- Fullscreen Live Demo button -->
                    <a id="btnBuilderFullscreenDemo" href="/demo/chibi-red" target="_blank" class="px-3 py-1.5 rounded-full text-xs font-bold bg-white text-ink hover:bg-neutral-100 transition shadow flex items-center gap-1">
                        <span>🌐</span> <span class="hidden sm:inline">Layar Penuh ↗</span>
                    </a>

                    <!-- Reset to template default data -->
                    <button type="button" onclick="resetFormToTemplateDefaults()" class="px-3 py-1.5 rounded-full text-xs font-bold bg-white/15 hover:bg-rose-500 text-white transition border border-white/20 flex items-center gap-1" title="Kembalikan isian form & foto ke data bawaan template">
                        <span>🔄</span> <span class="hidden sm:inline">Reset Default</span>
                    </button>

                    <!-- Device Width Toggle (Proportional Mobile Viewports) -->
                    <div class="bg-white/10 rounded-full p-0.5 border border-white/20 flex items-center text-[11px] font-bold">
                        <button type="button" id="btnDeviceMobile" onclick="setPreviewDevice(360)" class="px-2.5 py-1 rounded-full bg-brand text-white transition">
                            📱 360px
                        </button>
                        <button type="button" id="btnDeviceWide" onclick="setPreviewDevice(390)" class="px-2.5 py-1 rounded-full text-white/70 hover:text-white transition">
                            📱 390px
                        </button>
                    </div>

                    <button type="button" onclick="openTemplateModalFromPreview()" class="px-3 py-1.5 rounded-full text-xs font-bold bg-white/15 hover:bg-white/25 text-white transition border border-white/20 flex items-center gap-1">
                        <span>🎨</span> <span class="hidden sm:inline">Ganti Desain</span>
                    </button>

                    <button type="button" onclick="closePreviewModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/25 text-white transition grid place-items-center font-bold text-sm">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Interactive Guest Name Simulator for Preview (Melihat tampilan perorangan langsung di HP) -->
            <div id="previewGuestBar" class="w-full max-w-[360px] mx-auto mb-2 px-1 flex items-center gap-2 transition-all duration-300">
                <div class="relative flex-1">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs">👤</span>
                    <input type="text" id="previewGuestNameTestInput" placeholder="Tes nama tamu perorangan (mis: Ustadz Mansur / dr. Sarah)"
                           class="w-full pl-8 pr-3 py-1.5 rounded-full bg-white/20 text-white placeholder-white/70 text-xs font-semibold focus:outline-none focus:bg-white focus:text-ink focus:placeholder-ink3 transition border border-white/30 shadow-inner"
                           oninput="onPreviewGuestNameChange(this.value)">
                </div>
                <span class="text-[10px] text-white/90 bg-white/15 px-2.5 py-1 rounded-full border border-white/25 whitespace-nowrap font-medium" title="Ketik nama untuk melihat langsung di cover pembuka">
                    Tes Tamu Cover
                </span>
            </div>

            <!-- Realistic Smartphone Chassis with Live Template Iframe -->
            <div id="phoneChassis" class="relative transition-all duration-300 w-full max-w-[360px] bg-[#1a181b] rounded-[44px] sm:rounded-[48px] p-2 sm:p-2.5 shadow-2xl border-4 border-neutral-700/80 ring-1 ring-white/15 flex flex-col h-[min(88vh,740px)] min-h-[500px]">
                <!-- Dynamic Island / Camera Notch -->
                <div class="w-24 h-3.5 sm:h-4 bg-black rounded-full mx-auto mb-1.5 sm:mb-2 flex items-center justify-end px-3 shrink-0 shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-neutral-900 border border-neutral-700 block"></span>
                </div>

                <!-- Scrollable Screen Area with Live Template Iframe -->
                <div id="previewScreenScroll" class="relative w-full rounded-[32px] sm:rounded-[36px] overflow-hidden flex-1 bg-white shadow-inner">
                    <iframe id="builderLivePreviewIframe" src="/demo/{{ $currentTemplate['template_key'] ?? $currentTemplate['key'] ?? 'chibi-red' }}?preview=1" class="w-full h-full border-0 rounded-[32px] sm:rounded-[36px] block" allow="autoplay"></iframe>
                </div>

                <!-- Home indicator bar -->
                <div class="w-28 h-1 bg-neutral-600 rounded-full mx-auto mt-1.5 sm:mt-2 shrink-0"></div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         MODAL LIGHTBOX PREVIEW FOTO GALERI
    ======================================================== -->
    <div id="galleryLightboxModal" class="fixed inset-0 z-[70] hidden bg-black/85 backdrop-blur-sm p-3 sm:p-6 flex items-center justify-center" onclick="if(event.target === this) closeGalleryLightbox();">
        <div class="relative max-w-3xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl flex flex-col max-h-[92vh] animate-in fade-in zoom-in-95 duration-200" onclick="event.stopPropagation()">
            <div class="p-4 sm:p-5 border-b border-ink/10 flex items-center justify-between bg-white shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-full bg-brand/10 text-brand grid place-items-center text-sm font-bold shrink-0">🖼️</span>
                    <div class="min-w-0">
                        <h4 id="galleryLightboxTitle" class="font-serif text-sm sm:text-base font-bold text-ink truncate">Preview Foto Galeri</h4>
                        <p id="galleryLightboxMeta" class="text-[11px] text-ink3 font-medium">Foto 1 dari 1</p>
                    </div>
                </div>
                <button type="button" onclick="closeGalleryLightbox()" class="w-8 h-8 rounded-full bg-sunk hover:bg-brand/10 text-ink2 hover:text-brand font-bold transition grid place-items-center cursor-pointer text-sm" title="Tutup">
                    ✕
                </button>
            </div>
            
            <div class="relative flex-1 bg-black/95 flex items-center justify-center p-3 min-h-[280px] sm:min-h-[420px] overflow-hidden select-none">
                <img id="galleryLightboxImg" src="" alt="Preview Foto" class="max-w-full max-h-[65vh] object-contain rounded-xl shadow-lg transition-all duration-200">
                
                <!-- Nav Prev & Next -->
                <button type="button" id="btnLightboxPrev" onclick="navGalleryLightbox(-1)" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 text-white backdrop-blur-md transition flex items-center justify-center text-2xl font-bold cursor-pointer shadow-md">
                    ‹
                </button>
                <button type="button" id="btnLightboxNext" onclick="navGalleryLightbox(1)" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 text-white backdrop-blur-md transition flex items-center justify-center text-2xl font-bold cursor-pointer shadow-md">
                    ›
                </button>
            </div>

            <div class="p-3 sm:p-4 bg-sunk/40 border-t border-ink/10 flex items-center justify-between gap-3 text-xs text-ink2 shrink-0">
                <span id="galleryLightboxFilename" class="truncate text-[11px] font-mono text-ink3 max-w-[200px] sm:max-w-sm"></span>
                <button type="button" onclick="closeGalleryLightbox()" class="px-4 py-1.5 rounded-full bg-brand text-white font-bold text-xs hover:bg-accent transition shadow-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- INTERACTIVE JAVASCRIPT CONTROLS --}}
    <script>
        window._isInitialLoading = true;
        window._isRestoringDraft = false;
        window._hasPendingDraftPrompt = false;
        window._draftDiscarded = false;
        // Media draf baru boleh dikirim sesudah pengguna mengunggah foto atau memilih Pulihkan Draf.
        window._previewMediaEnabled = false;

        let currentStep = 1;
        const totalSteps = 6;

        const stepTitles = {
            1: 'Langkah 1 dari 6: Kategori & Info Utama',
            2: 'Langkah 2 dari 6: Profil Mempelai / Tokoh',
            3: 'Langkah 3 dari 6: Informasi Orang Tua & Keluarga',
            4: 'Langkah 4 dari 6: Jadwal & Lokasi Acara',
            5: 'Langkah 5 dari 6: Amplop Digital & Kado',
            6: 'Langkah 6 dari 6: Galeri, Musik & Kontak Pemesan'
        };

        function updateStepUI() {
            // Panels
            for (let i = 1; i <= totalSteps; i++) {
                const panel = document.getElementById(`stepPanel${i}`);
                const btn = document.getElementById(`stepBtn${i}`);
                if (panel) {
                    if (i === currentStep) {
                        panel.classList.add('active');
                    } else {
                        panel.classList.remove('active');
                    }
                }
                if (btn) {
                    btn.classList.remove('active', 'completed');
                    if (i === currentStep) {
                        btn.classList.add('active');
                    } else if (i < currentStep) {
                        btn.classList.add('completed');
                    }
                }
            }

            // Progress bar
            const percent = Math.round((currentStep / totalSteps) * 100);
            const progressBar = document.getElementById('progressBar');
            const percentDisplay = document.getElementById('stepPercentDisplay');
            const titleDisplay = document.getElementById('stepTitleDisplay');

            if (progressBar) progressBar.style.width = `${percent}%`;
            if (percentDisplay) percentDisplay.textContent = `${percent}% Selesai`;
            if (titleDisplay) titleDisplay.textContent = stepTitles[currentStep] || '';

            // Buttons
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            if (currentStep === 1) {
                prevBtn.classList.add('opacity-0', 'pointer-events-none');
            } else {
                prevBtn.classList.remove('opacity-0', 'pointer-events-none');
            }

            if (currentStep === totalSteps) {
                nextBtn.classList.add('hidden');
                submitBtn.classList.remove('hidden');
            } else {
                nextBtn.classList.remove('hidden');
                submitBtn.classList.add('hidden');
            }

            // Scroll to top of form
            window.scrollTo({ top: 120, behavior: 'smooth' });
        }

        function highlightInvalidInput(el) {
            if (!el) return;
            el.focus();
            el.classList.add('border-rose-500', 'ring-2', 'ring-rose-200');
            setTimeout(() => {
                el.classList.remove('border-rose-500', 'ring-2', 'ring-rose-200');
            }, 3000);
        }

        function validateCurrentStep() {
            if (currentStep === 1) {
                const weddingDate = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
                if (!weddingDate || !weddingDate.value) {
                    showBuilderToast('Mohon tentukan tanggal acara terlebih dahulu.', '⚠️');
                    highlightInvalidInput(weddingDate);
                    return false;
                }
            }
            if (currentStep === 2) {
                const groomName = document.getElementById('groomNameInput') || document.querySelector('input[name="groom_name"]');
                if (!groomName || !groomName.value.trim()) {
                    showBuilderToast('Mohon isi nama mempelai / tokoh utama terlebih dahulu.', '⚠️');
                    highlightInvalidInput(groomName);
                    return false;
                }
            }
            return true;
        }

        function nextStep() {
            if (!validateCurrentStep()) return;
            if (currentStep < totalSteps) {
                currentStep++;
                updateStepUI();
                if (typeof triggerAutoSave === 'function') triggerAutoSave();
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                updateStepUI();
                if (typeof triggerAutoSave === 'function') triggerAutoSave();
            }
        }

        function goToStep(step) {
            if (step >= 1 && step <= totalSteps) {
                currentStep = step;
                updateStepUI();
                if (typeof triggerAutoSave === 'function') triggerAutoSave();
            }
        }

        // Auto suggest clean slug
        function autoSuggestSlug() {
            const groom = document.getElementById('groomNameInput')?.value || '';
            const bride = document.getElementById('brideNameInput')?.value || '';
            const slugInput = document.getElementById('slugInput');
            if (slugInput && !slugInput.dataset.manualEdited) {
                const clean = (groom + '-' + bride).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                slugInput.value = clean;
            }
        }

        document.getElementById('slugInput')?.addEventListener('input', function() {
            this.dataset.manualEdited = "true";
        });

        // Quick set heading
        function setHeading(text) {
            const input = document.getElementById('eventHeadingInput');
            if (input) {
                input.value = text;
                input.dataset.manualEdited = "true";
            }
        }

        // Quick set quote
        function setQuote(type) {
            const quoteEl = document.getElementById('quoteInput');
            if (!quoteEl) return;
            quoteEl.dataset.manualEdited = "true";
            if (type === 'islamic') {
                quoteEl.value = 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. (QS. Ar-Rum: 21)';
            } else if (type === 'christian') {
                quoteEl.value = 'Kasih itu sabar; kasih itu murah hati; ia tidak cemburu. Ia tidak memegahkan diri dan tidak sombong. Kasih tidak berkesudahan. (1 Korintus 13:4, 8)';
            } else if (type === 'general') {
                quoteEl.value = 'Dua jiwa yang bersatu, dua hati yang berpadu dalam ikatan cinta yang suci untuk melangkah bersama mengarungi perjalanan hidup selamanya.';
            } else if (type === 'formal') {
                quoteEl.value = 'Kami menghaturkan terima kasih atas perhatian dan kehadiran Bapak/Ibu dalam acara yang kami selenggarakan. Kehadiran Anda menjadi bagian penting dari kesuksesan acara ini.';
            } else if (type === 'vision') {
                quoteEl.value = 'Bersama kita tumbuh, berkolaborasi, dan menciptakan dampak yang nyata. Acara ini menjadi wadah untuk berbagi gagasan, memperkuat sinergi, dan merayakan capaian bersama.';
            } else if (type === 'invite') {
                quoteEl.value = 'Dengan hormat, kami mengundang Bapak/Ibu/Rekan-rekan sekalian untuk hadir dalam acara kami sebagai bentuk dukungan dan kerja sama yang berkelanjutan.';
            } else if (type === 'birthday') {
                quoteEl.value = 'Selamat bertambah usia! Semoga tahun baru ini membawa kebahagiaan, kesehatan, dan keberkahan bagi keluarga.';
            } else if (type === 'wisuda') {
                quoteEl.value = 'Hari ini adalah awal dari perjalanan baru. Ilmu yang diraih menjadi bekal untuk melangkah lebih jauh, mengabdi, dan memberi manfaat bagi sesama.';
            } else if (type === 'aqiqah') {
                quoteEl.value = 'Ya Allah, berkahilah anak ini dalam kehidupannya dan jadikanlah ia anak yang berbakti kepada kedua orang tua serta bermanfaat bagi agama dan bangsa.';
            } else if (type === 'khitan') {
                quoteEl.value = 'Semoga dengan menunaikan syariat khitan ini, ananda tumbuh menjadi anak yang shaleh, sehat, cerdas, dan taat kepada Allah SWT.';
            } else if (type === 'tahlil') {
                quoteEl.value = 'Ya Allah, ampunilah dosa-dosanya, limpahkanlah rahmat kepadanya, muliakanlah tempat tinggalnya, dan luaskanlah kuburnya.';
            } else if (type === 'halal') {
                quoteEl.value = 'Menjalin silaturahmi mempererat persaudaraan, membuka pintu rezeki, dan melapangkan umur yang penuh keberkahan.';
            }
            quoteEl.dispatchEvent(new Event('input', { bubbles: true }));
        }

        /* ---------- Pustaka kutipan (dipilih atau diacak) ---------- */
        const QUOTE_LIBRARY = [
            { group: 'Islami', label: 'QS. Ar-Rum: 21', text: 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. (QS. Ar-Rum: 21)' },
            { group: 'Islami', label: 'QS. Al-Baqarah: 187', text: 'Mereka adalah pakaian bagimu, dan kamu adalah pakaian bagi mereka. (QS. Al-Baqarah: 187)' },
            { group: 'Islami', label: 'QS. Ar-Ra\'d: 28', text: 'Ingatlah, hanya dengan mengingat Allah hati menjadi tenteram. (QS. Ar-Ra\'d: 28)' },
            { group: 'Islami', label: 'QS. Al-Hujurat: 13', text: 'Sesungguhnya yang paling mulia di antara kamu di sisi Allah ialah orang yang paling bertakwa. (QS. Al-Hujurat: 13)' },
            { group: 'Islami', label: 'Hadits riwayat Tirmidzi', text: 'Sebaik-baik kalian adalah yang paling baik akhlaknya terhadap keluarganya. (HR. Tirmidzi)' },
            { group: 'Kristen', label: '1 Korintus 13:4-7', text: 'Kasih itu sabar; kasih itu murah hati; ia tidak cemburu. Ia tidak memegahkan diri dan tidak sombong. Ia tidak melakukan yang tidak sopan dan tidak mencari keuntungan diri sendiri. (1 Korintus 13:4-7)' },
            { group: 'Kristen', label: 'Kejadian 2:24', text: 'Sebab itu seorang laki-laki akan meninggalkan ayahnya dan ibunya dan bersatu dengan isterinya, sehingga keduanya menjadi satu daging. (Kejadian 2:24)' },
            { group: 'Kristen', label: 'Pengkhotbah 4:9', text: 'Berdua lebih baik dari pada seorang diri, karena mereka menerima upah yang baik dalam jerih payah mereka. (Pengkhotbah 4:9)' },
            { group: 'Adat Nusantara', label: 'Pepatah Jawa', text: 'Rukun agawe santosa, crah agawe bubrah — hidup rukun membuat kuat, perpecahan membuat runtuh.' },
            { group: 'Adat Nusantara', label: 'Pepatah Sunda', text: 'Silih asah, silih asih, silih asuh — saling mengasah, saling mengasihi, saling menjaga.' },
            { group: 'Adat Nusantara', label: 'Pepatah Minang', text: 'Adat basandi syarak, syarak basandi Kitabullah — adat berlandaskan syariat, syariat berlandaskan Al-Qur\'an.' },
            { group: 'Umum', label: 'Puisi Romantis', text: 'Dua jiwa yang bersatu, dua hati yang berpadu dalam ikatan cinta yang suci untuk melangkah bersama mengarungi perjalanan hidup selamanya.' },
            { group: 'Umum', label: 'Kata Mutiara', text: 'Pernikahan bukan tentang menemukan orang yang sempurna, melainkan memilih orang yang tepat untuk menemani setiap langkah, dalam suka maupun duka.' },
            { group: 'Umum', label: 'Harapan Ulang Tahun', text: 'Selamat bertambah usia! Semoga tahun baru ini membawa kebahagiaan, kesehatan, dan keberkahan bagi keluarga.' },
            { group: 'Korporat', label: 'Kata Mutiara Formal', text: 'Kami menghaturkan terima kasih atas perhatian dan kehadiran Bapak/Ibu dalam acara yang kami selenggarakan. Kehadiran Anda menjadi bagian penting dari kesuksesan acara ini.' },
            { group: 'Korporat', label: 'Visi & Misi Acara', text: 'Bersama kita tumbuh, berkolaborasi, dan menciptakan dampak yang nyata. Acara ini menjadi wadah untuk berbagi gagasan, memperkuat sinergi, dan merayakan capaian bersama.' },
            { group: 'Korporat', label: 'Undangan Resmi', text: 'Dengan hormat, kami mengundang Bapak/Ibu/Rekan-rekan sekalian untuk hadir dalam acara kami sebagai bentuk dukungan dan kerja sama yang berkelanjutan.' },
            { group: 'Korporat', label: 'Peluncuran Produk', text: 'Dengan bangga kami memperkenalkan inovasi terbaru kami. Mari saksikan bersama peluncuran produk ini sebagai langkah baru dalam perjalanan kami melayani Anda.' },
            { group: 'Pendidikan', label: 'Kata Mutiara Wisuda', text: 'Hari ini adalah awal dari perjalanan baru. Ilmu yang diraih menjadi bekal untuk melangkah lebih jauh, mengabdi, dan memberi manfaat bagi sesama.' },
            { group: 'Pendidikan', label: 'Ucapan Selamat Wisuda', text: 'Selamat atas kelulusan dan gelar yang diraih. Semoga langkah berikutnya dipenuhi keberkahan, kemudahan, dan kesempatan yang terbaik.' },
            { group: 'Perayaan', label: 'Ucapan Syukur', text: 'Syukur kami panjatkan atas bertambahnya usia dan kebersamaan keluarga. Semoga senantiasa diberi kesehatan, kebahagiaan, dan umur yang bermanfaat.' },
            { group: 'Aqiqah', label: 'Doa Buah Hati', text: 'Ya Allah, berkahilah anak ini dalam kehidupannya dan jadikanlah ia anak yang berbakti kepada kedua orang tua serta bermanfaat bagi agama dan bangsa.' },
            { group: 'Khitanan', label: 'Doa Khitanan', text: 'Semoga dengan menunaikan syariat khitan ini, ananda tumbuh menjadi anak yang shaleh, sehat, cerdas, dan taat kepada Allah SWT.' },
            { group: 'Tahlilan', label: 'Doa Tahlil & Arwah', text: 'Ya Allah, ampunilah dosa-dosanya, limpahkanlah rahmat kepadanya, muliakanlah tempat tinggalnya, dan luaskanlah kuburnya.' },
            { group: 'Silaturahmi', label: 'Silaturahmi & Maaf', text: 'Menjalin silaturahmi mempererat persaudaraan, membuka pintu rezeki, dan melapangkan umur yang penuh keberkahan.' },
        ];

        let quoteLibraryGroups = null;

        function rebuildQuoteLibrary(allowedGroups) {
            quoteLibraryGroups = Array.isArray(allowedGroups) && allowedGroups.length ? allowedGroups : null;
            const sel = document.getElementById('quoteLibrarySelect');
            if (!sel) { return; }
            sel.innerHTML = '<option value="">Pustaka kutipan…</option>';
            sel.dataset.built = '0';
            buildQuoteLibrary();
        }

        function buildQuoteLibrary() {
            const sel = document.getElementById('quoteLibrarySelect');
            if (!sel || sel.dataset.built === '1') { return; }
            const allowed = (item) => !quoteLibraryGroups || quoteLibraryGroups.includes(item.group);
            const pool = QUOTE_LIBRARY.map((item, index) => ({ ...item, index })).filter(allowed);
            const groups = [...new Set(pool.map((q) => q.group))];
            groups.forEach((group) => {
                const og = document.createElement('optgroup');
                og.label = group;
                pool.forEach((q) => {
                    if (q.group !== group) { return; }
                    const opt = document.createElement('option');
                    opt.value = String(q.index);
                    opt.textContent = q.label;
                    og.appendChild(opt);
                });
                sel.appendChild(og);
            });
            if (sel.options[0]) { sel.options[0].textContent = 'Pustaka kutipan (' + pool.length + ' pilihan)…'; }
            sel.dataset.built = '1';
        }

        function fillQuote(text) {
            const quoteEl = document.getElementById('quoteInput');
            if (!quoteEl) { return; }
            quoteEl.dataset.manualEdited = 'true';
            quoteEl.value = text;
            quoteEl.dispatchEvent(new Event('input', { bubbles: true }));
            quoteEl.classList.add('ring-2', 'ring-brand');
            setTimeout(() => quoteEl.classList.remove('ring-2', 'ring-brand'), 600);
        }

        function applyLibraryQuote(value) {
            if (value === '' || value === null) { return; }
            const item = QUOTE_LIBRARY[Number(value)];
            if (item) { fillQuote(item.text); }
        }

        function randomQuote() {
            const allowed = (item) => !quoteLibraryGroups || quoteLibraryGroups.includes(item.group);
            const pool = QUOTE_LIBRARY.filter(allowed);
            const pick = pool[Math.floor(Math.random() * pool.length)];
            const sel = document.getElementById('quoteLibrarySelect');
            if (sel) { sel.value = String(QUOTE_LIBRARY.indexOf(pick)); }
            fillQuote(pick.text);
        }

        document.addEventListener('DOMContentLoaded', buildQuoteLibrary);

        // Data 6 Bab Kategori Undangan Beserta Sub-Pilihannya
        const categoryChaptersData = @json($categoryChapters);

        // Category change adaptations with dedicated non-wedding configurations
        const categoryConfigs = {
            'Pernikahan': {
                heading: "WALIMATUL 'URSY",
                quote: "Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. (QS. Ar-Rum: 21)",
                slugPlaceholder: "rizky-amanda",
                step2Tab: "Mempelai",
                step2Title: "Profil Kedua Mempelai",
                step2Desc: "Masukkan nama panggilan, gelar, serta foto calon mempelai pria dan wanita.",
                showDisplayOrder: true,
                orderFirst: "Pria Dulu",
                orderSecond: "Wanita Dulu",

                // Tokoh 1
                person1Badge: "🤵 Mempelai Pria",
                person1NickLabel: "Nama Panggilan Pria *",
                person1NickPlaceholder: "Contoh: Rizky",
                person1FullLabel: "Nama Lengkap & Gelar Pria *",
                person1FullPlaceholder: "Contoh: Rizky Pratama, S.Kom.",
                person1ExtraLabel: "Urutan Anak (Birth Order)",
                person1ExtraPlaceholder: "Contoh: Putra Pertama / Putra Kedua",
                person1PhotoLabel: "Upload Foto Mempelai Pria",

                // Tokoh 2
                person2Badge: "👰 Mempelai Wanita",
                person2NickLabel: "Nama Panggilan Wanita *",
                person2NickPlaceholder: "Contoh: Amanda",
                person2FullLabel: "Nama Lengkap & Gelar Wanita",
                person2FullPlaceholder: "Contoh: Amanda Putri Sastro, S.E.",
                person2ExtraLabel: "Urutan Anak (Birth Order)",
                person2ExtraPlaceholder: "Contoh: Putri Kedua / Putri Bungsu",
                person2PhotoLabel: "Upload Foto Mempelai Wanita",

                // Step 3
                step3Tab: "Orang Tua",
                step3Title: "Informasi Orang Tua & Keluarga",
                step3Desc: "Informasi kedua orang tua yang mengundang dan memberikan restu.",
                family1Title: "Keluarga Mempelai Pria",
                family1FatherLabel: "Nama Ayah Mempelai Pria",
                family1MotherLabel: "Nama Ibu Mempelai Pria",
                family1CityLabel: "Kota Asal / Domisili Keluarga Pria",
                family2Title: "Keluarga Mempelai Wanita",
                family2FatherLabel: "Nama Ayah Mempelai Wanita",
                family2MotherLabel: "Nama Ibu Mempelai Wanita",
                family2CityLabel: "Kota Asal / Domisili Keluarga Wanita",

                // Step 4
                event1Header: "💍 Acara 1: Akad Nikah / Pemberkatan",
                event1Title: "Akad Nikah",
                event1VenuePlaceholder: "Contoh: Masjid Agung Al-Azhar",
                event2Header: "🎉 Acara 2: Resepsi Pernikahan",
                event2Title: "Resepsi Pernikahan",
                event2VenuePlaceholder: "Contoh: Grand Ballroom Menara 165",

                // Step 5 & 6
                step5Desc: "Berikan kemudahan bagi para tamu undangan yang ingin mengirimkan kado pernikahan secara cashless.",
                step6Title: "Galeri Prewedding & Musik",
                step6Desc: "Lengkapi undangan dengan foto-foto prewedding kenangan dan lagu romantis favorit.",
                galleryLabel: "Upload Foto Galeri (Prewedding)",
                gallerySub: "Bisa pilih beberapa foto prewedding atau momen bahagia sekaligus",
                musicLabel: "Pilihan Musik Latar Romantis (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Beautiful Wedding Melody (Instrumental Romantis Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Romantic Wedding Acoustic (Gitar Akustik Lembut)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Sweet Wedding Piano (Alunan Piano Manis)' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Tahlilan': {
                heading: "DOA BERSAMA & TAHLILAN",
                quote: "كُلُّ نَفْسٍ ذَائِقَةُ الْمَوْتِ ۗ وَإِنَّمَا تُوَفَّوْنَ أُجُورَكُمْ يَوْمَ الْقِيَامَةِ\n\"Setiap yang bernyawa akan merasakan mati. Dan hanya pada hari Kiamat sajalah diberikan dengan sempurna balasanmu.\" (QS. Ali 'Imran: 185)",
                slugPlaceholder: "tahlilan-alm-h-ahmad",
                step2Tab: "Data Almarhum",
                step2Title: "Data Almarhum / Almarhumah (Yang Didoakan)",
                step2Desc: "Masukkan data sosok yang bersangkutan / almarhum(ah) dan perwakilan keluarga yang mengundang.",
                showDisplayOrder: false,
                orderFirst: "Almarhum Dulu",
                orderSecond: "Keluarga Dulu",

                // Tokoh 1
                person1Badge: "🕯️ Yang Bersangkutan (Almarhum / Almarhumah)",
                person1NickLabel: "Nama Panggilan / Sebutan Singkat *",
                person1NickPlaceholder: "Contoh: Bpk. H. Ahmad",
                person1FullLabel: "Nama Lengkap & Bin / Binti *",
                person1FullPlaceholder: "Contoh: Alm. H. Ahmad Subarkah bin H. Mahmud",
                person1ExtraLabel: "Peringatan Wafat / Haul Ke-",
                person1ExtraPlaceholder: "Contoh: Memperingati 40 Hari / 100 Hari / 1 Tahun / Haul Ke-3",
                person1PhotoLabel: "Upload Foto Almarhum / Kenangan",

                // Tokoh 2
                person2Badge: "🤲 Keluarga Mengundang / Ahli Waris (Sohibul Hajat)",
                person2NickLabel: "Nama Singkat Perwakilan Keluarga",
                person2NickPlaceholder: "Contoh: Bpk. H. Ridwan & Keluarga",
                person2FullLabel: "Nama Keluarga Besar / Ahli Musibah",
                person2FullPlaceholder: "Contoh: Seluruh Anak, Cucu, & Ahli Waris Alm. H. Ahmad",
                person2ExtraLabel: "Hubungan dengan Almarhum",
                person2ExtraPlaceholder: "Contoh: Anak Kandung & Menantu / Seluruh Keluarga Besar",
                person2PhotoLabel: "Upload Foto Keluarga / Siluet (Opsional)",

                // Step 3
                step3Tab: "Ahli Waris",
                step3Title: "Informasi Keluarga & Ahli Waris",
                step3Desc: "Informasi keluarga duka dan perwakilan yang mengundang acara pengajian tahlil.",
                family1Title: "Keluarga Ahli Musibah / Tuan Rumah",
                family1FatherLabel: "Nama Ayah / Tokoh Tertua Keluarga",
                family1MotherLabel: "Nama Ibu / Sesepuh Keluarga",
                family1CityLabel: "Kota Domisili Keluarga",
                family2Title: "Perwakilan / Penanggung Jawab Acara",
                family2FatherLabel: "Nama Penanggung Jawab / Ketua Pengajian",
                family2MotherLabel: "Nama Pendamping / Humas Keluarga",
                family2CityLabel: "Kota / Alamat Kontak",

                // Step 4
                event1Header: "🕯️ Acara 1: Doa Bersama & Pembacaan Tahlil",
                event1Title: "Doa Bersama & Pembacaan Tahlil",
                event1VenuePlaceholder: "Contoh: Kediaman Keluarga Alm. H. Ahmad / Musholla Al-Ikhlas",
                event2Header: "🤲 Acara 2: Tausiyah & Ramah Tamah",
                event2Title: "Tausiyah Singkat & Ramah Tamah",
                event2VenuePlaceholder: "Contoh: Kediaman Keluarga Duka",

                // Step 5 & 6
                step5Desc: "Fasilitasi tanda kasih, sedekah jariyah, atau tali asih duka cita dari para tamu dan kerabat.",
                step6Title: "Foto Kenangan Almarhum & Audio Doa",
                step6Desc: "Lengkapi undangan dengan foto kenangan almarhum/almarhumah semasa hidup dan alunan doa syahdu.",
                galleryLabel: "Upload Foto Galeri (Kenangan Almarhum / Keluarga)",
                gallerySub: "Bisa pilih beberapa foto kenangan indah almarhum(ah) semasa hidup",
                musicLabel: "Pilihan Audio Latar / Doa Syahdu (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Alunan Dzikir & Sholawat Syahdu (Menenangkan Hati Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Instrumental Doa Religi Khidmat' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Alunan Melodi Tenang & Khusyuk' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Khitanan': {
                heading: "WALIMATUL KHITAN",
                quote: "Semoga ananda tercinta yang dikhitan tumbuh menjadi anak yang sholeh, cerdas, berbakti kepada kedua orang tua, serta bermanfaat bagi agama, nusa, dan bangsa. Aamiin ya Rabbal 'Alamin.",
                slugPlaceholder: "khitanan-fathan",
                step2Tab: "Anak Khitan",
                step2Title: "Profil Anak yang Dikhitan",
                step2Desc: "Masukkan data anak tercinta yang akan melaksanakan syukuran walimatul khitan.",
                showDisplayOrder: false,
                orderFirst: "Anak Dulu",
                orderSecond: "Orang Tua Dulu",

                // Tokoh 1
                person1Badge: "👦 Anak yang Dikhitan",
                person1NickLabel: "Nama Panggilan Anak *",
                person1NickPlaceholder: "Contoh: Fathan",
                person1FullLabel: "Nama Lengkap Anak *",
                person1FullPlaceholder: "Contoh: Muhammad Fathan Al-Ghifari",
                person1ExtraLabel: "Urutan Anak",
                person1ExtraPlaceholder: "Contoh: Putra Pertama / Putra Kedua",
                person1PhotoLabel: "Upload Foto Anak yang Dikhitan",

                // Tokoh 2
                person2Badge: "👨‍👩‍👦 Orang Tua / Wali yang Mengundang",
                person2NickLabel: "Nama Singkat Orang Tua",
                person2NickPlaceholder: "Contoh: Bpk. Hendra & Ibu Maya",
                person2FullLabel: "Nama Lengkap Kedua Orang Tua",
                person2FullPlaceholder: "Contoh: Hendra Wijaya, S.T. & Maya Puspita, S.Pd.",
                person2ExtraLabel: "Status Hubungan",
                person2ExtraPlaceholder: "Contoh: Ayah & Ibu Kandung",
                person2PhotoLabel: "Upload Foto Bersama Keluarga (Opsional)",

                // Step 3
                step3Tab: "Orang Tua",
                step3Title: "Informasi Orang Tua & Keluarga",
                step3Desc: "Informasi orang tua dan kakek-nenek ananda yang dikhitan.",
                family1Title: "Data Orang Tua Kandung",
                family1FatherLabel: "Nama Ayah Kandung",
                family1MotherLabel: "Nama Ibu Kandung",
                family1CityLabel: "Kota Domisili Keluarga",
                family2Title: "Keluarga Besar / Kakek-Nenek (Opsional)",
                family2FatherLabel: "Nama Kakek",
                family2MotherLabel: "Nama Nenek",
                family2CityLabel: "Kota Asal Kakek/Nenek",

                // Step 4
                event1Header: "✂️ Acara 1: Prosesi Syukuran Khitan",
                event1Title: "Prosesi Syukuran Khitan",
                event1VenuePlaceholder: "Contoh: Kediaman Keluarga / Rumah Utama",
                event2Header: "🎉 Acara 2: Tasyakuran & Ramah Tamah",
                event2Title: "Tasyakuran & Ramah Tamah",
                event2VenuePlaceholder: "Contoh: Gedung Serbaguna RW 05",

                // Step 5 & 6
                step5Desc: "Berikan kemudahan bagi kerabat yang ingin mengirimkan hadiah / tali asih syukuran khitan.",
                step6Title: "Galeri Foto Khitan & Musik",
                step6Desc: "Lengkapi undangan dengan foto keceriaan ananda tercinta dan alunan musik syukuran syahdu.",
                galleryLabel: "Upload Foto Galeri (Anak & Momen Syukuran Khitan)",
                gallerySub: "Bisa pilih beberapa foto ananda atau momen kebersamaan keluarga",
                musicLabel: "Pilihan Musik Latar Syukuran (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Melodi Syukuran Khitan (Ceria & Syahdu Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Akustik Ceria Tradisional' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Alunan Riang Walimatul Khitan' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Aqiqah': {
                heading: "TASYAKURAN AQIQAH",
                quote: "كُلُّ غُلَامٍ رَهِينَةٌ بِعَقِيقَتِهِ تُذْبَحُ عَنْهُ يَوْمَ سَابِعِهِ وَيُحْلَقُ وَيُسَمَّى\n\"Setiap anak tergadai dengan aqiqahnya, disembelihkan hewan untuknya pada hari ketujuh, dicukur rambutnya, dan diberi nama.\" (HR. Abu Dawud)",
                slugPlaceholder: "aqiqah-arkan",
                step2Tab: "Buah Hati",
                step2Title: "Profil Buah Hati (Bayi)",
                step2Desc: "Masukkan nama dan data bayi / buah hati tercinta yang melaksanakan aqiqah.",
                showDisplayOrder: false,
                orderFirst: "Bayi Dulu",
                orderSecond: "Orang Tua Dulu",

                // Tokoh 1
                person1Badge: "👶 Buah Hati / Bayi yang Diaqiqahkan",
                person1NickLabel: "Nama Panggilan Bayi *",
                person1NickPlaceholder: "Contoh: Arkan",
                person1FullLabel: "Nama Lengkap Bayi & Bin / Binti *",
                person1FullPlaceholder: "Contoh: Arkan Malik Ibrahim bin Rizky Pratama",
                person1ExtraLabel: "Urutan Anak & Tanggal Lahir",
                person1ExtraPlaceholder: "Contoh: Putra Pertama, lahir 12 Maret 2026",
                person1PhotoLabel: "Upload Foto Buah Hati",

                // Tokoh 2
                person2Badge: "👨‍👩‍👧 Orang Tua yang Berbahagia",
                person2NickLabel: "Nama Singkat Orang Tua",
                person2NickPlaceholder: "Contoh: Bpk. Rizky & Ibu Amanda",
                person2FullLabel: "Nama Lengkap Kedua Orang Tua",
                person2FullPlaceholder: "Contoh: Rizky Pratama & Amanda Putri",
                person2ExtraLabel: "Status Hubungan",
                person2ExtraPlaceholder: "Contoh: Ayah & Ibu Kandung",
                person2PhotoLabel: "Upload Foto Keluarga (Opsional)",

                // Step 3
                step3Tab: "Orang Tua",
                step3Title: "Informasi Orang Tua & Keluarga",
                step3Desc: "Informasi kedua orang tua dan kakek-nenek sang buah hati.",
                family1Title: "Orang Tua Kandung",
                family1FatherLabel: "Nama Ayah Kandung",
                family1MotherLabel: "Nama Ibu Kandung",
                family1CityLabel: "Kota Domisili",
                family2Title: "Kakek & Nenek (Opsional)",
                family2FatherLabel: "Nama Kakek",
                family2MotherLabel: "Nama Nenek",
                family2CityLabel: "Kota Asal Kakek/Nenek",

                // Step 4
                event1Header: "👶 Acara 1: Pencukuran Rambut & Tasmiyah",
                event1Title: "Pencukuran Rambut & Tasmiyah",
                event1VenuePlaceholder: "Contoh: Kediaman Keluarga Besar",
                event2Header: "🎉 Acara 2: Tasyakuran & Santap Siang",
                event2Title: "Tasyakuran & Santap Siang",
                event2VenuePlaceholder: "Contoh: Kediaman Keluarga Besar",

                // Step 5 & 6
                step5Desc: "Berikan kemudahan bagi kerabat yang ingin mengirimkan hadiah / kado untuk sang buah hati.",
                step6Title: "Galeri Foto Buah Hati & Musik",
                step6Desc: "Lengkapi undangan dengan potret manis sang buah hati dan alunan musik hangat penuh kasih sayang.",
                galleryLabel: "Upload Foto Galeri (Buah Hati & Bayi)",
                gallerySub: "Bisa pilih beberapa foto manis tumbuh kembang buah hati",
                musicLabel: "Pilihan Musik Latar Lembut (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Lullaby Kasih Buah Hati (Alunan Lembut Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Melodi Akustik Hangat Buah Hati' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Piano Manis Tasyakuran Aqiqah' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Ulang Tahun': {
                heading: "HAPPY BIRTHDAY CELEBRATION",
                quote: "Count your age by friends, not years. Count your life by smiles, not tears. Semoga bertambahnya usia membawa keberkahan, kebahagiaan, kesehatan, dan tercapainya segala cita-cita.",
                slugPlaceholder: "sweet-17-chelsea",
                step2Tab: "Yang Ultah",
                step2Title: "Profil yang Berulang Tahun",
                step2Desc: "Masukkan data orang yang berulang tahun dan keluarga / penyelenggara pesta.",
                showDisplayOrder: false,
                orderFirst: "Yang Ultah Dulu",
                orderSecond: "Orang Tua Dulu",

                // Tokoh 1
                person1Badge: "🎂 Yang Berulang Tahun",
                person1NickLabel: "Nama Panggilan *",
                person1NickPlaceholder: "Contoh: Chelsea",
                person1FullLabel: "Nama Lengkap *",
                person1FullPlaceholder: "Contoh: Chelsea Aurelia Putri",
                person1ExtraLabel: "Usia yang Dirayakan",
                person1ExtraPlaceholder: "Contoh: 17 Tahun (Sweet Seventeen) / Milad ke-5",
                person1PhotoLabel: "Upload Foto yang Berulang Tahun",

                // Tokoh 2
                person2Badge: "🎉 Orang Tua / Penyelenggara Acara",
                person2NickLabel: "Nama Singkat Pengundang",
                person2NickPlaceholder: "Contoh: Bpk. Bambang & Ibu Rina",
                person2FullLabel: "Nama Lengkap Keluarga / Orang Tua",
                person2FullPlaceholder: "Contoh: Keluarga Besar Bpk. Bambang Sudiro",
                person2ExtraLabel: "Keterangan",
                person2ExtraPlaceholder: "Contoh: Orang Tua Tercinta",
                person2PhotoLabel: "Upload Foto Keluarga / Suasana (Opsional)",

                // Step 3
                step3Tab: "Keluarga",
                step3Title: "Informasi Keluarga & Penyelenggara",
                step3Desc: "Informasi keluarga dan pendukung acara ulang tahun.",
                family1Title: "Orang Tua / Penyelenggara Utama",
                family1FatherLabel: "Nama Ayah / Tokoh Penyelenggara",
                family1MotherLabel: "Nama Ibu / Pendamping",
                family1CityLabel: "Kota Domisili",
                family2Title: "Keluarga Besar / Sahabat",
                family2FatherLabel: "Perwakilan Keluarga / Teman",
                family2MotherLabel: "Pendamping",
                family2CityLabel: "Kota Domisili",

                // Step 4
                event1Header: "🎂 Acara 1: Tiup Lilin & Doa Bersama",
                event1Title: "Tiup Lilin & Doa Bersama",
                event1VenuePlaceholder: "Contoh: Sky Garden Cafe & Resto",
                event2Header: "🎉 Acara 2: Pesta Ramah Tamah & Games",
                event2Title: "Pesta Ramah Tamah & Games",
                event2VenuePlaceholder: "Contoh: Sky Garden Ballroom",

                // Step 5 & 6
                step5Desc: "Berikan kemudahan bagi sahabat dan keluarga yang ingin mengirimkan kado ulang tahun secara cashless.",
                step6Title: "Galeri Foto Ultah & Musik Pesta",
                step6Desc: "Lengkapi undangan dengan koleksi foto terbaik yang berulang tahun dan lagu pesta yang ceria.",
                galleryLabel: "Upload Foto Galeri (Foto Seru & Momen Ultah)",
                gallerySub: "Bisa pilih beberapa foto terbaik dari masa ke masa",
                musicLabel: "Pilihan Musik Latar Pesta (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Happy Birthday Instrumental (Melodi Ceria Pesta Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Akustik Ceria Semarak Pesta' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Melodi Manis Sweet Birthday' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Halal Bihalal': {
                heading: "SILATURAHMI & HALAL BIHALAL",
                quote: "تَقَبَّلَ اللّهُ مِنَّا وَ مِنْكُمْ صِيَامَنَا وَ صِيَامَكُمْ\n\"Mari sambung tali silaturahmi, sucikan hati, dan pererat persaudaraan di hari yang fitri penuh berkah.\" Minal Aidin Wal Faidzin, Mohon Maaf Lahir dan Batin.",
                slugPlaceholder: "halal-bihalal-bani-sastro",
                step2Tab: "Tuan Rumah",
                step2Title: "Penyelenggara / Tuan Rumah Silaturahmi",
                step2Desc: "Masukkan nama tokoh tuan rumah, ketua panitia, atau perwakilan keluarga besar.",
                showDisplayOrder: false,
                orderFirst: "Tuan Rumah Dulu",
                orderSecond: "Panitia Dulu",

                // Tokoh 1
                person1Badge: "🕌 Tuan Rumah / Tokoh Utama Silaturahmi",
                person1NickLabel: "Nama Singkat Tuan Rumah / Trah *",
                person1NickPlaceholder: "Contoh: Bpk. H. Sulaiman / Bani Sastro",
                person1FullLabel: "Nama Lengkap Tuan Rumah & Gelar *",
                person1FullPlaceholder: "Contoh: Bpk. H. Sulaiman Danu, M.Si.",
                person1ExtraLabel: "Keluarga Besar / Paguyuban",
                person1ExtraPlaceholder: "Contoh: Trah Bani Danu / Paguyuban Warga",
                person1PhotoLabel: "Upload Foto Tuan Rumah / Logo Komunitas",

                // Tokoh 2
                person2Badge: "👥 Ketua Panitia / Perwakilan Acara",
                person2NickLabel: "Nama Ketua Panitia / Perwakilan",
                person2NickPlaceholder: "Contoh: Mas Danang Wijaya",
                person2FullLabel: "Nama Lengkap Panitia & Jabatan",
                person2FullPlaceholder: "Contoh: Danang Wijaya, S.T. (Ketua Panitia)",
                person2ExtraLabel: "Jabatan / Keterangan",
                person2ExtraPlaceholder: "Contoh: Ketua Panitia Halal Bihalal",
                person2PhotoLabel: "Upload Foto Panitia / Kegiatan (Opsional)",

                // Step 3
                step3Tab: "Panitia",
                step3Title: "Informasi Panitia & Penanggung Jawab",
                step3Desc: "Informasi penanggung jawab dan sekretariat acara silaturahmi.",
                family1Title: "Penasihat / Sesepuh Acara",
                family1FatherLabel: "Nama Sesepuh / Pembina 1",
                family1MotherLabel: "Nama Sesepuh / Pembina 2",
                family1CityLabel: "Kota Asal / Domisili",
                family2Title: "Sekretariat & Panitia Pelaksana",
                family2FatherLabel: "Nama Sekretaris Panitia",
                family2MotherLabel: "Nama Bendahara Panitia",
                family2CityLabel: "Kota Sekretariat",

                // Step 4
                event1Header: "🕌 Acara 1: Kajian Silaturahmi & Musafahah",
                event1Title: "Kajian Silaturahmi & Musafahah",
                event1VenuePlaceholder: "Contoh: Aula Gedung Serbaguna",
                event2Header: "🎉 Acara 2: Ramah Tamah & Santap Siang Bersama",
                event2Title: "Ramah Tamah & Santap Siang Bersama",
                event2VenuePlaceholder: "Contoh: Halaman Utama Gedung",

                // Step 5 & 6
                step5Desc: "Berikan kemudahan bagi para tamu yang ingin berpartisipasi atau mengirimkan tali asih silaturahmi.",
                step6Title: "Galeri Foto Silaturahmi & Musik",
                step6Desc: "Lengkapi undangan dengan dokumentasi silaturahmi kebersamaan dan alunan musik yang hangat.",
                galleryLabel: "Upload Foto Galeri (Dokumentasi Silaturahmi & Trah)",
                gallerySub: "Bisa pilih beberapa foto kebersamaan keluarga besar / komunitas",
                musicLabel: "Pilihan Musik Latar Silaturahmi (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Instrumental Silaturahmi Fitri (Alunan Hangat Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Gambus & Akustik Suci Idul Fitri' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Harmoni Damai Kekeluargaan' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Syukuran': {
                heading: "TASYAKURAN & SYUKURAN",
                quote: "لَئِنْ شَكَرْتُمْ لَأَزِيدَنَّكُمْ ۖ وَلَئِنْ كَفَرْتُمْ إِنَّ عَذَابِي لَشَدِيدٌ\n\"Sesungguhnya jika kamu bersyukur, pasti Kami akan menambah (nikmat) kepadamu.\" (QS. Ibrahim: 7)",
                slugPlaceholder: "syukuran-rumah-baru-bambang",
                step2Tab: "Tuan Rumah",
                step2Title: "Profil Tuan Rumah / Penyelenggara",
                step2Desc: "Masukkan nama pemilik hajat, keluarga yang bersyukur, atau pengurus acara.",
                showDisplayOrder: false,
                orderFirst: "Tuan Rumah Dulu",
                orderSecond: "Pendamping Dulu",

                // Tokoh 1
                person1Badge: "🏡 Tuan Rumah / Pemilik Hajat",
                person1NickLabel: "Nama Panggilan / Singkat Tuan Rumah *",
                person1NickPlaceholder: "Contoh: Bpk. Joko & Keluarga",
                person1FullLabel: "Nama Lengkap Tuan Rumah & Gelar *",
                person1FullPlaceholder: "Contoh: Ir. Joko Santoso & Dra. Sri Wahyuni",
                person1ExtraLabel: "Keterangan Hajat / Syukuran",
                person1ExtraPlaceholder: "Contoh: Tasyakuran Rumah Baru / Reuni Perak 25 Tahun",
                person1PhotoLabel: "Upload Foto Tuan Rumah / Rumah / Komunitas",

                // Tokoh 2
                person2Badge: "🤝 Pendamping / Perwakilan Acara (Opsional)",
                person2NickLabel: "Nama Singkat Pendamping",
                person2NickPlaceholder: "Contoh: Ibu Sri Wahyuni / Bpk. Andi",
                person2FullLabel: "Nama Lengkap Pendamping / Pasangan",
                person2FullPlaceholder: "Contoh: Dra. Sri Wahyuni (Istri) / Andi Pratama, S.E.",
                person2ExtraLabel: "Keterangan Hubungan",
                person2ExtraPlaceholder: "Contoh: Istri Tercinta / Koordinator Acara",
                person2PhotoLabel: "Upload Foto Pendamping (Opsional)",

                // Step 3
                step3Tab: "Keluarga",
                step3Title: "Informasi Keluarga & Tuan Rumah",
                step3Desc: "Informasi keluarga besar yang menyelenggarakan syukuran.",
                family1Title: "Keluarga Utama Tuan Rumah",
                family1FatherLabel: "Nama Kepala Keluarga / Ayah",
                family1MotherLabel: "Nama Ibu Rumah Tangga / Ibu",
                family1CityLabel: "Kota Domisili",
                family2Title: "Perwakilan Keluarga / Mitra",
                family2FatherLabel: "Nama Perwakilan 1",
                family2MotherLabel: "Nama Perwakilan 2",
                family2CityLabel: "Kota Domisili",

                // Step 4
                event1Header: "🏡 Acara 1: Doa Syukuran & Pembacaan Doa",
                event1Title: "Doa Syukuran & Pembacaan Doa",
                event1VenuePlaceholder: "Contoh: Kediaman Bpk. Joko Santoso",
                event2Header: "🎉 Acara 2: Ramah Tamah & Santap Bersama",
                event2Title: "Ramah Tamah & Santap Bersama",
                event2VenuePlaceholder: "Contoh: Kediaman Bpk. Joko Santoso",

                // Step 5 & 6
                step5Desc: "Berikan kemudahan bagi para tamu yang ingin mengirimkan kado atau tanda kasih syukuran.",
                step6Title: "Galeri Foto Syukuran & Musik",
                step6Desc: "Lengkapi undangan dengan dokumentasi momen syukuran dan alunan musik pengiring yang hangat.",
                galleryLabel: "Upload Foto Galeri (Dokumentasi Momen Syukuran)",
                gallerySub: "Bisa pilih beberapa foto kegiatan atau momen tasyakuran",
                musicLabel: "Pilihan Musik Latar Syukuran (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Instrumental Tasyakuran & Syukur (Alunan Harmonis Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Akustik Hangat Kebersamaan' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Piano Syahdu Tasyakuran' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Keagamaan': {
                heading: "UNDANGAN PENGAJIAN & SYIAR",
                quote: "مَنْ سَلَكَ طَرِيقًا يَلْتَمِسُ فِيهِ عِلْمًا سَهَّلَ اللَّهُ لَهُ بِهِ طَرِيقًا إِلَى الْجَنَّةِ\n\"Barangsiapa menempuh suatu jalan untuk mencari ilmu, maka Allah akan memudahkan baginya jalan menuju surga.\" (HR. Muslim)",
                slugPlaceholder: "pengajian-akbar-al-ikhlas",
                step2Tab: "Penyelenggara",
                step2Title: "Penyelenggara / Tuan Rumah Pengajian",
                step2Desc: "Masukkan nama tokoh tuan rumah, penceramah, atau perwakilan majelis taklim.",
                showDisplayOrder: false,
                orderFirst: "Tuan Rumah Dulu",
                orderSecond: "Panitia Dulu",

                // Tokoh 1
                person1Badge: "🕌 Penceramah / Tokoh Agama Utama",
                person1NickLabel: "Nama Singkat / Gelar *",
                person1NickPlaceholder: "Contoh: Ustadz H. Abdul Somad / Habib Novel",
                person1FullLabel: "Nama Lengkap & Gelar Ustadz / Tokoh *",
                person1FullPlaceholder: "Contoh: Ustadz Dr. H. M. Syafii, M.Ag.",
                person1ExtraLabel: "Keterangan Tokoh / Topik",
                person1ExtraPlaceholder: "Contoh: Pengasuh Ponpes / Penceramah Maulid Nabi",
                person1PhotoLabel: "Upload Foto Penceramah / Banner Acara",

                // Tokoh 2
                person2Badge: "👥 Tuan Rumah / Ketua Panitia",
                person2NickLabel: "Nama Ketua Panitia / Pengundang",
                person2NickPlaceholder: "Contoh: Bpk. H. Rahmat Hidayat",
                person2FullLabel: "Nama Lengkap Penyelenggara / Majelis",
                person2FullPlaceholder: "Contoh: Majelis Ta'lim Al-Ikhlas / DKM Masjid",
                person2ExtraLabel: "Keterangan",
                person2ExtraPlaceholder: "Contoh: Ketua DKM / Perwakilan Sohibul Hajat",
                person2PhotoLabel: "Upload Foto Masjid / Logo Majelis (Opsional)",

                // Step 3
                step3Tab: "Panitia",
                step3Title: "Informasi Majelis & Panitia Pelaksana",
                step3Desc: "Informasi penanggung jawab dan panitia pengajian.",
                family1Title: "Kepanitiaan / DKM",
                family1FatherLabel: "Nama Pembina Majelis",
                family1MotherLabel: "Nama Ketua Panitia",
                family1CityLabel: "Kota Domisili Majelis",
                family2Title: "Sekretariat & Hubungan Masyarakat",
                family2FatherLabel: "Nama Sekretaris Acara",
                family2MotherLabel: "Nama Narahubung / Humas",
                family2CityLabel: "Kota Sekretariat",

                // Step 4
                event1Header: "🕌 Acara 1: Tausiyah & Pengajian Inti",
                event1Title: "Tausiyah & Pengajian Akbar",
                event1VenuePlaceholder: "Contoh: Masjid Raya Baiturrahman",
                event2Header: "🎉 Acara 2: Doa Bersama & Santap Siang",
                event2Title: "Doa Bersama & Ramah Tamah",
                event2VenuePlaceholder: "Contoh: Halaman Utama Masjid",

                // Step 5 & 6
                step5Desc: "Fasilitasi sedekah jariyah, infak majelis, partisipasi konsumsi, atau tali asih silaturahmi.",
                step6Title: "Dokumentasi Syiar & Alunan Doa",
                step6Desc: "Lengkapi undangan dengan dokumentasi silaturahmi, foto kenangan, dan alunan doa syahdu.",
                galleryLabel: "Upload Foto Dokumentasi Kegiatan / Syiar",
                gallerySub: "Bisa pilih beberapa foto kebersamaan jamaah atau kegiatan majelis",
                musicLabel: "Pilihan Audio Pengiring Religi (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Alunan Sholawat & Dzikir Menenangkan (Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Instrumental Gambus Syahdu' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Harmoni Doa Khidmat' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Wisuda': {
                heading: "UNDANGAN WISUDA & KELULUSAN",
                quote: "Barangsiapa menempuh suatu jalan untuk menuntut ilmu, maka Allah akan memudahkan baginya jalan menuju surga. (HR. Muslim)\n\"Keberhasilan hari ini adalah buah dari ketekunan, doa orang tua, dan rahmat dari Allah SWT.\"",
                slugPlaceholder: "wisuda-sarjana-rizky",
                step2Tab: "Wisudawan",
                step2Title: "Profil Wisudawan / Wisudawati",
                step2Desc: "Masukkan data wisudawan yang merayakan kelulusan dan pendamping/orang tua tercinta.",
                showDisplayOrder: false,
                orderFirst: "Wisudawan Dulu",
                orderSecond: "Orang Tua Dulu",

                // Tokoh 1
                person1Badge: "🎓 Wisudawan / Wisudawati",
                person1NickLabel: "Nama Panggilan Wisudawan *",
                person1NickPlaceholder: "Contoh: Rizky",
                person1FullLabel: "Nama Lengkap & Gelar Kelulusan *",
                person1FullPlaceholder: "Contoh: Rizky Pratama, S.Kom. (Cumlaude)",
                person1ExtraLabel: "Program Studi & Universitas / Sekolah",
                person1ExtraPlaceholder: "Contoh: S1 Teknik Informatika - Universitas Indonesia",
                person1PhotoLabel: "Upload Foto Toga / Kelulusan",

                // Tokoh 2
                person2Badge: "👨‍👩‍👦 Orang Tua / Pendamping Wisuda",
                person2NickLabel: "Nama Singkat Orang Tua/Pendamping",
                person2NickPlaceholder: "Contoh: Bpk. Hendra & Ibu Ratna",
                person2FullLabel: "Nama Lengkap Orang Tua Tercinta",
                person2FullPlaceholder: "Contoh: Bpk. Hendra Pratama & Ibu Ratna Dewi",
                person2ExtraLabel: "Keterangan Hubungan",
                person2ExtraPlaceholder: "Contoh: Orang Tua Tercinta / Keluarga Besar",
                person2PhotoLabel: "Upload Foto Bersama Keluarga (Opsional)",

                // Step 3
                step3Tab: "Keluarga",
                step3Title: "Informasi Orang Tua & Keluarga Wisudawan",
                step3Desc: "Informasi keluarga yang menyelenggarakan syukuran kelulusan.",
                family1Title: "Keluarga Utama Wisudawan",
                family1FatherLabel: "Nama Ayah Wisudawan",
                family1MotherLabel: "Nama Ibu Wisudawan",
                family1CityLabel: "Kota Domisili Keluarga",
                family2Title: "Pendamping & Kerabat Dekat",
                family2FatherLabel: "Nama Kerabat / Saudara",
                family2MotherLabel: "Nama Pendamping / Sahabat",
                family2CityLabel: "Kota Domisili",

                // Step 4
                event1Header: "🎓 Acara 1: Prosesi Sidang Senat Terbuka / Wisuda",
                event1Title: "Prosesi Wisuda / Kelulusan",
                event1VenuePlaceholder: "Contoh: Balairung UI / Gedung Pertemuan",
                event2Header: "🎉 Acara 2: Syukuran Kelulusan & Ramah Tamah",
                event2Title: "Syukuran Kelulusan & Santap Bersama",
                event2VenuePlaceholder: "Contoh: Resto Grand Orchid / Rumah Keluarga",

                // Step 5 & 6
                step5Desc: "Berikan kemudahan bagi keluarga dan teman yang ingin mengirimkan hadiah / kado wisuda secara cashless.",
                step6Title: "Galeri Foto Wisuda & Musik",
                step6Desc: "Lengkapi undangan dengan dokumentasi wisuda, foto toga, dan alunan musik kenangan masa studi.",
                galleryLabel: "Upload Foto Wisuda & Momen Kelulusan",
                gallerySub: "Bisa pilih beberapa foto wisuda, foto toga, atau foto bersama sahabat & keluarga",
                musicLabel: "Pilihan Musik Latar Kelulusan (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Melodi Sukacita Kelulusan (Harmoni Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Akustik Semangat Masa Depan' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Piano Syukur Kelulusan' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            },

            'Acara Formal': {
                heading: "UNDANGAN RESMI / FORMAL EVENT",
                quote: "Dengan hormat, kami mengundang Bapak/Ibu/Rekan-rekan sekalian untuk berkenan hadir dan berpartisipasi dalam agenda resmi ini.",
                slugPlaceholder: "grand-opening-dkarsa-hub",
                step2Tab: "Penyelenggara",
                step2Title: "Profil Penyelenggara & Tokoh Utama",
                step2Desc: "Masukkan data perusahaan/institusi pengundang dan penanggung jawab/pembicara acara.",
                showDisplayOrder: false,
                orderFirst: "Institusi Dulu",
                orderSecond: "Pembicara Dulu",

                // Tokoh 1
                person1Badge: "🏛️ Institusi / Perusahaan Penyelenggara",
                person1NickLabel: "Nama Brand / Singkat Perusahaan *",
                person1NickPlaceholder: "Contoh: PT D'Karsa Solusi Digital",
                person1FullLabel: "Nama Resmi Perusahaan / Komunitas *",
                person1FullPlaceholder: "Contoh: PT D'Karsa Solusi Digital Indonesia",
                person1ExtraLabel: "Bidang Usaha / Jenis Acara",
                person1ExtraPlaceholder: "Contoh: Teknologi Digital & Media Kreatif",
                person1PhotoLabel: "Upload Logo Perusahaan / Banner Acara",

                // Tokoh 2
                person2Badge: "🎤 Pembicara / Keynote Speaker / VIP (Opsional)",
                person2NickLabel: "Nama Singkat Tokoh / Keynote Speaker",
                person2NickPlaceholder: "Contoh: Bpk. Ridwan",
                person2FullLabel: "Nama Lengkap Tokoh & Gelar",
                person2FullPlaceholder: "Contoh: Ridwan Kamil, S.T., M.U.D. (Keynote Speaker)",
                person2ExtraLabel: "Jabatan / Keterangan Tokoh",
                person2ExtraPlaceholder: "Contoh: Direktur Utama / Keynote Speaker",
                person2PhotoLabel: "Upload Foto Pembicara / Poster (Opsional)",

                // Step 3
                step3Tab: "Panitia",
                step3Title: "Informasi Penyelenggara & Kontak Panitia",
                step3Desc: "Informasi panitia pelaksana dan narahubung resmi acara.",
                family1Title: "Kepanitiaan & Penanggung Jawab",
                family1FatherLabel: "Nama Ketua Panitia / Penyelenggara",
                family1MotherLabel: "Nama Sekretaris Panitia",
                family1CityLabel: "Kota Kantor / Sekretariat",
                family2Title: "Hubungan Masyarakat & Narahubung",
                family2FatherLabel: "Nama Humas / Contact Person 1",
                family2MotherLabel: "Nama Contact Person 2",
                family2CityLabel: "Nomor Narahubung / Info",
                contactPhones: true,

                // Step 4
                event1Header: "🏛️ Acara 1: Sesi Utama / Seminar / Grand Opening",
                event1Title: "Acara Peresmian & Keynote Session",
                event1VenuePlaceholder: "Contoh: Auditorium Utama Gedung Karsa Center",
                event2Header: "🤝 Acara 2: Ramah Tamah / Networking & Dinner",
                event2Title: "Networking Session & Ramah Tamah",
                event2VenuePlaceholder: "Contoh: Executive Lounge Lt. 5",

                // Step 5 & 6
                step5Desc: "Fasilitasi kemudahan untuk registrasi tiket, tanda partisipasi, atau hadiah mitra bisnis.",
                step6Title: "Dokumentasi Acara & Audio Pengiring",
                step6Desc: "Lengkapi undangan dengan foto pembicara, dokumentasi kegiatan, atau logo institusi & sponsor.",
                galleryLabel: "Upload Foto Dokumentasi Acara / Poster",
                gallerySub: "Bisa pilih beberapa foto kegiatan, foto venue, atau logo pendukung",
                musicLabel: "Pilihan Audio Pengiring Formal (Autoplay Audio)",
                musicOptions: [
                    { value: 'wedding-melody.wav', label: '♫ Instrumental Corporate Elegan (Audio Bawaan)' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-romantic-wedding-640.mp3', label: '♫ Ambient Musik Elegan & Modern' },
                    { value: 'https://assets.mixkit.co/music/preview/mixkit-wedding-piano-641.mp3', label: '♫ Harmoni Piano Formal & Tenang' }
                ,
                    { value: 'celebration-melody.wav', label: '♫ Celebration Melody (Ceria & Festive)' },
                    { value: 'islamic-melody.wav', label: '♫ Islamic Melody (Nada Islami)' },
                    { value: 'lullaby-melody.wav', label: '♫ Lullaby Melody (Lembut untuk Bayi)' }],
            }
        };

        /* ---------- Teks bantuan yang menyesuaikan template/kategori terpilih ---------- */
        const CATEGORY_COPY = {
            'Pernikahan': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama kedua mempelai.',
                quoteLabel: 'Kutipan Ayat Suci / Kata Mutiara (Quote)',
                quoteGroups: ['Islami', 'Kristen', 'Adat Nusantara', 'Umum'],
                chips: [['islamic', 'QS. Ar-Rum: 21'], ['christian', '1 Korintus 13:4-7'], ['general', 'Puisi Romantis']],
                bankTitle: 'Rekening Bank 1 (Mempelai Pria)',
                bankHolderLabel: 'Atas Nama Mempelai Pria',
                bankHolderPlaceholder: 'Contoh: Rizky Pratama',
                bankTitle2: 'Rekening Bank 2 (Mempelai Wanita - Opsional)',
                bankHolderLabel2: 'Atas Nama Mempelai Wanita',
                bankHolderPlaceholder2: 'Contoh: Amanda Putri Sastro',
                envelopeTitle: 'Amplop Digital & Tanda Kasih',
                envelopeDesc: 'Kirimkan kado digital atau tanda kasih untuk kedua mempelai.',
            },
            'Ulang Tahun': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama yang berulang tahun.',
                quoteLabel: 'Ucapan & Kata Mutiara (Quote)',
                quoteGroups: ['Perayaan', 'Umum'],
                chips: [['birthday', 'Harapan Ultah'], ['general', 'Ucapan Syukur']],
                bankTitle: 'Rekening Kado 1 (Utama)',
                bankHolderLabel: 'Atas Nama Yang Berulang Tahun',
                bankHolderPlaceholder: 'Contoh: Nathan Dirgantara',
                bankTitle2: 'Rekening Kado 2 (Orang Tua / Cadangan)',
                bankHolderLabel2: 'Atas Nama Orang Tua / Penyelenggara',
                bankHolderPlaceholder2: 'Contoh: Hendra Pratama',
                envelopeTitle: 'Kado Digital & Tanda Kasih',
                envelopeDesc: 'Kirimkan kado atau tanda kasih untuk yang berulang tahun.',
            },
            'Aqiqah': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama buah hati.',
                quoteLabel: 'Doa Syukur & Kutipan (Quote)',
                quoteGroups: ['Aqiqah', 'Islami', 'Umum'],
                chips: [['aqiqah', 'Doa Buah Hati'], ['islamic', 'QS. Ar-Ra\'d: 28'], ['general', 'Doa Syukur']],
                bankTitle: 'Rekening Tanda Kasih 1 (Ayah / Wali)',
                bankHolderLabel: 'Atas Nama Ayah / Wali',
                bankHolderPlaceholder: 'Contoh: Muhammad Yusuf',
                bankTitle2: 'Rekening Tanda Kasih 2 (Ibu / Pendamping)',
                bankHolderLabel2: 'Atas Nama Ibu / Pendamping',
                bankHolderPlaceholder2: 'Contoh: Siti Fatimah',
                envelopeTitle: 'Tanda Kasih & Kado Buah Hati',
                envelopeDesc: 'Tanda kasih dan doa restu untuk ananda tercinta.',
            },
            'Khitanan': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama anak.',
                quoteLabel: 'Doa & Kutipan Khitanan (Quote)',
                quoteGroups: ['Khitanan', 'Islami', 'Umum'],
                chips: [['khitan', 'Doa Khitanan'], ['islamic', 'QS. Ar-Ra\'d: 28'], ['general', 'Doa Syukur']],
                bankTitle: 'Rekening Hadiah 1 (Ayah / Wali)',
                bankHolderLabel: 'Atas Nama Ayah / Wali',
                bankHolderPlaceholder: 'Contoh: Muhammad Yusuf',
                bankTitle2: 'Rekening Hadiah 2 (Ibu / Pendamping)',
                bankHolderLabel2: 'Atas Nama Ibu / Pendamping',
                bankHolderPlaceholder2: 'Contoh: Siti Fatimah',
                envelopeTitle: 'Tanda Kasih & Hadiah Khitanan',
                envelopeDesc: 'Tanda kasih dan doa restu untuk putra kami tercinta.',
            },
            'Keagamaan': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama majelis / acara.',
                quoteLabel: 'Kutipan Ayat Suci / Muhasabah (Quote)',
                quoteGroups: ['Islami', 'Umum'],
                chips: [['islamic', 'QS. Ar-Ra\'d: 28'], ['islamic', 'HR. Tirmidzi'], ['general', 'Doa Bersama']],
                bankTitle: 'Rekening Infaq / Sedekah 1 (Utama)',
                bankHolderLabel: 'Atas Nama Pengurus / Lembaga',
                bankHolderPlaceholder: 'Contoh: Majelis Ta\'lim Al-Ikhlas',
                bankTitle2: 'Rekening Infaq / Sedekah 2 (Opsional)',
                bankHolderLabel2: 'Atas Nama Bendahara Majelis',
                bankHolderPlaceholder2: 'Contoh: H. Ahmad Fauzi',
                envelopeTitle: 'Infaq, Sedekah & Tanda Kasih',
                envelopeDesc: 'Infaq dan sedekah jariyah untuk mendukung kelancaran kegiatan.',
            },
            'Tahlilan': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama almarhum / penyelenggara.',
                quoteLabel: 'Doa Pengampunan & Tahlil (Quote)',
                quoteGroups: ['Tahlilan', 'Islami'],
                chips: [['tahlil', 'Doa Tahlil & Arwah'], ['islamic', 'QS. Ar-Ra\'d: 28']],
                bankTitle: 'Rekening Sedekah 1 (Utama)',
                bankHolderLabel: 'Atas Nama Keluarga Penyelenggara',
                bankHolderPlaceholder: 'Contoh: Keluarga H. Ahmad Fauzi',
                bankTitle2: 'Rekening Sedekah 2 (Opsional)',
                bankHolderLabel2: 'Atas Nama Pendamping Keluarga',
                bankHolderPlaceholder2: 'Contoh: Hj. Maryam Fauzi',
                envelopeTitle: 'Sedekah Tahlilan & Tanda Kasih',
                envelopeDesc: 'Fasilitas sedekah dan tanda kasih dari kerabat.',
            },
            'Halal Bihalal': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama komunitas / keluarga besar.',
                quoteLabel: 'Kutipan Silaturahmi (Quote)',
                quoteGroups: ['Silaturahmi', 'Islami', 'Umum'],
                chips: [['halal', 'Silaturahmi'], ['islamic', 'HR. Tirmidzi'], ['general', 'Ucapan Syukur']],
                bankTitle: 'Rekening Iuran / Partisipasi 1 (Utama)',
                bankHolderLabel: 'Atas Nama Bendahara Acara',
                bankHolderPlaceholder: 'Contoh: Bendahara Paguyuban',
                bankTitle2: 'Rekening Cadangan 2 (Opsional)',
                bankHolderLabel2: 'Atas Nama Koordinator Acara',
                bankHolderPlaceholder2: 'Contoh: Koordinator Panitia',
                envelopeTitle: 'Partisipasi & Tanda Kasih',
                envelopeDesc: 'Iuran silaturahmi atau tanda kasih keluarga besar.',
            },
            'Syukuran': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama tuan rumah.',
                quoteLabel: 'Doa Syukur & Kutipan (Quote)',
                quoteGroups: ['Islami', 'Umum'],
                chips: [['general', 'Doa Syukur'], ['islamic', 'QS. Ar-Ra\'d: 28']],
                bankTitle: 'Rekening Tanda Syukur 1 (Utama)',
                bankHolderLabel: 'Atas Nama Tuan Rumah',
                bankHolderPlaceholder: 'Contoh: Budi Santoso',
                bankTitle2: 'Rekening Cadangan 2 (Opsional)',
                bankHolderLabel2: 'Atas Nama Pendamping',
                bankHolderPlaceholder2: 'Contoh: Endang Rahayu',
                envelopeTitle: 'Tanda Kasih & Doa Restu',
                envelopeDesc: 'Kirimkan tanda kasih atau doa restu.',
            },
            'Wisuda': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama wisudawan.',
                quoteLabel: 'Kutipan / Kata Mutiara Wisuda (Quote)',
                quoteGroups: ['Pendidikan', 'Umum'],
                chips: [['wisuda', 'Mutiara Wisuda'], ['invite', 'Ucapan Selamat']],
                bankTitle: 'Rekening Hadiah 1 (Wisudawan)',
                bankHolderLabel: 'Atas Nama Wisudawan / Wisudawati',
                bankHolderPlaceholder: 'Contoh: Kevin Wijaya, S.T.',
                bankTitle2: 'Rekening Hadiah 2 (Orang Tua / Opsional)',
                bankHolderLabel2: 'Atas Nama Orang Tua / Pendamping',
                bankHolderPlaceholder2: 'Contoh: Budi Wijaya',
                envelopeTitle: 'Hadiah Digital & Tanda Kasih',
                envelopeDesc: 'Berikan kemudahan bagi keluarga dan teman yang ingin mengirimkan hadiah wisuda.',
            },
            'Acara Formal': {
                slugHint: 'Biarkan kosong untuk otomatis dibuat dari nama acara / instansi.',
                quoteLabel: 'Kutipan Pembuka Acara / Sambutan Resmi (Quote)',
                quoteGroups: ['Korporat'],
                chips: [['formal', 'Kata Mutiara Formal'], ['vision', 'Visi & Misi Acara'], ['invite', 'Undangan Resmi']],
                bankTitle: 'Rekening Pembayaran / Registrasi 1 (Utama)',
                bankHolderLabel: 'Atas Nama Perusahaan / Instansi',
                bankHolderPlaceholder: 'Contoh: PT D\'Karsa Solusi Digital',
                bankTitle2: 'Rekening Pembayaran / Registrasi 2 (Opsional)',
                bankHolderLabel2: 'Atas Nama Panitia / Bendahara',
                bankHolderPlaceholder2: 'Contoh: Panitia Acara / Bendahara',
                envelopeTitle: 'Registrasi & Rekening Resmi',
                envelopeDesc: 'Nomor rekening resmi untuk registrasi tiket, tanda partisipasi, atau pembayaran acara.',
            },
        };

        function categoryCopy(confKey, cat) {
            return CATEGORY_COPY[confKey] || CATEGORY_COPY[cat] || CATEGORY_COPY['Pernikahan'];
        }

        /* Chip kutipan + pustaka disaring sesuai template acara yang dipilih. */
        function renderQuotePresets(copy, confKey) {
            const chips = document.getElementById('quoteQuickChips');
            if (chips) {
                chips.innerHTML = '<span class="text-[11px] text-ink3 self-center mr-1">Contoh Teks Cepat:</span>';
                (copy.chips || []).forEach(([kind, label]) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'px-2.5 py-1 rounded-full bg-sunk hover:bg-brand/10 text-[11px] font-semibold text-ink2';
                    btn.textContent = label;
                    btn.addEventListener('click', () => setQuote(kind));
                    chips.appendChild(btn);
                });
            }
            rebuildQuoteLibrary(copy.quoteGroups || []);
        }

        function updateCategoryTheme(cat, subCat = null) {
            let confKey = cat;

            // Sub-category sensitive branching
            if (cat === 'Aqiqah') {
                if (subCat && subCat.toLowerCase().includes('khitan')) {
                    confKey = 'Khitanan';
                } else {
                    confKey = 'Aqiqah';
                }
            } else if (cat === 'Keagamaan') {
                if (subCat && (subCat.toLowerCase().includes('tahlil') || subCat.toLowerCase().includes('doa bersama'))) {
                    confKey = 'Tahlilan';
                } else if (subCat && (subCat.toLowerCase().includes('halal') || subCat.toLowerCase().includes('silaturahmi'))) {
                    confKey = 'Halal Bihalal';
                } else if (subCat && (subCat.toLowerCase().includes('tasyakur') || subCat.toLowerCase().includes('syukuran'))) {
                    confKey = 'Syukuran';
                } else {
                    confKey = 'Keagamaan';
                }
            }

            const conf = categoryConfigs[confKey] || categoryConfigs[cat] || categoryConfigs['Pernikahan'];

            // 1. Heading & Quote in Step 1
            const heading = document.getElementById('eventHeadingInput');
            if (heading) {
                heading.placeholder = 'Contoh: ' + conf.heading;
                if (!heading.dataset.manualEdited) heading.value = '';
            }
            const quoteEl = document.getElementById('quoteInput');
            if (quoteEl) {
                quoteEl.placeholder = 'Contoh: ' + conf.quote;
                if (!quoteEl.dataset.manualEdited) quoteEl.value = '';
            }
            const slugInput = document.getElementById('slugInput');
            if (slugInput) slugInput.placeholder = 'Contoh: ' + conf.slugPlaceholder;

            // Teks bantuan slug, label kutipan, chip & pustaka kutipan mengikuti template/kategori.
            const copy = categoryCopy(confKey, cat);
            const slugHint = document.getElementById('slugHint');
            if (slugHint && copy.slugHint) slugHint.textContent = copy.slugHint;
            const quoteLabel = document.getElementById('quoteSectionLabel');
            if (quoteLabel && copy.quoteLabel) quoteLabel.textContent = copy.quoteLabel;
            renderQuotePresets(copy, confKey);

            // Label rekening & amplop mengikuti template acara.
            const bank1Title = document.getElementById('bankTitle1');
            if (bank1Title && copy.bankTitle) bank1Title.textContent = copy.bankTitle;
            const bankHolderLabel = document.getElementById('bankHolderLabel1');
            if (bankHolderLabel && copy.bankHolderLabel) bankHolderLabel.textContent = copy.bankHolderLabel;
            const bankHolderInput = document.getElementById('bankHolderInput1');
            if (bankHolderInput && copy.bankHolderPlaceholder) bankHolderInput.placeholder = copy.bankHolderPlaceholder;

            const bank2Title = document.getElementById('bankTitle2');
            if (bank2Title && copy.bankTitle2) bank2Title.textContent = copy.bankTitle2;
            const bankHolderLabel2 = document.getElementById('bankHolderLabel2');
            if (bankHolderLabel2 && copy.bankHolderLabel2) bankHolderLabel2.textContent = copy.bankHolderLabel2;
            const bankHolderInput2 = document.getElementById('bankHolderInput2');
            if (bankHolderInput2 && copy.bankHolderPlaceholder2) bankHolderInput2.placeholder = copy.bankHolderPlaceholder2;

            const envelopeTitle = document.getElementById('step5Title');
            if (envelopeTitle && copy.envelopeTitle) envelopeTitle.textContent = copy.envelopeTitle;
            const envelopeDesc = document.getElementById('step5Desc');
            if (envelopeDesc && copy.envelopeDesc) envelopeDesc.textContent = copy.envelopeDesc;

            // 2. Stepper Pills
            const stepPill2 = document.getElementById('stepPill2Text');
            if (stepPill2) stepPill2.textContent = conf.step2Tab;
            const stepPill3 = document.getElementById('stepPill3Text');
            if (stepPill3) stepPill3.textContent = conf.step3Tab;

            // 3. Step 2 Header
            const step2Title = document.getElementById('step2Title');
            if (step2Title) step2Title.textContent = conf.step2Title;
            const step2Desc = document.getElementById('step2Desc');
            if (step2Desc) step2Desc.textContent = conf.step2Desc;

            // 4. Urutan Tampil
            const displayOrderContainer = document.getElementById('displayOrderContainer');
            if (displayOrderContainer) {
                displayOrderContainer.style.display = conf.showDisplayOrder ? 'flex' : 'none';
            }
            const labelOrderFirst = document.getElementById('labelOrderFirst');
            if (labelOrderFirst) labelOrderFirst.textContent = conf.orderFirst;
            const labelOrderSecond = document.getElementById('labelOrderSecond');
            if (labelOrderSecond) labelOrderSecond.textContent = conf.orderSecond;

            // 5. Tokoh 1 (Groom / Yang Bersangkutan / Almarhum)
            const groomTitle = document.getElementById('labelGroomTitle');
            if (groomTitle) groomTitle.textContent = conf.person1Badge;
            const groomNick = document.getElementById('labelGroomNick');
            if (groomNick) groomNick.textContent = conf.person1NickLabel;
            const groomNickInput = document.getElementById('groomNameInput');
            if (groomNickInput) groomNickInput.placeholder = conf.person1NickPlaceholder;
            const groomFull = document.getElementById('labelGroomFull');
            if (groomFull) groomFull.textContent = conf.person1FullLabel;
            const groomFullInput = document.getElementById('groomFullNameInput');
            if (groomFullInput) groomFullInput.placeholder = conf.person1FullPlaceholder;
            const groomExtra = document.getElementById('labelGroomExtra');
            if (groomExtra) groomExtra.textContent = conf.person1ExtraLabel;
            const groomBirthOrderInput = document.getElementById('groomBirthOrderInput');
            if (groomBirthOrderInput) groomBirthOrderInput.placeholder = conf.person1ExtraPlaceholder;
            const groomPhoto = document.getElementById('labelGroomPhoto');
            if (groomPhoto) groomPhoto.textContent = conf.person1PhotoLabel;

            // 6. Tokoh 2 (Bride / Pendamping / Ahli Waris)
            const brideTitle = document.getElementById('labelBrideTitle');
            if (brideTitle) brideTitle.textContent = conf.person2Badge;
            const brideNick = document.getElementById('labelBrideNick');
            if (brideNick) brideNick.textContent = conf.person2NickLabel;
            const brideNickInput = document.getElementById('brideNameInput');
            if (brideNickInput) brideNickInput.placeholder = conf.person2NickPlaceholder;
            const brideFull = document.getElementById('labelBrideFull');
            if (brideFull) brideFull.textContent = conf.person2FullLabel;
            const brideFullInput = document.getElementById('brideFullNameInput');
            if (brideFullInput) brideFullInput.placeholder = conf.person2FullPlaceholder;
            const brideExtra = document.getElementById('labelBrideExtra');
            if (brideExtra) brideExtra.textContent = conf.person2ExtraLabel;
            const brideBirthOrderInput = document.getElementById('brideBirthOrderInput');
            if (brideBirthOrderInput) brideBirthOrderInput.placeholder = conf.person2ExtraPlaceholder;
            const bridePhoto = document.getElementById('labelBridePhoto');
            if (bridePhoto) bridePhoto.textContent = conf.person2PhotoLabel;

            // 7. Step 3 (Keluarga & Orang Tua)
            const step3Title = document.getElementById('step3Title');
            if (step3Title) step3Title.textContent = conf.step3Title;
            const step3Desc = document.getElementById('step3Desc');
            if (step3Desc) step3Desc.textContent = conf.step3Desc;
            const family1Title = document.getElementById('family1Title');
            if (family1Title) family1Title.textContent = conf.family1Title;
            const f1Father = document.getElementById('family1FatherLabel');
            if (f1Father) f1Father.textContent = conf.family1FatherLabel;
            const f1Mother = document.getElementById('family1MotherLabel');
            if (f1Mother) f1Mother.textContent = conf.family1MotherLabel;
            const f1City = document.getElementById('family1CityLabel');
            if (f1City) f1City.textContent = conf.family1CityLabel;

            const family2Title = document.getElementById('family2Title');
            if (family2Title) family2Title.textContent = conf.family2Title;
            const f2Father = document.getElementById('family2FatherLabel');
            if (f2Father) f2Father.textContent = conf.family2FatherLabel;
            const f2Mother = document.getElementById('family2MotherLabel');
            if (f2Mother) f2Mother.textContent = conf.family2MotherLabel;
            const f2City = document.getElementById('family2CityLabel');
            if (f2City) f2City.textContent = conf.family2CityLabel;

            // Acara formal: tiap narahubung punya nama + nomor CP sendiri (bukan satu kolom gabungan).
            const contactPhones = !!conf.contactPhones;
            const phone1Wrap = document.getElementById('contactPhone1Wrap');
            if (phone1Wrap) phone1Wrap.classList.toggle('hidden', !contactPhones);
            const phone2Wrap = document.getElementById('contactPhone2Wrap');
            if (phone2Wrap) phone2Wrap.classList.toggle('hidden', !contactPhones);
            const cityWrap = document.getElementById('family2CityWrap');
            if (cityWrap) cityWrap.classList.toggle('hidden', contactPhones);

            // 8. Step 4 (Acara)
            const ev1Header = document.getElementById('event1HeaderTitle');
            if (ev1Header) ev1Header.textContent = conf.event1Header;
            const ev1Title = document.getElementById('event1TitleInput');
            if (ev1Title) {
                ev1Title.placeholder = 'Contoh: ' + conf.event1Title;
                if (!ev1Title.dataset.manualEdited) ev1Title.value = '';
            }
            const ev1Venue = document.getElementById('event1VenueInput');
            if (ev1Venue) ev1Venue.placeholder = conf.event1VenuePlaceholder;

            const ev2Header = document.getElementById('event2HeaderTitle');
            if (ev2Header) ev2Header.textContent = conf.event2Header;
            const ev2Title = document.getElementById('event2TitleInput');
            if (ev2Title) {
                ev2Title.placeholder = 'Contoh: ' + conf.event2Title;
                if (!ev2Title.dataset.manualEdited) ev2Title.value = '';
            }
            const ev2Venue = document.getElementById('event2VenueInput');
            if (ev2Venue) ev2Venue.placeholder = conf.event2VenuePlaceholder;

            // 9. Step 5 (Amplop Digital & Kado)
            const step5Desc = document.getElementById('step5Desc');
            if (step5Desc && conf.step5Desc) step5Desc.textContent = conf.step5Desc;

            // 10. Step 6 (Galeri & Musik)
            const step6Title = document.getElementById('step6Title');
            if (step6Title && conf.step6Title) step6Title.textContent = conf.step6Title;

            const step6Desc = document.getElementById('step6Desc');
            if (step6Desc && conf.step6Desc) step6Desc.textContent = conf.step6Desc;

            const galleryUploadLabel = document.getElementById('galleryUploadLabel');
            if (galleryUploadLabel && conf.galleryLabel) galleryUploadLabel.textContent = conf.galleryLabel;

            const galleryUploadSub = document.getElementById('galleryUploadSub');
            if (galleryUploadSub && conf.gallerySub) galleryUploadSub.textContent = conf.gallerySub;

            const musicSectionLabel = document.getElementById('musicSectionLabel');
            if (musicSectionLabel && conf.musicLabel) musicSectionLabel.textContent = conf.musicLabel;

        const musicSelect = document.getElementById('musicUrlSelect');
            if (musicSelect && conf.musicOptions && conf.musicOptions.length) {
                const curVal = musicSelect.value;
                musicSelect.innerHTML = '';
                conf.musicOptions.forEach((opt, idx) => {
                    const optEl = document.createElement('option');
                    optEl.value = opt.value;
                    optEl.textContent = opt.label;
                    if (opt.value === curVal || (!curVal && idx === 0)) {
                        optEl.selected = true;
                    }
                    musicSelect.appendChild(optEl);
                });
                const noneOpt = document.createElement('option');
                noneOpt.value = 'none';
                noneOpt.textContent = '🔇 Nonaktifkan Musik (Tanpa Musik)';
                if (curVal === 'none') {
                    noneOpt.selected = true;
                }
                musicSelect.appendChild(noneOpt);
            }
        }

        // ========================================================
        // BAB & SUB-BAB CATEGORY SELECTION HANDLERS
        // ========================================================
        document.addEventListener('DOMContentLoaded', () => { try { renderStyleColors(); } catch (e) {} try { renderHeadingPresets(document.querySelector('input[name="category"]:checked')?.value || 'Pernikahan'); } catch (e) {} try { renderQuickTemplateStrip(); } catch (e) {} });

        // ===== Katalog harga & warna (L3 gaya + L4 palet) =====
        const PRICING_CATALOG = @json(json_decode(file_get_contents(base_path('docs/template-pricing-catalog.json')), true) ?: []);

        // Desain yang cocok dengan bab & sub-bab terpilih (picker cepat di atas kartu template).
        const QUICK_TEMPLATES = @json($quickTemplates);

        function quickCategoryState() {
            const catName = document.querySelector('input[name="category"]:checked')?.value || '';
            const chapter = (typeof categoryChaptersData !== 'undefined' && categoryChaptersData[catName]) ? categoryChaptersData[catName] : null;
            const selectEl = document.getElementById('subCategorySelect');
            // Sub-bab awal bisa tidak cocok dengan opsi katalog → pakai opsi pertama yang tersedia.
            const sub = (selectEl && selectEl.value) ? selectEl.value : (selectEl?.options?.[0]?.value || '');
            return { catName, babNo: chapter ? chapter.number : 0, sub };
        }

        function renderQuickTemplateStrip() {
            const strip = document.getElementById('quickTemplateStrip');
            if (!strip || !Array.isArray(QUICK_TEMPLATES)) return;

            const state = quickCategoryState();
            let list = QUICK_TEMPLATES.filter((t) => t.cat === state.catName);
            if (state.sub) {
                const bySub = list.filter((t) => t.sub === state.sub);
                if (bySub.length) list = bySub;
            }

            const countEl = document.getElementById('quickTemplateCount');
            if (countEl) countEl.textContent = list.length + ' desain';
            const hint = document.getElementById('quickTemplateHint');
            if (hint) {
                hint.textContent = state.sub
                    ? 'Menampilkan ' + list.length + ' desain untuk "' + state.sub + '".'
                    : 'Geser untuk melihat desain lain pada bab yang sama.';
            }

            strip.innerHTML = list.slice(0, 16).map((t) => {
                const on = t.name === currentSelectedTheme;
                const safeName = String(t.name).replace(/'/g, "\\'");
                return `<button type="button" onclick="selectTemplate('${safeName}', false); renderQuickTemplateStrip();"
                    class="snap-start shrink-0 w-[116px] sm:w-[132px] text-left rounded-xl overflow-hidden border bg-white shadow-sm transition ${on ? 'border-brand ring-2 ring-brand/30 shadow-brand/10' : 'border-ink/12 hover:border-brand'}">
                    <img src="${t.img}" alt="${t.name}" loading="lazy" class="w-full h-[76px] sm:h-[84px] object-cover bg-sunk">
                    <div class="p-2 sm:p-2.5">
                        <b class="block text-[10px] leading-snug text-ink line-clamp-2 min-h-[2.5em]">${t.name}</b>
                        <span class="block text-[9px] font-bold text-brand mt-1">${t.price}</span>
                    </div>
                </button>`;
            }).join('') || '<p class="text-[11px] text-ink3 py-3">Belum ada desain untuk kategori ini.</p>';
        }

        const TIER_META = {
            basic:     { label: 'Basic',     price: 50000,  radio: 'Paket Basic - Rp50.000' },
            premium:   { label: 'Premium',   price: 110000, radio: 'Paket Premium - Rp110.000' },
            eksklusif: { label: 'Eksklusif', price: 180000, radio: 'Paket Eksklusif - Rp180.000' },
            kustom:    { label: 'Kustom',    price: 280000, radio: 'Paket Kustom - Rp280.000' },
        };

        let activeStyle = null;

        function catalogForSub(sub) {
            return PRICING_CATALOG.filter((item) => item.l2_subbab === sub);
        }

        function renderStyleColors() {
            const selectEl = document.getElementById('subCategorySelect');
            const sub = selectEl ? selectEl.value : null;
            const pills = document.getElementById('stylePills');
            const swatches = document.getElementById('colorSwatches');
            const badge = document.getElementById('styleCountBadge');
            if (!pills || !swatches || !sub) return;

            const items = catalogForSub(sub);
            const styleCounts = {};
            items.forEach((i) => { styleCounts[i.l3_style] = (styleCounts[i.l3_style] || 0) + 1; });
            const styles = Object.keys(styleCounts).sort((a, b) => styleCounts[b] - styleCounts[a]);
            activeStyle = styles.includes(activeStyle) ? activeStyle : (styles[0] || null);

            pills.innerHTML = styles.map((st) => {
                const on = st === activeStyle;
                return `<button type="button" onclick="pickStyle('${st.replace(/'/g, "\\'")}')"
                    class="px-3.5 py-2 rounded-full text-[11px] font-bold border-2 transition ${on
                        ? 'bg-brand text-white border-brand shadow-sm'
                        : 'bg-white text-ink2 border-ink/15 hover:border-brand/50'}">${st}</button>`;
            }).join('') || '<span class="text-[11px] text-ink3">Belum ada gaya untuk sub-bab ini.</span>';

            const filtered = items.filter((i) => i.l3_style === activeStyle);
            swatches.innerHTML = filtered.map((i) => {
                const sw = (i.swatch_hex || []).filter(Boolean).slice(0, 3);
                const dots = sw.map((hex) => `<span style="width:16px;height:16px;border-radius:999px;background:${hex};border:1px solid rgba(0,0,0,.12);display:inline-block"></span>`).join('');
                const rec = i.recommended_tier === 'eksklusif' ? '🔴' : '🔵';
                return `<button type="button" onclick="pickSwatch('${i.code}')" data-code="${i.code}"
                    class="swatch-btn text-left p-2.5 rounded-xl border-2 border-ink/12 bg-white hover:border-brand/60 transition flex items-center gap-2.5">
                    <span class="flex gap-1 shrink-0">${dots}</span>
                    <span class="min-w-0 flex-1">
                        <b class="block text-[11.5px] text-ink truncate">${i.l4_color_name}</b>
                        <span class="block text-[10px] text-ink3">${i.code} • ${i.l3_style} ${rec}</span>
                    </span>
                </button>`;
            }).join('');

            if (badge) badge.textContent = `${styles.length} Gaya • ${items.length} Warna`;
            const helper = document.getElementById('styleHelperText');
            if (helper) helper.textContent = `Menampilkan ${items.length} pilihan warna untuk "${sub}". Klik warna untuk melihat pratinjau & rekomendasi paket.`;
        }

        function pickStyle(style) {
            activeStyle = style;
            renderStyleColors();

            // Katalog warna historis masih menyimpan beberapa key suite lama. Saat gaya
            // dipilih, aktifkan swatch pertama agar perubahan gaya langsung terlihat pada
            // preview, lalu resolver di bawah memilih desain unik yang tersedia.
            const sub = document.getElementById('subCategorySelect')?.value || '';
            const firstItem = catalogForSub(sub).find((item) => item.l3_style === style);
            if (firstItem) pickSwatch(firstItem.code);
        }

        function resolveSelectableTemplate(item) {
            const direct = allTemplatesData.find((template) =>
                template.key === item.template_key || template.template_key === item.template_key
            );
            if (direct) return direct;

            // Varian lama yang berbagi satu shell dialihkan ke desain penuh dalam kategori
            // yang sama. Prioritaskan nama/deskripsi yang benar-benar menyebut gaya pilihan.
            const { category, subCategory } = getCurrentFormCategory();
            const candidates = allTemplatesData.filter((template) => templateMatchesCategory(template, category, subCategory));
            const styleNeedle = (item.l3_style || '').toLowerCase().includes('geometr') ? 'geometr' : 'minimal';
            return candidates.find((template) =>
                `${template.name || ''} ${template.desc || ''} ${template.badge || ''}`.toLowerCase().includes(styleNeedle)
            ) || candidates[0] || null;
        }

        function selectedTier() {
            const checked = document.querySelector('input[name="selected_package"]:checked');
            if (!checked) return null;
            return Object.keys(TIER_META).find((t) => TIER_META[t].radio === checked.value) || null;
        }

        // Pratinjau langsung memakai paket yang sedang dipilih, supaya beda Basic/Premium/Eksklusif/Kustom terlihat.
        function withTier(url) {
            const tier = selectedTier();
            if (!tier) return url;
            return url + (url.indexOf('?') >= 0 ? '&' : '?') + 'tier=' + tier;
        }

        function pickSwatch(code) {
            const item = PRICING_CATALOG.find((i) => i.code === code);
            if (!item) return;

            document.querySelectorAll('.swatch-btn').forEach((btn) => {
                const on = btn.dataset.code === code;
                btn.classList.toggle('border-brand', on);
                btn.classList.toggle('ring-2', on);
                btn.classList.toggle('ring-brand/30', on);
                btn.classList.toggle('bg-blush/40', on);
            });

            // Satu jalur pemilihan untuk warna, kartu aktif, dan Live Preview.
            // Sebelumnya swatch hanya mengubah iframe sehingga kartu aktif tertinggal.
            const template = resolveSelectableTemplate(item);
            if (template) {
                selectTemplate(template.template_key || template.key || template.name, false);
            } else {
                showBuilderToast('Belum ada desain unik untuk kategori ini. Pilih desain lain atau gunakan Kustom.', '⚠️');
            }

            applyTierRecommendation(item);
        }

        function applyTierRecommendation(item) {
            const rec = item.recommended_tier || 'premium';
            document.querySelectorAll('.pkg-card').forEach((card) => {
                const tier = card.dataset.tier;
                const isRec = tier === rec;
                card.style.outline = isRec ? '3px solid #F59E0B' : 'none';
                card.style.outlineOffset = isRec ? '2px' : '0';
                let flag = card.querySelector('.pkg-rec-flag');
                if (isRec && !flag) {
                    flag = document.createElement('span');
                    flag.className = 'pkg-rec-flag absolute -top-2 left-1/2 -translate-x-1/2 text-[8.5px] font-extrabold uppercase tracking-wider bg-amber-500 text-white px-2 py-0.5 rounded-full whitespace-nowrap';
                    flag.textContent = '🔥 Direkomendasikan';
                    card.appendChild(flag);
                } else if (!isRec && flag) {
                    flag.remove();
                }
            });

            const basicInput = document.querySelector('input[name="selected_package"][value="Paket Basic - Rp50.000"]');
            const basicCard = document.getElementById('pkgCard-basic');
            const basicAvailable = !!(item.pricing_tiers && item.pricing_tiers.basic && item.pricing_tiers.basic.available);
            if (basicInput && basicCard) {
                basicInput.disabled = !basicAvailable;
                basicCard.style.opacity = basicAvailable ? '1' : '.45';
                basicCard.style.pointerEvents = basicAvailable ? 'auto' : 'none';
                basicCard.title = basicAvailable ? '' : 'Versi Basic hanya statis tanpa gerbang 3D & amplop digital. Pilih Eksklusif untuk pengalaman penuh.';
            }

            const radio = document.querySelector(`input[name="selected_package"][value="${TIER_META[rec].radio}"]`);
            if (radio) {
                radio.checked = true;
                onPackageSelect(radio.value);
            }

            const helper = document.getElementById('styleHelperText');
            if (helper) {
                helper.innerHTML = `Direkomendasikan <b>${TIER_META[rec].label} (Rp${TIER_META[rec].price.toLocaleString('id-ID')})</b> untuk ${item.l4_color_name} — ${item.l3_style}.`;
            }
        }

        function selectCustomStyle() {
            const kustom = document.querySelector('input[name="selected_package"][value="Paket Kustom - Rp280.000"]');
            if (kustom) {
                kustom.checked = true;
                onPackageSelect(kustom.value);
            }
            document.querySelectorAll('.pkg-card').forEach((card) => {
                card.style.outline = card.dataset.tier === 'kustom' ? '3px solid #7C3AED' : 'none';
            });
            const helper = document.getElementById('styleHelperText');
            if (helper) helper.innerHTML = 'Mode <b>Kustom</b>: tim desain akan menyesuaikan warna, ornamen, dan struktur seksi sesuai permintaan (Rp280.000).';
        }

    /* ---------- Tes input pelanggan (tanpa pembayaran) ---------- */
    function testCustomerInput() {
        const val = (sel) => {
            const el = document.querySelector(sel);
            return el ? String(el.value || '').trim() : '';
        };
        const text = (sel) => {
            const el = document.querySelector(sel);
            return el ? String(el.textContent || '').trim() : '';
        };

        const categoryNow = (document.querySelector('input[name="category"]:checked')?.value
            || val('select[name="category"]')
            || 'Pernikahan');
        const isWeddingCategory = categoryNow === 'Pernikahan';

        /* Label tokoh mengikuti kategori/tema yang dipilih — pernikahan selalu dua mempelai. */
        const PERSON_LABELS = {
            'Pernikahan': 'Kedua Mempelai',
            'Ulang Tahun': 'Nama Anak / Yang Berulang Tahun',
            'Aqiqah': 'Nama Anak',
            'Keagamaan': 'Nama Tokoh / Keluarga',
            'Wisuda': 'Nama Wisudawan',
            'Acara Formal': 'Nama Acara / Instansi',
        };

        const groomValue = val('#groomNameInput') || val('input[name="groom_name"]');
        const brideValue = val('#brideNameInput') || val('input[name="bride_name"]');
        const personRow = isWeddingCategory
            ? {
                label: PERSON_LABELS[categoryNow] || 'Kedua Mempelai',
                value: [groomValue, brideValue].filter(Boolean).join(' & '),
                required: true,
                missing: (!groomValue || !brideValue),
                hint: (!groomValue || !brideValue) ? 'Nama mempelai pria dan wanita wajib diisi' : '',
            }
            : {
                label: PERSON_LABELS[categoryNow] || 'Nama Tokoh',
                value: groomValue,
                required: true,
            };

        const rows = [
            { label: 'Template Terpilih', value: (typeof currentSelectedTheme !== 'undefined' ? currentSelectedTheme : '') || '-', required: false, highlight: true },
            { label: 'Paket', value: (document.querySelector('input[name="selected_package"]:checked')?.value || (typeof selectedTier === 'function' ? selectedTier() : '') || '-'), required: false, highlight: true },
            { label: 'Nama Pemesan', value: val('#customerNameInput') || val('input[name="customer_name"]'), required: true },
            { label: 'Nomor WhatsApp', value: val('#customerPhoneInput') || val('input[name="customer_phone"]'), required: true },
            { label: 'Kategori Acara', value: categoryNow, required: true },
            { label: 'Sub-Kategori', value: (val('#hiddenSubCategoryInput') || document.getElementById('subCategorySelect')?.selectedOptions?.[0]?.textContent || '').trim(), required: false },

            { label: 'Tanggal Acara', value: val('input[name="wedding_date"]'), required: true },
            personRow,
            { label: 'Slug Undangan', value: val('#slugInput'), required: false },
            { label: 'Jumlah Acara', value: String(document.querySelectorAll('.event-card-item').length), required: false },
            { label: 'Foto Galeri', value: String((typeof galleryDataUrls !== 'undefined' ? galleryDataUrls.length : 0)) + ' foto', required: false },
            { label: 'Musik Latar', value: (document.querySelector('input[name="music_url"]:checked') || {}).value || (document.getElementById('musicFileInput')?.files?.[0]?.name || '-'), required: false },
        ];

        const missing = rows.filter((r) => r.required && (!r.value || r.value === '-' || r.missing));
        const body = document.getElementById('testInputBody');
        const summary = document.getElementById('testInputSummary');
        if (!body || !summary) { return; }

        body.innerHTML = rows.map((r) => {
            const empty = r.required && (!r.value || r.value === '-' || r.missing);
            const tone = empty ? 'border-red-300 bg-red-50' : (r.highlight ? 'border-brand/40 bg-blush' : 'border-ink/10 bg-sunk/30');
            const note = r.hint ? `<span class="block text-[10px] font-normal text-red-600 mt-1">${r.hint}</span>` : '';
            return `<div class="flex items-start justify-between gap-3 rounded-xl border ${tone} px-3 py-2">
                <span class="text-ink3 font-semibold">${r.label}${r.required ? ' *' : ''}</span>
                <span class="text-right font-bold ${empty ? 'text-red-600' : 'text-ink'} break-all">${r.value || 'kosong'}${note}</span>
            </div>`;
        }).join('');

        summary.textContent = missing.length
            ? `${missing.length} isian wajib belum lengkap: ${missing.map((m) => m.label).join(', ')}`
            : 'Semua isian wajib terisi — data siap dikirim ke pelanggan.';

        const modal = document.getElementById('testInputModal');
        if (modal) { modal.classList.remove('hidden'); }
    }

    function closeTestInput() {
        const modal = document.getElementById('testInputModal');
        if (modal) { modal.classList.add('hidden'); }
    }

    /* URL undangan sementara dari data formulir (tanpa pembayaran).
       Data dikirim ke server sekali, lalu pemakai hanya membagikan tautan pendek /p/{token}. */
    function testInvitationPayload() {
        const key = typeof getCanonicalTemplateKey === 'function'
            ? getCanonicalTemplateKey(currentSelectedTheme)
            : 'jawa-keraton-agung';
        const params = typeof getLivePreviewParams === 'function' ? getLivePreviewParams() : new URLSearchParams();
        params.set('preview', '1');
        if (!params.get('to')) { params.set('to', 'Tamu Tes'); }
        const tier = (window.state && window.state.tier) ? window.state.tier : (typeof selectedTier === 'function' ? selectedTier() : 'basic');
        if (tier) { params.set('tier', tier); }
        if (tier === 'kustom' && typeof collectKustomDesign === 'function') {
            const cd = collectKustomDesign();
            if (cd) {
                params.set('custom_design', JSON.stringify(cd));
            }
        }

        const flat = {};
        params.forEach((value, name) => { flat[name] = value; });

        return { template_key: key, params: flat };
    }

    async function testInvitationUrl() {
        const res = await fetch('{{ route('invitation.preview.link') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            },
            body: JSON.stringify(testInvitationPayload()),
        });
        if (!res.ok) { throw new Error('Gagal membuat tautan uji'); }
        const data = await res.json();
        return data.url;
    }

    async function openTestInvitation() {
        const win = window.open('', '_blank');
        const media = previewPhotoPayload();

        const applyMedia = () => {
            if (!win || !hasPreviewMedia(media)) { return; }
            try { if (win.DKarsaApplyPreviewPhotos) { win.DKarsaApplyPreviewPhotos(media); } } catch (e) {}
        };

        try {
            const url = await testInvitationUrl();
            if (win) {
                win.addEventListener('load', applyMedia);
                win.location.replace(url);
                setTimeout(applyMedia, 1200);
            } else {
                window.open(url, '_blank', 'noopener');
            }
        } catch (e) {
            if (win) { win.close(); }
            alert('Tautan uji gagal dibuat. Silakan coba lagi.');
        }
    }

    /* Pustaka musik: putar contoh & cari cepat */
    function playMusicTrack(url) {
        const player = document.getElementById('musicLibPreview');
        if (!player) return;
        player.classList.remove('hidden');
        player.src = url;
        player.play().catch(() => {});
    }

    function filterMusicLibrary(query) {
        const q = String(query || '').toLowerCase().trim();
        let shown = 0;
        document.querySelectorAll('#musicLibraryList .music-card').forEach((card) => {
            const hit = !q || (card.dataset.name || '').includes(q);
            card.classList.toggle('hidden', !hit);
            if (hit) shown += 1;
        });
        const empty = document.getElementById('musicLibraryEmpty');
        if (empty) empty.classList.toggle('hidden', shown > 0);
    }

    function onMusicFileChange(input) {
        const nameEl = document.getElementById('musicFileName');
        const prev = document.getElementById('musicPreview');
        const file = input.files && input.files[0];
        if (!file) { if (nameEl) nameEl.textContent = 'Belum ada file dipilih.'; if (prev) prev.classList.add('hidden'); return; }
        const maxBytes = 10 * 1024 * 1024;
        if (file.size > maxBytes) {
            alert('Ukuran file musik melebihi 10 MB. Silakan pilih file yang lebih kecil.');
            input.value = '';
            if (nameEl) nameEl.textContent = 'Belum ada file dipilih.';
            if (prev) prev.classList.add('hidden');
            return;
        }
        if (nameEl) nameEl.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
        if (prev) { prev.src = URL.createObjectURL(file); prev.classList.remove('hidden'); }
    }

        const HEADING_PRESETS = {
            'Pernikahan': ["WALIMATUL 'URSY", 'THE WEDDING CELEBRATION OF', 'HOLY MATRIMONY & RECEPTION', 'PAMASU-MASUON & RESEPSI'],
            'Ulang Tahun': ['HAPPY BIRTHDAY', 'SWEET SEVENTEEN', 'MILAD & SYUKURAN'],
            'Aqiqah': ['AQIQAH & TASMIYAH', 'TASYAKURAN KELAHIRAN', 'WALIMATUL KHITAN'],
            'Keagamaan': ['PENGAJIAN & DOA BERSAMA', 'MAULID NABI MUHAMMAD ﷺ', 'HALAL BIHALAL', 'WALIMATUS SAFAR'],
            'Wisuda': ['WISUDA & SYUKURAN', 'GRADUATION CELEBRATION', 'KELULUSAN SEKOLAH'],
            'Acara Formal': ['EXECUTIVE SUMMIT', 'GRAND OPENING', 'PRODUCT LAUNCH', 'COMPANY GATHERING'],
        };

        function renderHeadingPresets(catKey) {
            const wrap = document.getElementById('headingPresets');
            if (!wrap) return;
            const list = HEADING_PRESETS[catKey] || HEADING_PRESETS['Pernikahan'];
            wrap.innerHTML = '<span class="text-[11px] text-ink3 self-center mr-1">Pilihan Cepat:</span>' + list.map((t) =>
                `<button type="button" onclick="setHeading('${t.replace(/'/g, "\\'")}')" class="px-2.5 py-1 rounded-full bg-sunk hover:bg-brand/10 text-[11px] font-semibold text-ink2">${t}</button>`
            ).join('');
        }

        function onSelectCategoryChapter(catKey, subCat = null) {
            const chapter = categoryChaptersData[catKey];
            if (!chapter) return;

            // Update radio if not checked
            const radio = document.querySelector(`input[name="category"][value="${catKey}"]`);
            if (radio && !radio.checked) {
                radio.checked = true;
            }

            // Update Chapter Name Header display
            const chapterTitleEl = document.getElementById('subCatChapterNameDisplay');
            if (chapterTitleEl) {
                chapterTitleEl.textContent = chapter.title;
            }

            // Determine target sub-category
            const targetSub = subCat || chapter.default_sub || (chapter.sub_categories ? chapter.sub_categories[0] : '');

            // Populate Dropdown
            const selectEl = document.getElementById('subCategorySelect');
            if (selectEl && chapter.sub_categories) {
                selectEl.innerHTML = '';
                chapter.sub_categories.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item;
                    opt.textContent = item;
                    if (item === targetSub) opt.selected = true;
                    selectEl.appendChild(opt);
                });
            }

            renderHeadingPresets(catKey);
            onSubCategoryChange(targetSub, false);
            updateCategoryTheme(catKey, targetSub);

            // Automatically synchronize template if current template does not match the newly selected category
            // JANGAN timpa template jika proses pemulihan draf sedang berlangsung!
            if (!window._isRestoringDraft && typeof templateMatchesCategory === 'function' && Array.isArray(allTemplatesData)) {
                const currentTmpl = allTemplatesData.find(t => t.name === currentSelectedTheme);
                if (!currentTmpl || !templateMatchesCategory(currentTmpl, catKey, targetSub)) {
                    const defaultTmpl = allTemplatesData.find(t => templateMatchesCategory(t, catKey, targetSub));
                    if (defaultTmpl) {
                        selectTemplate(defaultTmpl.name, false, false);
                    }
                }
            }

            if (!window._isRestoringDraft && typeof triggerAutoSave === 'function') {
                triggerAutoSave();
            }
        }

        function onSubCategoryChange(subCatVal, triggerThemeUpdate = true) {
            const hiddenInput = document.getElementById('hiddenSubCategoryInput');
            if (hiddenInput) hiddenInput.value = subCatVal;

            const selectEl = document.getElementById('subCategorySelect');
            if (selectEl && selectEl.value !== subCatVal) {
                selectEl.value = subCatVal;
            }

            const badge = document.getElementById('activeSubCatBadge');
            if (badge) {
                badge.textContent = '✓ ' + subCatVal;
            }

            const currentCat = document.querySelector('input[name="category"]:checked')?.value || 'Pernikahan';

            if (triggerThemeUpdate) {
                updateCategoryTheme(currentCat, subCatVal);
            }

            // Automatically check if current template matches the changed sub-category (e.g. khitanan or seminar)
            // JANGAN timpa template jika proses pemulihan draf sedang berlangsung!
            if (!window._isRestoringDraft && typeof templateMatchesCategory === 'function' && Array.isArray(allTemplatesData)) {
                const currentTmpl = allTemplatesData.find(t => t.name === currentSelectedTheme);
                if (!currentTmpl || !templateMatchesCategory(currentTmpl, currentCat, subCatVal)) {
                    const defaultTmpl = allTemplatesData.find(t => templateMatchesCategory(t, currentCat, subCatVal));
                    if (defaultTmpl) {
                        selectTemplate(defaultTmpl.name, false, false);
                    }
                }
            }

            if (!window._isRestoringDraft && typeof triggerAutoSave === 'function') {
                triggerAutoSave();
            }
            if (typeof renderQuickTemplateStrip === 'function') { renderQuickTemplateStrip(); }

            // Update Live preview display if element exists
            const prevSub = document.getElementById('prevSubCategoryDisplay');
            if (prevSub) {
                prevSub.textContent = subCatVal;
            }

            // Real-time postMessage to iframe for instantaneous sync
            const previewIframe = document.getElementById('builderLivePreviewIframe');
            if (previewIframe && previewIframe.contentWindow) {
                try {
                    previewIframe.contentWindow.postMessage({
                        type: 'UPDATE_PREVIEW_FIELD',
                        field: 'sub_category',
                        value: subCatVal
                    }, '*');
                } catch (e) {}
            }

            if (typeof updateLivePreviewContent === 'function') {
                updateLivePreviewContent();
            }

            activeStyle = null;
            renderStyleColors();
        }

        window.state = window.state || {};

        // Toggle Custom Request Box based on Package Selection
        function onPackageSelect(pkgVal) {
            const customBox = document.getElementById('customRequestBox');
            const isKustom = pkgVal.toLowerCase().includes('kustom') || pkgVal.toLowerCase().includes('luxury');
            if (customBox) {
                if (isKustom) {
                    customBox.classList.remove('hidden');
                } else {
                    customBox.classList.add('hidden');
                }
            }

            state.tier = isKustom ? 'kustom' : (selectedTier() || 'basic');
            document.documentElement.dataset.tier = state.tier;

            // Studio desain hanya untuk paket Kustom.
            const studio = document.getElementById('kustomDesignStudio');
            if (studio) {
                studio.classList.toggle('hidden', !isKustom);
                if (isKustom) {
                    syncKustomStudio();
                    applyKustomConfig();
                }
            }

            // Pratinjau mengikuti paket yang dipilih (Basic/Premium/Eksklusif/Kustom).
            updateLivePreviewContent(true);

            if (!window._isRestoringDraft && typeof triggerAutoSave === 'function') {
                triggerAutoSave();
            }
        }

        /* ================= Studio Kustom (paket Rp280.000) ================= */
        function kustomStudioElement(id) { return document.getElementById(id); }

        function collectKustomConfig() {
            const bg = kustomStudioElement('kdColorBg')?.value || '#F3F8FC';
            const card = kustomStudioElement('kdColorCard')?.value || '#FFFFFF';
            const accent = kustomStudioElement('kdColorAccent')?.value || '#1D6FA5';
            const text = kustomStudioElement('kdColorText')?.value || '#102A43';
            const gate = kustomStudioElement('kdGate')?.value || '';
            const particle = kustomStudioElement('kdParticle')?.value || '';
            const spd = kustomStudioElement('kdIntensity')?.value || '1';
            const font = kustomStudioElement('kdFont')?.value || '';
            const frame = kustomStudioElement('kdFrame')?.value || '';
            const overlay = kustomStudioElement('kdOverlay')?.value || '55';
            const btn = kustomStudioElement('kdGateLabel')?.value || '';
            const hide = Array.from(document.querySelectorAll('.kustom-section'))
                .filter((box) => !box.checked)
                .map((box) => box.value)
                .join(',');
            const cov = document.getElementById('coverPhotoPreview')?.src || '';

            return {
                tier: 'kustom',
                cBg: bg,
                cCard: card,
                cAcc: accent,
                cTxt: text,
                cGate: gate,
                cPart: particle,
                cSpd: spd,
                cFont: font,
                cFrame: frame,
                cHide: hide,
                cCov: cov,
                cOvr: overlay,
                cBtn: btn
            };
        }

        function applyKustomConfig(cfg) {
            const config = cfg || collectKustomConfig();
            state.tier = 'kustom';
            document.documentElement.dataset.tier = 'kustom';

            const iframe = document.getElementById('builderLivePreviewIframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'APPLY_KUSTOM_CONFIG',
                    config: config
                }, '*');
            }
        }

        /** Kumpulkan semua nilai studio jadi satu objek untuk parameter custom_design. */
        function collectKustomDesign() {
            const studio = kustomStudioElement('kustomDesignStudio');
            if (!studio || studio.classList.contains('hidden')) { return null; }

            const colors = {
                bg: kustomStudioElement('kdColorBg')?.value || '',
                card: kustomStudioElement('kdColorCard')?.value || '',
                accent: kustomStudioElement('kdColorAccent')?.value || '',
                text: kustomStudioElement('kdColorText')?.value || '',
            };

            const hide = Array.from(document.querySelectorAll('.kustom-section'))
                .filter((box) => !box.checked)
                .map((box) => box.value);

            return {
                colors: colors,
                gate: kustomStudioElement('kdGate')?.value || '',
                particle: kustomStudioElement('kdParticle')?.value || '',
                intensity: parseFloat(kustomStudioElement('kdIntensity')?.value || '1') || 1,
                font: kustomStudioElement('kdFont')?.value || '',
                frame: kustomStudioElement('kdFrame')?.value || '',
                overlay: parseInt(kustomStudioElement('kdOverlay')?.value || '55', 10) || 55,
                gate_label: kustomStudioElement('kdGateLabel')?.value || '',
                quote_text: document.getElementById('quoteInput')?.value || '',
                quote_source: '',
                audio_url: (document.querySelector('input[name="music_url"]:checked')?.value || ''),
                audio_start: parseInt(document.getElementById('audioStartInput')?.value || '0', 10) || 0,
                hide: hide,
            };
        }

        function luminanceOf(hex) {
            const value = String(hex || '').replace('#', '');
            if (value.length !== 6) { return 0.5; }
            const channel = (index) => {
                const c = parseInt(value.substr(index, 2), 16) / 255;
                return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
            };
            return 0.2126 * channel(0) + 0.7152 * channel(2) + 0.0722 * channel(4);
        }

        function contrastRatio(a, b) {
            const la = luminanceOf(a);
            const lb = luminanceOf(b);
            const light = Math.max(la, lb);
            const dark = Math.min(la, lb);
            return (light + 0.05) / (dark + 0.05);
        }

        /** Guardrail keterbacaan: teks diuji pada latar halaman DAN kartu, aksen pada latar halaman. */
        function kustomContrastProblems() {
            const bg = kustomStudioElement('kdColorBg')?.value || '#FFFFFF';
            const card = kustomStudioElement('kdColorCard')?.value || bg;
            const text = kustomStudioElement('kdColorText')?.value || '#102A43';
            const accent = kustomStudioElement('kdColorAccent')?.value || '#1D6FA5';
            const problems = [];
            if (contrastRatio(bg, text) < 4.5) { problems.push('teks di latar'); }
            if (contrastRatio(card, text) < 4.5) { problems.push('teks di kartu'); }
            if (contrastRatio(bg, accent) < 3) { problems.push('aksen'); }
            return problems;
        }

        function checkKustomContrast() {
            const problems = kustomContrastProblems();
            const low = problems.length > 0;
            const badge = kustomStudioElement('kdContrastBadge');
            const fix = kustomStudioElement('kdContrastFix');
            if (badge) {
                badge.classList.toggle('hidden', !low);
                if (low) { badge.textContent = '⚠️ Kontras ' + problems.join(' & ') + ' terlalu rendah'; }
            }
            if (fix) { fix.classList.toggle('hidden', !low); }
            return low;
        }

        /** Warna teks yang aman di dua latar (halaman + kartu), paling dekat dengan pilihan awal. */
        function pickReadableText(bg, card, seed) {
            const candidates = [];
            const bases = seed && /^#[0-9a-fA-F]{6}$/.test(seed) ? [seed] : [];
            bases.push('#102A43', '#141311', '#0B1220', '#334155', '#6B7280', '#F1F5F9', '#F8FAFC', '#FFFFFF');
            bases.forEach((base) => {
                const target = luminanceOf(base) > 0.45 ? '#000000' : '#FFFFFF';
                candidates.push(base);
                for (let step = 1; step <= 10; step++) {
                    const value = String(base).replace('#', '');
                    const tgt = target.replace('#', '');
                    const mix = [0, 2, 4].map((i) => {
                        const a = parseInt(value.substr(i, 2), 16);
                        const b = parseInt(tgt.substr(i, 2), 16);
                        return Math.round(a + (b - a) * (step / 10)).toString(16).padStart(2, '0');
                    }).join('');
                    candidates.push('#' + mix);
                }
            });
            let best = candidates[0];
            let bestScore = -1;
            candidates.forEach((cand) => {
                const score = Math.min(contrastRatio(cand, bg), contrastRatio(cand, card));
                if (score > bestScore) { bestScore = score; best = cand; }
            });
            return best;
        }

        function mixHex(from, to, ratio) {
            const a = String(from || '#000000').replace('#', '');
            const b = String(to || '#FFFFFF').replace('#', '');
            if (a.length !== 6 || b.length !== 6) { return from; }
            const out = [0, 2, 4].map((i) => {
                const x = parseInt(a.substr(i, 2), 16);
                const y = parseInt(b.substr(i, 2), 16);
                return Math.round(x + (y - x) * ratio).toString(16).padStart(2, '0');
            }).join('');
            return '#' + out;
        }

        /**
         * Perbaiki kontras otomatis: WCAG AA Terpenuhi secara presisi.
         * Menguji kontras teks terhadap latar (>=4.5), kartu (>=4.5), dan aksen (>=3.0).
         * Menyesuaikan teks, latar, atau kartu secara harmonis sepanjang hue warna yang dipilih
         * sehingga seluruh persyaratan kontras terpenuhi dan badge peringatan hilang.
         */
        function fixKustomContrast() {
            const bgInput = kustomStudioElement('kdColorBg');
            const cardInput = kustomStudioElement('kdColorCard');
            const textInput = kustomStudioElement('kdColorText');
            const accentInput = kustomStudioElement('kdColorAccent');
            if (!bgInput || !textInput) { return; }

            let bg = bgInput.value || '#FFFFFF';
            let card = cardInput?.value || bg;
            let text = textInput.value || '#102A43';
            let accent = accentInput?.value || '#1D6FA5';
            const changes = [];

            // 1. Cek apakah penggantian teks sederhana (hitam / putih) mencukupi kedua sisi
            if (contrastRatio(bg, '#FFFFFF') >= 4.5 && contrastRatio(card, '#FFFFFF') >= 4.5) {
                text = '#FFFFFF';
                changes.push('teks');
            } else if (contrastRatio(bg, '#0F172A') >= 4.5 && contrastRatio(card, '#0F172A') >= 4.5) {
                text = '#0F172A';
                changes.push('teks');
            } else {
                // Tentukan preferensi dark/light berdasarkan kartu atau teks saat ini
                const isDarkPreferred = luminanceOf(card) < 0.45 || luminanceOf(text) > 0.45;
                if (isDarkPreferred) {
                    text = '#FFFFFF';
                    changes.push('teks');
                    // Gelapkan latar halaman hingga kontras dengan teks putih >= 4.55
                    for (let i = 0; i < 25 && contrastRatio(bg, text) < 4.55; i++) {
                        bg = mixHex(bg, '#040B17', 0.12);
                    }
                    changes.push('latar');
                    // Gelapkan kartu bila belum memenuhi kontras dengan teks putih
                    for (let i = 0; i < 25 && contrastRatio(card, text) < 4.55; i++) {
                        card = mixHex(card, '#040B17', 0.12);
                    }
                    if (cardInput && card !== cardInput.value) changes.push('kartu');
                } else {
                    text = '#0F172A';
                    changes.push('teks');
                    // Terangkan latar halaman hingga kontras dengan teks gelap >= 4.55
                    for (let i = 0; i < 25 && contrastRatio(bg, text) < 4.55; i++) {
                        bg = mixHex(bg, '#FFFFFF', 0.12);
                    }
                    changes.push('latar');
                    // Terangkan kartu bila belum memenuhi kontras dengan teks gelap
                    for (let i = 0; i < 25 && contrastRatio(card, text) < 4.55; i++) {
                        card = mixHex(card, '#FFFFFF', 0.12);
                    }
                    if (cardInput && card !== cardInput.value) changes.push('kartu');
                }
            }

            // 2. Periksa kembali kartu terhadap teks (safety check)
            if (contrastRatio(card, text) < 4.5) {
                const target = luminanceOf(text) > 0.5 ? '#000000' : '#FFFFFF';
                for (let i = 0; i < 25 && contrastRatio(card, text) < 4.55; i++) {
                    card = mixHex(card, target, 0.12);
                }
                changes.push('kartu');
            }

            // 3. Aksen terhadap latar minimal 3.0:1
            if (contrastRatio(bg, accent) < 3.0) {
                const target = luminanceOf(bg) < 0.45 ? '#FFFFFF' : '#0F172A';
                for (let i = 0; i < 25 && contrastRatio(bg, accent) < 3.05; i++) {
                    accent = mixHex(accent, target, 0.15);
                }
                changes.push('aksen');
            }

            // Terapkan nilai ke input
            bgInput.value = bg;
            bgInput.dispatchEvent(new Event('input', { bubbles: true }));
            if (cardInput) {
                cardInput.value = card;
                cardInput.dispatchEvent(new Event('input', { bubbles: true }));
            }
            textInput.value = text;
            textInput.dispatchEvent(new Event('input', { bubbles: true }));
            if (accentInput) {
                accentInput.value = accent;
                accentInput.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (typeof syncKustomStudio === 'function') {
                syncKustomStudio();
            } else {
                applyKustomConfig();
                checkKustomContrast();
            }

            const note = kustomStudioElement('kdContrastNote');
            if (note) {
                note.textContent = '✓ Kontras berhasil disesuaikan (' + [...new Set(changes)].join(', ') + ') — WCAG AA Terpenuhi';
                note.classList.remove('hidden');
                clearTimeout(window.__kdContrastNoteT);
                window.__kdContrastNoteT = setTimeout(() => note.classList.add('hidden'), 6000);
            }
        }

        function syncKustomStudio() {
            applyKustomConfig();
            updateLivePreviewContent(false);
            checkKustomContrast();
        }

        function resetKustomStudio() {
            const defaults = {
                kdColorBg: '#F3F8FC', kdColorCard: '#FFFFFF', kdColorAccent: '#1D6FA5', kdColorText: '#102A43',
                kdGate: '', kdParticle: '', kdIntensity: '1', kdFont: '', kdFrame: '',
                kdOverlay: '55', kdGateLabel: '',
            };
            Object.entries(defaults).forEach(([id, value]) => {
                const el = kustomStudioElement(id);
                if (el) { el.value = value; }
            });
            document.querySelectorAll('.kustom-section').forEach((box) => { box.checked = true; });
            const overlayLabel = kustomStudioElement('kdOverlayValue');
            if (overlayLabel) { overlayLabel.textContent = '55'; }
            checkKustomContrast();
            syncKustomStudio();
            applyKustomConfig();
        }

        function bindDresscodeLiveSync() {
            const ev2Inp = document.getElementById('event2Dresscode');
            if (ev2Inp) {
                ev2Inp.addEventListener('input', () => {
                    const val = ev2Inp.value.trim();
                    const iframe = document.getElementById('builderLivePreviewIframe');
                    if (iframe && iframe.contentWindow) {
                        try {
                            const badge = iframe.contentWindow.document.getElementById('event-2-dresscode-badge');
                            if (badge) {
                                badge.style.display = val ? 'inline-flex' : 'none';
                                badge.classList.toggle('hidden', !val);
                                const txt = badge.querySelector('.dresscode-text');
                                if (txt) txt.textContent = val;
                                else badge.textContent = '👔 Dresscode: ' + val;
                            }
                        } catch (e) {}
                        iframe.contentWindow.postMessage({
                            type: 'UPDATE_EVENT_DRESSCODE',
                            eventIndex: 2,
                            dresscode: val
                        }, '*');
                    }
                    updateLivePreviewContent(false);
                });
            }

            const ev1Inp = document.getElementById('event1Dresscode');
            if (ev1Inp) {
                ev1Inp.addEventListener('input', () => {
                    const val = ev1Inp.value.trim();
                    const iframe = document.getElementById('builderLivePreviewIframe');
                    if (iframe && iframe.contentWindow) {
                        try {
                            const badge = iframe.contentWindow.document.getElementById('event-1-dresscode-badge');
                            if (badge) {
                                badge.style.display = val ? 'inline-flex' : 'none';
                                badge.classList.toggle('hidden', !val);
                                const txt = badge.querySelector('.dresscode-text');
                                if (txt) txt.textContent = val;
                                else badge.textContent = '👔 Dresscode: ' + val;
                            }
                        } catch (e) {}
                        iframe.contentWindow.postMessage({
                            type: 'UPDATE_EVENT_DRESSCODE',
                            eventIndex: 1,
                            dresscode: val
                        }, '*');
                    }
                    updateLivePreviewContent(false);
                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const initialTier = selectedTier() || 'basic';
            state.tier = initialTier;
            document.documentElement.dataset.tier = initialTier;

            bindDresscodeLiveSync();

            const studio = kustomStudioElement('kustomDesignStudio');
            if (studio) {
                const pkg = document.querySelector('input[name="selected_package"]:checked')?.value || '';
                if (/kustom|luxury/i.test(pkg)) {
                    studio.classList.remove('hidden');
                    state.tier = 'kustom';
                    document.documentElement.dataset.tier = 'kustom';
                }

                studio.addEventListener('input', () => {
                    checkKustomContrast();
                    applyKustomConfig();
                });
                studio.addEventListener('change', () => {
                    syncKustomStudio();
                    applyKustomConfig();
                });
                const overlay = kustomStudioElement('kdOverlay');
                if (overlay) {
                    overlay.addEventListener('input', () => {
                        const label = kustomStudioElement('kdOverlayValue');
                        if (label) { label.textContent = overlay.value; }
                        applyKustomConfig();
                    });
                }
                checkKustomContrast();
            }
        });

        /* Tautan Maps yang ditempel apa adanya (tanpa https://) dulu jadi path relatif → tombol 404.
           Rapikan jadi URL absolut saat kolom ditinggalkan. */
        function normalizeMapsLink(input) {
            const raw = String(input.value || '').trim();
            if (!raw) { return; }
            if (raw.startsWith('//')) { input.value = 'https:' + raw; return; }
            if (/^https?:\/\//i.test(raw)) { input.value = raw; return; }
            if (/^[\w.-]+\.[a-z]{2,}([/?#].*)?$/i.test(raw)) { input.value = 'https://' + raw; return; }
            input.value = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(raw);
        }

        /* Foto pratinjau (cover/mempelai/galeri) dikirim ulang setiap iframe selesai dimuat,
           karena iframe reload tiap kali isian berubah. */
        function previewPhotoPayload() {
            if (!window._previewMediaEnabled) {
                return { cover: '', groom: '', bride: '', gallery: [] };
            }
            // Form menyimpan salinan base64 di input tersembunyi — itu sumber paling andal,
            // storage dipakai sebagai cadangan untuk tab undangan yang dibuka belakangan.
            const read = (key, inputId) => {
                const field = inputId ? document.getElementById(inputId) : null;
                if (field && field.value) { return field.value; }
                try {
                    return localStorage.getItem(key) || sessionStorage.getItem(key) || '';
                } catch (e) {
                    return '';
                }
            };
            let gallery = [];
            try { gallery = JSON.parse(read('dkarsa_preview_gallery_photos', 'galleryPhotosBase64') || '[]') || []; } catch (e) { gallery = []; }

            return {
                cover: read('dkarsa_preview_cover_photo', 'coverPhotoBase64'),
                groom: read('dkarsa_preview_groom_photo', 'groomPhotoBase64'),
                bride: read('dkarsa_preview_bride_photo', 'bridePhotoBase64'),
                gallery: Array.isArray(gallery) ? gallery.filter(Boolean) : [],
            };
        }

        function hasPreviewMedia(media) {
            return !!(media.cover || media.groom || media.bride || (media.gallery && media.gallery.length));
        }

        function pushPreviewMedia(iframe) {
            if (!iframe || !iframe.contentWindow) { return; }
            const media = previewPhotoPayload();
            if (!hasPreviewMedia(media)) { return; }
            try {
                iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_PHOTOS', photos: media }, '*');
            } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', () => {
            const iframe = document.getElementById('builderLivePreviewIframe');
            if (!iframe) { return; }
            iframe.addEventListener('load', () => pushPreviewMedia(iframe));
            pushPreviewMedia(iframe);
        });

        /* ---------- Kompres foto sebelum disimpan ke storage pratinjau ----------
           sessionStorage hanya ~5 MB; foto 5 MB langsung memenuhi kuota sehingga foto berikutnya
           gagal tersimpan (gejala: cover/galeri berubah, foto mempelai kembali ke bawaan). */
        function shrinkImageFile(file, maxSide, quality) {
            const limit = maxSide || 900;
            const q = quality || 0.82;
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onerror = () => resolve('');
                reader.onload = (event) => {
                    const raw = String(event.target.result || '');
                    const image = new Image();
                    image.onerror = () => resolve(raw);
                    image.onload = () => {
                        const longest = Math.max(image.width, image.height) || 1;
                        const scale = Math.min(1, limit / longest);
                        if (scale >= 1 && raw.length < 500000) { resolve(raw); return; }
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(image.width * scale));
                        canvas.height = Math.max(1, Math.round(image.height * scale));
                        canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
                        resolve(canvas.toDataURL('image/jpeg', q));
                    };
                    image.src = raw;
                };
                reader.readAsDataURL(file);
            });
        }

        function storePreviewMedia(key, dataUrl) {
            ['sessionStorage', 'localStorage'].forEach((store) => {
                try { window[store].setItem(key, dataUrl); } catch (err) {
                    console.warn('Kuota ' + store + ' penuh untuk ' + key, err);
                }
            });
}

        // Live Single Image Preview & Sync
        function previewImageFile(input, targetImgId) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const maxBytes = 5 * 1024 * 1024; // 5 MB
                if (file.size > maxBytes) {
                    const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
                    alert(`Ukuran file foto terlalu besar (${sizeMb} MB).\n\nMaksimal ukuran file foto adalah 5 MB. Silakan pilih foto dengan ukuran yang lebih kecil atau kompres terlebih dahulu.`);
                    input.value = '';
                    return;
                }

                let photoKey = null;
                if (targetImgId.toLowerCase().includes('groom')) photoKey = 'groom';
                else if (targetImgId.toLowerCase().includes('bride')) photoKey = 'bride';
                else if (targetImgId.toLowerCase().includes('cover')) photoKey = 'cover';

                const maxSide = photoKey === 'cover' ? 1280 : 900;

                shrinkImageFile(input.files[0], maxSide).then((dataUrl) => {
                    if (!dataUrl) { return; }
                    window._previewMediaEnabled = true;
                    const img = document.getElementById(targetImgId);
                    if (img) img.src = dataUrl;

                    if (!photoKey) { return; }

                    storePreviewMedia('dkarsa_preview_' + photoKey + '_photo', dataUrl);

                    // Sync with hidden base64 input for persistent form submission
                    const base64Input = document.getElementById(photoKey + 'PhotoBase64');
                    if (base64Input) base64Input.value = dataUrl;

                    // Kirim seluruh media sekaligus supaya iframe tidak pernah kehilangan foto lain.
                    const iframe = document.getElementById('builderLivePreviewIframe');
                    if (iframe && iframe.contentWindow) {
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_PHOTOS', photos: previewPhotoPayload() }, '*');
                    }
                });
            }
        }

        function resetUploadedPhoto(type, inputId, previewImgId, fallbackUrl) {
            const input = document.getElementById(inputId);
            if (input) input.value = '';
            const img = document.getElementById(previewImgId);
            if (img) img.src = fallbackUrl;

            const base64Input = document.getElementById(type + 'PhotoBase64');
            if (base64Input) base64Input.value = '';

            try {
                sessionStorage.removeItem('dkarsa_preview_' + type + '_photo');
                localStorage.removeItem('dkarsa_preview_' + type + '_photo');
            } catch(e) {}

            const iframe = document.getElementById('builderLivePreviewIframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'RESET_PREVIEW_PHOTO',
                    target: type,
                    defaultUrl: fallbackUrl
                }, '*');
            }
            updateLivePreviewContent(false);
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // ========================================================
        // SMART DATE HARMONIZATION & DATE PREVIEW HELPERS
        // ========================================================
        function formatIndonesianDateStr(dateStr) {
            if (!dateStr) return '';
            try {
                const parts = dateStr.split('-');
                if (parts.length === 3) {
                    const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                    return d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                }
            } catch(e) {}
            return dateStr;
        }

        function updateEventDatePreview(card) {
            if (!card) return;
            const dateInput = card.querySelector('.event-date-input');
            const previewEl = card.querySelector('.event-date-preview');
            if (!dateInput || !previewEl) return;

            const weddingDateInput = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
            const weddingDateVal = weddingDateInput?.value || '';
            const val = dateInput.value;

            if (!val) {
                previewEl.textContent = 'Belum memilih tanggal acara';
                previewEl.className = 'event-date-preview text-[10px] text-ink3 font-medium mt-1';
                return;
            }

            const formatted = formatIndonesianDateStr(val);
            if (weddingDateVal && val === weddingDateVal) {
                previewEl.innerHTML = `📅 <span class="text-brand font-semibold">${formatted}</span> <span class="text-[9px] text-emerald-700 font-bold bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200 ml-1">Sama Hari-H</span>`;
                previewEl.className = 'event-date-preview text-[10px] text-ink font-medium mt-1';
            } else if (weddingDateVal) {
                previewEl.innerHTML = `📅 <span class="text-ink font-semibold">${formatted}</span> <span class="text-[9px] text-amber-700 font-bold bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200 ml-1">Tanggal Mandiri</span>`;
                previewEl.className = 'event-date-preview text-[10px] text-ink font-medium mt-1';
            } else {
                previewEl.innerHTML = `📅 <span class="text-ink font-semibold">${formatted}</span>`;
                previewEl.className = 'event-date-preview text-[10px] text-ink font-medium mt-1';
            }
        }

        // Draf dan cache media dipisahkan agar base64 foto tidak membebani payload draf.
        // Saat draf dibuang, keduanya wajib dibersihkan agar preview tidak memakai foto lama.
        function clearDraftPreviewMedia() {
            const mediaKeys = ['groom_photo', 'bride_photo', 'cover_photo', 'gallery_photos'];
            try {
                mediaKeys.forEach((key) => {
                    sessionStorage.removeItem('dkarsa_preview_' + key);
                    localStorage.removeItem('dkarsa_preview_' + key);
                });
            } catch (e) {}

            ['groom', 'bride', 'cover'].forEach((type) => {
                const fileInput = document.getElementById(type + 'PhotoInput');
                const base64Input = document.getElementById(type + 'PhotoBase64');
                if (fileInput) fileInput.value = '';
                if (base64Input) base64Input.value = '';
            });

            const template = allTemplatesData.find((item) => item.name === currentSelectedTheme) || allTemplatesData[0];
            const previewDefaults = {
                groom: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200',
                bride: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200',
                cover: template?.default_cover || template?.img || '',
            };
            Object.entries(previewDefaults).forEach(([type, source]) => {
                const image = document.getElementById(type + 'PreviewImg');
                if (image && source) image.src = source;
            });

            // Iframe template yang sudah termuat memiliki DOM sendiri. Reset langsung
            // agar foto dari draf lama tidak sempat bertahan sampai reload berikutnya.
            const previewFrame = document.getElementById('builderLivePreviewIframe');
            if (previewFrame?.contentWindow) {
                Object.entries(previewDefaults).forEach(([target, defaultUrl]) => {
                    previewFrame.contentWindow.postMessage({
                        type: 'RESET_PREVIEW_PHOTO',
                        target,
                        defaultUrl,
                    }, '*');
                });
                previewFrame.contentWindow.postMessage({ type: 'RESET_PREVIEW_GALLERY' }, '*');
            }

            if (typeof builderGalleryItems !== 'undefined') {
                builderGalleryItems = [];
                if (typeof syncGalleryStateAndUI === 'function') syncGalleryStateAndUI();
            } else {
                const galleryInput = document.getElementById('galleryPhotosBase64');
                if (galleryInput) galleryInput.value = '';
            }
        }

        function onEventDateChanged(input) {
            const card = input.closest('.event-card-item');
            if (card) {
                input.dataset.independent = "true";
                updateEventDatePreview(card);
            }
            const cards = document.querySelectorAll('.event-card-item');
            if (cards.length > 0 && cards[0] === card && input.value) {
                const weddingDateInput = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
                if (weddingDateInput) {
                    weddingDateInput.value = input.value;
                    window._previousWeddingDate = input.value;
                    try { localStorage.setItem('dkarsa_preview_wedding_date', input.value); } catch(e) {}
                    const displayDateEl = document.getElementById('linkedWeddingDateDisplay');
                    if (displayDateEl) {
                        displayDateEl.textContent = formatIndonesianDateStr(input.value);
                    }
                }
            }
            syncEventsToFormAndPreview();
            if (typeof updateLivePreviewContent === 'function') {
                updateLivePreviewContent(false);
            }
        }

        function copyWeddingDateToCard(btn) {
            const card = btn.closest('.event-card-item');
            if (!card) return;
            const weddingDateInput = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
            const weddingDateVal = weddingDateInput?.value || '';
            if (!weddingDateVal) {
                alert('Silakan tentukan Tanggal Acara Utama (Hari-H) terlebih dahulu di Langkah 1.');
                return;
            }
            const dateInput = card.querySelector('.event-date-input');
            if (dateInput) {
                dateInput.value = weddingDateVal;
                delete dateInput.dataset.independent;
                updateEventDatePreview(card);
                syncEventsToFormAndPreview();
                if (typeof updateLivePreviewContent === 'function') {
                    updateLivePreviewContent(false);
                }
                if (typeof showBuilderToast === 'function') {
                    showBuilderToast('Tanggal acara disamakan dengan Hari-H.', '📅');
                }
            }
        }

        function applyWeddingDateToAllEvents() {
            const weddingDateInput = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
            const weddingDateVal = weddingDateInput?.value || '';
            if (!weddingDateVal) {
                alert('Silakan tentukan Tanggal Acara Utama (Hari-H) terlebih dahulu di Langkah 1.');
                return;
            }
            document.querySelectorAll('.event-card-item').forEach(card => {
                const dateInput = card.querySelector('.event-date-input');
                if (dateInput) {
                    dateInput.value = weddingDateVal;
                    delete dateInput.dataset.independent;
                    updateEventDatePreview(card);
                }
            });
            syncEventsToFormAndPreview();
            if (typeof updateLivePreviewContent === 'function') {
                updateLivePreviewContent(false);
            }
            if (typeof showBuilderToast === 'function') {
                showBuilderToast('Seluruh tanggal acara berhasil disamakan dengan Hari-H.', '📅');
            }
        }

        function syncWeddingDateToEvents(forceSyncCards = false) {
            const weddingDateInput = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
            const weddingDateVal = weddingDateInput?.value || '';

            const displayDateEl = document.getElementById('linkedWeddingDateDisplay');
            if (displayDateEl) {
                displayDateEl.textContent = weddingDateVal ? formatIndonesianDateStr(weddingDateVal) : 'Belum dipilih di Langkah 1';
            }

            const cards = document.querySelectorAll('.event-card-item');
            const prevDate = window._previousWeddingDate || '';

            cards.forEach((card, idx) => {
                const dateInput = card.querySelector('.event-date-input');
                if (dateInput) {
                    // Update card date if empty, or matches previous Hari-H, or forced, or is Acara 1, or is not manually detached
                    if (!dateInput.value || (prevDate && dateInput.value === prevDate) || forceSyncCards || (idx === 0) || !dateInput.dataset.independent) {
                        dateInput.value = weddingDateVal;
                        if (idx === 0) delete dateInput.dataset.independent;
                    }
                    updateEventDatePreview(card);
                }
            });

            window._previousWeddingDate = weddingDateVal;
            try {
                localStorage.setItem('dkarsa_preview_wedding_date', weddingDateVal);
            } catch(e) {}

            syncEventsToFormAndPreview();
            if (typeof updateLivePreviewContent === 'function') {
                updateLivePreviewContent(false);
            }
        }

        // ========================================================
        // 15-MINUTE TIME DROPDOWN UTILITIES & CONSTRAINT ENGINE
        // ========================================================
        function normalizeTimeValue(val) {
            if (!val) return '';
            const str = String(val).trim();
            if (str.toLowerCase().includes('selesai')) return 'Selesai';
            const match = str.match(/(\d{1,2})[:.](\d{2})/);
            if (match) {
                const hh = String(parseInt(match[1], 10)).padStart(2, '0');
                const mm = match[2];
                return `${hh}:${mm} WIB`;
            }
            return str;
        }

        function parseTimeToMinutes(val) {
            if (!val) return -1;
            if (String(val).toLowerCase().includes('selesai')) return 99999;
            const match = String(val).match(/(\d{1,2})[:.](\d{2})/);
            if (match) {
                return parseInt(match[1], 10) * 60 + parseInt(match[2], 10);
            }
            return -1;
        }

        function generateTimeOptionsHtml(selectedVal = '', isEndTime = false, minMinutes = -1) {
            let html = '';
            if (isEndTime) {
                const isSelesai = !selectedVal || selectedVal.toLowerCase().includes('selesai');
                html += `<option value="Selesai" ${isSelesai ? 'selected' : ''}>Selesai</option>`;
            }
            const normalizedSelected = normalizeTimeValue(selectedVal);
            for (let h = 0; h < 24; h++) {
                for (let m = 0; m < 60; m += 15) {
                    const hh = String(h).padStart(2, '0');
                    const mm = String(m).padStart(2, '0');
                    const val = `${hh}:${mm} WIB`;
                    const label = `${hh}.${mm} WIB`;
                    const totalMins = h * 60 + m;
                    const isDisabled = isEndTime && minMinutes >= 0 && totalMins <= minMinutes;
                    const isSelected = (!isEndTime || (selectedVal && !selectedVal.toLowerCase().includes('selesai'))) && normalizedSelected === val;
                    html += `<option value="${val}" ${isDisabled ? 'disabled' : ''} ${isSelected ? 'selected' : ''}>${label}</option>`;
                }
            }
            return html;
        }

        function handleStartTimeChange(card) {
            if (!card) return;
            const startSelect = card.querySelector('.event-start-input');
            const endSelect = card.querySelector('.event-end-input');
            if (!startSelect || !endSelect) return;

            const startMins = parseTimeToMinutes(startSelect.value);
            const currentEndVal = endSelect.value;
            const currentEndMins = parseTimeToMinutes(currentEndVal);

            // Update disabled state for end time options
            Array.from(endSelect.options).forEach(opt => {
                if (opt.value === 'Selesai') {
                    opt.disabled = false;
                } else {
                    const optMins = parseTimeToMinutes(opt.value);
                    opt.disabled = (optMins <= startMins);
                }
            });

            // If current end time is now invalid (<= start time and not 'Selesai')
            if (currentEndVal !== 'Selesai' && currentEndMins <= startMins) {
                const targetMins = startMins + 120; // 2 hours later
                let bestOption = null;
                let minDiff = 999999;

                Array.from(endSelect.options).forEach(opt => {
                    if (!opt.disabled && opt.value !== 'Selesai') {
                        const optMins = parseTimeToMinutes(opt.value);
                        if (optMins >= targetMins && (optMins - targetMins) < minDiff) {
                            minDiff = optMins - targetMins;
                            bestOption = opt.value;
                        }
                    }
                });

                if (bestOption) {
                    endSelect.value = bestOption;
                } else {
                    endSelect.value = 'Selesai';
                }
            }

            syncEventsToFormAndPreview();
        }

        function handleEndTimeChange(card) {
            if (!card) return;
            const startSelect = card.querySelector('.event-start-input');
            const endSelect = card.querySelector('.event-end-input');
            if (!startSelect || !endSelect) return;

            const startMins = parseTimeToMinutes(startSelect.value);
            const endMins = parseTimeToMinutes(endSelect.value);

            if (endSelect.value !== 'Selesai' && endMins <= startMins) {
                alert('Waktu selesai tidak boleh lebih awal atau sama dengan waktu mulai.');
                endSelect.value = 'Selesai';
            }
            syncEventsToFormAndPreview();
        }

        // ========================================================
        // DYNAMIC EVENTS MANAGEMENT (RANGKAIAN ACARA)
        // ========================================================
        function reindexEventCards() {
            const container = document.getElementById('eventsListContainer');
            if (!container) return;
            const cards = container.querySelectorAll('.event-card-item');

            cards.forEach((card, index) => {
                const num = index + 1;
                card.dataset.eventIndex = num;

                // Header title
                const headerLabel = card.querySelector('.event-header-label');
                if (headerLabel) {
                    const currentTitle = card.querySelector('.event-title-input')?.value.trim();
                    if (num === 1) {
                        headerLabel.textContent = `💍 Acara 1: ${currentTitle || 'Akad Nikah / Pemberkatan'}`;
                    } else if (num === 2) {
                        headerLabel.textContent = `🎉 Acara 2: ${currentTitle || 'Resepsi Pernikahan / Tasyakuran'}`;
                    } else {
                        headerLabel.textContent = `✨ Acara ${num}: ${currentTitle || 'Rangkaian Acara Tambahan'}`;
                    }
                }

                // Badge
                const badge = card.querySelector('.event-badge');
                if (badge) {
                    badge.textContent = (num === 1) ? 'Acara Utama' : `Acara ${num}`;
                }

                // Remove button
                const btnRemove = card.querySelector('.btn-remove-event');
                if (btnRemove) {
                    if (num === 1 && cards.length === 1) {
                        btnRemove.classList.add('hidden');
                    } else {
                        btnRemove.classList.remove('hidden');
                    }
                }
            });
        }

        /* "08.00 WIB" / "8:00" → "08:00" agar cocok dengan input type=time */
        function toTimeValue(raw) {
            const m = String(raw || '').match(/(\d{1,2})\s*[:.]\s*(\d{2})/);
            return m ? (String(m[1]).padStart(2, '0') + ':' + m[2]) : '';
        }
        function normalizeTimeInputs(root) {
            (root || document).querySelectorAll('.event-start-input, .event-end-input').forEach((el) => {
                const v = toTimeValue(el.value);
                if (v && v !== el.value) el.value = v;
            });
        }
        document.addEventListener('DOMContentLoaded', () => normalizeTimeInputs());

        function addNewEventCard(data = {}) {
            const container = document.getElementById('eventsListContainer');
            if (!container) return;
            const currentCount = container.querySelectorAll('.event-card-item').length;
            const nextIndex = currentCount + 1;

            const weddingDateVal = document.querySelector('input[name="wedding_date"]')?.value || '';
            const evDate = data.date || weddingDateVal || '';
            const evTitle = data.title || (nextIndex === 2 ? 'Resepsi Pernikahan' : `Rangkaian Acara ${nextIndex}`);
            const evStart = data.start_time || (nextIndex === 1 ? '08:00 WIB' : (nextIndex === 2 ? '11:00 WIB' : '19:00 WIB'));
            const evEnd = data.end_time || (nextIndex === 1 ? '10:00 WIB' : (nextIndex === 2 ? '14:00 WIB' : '21:00 WIB'));
            const evVenue = data.venue_name || '';
            const evMaps = data.maps_url || '';
            const evDresscode = data.dresscode || '';
            const evAddress = data.address || '';

            const startMins = parseTimeToMinutes(evStart);
            const startOptionsHtml = generateTimeOptionsHtml(evStart, false);
            const endOptionsHtml = generateTimeOptionsHtml(evEnd, true, startMins);

            const card = document.createElement('div');
            card.className = 'event-card-item p-5 rounded-3xl bg-blush/60 border border-brand/20 space-y-4 relative transition-all animate-fadeIn';
            card.dataset.eventIndex = nextIndex;

            card.innerHTML = `
                <div class="flex items-center justify-between">
                    <b class="text-sm font-bold text-brand flex items-center gap-1.5">
                        <span class="event-header-label">✨ Acara ${nextIndex}: ${escapeHtml(evTitle)}</span>
                    </b>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white text-ink2 border border-ink/15 event-badge">Acara ${nextIndex}</span>
                        <button type="button" onclick="removeEventCard(this)" class="btn-remove-event text-xs text-red-500 hover:text-red-700 font-semibold p-1 transition cursor-pointer" title="Hapus Acara Ini">
                            🗑️ Hapus
                        </button>
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-ink2">Nama Acara</label>
                        <input type="text" value="${escapeHtml(evTitle)}" placeholder="Contoh: Resepsi / Ramah Tamah / Syukuran"
                               class="event-title-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                    </div>
                    <div class="space-y-1 event-date-col">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold text-ink2">Tanggal Acara</label>
                            <button type="button" onclick="copyWeddingDateToCard(this)" class="text-[10px] text-brand hover:underline font-semibold cursor-pointer" title="Terapkan tanggal Hari-H ke acara ini">Gunakan Hari-H</button>
                        </div>
                        <input type="date" value="${evDate}" onchange="onEventDateChanged(this)" oninput="onEventDateChanged(this)"
                               class="event-date-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white cursor-pointer transition-all">
                        <div class="event-date-preview text-[10px] text-ink2 font-medium mt-1"></div>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-ink2">Waktu (Mulai - Selesai)</label>
                        <div class="grid grid-cols-2 gap-1.5 items-center">
                            <div class="relative">
                                <select onchange="handleStartTimeChange(this.closest('.event-card-item'))"
                                        class="event-start-input w-full appearance-none rounded-2xl border border-ink/20 px-2.5 py-2.5 pr-6 text-xs font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-brand cursor-pointer transition">
                                    ${startOptionsHtml}
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-ink3">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </div>
                            </div>
                            <div class="relative">
                                <select onchange="handleEndTimeChange(this.closest('.event-card-item'))"
                                        class="event-end-input w-full appearance-none rounded-2xl border border-ink/20 px-2.5 py-2.5 pr-6 text-xs font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-brand cursor-pointer transition">
                                    ${endOptionsHtml}
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-ink3">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-ink2">Nama Tempat / Gedung</label>
                        <input type="text" value="${escapeHtml(evVenue)}" placeholder="Contoh: Gedung Serbaguna / Ballroom"
                               class="event-venue-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-ink2">Tautan Google Maps</label>
                        <input type="url" value="${escapeHtml(evMaps)}" placeholder="Contoh: https://maps.app.goo.gl/..."
                               class="event-maps-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-ink2">Alamat Lengkap</label>
                    <input type="text" value="${escapeHtml(evAddress)}" placeholder="Contoh: Jl. TB Simatupang No. 12, Jakarta"
                           class="event-address-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand bg-white">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-ink2">Dresscode Acara (Opsional)</label>
                    <input type="text" value="${evDresscode || ''}" placeholder="Contoh: Batik Lengan Panjang / Kebaya Putih &amp; Sage Green"
                           class="event-dresscode-input w-full rounded-2xl border border-ink/20 px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-ink2">Warna Dresscode</label>
                    <div class="flex items-center gap-2 flex-wrap">
                        ${[0,1,2,3].map((ci) => `<input type="color" class="event-dresscode-color w-9 h-9 rounded-lg border border-ink/20 bg-white cursor-pointer" value="${(evDressColors[ci] || ['#1D6FA5','#C9A050','#FFFFFF','#2A2A26'][ci])}" aria-label="Warna dresscode ${ci + 1}">`).join('')}
                        <span class="text-[10px] text-ink3">Pilih sampai 4 warna</span>
                    </div>
                </div>
            `;

            // Attach input change listeners
            card.querySelectorAll('input').forEach(input => {
                input.addEventListener('input', () => {
                    const titleInput = card.querySelector('.event-title-input');
                    const headerLabel = card.querySelector('.event-header-label');
                    if (titleInput && headerLabel) {
                        headerLabel.textContent = `✨ Acara ${card.dataset.eventIndex}: ${titleInput.value || 'Acara Baru'}`;
                    }
                    syncEventsToFormAndPreview();
                });
            });

            container.appendChild(card);
            updateEventDatePreview(card);
            handleStartTimeChange(card);
            reindexEventCards();
            syncEventsToFormAndPreview();
        }

        function removeEventCard(btn) {
            const card = btn.closest('.event-card-item');
            if (!card) return;
            const container = document.getElementById('eventsListContainer');
            if (container && container.querySelectorAll('.event-card-item').length <= 1) {
                alert('Minimal harus ada 1 rangkaian acara.');
                return;
            }
            card.remove();
            reindexEventCards();
            syncEventsToFormAndPreview();
        }

        function syncEventsToFormAndPreview() {
            const container = document.getElementById('eventsListContainer');
            if (!container) return;
            const cards = container.querySelectorAll('.event-card-item');

            const hiddenContainer = document.getElementById('hiddenEventsInputsContainer');
            if (hiddenContainer) hiddenContainer.innerHTML = '';

            const eventsList = [];

            const weddingDateVal = document.querySelector('input[name="wedding_date"]')?.value || '';

            cards.forEach((card, idx) => {
                const title = card.querySelector('.event-title-input')?.value || '';
                const rawDate = card.querySelector('.event-date-input')?.value || '';
                const effectiveDate = rawDate || weddingDateVal;
                const start = card.querySelector('.event-start-input')?.value || '';
                const end = card.querySelector('.event-end-input')?.value || '';
                const venue = card.querySelector('.event-venue-input')?.value || '';
                const address = card.querySelector('.event-address-input')?.value || '';
                const maps = card.querySelector('.event-maps-input')?.value || '';
                const dresscode = card.querySelector('.event-dresscode-input')?.value || '';
                const dressColors = Array.from(card.querySelectorAll('.event-dresscode-color'))
                    .map((el) => el.value).filter(Boolean).join(',');

                eventsList.push({
                    title: title || `Acara ${idx + 1}`,
                    date: effectiveDate,
                    start_time: start,
                    end_time: end,
                    venue_name: venue,
                    address: address,
                    maps_url: maps,
                    dresscode: dresscode,
                    dresscode_colors: dressColors,
                    sort_order: idx + 1
                });

                // Generate hidden inputs for standard POST submission
                if (hiddenContainer) {
                    hiddenContainer.innerHTML += `
                        <input type="hidden" name="events[${idx}][title]" value="${title.replace(/"/g, '&quot;')}">
                        <input type="hidden" name="events[${idx}][date]" value="${effectiveDate}">
                        <input type="hidden" name="events[${idx}][start_time]" value="${start.replace(/"/g, '&quot;')}">
                        <input type="hidden" name="events[${idx}][end_time]" value="${end.replace(/"/g, '&quot;')}">
                        <input type="hidden" name="events[${idx}][venue_name]" value="${venue.replace(/"/g, '&quot;')}">
                        <input type="hidden" name="events[${idx}][address]" value="${address.replace(/"/g, '&quot;')}">
                        <input type="hidden" name="events[${idx}][maps_url]" value="${maps.replace(/"/g, '&quot;')}">
                        <input type="hidden" name="events[${idx}][dresscode]" value="${dresscode.replace(/"/g, '&quot;')}">
                        <input type="hidden" name="events[${idx}][dresscode_colors]" value="${dressColors.replace(/"/g, '&quot;')}">
                    `;
                }
            });

            // Sync with legacy event_1 and event_2 inputs if available
            if (eventsList.length > 0) {
                const ev1 = eventsList[0];
                const ev1TitleEl = document.getElementById('event1TitleInput');
                if (ev1TitleEl && ev1TitleEl !== cards[0].querySelector('.event-title-input')) ev1TitleEl.value = ev1.title;
                const ev1DateEl = document.getElementById('event1DateInput');
                if (ev1DateEl && ev1DateEl !== cards[0].querySelector('.event-date-input')) ev1DateEl.value = ev1.date;
                const ev1DressEl = document.getElementById('event1Dresscode');
                if (ev1DressEl && ev1DressEl !== cards[0].querySelector('.event-dresscode-input')) ev1DressEl.value = ev1.dresscode;
            }
            if (eventsList.length > 1) {
                const ev2 = eventsList[1];
                const ev2TitleEl = document.getElementById('event2TitleInput');
                if (ev2TitleEl && ev2TitleEl !== cards[1].querySelector('.event-title-input')) ev2TitleEl.value = ev2.title;
                const ev2DateEl = document.getElementById('event2DateInput');
                if (ev2DateEl && ev2DateEl !== cards[1].querySelector('.event-date-input')) ev2DateEl.value = ev2.date;
                const ev2DressEl = document.getElementById('event2Dresscode');
                if (ev2DressEl && ev2DressEl !== cards[1].querySelector('.event-dresscode-input')) ev2DressEl.value = ev2.dresscode;
            } else {
                const ev2TitleEl = document.getElementById('event2TitleInput');
                if (ev2TitleEl && !cards[1]) ev2TitleEl.value = '';
                const ev2VenueEl = document.getElementById('event2VenueInput');
                if (ev2VenueEl && !cards[1]) ev2VenueEl.value = '';
                const ev2DateEl = document.getElementById('event2DateInput');
                if (ev2DateEl && !cards[1]) ev2DateEl.value = '';
                const ev2DressEl = document.getElementById('event2Dresscode');
                if (ev2DressEl && !cards[1]) ev2DressEl.value = '';
            }

            try {
                localStorage.setItem('dkarsa_preview_events', JSON.stringify(eventsList));
            } catch(e) {}

            // Sync custom_design hidden input
            const cdHidden = document.getElementById('customDesignHidden');
            if (cdHidden && typeof collectKustomDesign === 'function') {
                const cd = collectKustomDesign();
                cdHidden.value = cd ? JSON.stringify(cd) : '';
            }

            // Cerita perjalanan -> live preview
            (function () {
                const storyEl = document.getElementById('storyInput');
                const frame = document.getElementById('builderLivePreviewIframe');
                if (!storyEl || !frame) return;
                const parseStory = (raw) => raw.split(/\r?\n/)
                    .map(l => l.trim()).filter(Boolean)
                    .map(l => { const p = l.split('|').map(x => x.trim()); return { year: p[0] || '', title: p[1] || p[0] || '', text: p[2] || '' }; })
                    .filter(it => it.title);
                const push = () => {
                    const items = parseStory(storyEl.value || '');
                    if (!items.length) return;
                    frame.contentWindow && frame.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_STORY', items }, '*');
                };
                storyEl.addEventListener('input', push);
                frame.addEventListener('load', push);
            })();

            // PostMessage to live preview iframe for real-time instant rendering
            const iframe = document.getElementById('builderLivePreviewIframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'UPDATE_PREVIEW_EVENTS',
                    events: eventsList
                }, '*');

                if (eventsList.length > 0) {
                    const firstEv = eventsList[0];
                    if (firstEv.venue_name) {
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_FIELD', field: 'venue_name', value: firstEv.venue_name }, '*');
                    }
                    if (firstEv.address) {
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_FIELD', field: 'venue_address', value: firstEv.address }, '*');
                    }
                    if (firstEv.maps_url) {
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_FIELD', field: 'maps_url', value: firstEv.maps_url }, '*');
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_FIELD', field: 'google_maps_url', value: firstEv.maps_url }, '*');
                    }
                }

                const weddingDateVal = document.getElementById('weddingDateInput')?.value || '';
                const effectivePrimaryDate = (eventsList.length > 0 && eventsList[0].date) ? eventsList[0].date : weddingDateVal;
                if (effectivePrimaryDate) {
                    iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_FIELD', field: 'wedding_date', value: effectivePrimaryDate }, '*');
                    iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_DATE', date: effectivePrimaryDate, wedding_date: effectivePrimaryDate }, '*');
                }
            }

            // Real-time events are dispatched above via postMessage; full query params update in background without resetting iframe
            if (typeof updateLivePreviewContent === 'function') {
                updateLivePreviewContent(false, false);
            }
        }

        // ========================================================
        // ADVANCED MULTIPLE GALLERY MANAGEMENT & REAL-TIME SYNC
        // ========================================================
        let builderGalleryItems = []; // Array of { id, file, dataUrl, name, size, caption }
        let galleryReplaceTargetId = null;
        let lightboxCurrentIndex = 0;

        // Canvas compressor to keep high-res camera photos crisp yet lightweight (~150-250KB)
        function optimizeImageFile(file, maxWidth = 1600, maxHeight = 1600, quality = 0.85) {
            return new Promise((resolve, reject) => {
                if (!file || !file.type || !file.type.startsWith('image/')) {
                    return reject(new Error('File bukan gambar'));
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.onload = function() {
                        let width = img.width;
                        let height = img.height;

                        if (width > maxWidth || height > maxHeight) {
                            if (width / height > maxWidth / maxHeight) {
                                height = Math.round((height * maxWidth) / width);
                                width = maxWidth;
                            } else {
                                width = Math.round((width * maxHeight) / height);
                                height = maxHeight;
                            }
                        }

                        const canvas = document.createElement('canvas');
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) {
                            return resolve(e.target.result);
                        }

                        ctx.imageSmoothingEnabled = true;
                        ctx.imageSmoothingQuality = 'high';
                        ctx.drawImage(img, 0, 0, width, height);

                        const outType = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
                        const optimizedDataUrl = canvas.toDataURL(outType, quality);
                        resolve(optimizedDataUrl);
                    };
                    img.onerror = () => resolve(e.target.result);
                    img.src = e.target.result;
                };
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        }

        function triggerGalleryFileInput() {
            const input = document.getElementById('galleryPhotosInput');
            if (input) {
                input.value = '';
                input.click();
            }
        }

        function handleGalleryDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            const dropzone = document.getElementById('galleryDropzone');
            if (dropzone) dropzone.classList.add('border-brand', 'bg-brand/10');
        }

        function handleGalleryDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            const dropzone = document.getElementById('galleryDropzone');
            if (dropzone) dropzone.classList.remove('border-brand', 'bg-brand/10');
        }

        function handleGalleryDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            const dropzone = document.getElementById('galleryDropzone');
            if (dropzone) dropzone.classList.remove('border-brand', 'bg-brand/10');
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                processNewGalleryFiles(Array.from(e.dataTransfer.files), true);
            }
        }

        function handleGalleryFilesInput(input, append = true) {
            if (!input || !input.files || input.files.length === 0) return;
            const files = Array.from(input.files);
            processNewGalleryFiles(files, append);
        }

        // Backward compatibility
        function previewGalleryFiles(input) {
            handleGalleryFilesInput(input, true);
        }

        async function processNewGalleryFiles(files, append = true) {
            if (!files || files.length === 0) return;

            const maxBytes = 5 * 1024 * 1024; // 5 MB
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

            const oversized = [];
            const invalidTypes = [];
            const validFiles = [];

            files.forEach(f => {
                if (f.size > maxBytes) {
                    oversized.push(f);
                } else if (!validTypes.includes(f.type.toLowerCase())) {
                    invalidTypes.push(f);
                } else {
                    validFiles.push(f);
                }
            });

            if (oversized.length > 0) {
                const list = oversized.map(f => `• ${f.name} (${(f.size / (1024 * 1024)).toFixed(1)} MB)`).join('\n');
                alert(`Beberapa foto melebihi batas 5 MB:\n\n${list}\n\nSilakan pilih foto dengan ukuran maksimal 5 MB.`);
            }

            if (invalidTypes.length > 0) {
                const list = invalidTypes.map(f => `• ${f.name}`).join('\n');
                alert(`Format file berikut tidak didukung:\n\n${list}\n\nGunakan format JPG, PNG, atau WEBP.`);
            }

            if (validFiles.length === 0) return;

            const indicator = document.getElementById('galleryProcessingIndicator');
            const indicatorText = document.getElementById('galleryProcessingText');
            if (indicator) indicator.classList.remove('hidden');
            if (indicatorText) indicatorText.textContent = `Mengoptimasi & memproses ${validFiles.length} foto...`;

            try {
                const newItems = [];
                for (let i = 0; i < validFiles.length; i++) {
                    const f = validFiles[i];
                    if (indicatorText) indicatorText.textContent = `Mengoptimasi foto (${i + 1}/${validFiles.length})...`;
                    const optimizedUrl = await optimizeImageFile(f, 1600, 1600, 0.85);
                    newItems.push({
                        id: 'gal_' + Date.now() + '_' + Math.random().toString(36).substr(2, 7),
                        file: f,
                        dataUrl: optimizedUrl,
                        name: f.name,
                        size: f.size,
                        caption: ''
                    });
                }

                if (append) {
                    builderGalleryItems.push(...newItems);
                } else {
                    builderGalleryItems = newItems;
                }

                syncGalleryStateAndUI();
                window._previewMediaEnabled = true;
                showBuilderToast(`Berhasil menambahkan ${newItems.length} foto ke galeri.`, '📸');
            } catch (err) {
                console.error('Error memproses foto galeri:', err);
                showBuilderToast('Terjadi kendala saat memproses foto galeri.', '⚠️');
            } finally {
                if (indicator) indicator.classList.add('hidden');
            }
        }

        function syncGalleryStateAndUI() {
            const container = document.getElementById('galleryPreviews');
            const countBadge = document.getElementById('galleryCountBadge');
            const clearBtn = document.getElementById('btnClearGallery');
            const addMore = document.getElementById('galleryAddMoreContainer');
            const total = builderGalleryItems.length;

            // 1. Update counter badge & buttons
            if (countBadge) {
                if (total > 0) {
                    countBadge.textContent = `${total} Foto Terpilih`;
                    countBadge.classList.remove('hidden');
                } else {
                    countBadge.classList.add('hidden');
                }
            }
            if (clearBtn) {
                if (total > 0) clearBtn.classList.remove('hidden');
                else clearBtn.classList.add('hidden');
            }
            if (addMore) {
                if (total > 0) addMore.classList.remove('hidden');
                else addMore.classList.add('hidden');
            }

            // 2. Render thumbnail cards with full management controls
            if (container) {
                container.innerHTML = '';
                builderGalleryItems.forEach((item, index) => {
                    const card = document.createElement('div');
                    card.className = 'group relative aspect-square rounded-2xl bg-white border border-ink/15 overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col justify-between';

                    card.innerHTML = `
                        <!-- Order Badge Top-Left -->
                        <div class="absolute top-2 left-2 z-10 flex items-center gap-1">
                            <span class="px-2 py-0.5 rounded-md bg-black/75 backdrop-blur-xs text-white text-[10.5px] font-black tracking-wider shadow-xs select-none">
                                #${index + 1}
                            </span>
                        </div>

                        <!-- Quick Action Top-Right: Zoom & Delete -->
                        <div class="absolute top-2 right-2 z-10 flex items-center gap-1 opacity-90 group-hover:opacity-100 transition">
                            <button type="button" onclick="event.stopPropagation(); openGalleryLightbox('${item.id}');" class="w-7 h-7 rounded-full bg-white/90 hover:bg-brand text-ink hover:text-white transition grid place-items-center text-xs shadow-xs cursor-pointer" title="Perbesar Foto">
                                🔍
                            </button>
                            <button type="button" onclick="event.stopPropagation(); deleteGalleryPhoto('${item.id}');" class="w-7 h-7 rounded-full bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white transition grid place-items-center text-xs shadow-xs cursor-pointer" title="Hapus Foto">
                                ✕
                            </button>
                        </div>

                        <!-- Image Click to Preview Zoom -->
                        <div class="w-full h-full cursor-pointer overflow-hidden" onclick="openGalleryLightbox('${item.id}')">
                            <img src="${item.dataUrl}" alt="${item.name || 'Foto ' + (index + 1)}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>

                        <!-- Bottom Control Bar: Move Left, Replace, Move Right -->
                        <div class="absolute inset-x-0 bottom-0 p-1.5 bg-gradient-to-t from-black/85 via-black/50 to-transparent flex items-center justify-between gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                            <button type="button" onclick="event.stopPropagation(); moveGalleryPhoto('${item.id}', -1);" ${index === 0 ? 'disabled class="opacity-30 cursor-not-allowed text-white/50 w-6 h-6 flex items-center justify-center text-xs"' : 'class="text-white hover:text-accent w-6 h-6 flex items-center justify-center text-xs cursor-pointer transition font-bold"'} title="Pindahkan ke urutan sebelumnya">
                                ◀
                            </button>
                            <button type="button" onclick="event.stopPropagation(); triggerReplaceGalleryPhoto('${item.id}');" class="px-2 py-0.5 rounded bg-white/20 hover:bg-white text-white hover:text-ink text-[10px] font-bold backdrop-blur-xs transition cursor-pointer flex items-center gap-1" title="Ganti foto ini dengan foto lain">
                                <span>🔄</span> <span>Ganti</span>
                            </button>
                            <button type="button" onclick="event.stopPropagation(); moveGalleryPhoto('${item.id}', 1);" ${index === total - 1 ? 'disabled class="opacity-30 cursor-not-allowed text-white/50 w-6 h-6 flex items-center justify-center text-xs"' : 'class="text-white hover:text-accent w-6 h-6 flex items-center justify-center text-xs cursor-pointer transition font-bold"'} title="Pindahkan ke urutan berikutnya">
                                ▶
                            </button>
                        </div>
                    `;
                    container.appendChild(card);
                });
            }

            // 3. Sync dataUrls to form base64 and sessionStorage
            const dataUrls = builderGalleryItems.map(item => item.dataUrl);
            const hiddenGal = document.getElementById('galleryPhotosBase64');
            if (hiddenGal) {
                hiddenGal.value = dataUrls.length > 0 ? JSON.stringify(dataUrls) : '';
            }

            try {
                if (dataUrls.length > 0) {
                    sessionStorage.setItem('dkarsa_preview_gallery_photos', JSON.stringify(dataUrls));
                    localStorage.setItem('dkarsa_preview_gallery_photos', JSON.stringify(dataUrls));
                } else {
                    sessionStorage.removeItem('dkarsa_preview_gallery_photos');
                    localStorage.removeItem('dkarsa_preview_gallery_photos');
                }
            } catch (e) {
                console.warn('Storage quota limit reached for gallery', e);
            }

            // 4. Update binary input.files via DataTransfer
            try {
                const dt = new DataTransfer();
                builderGalleryItems.forEach(item => {
                    if (item.file instanceof File) {
                        dt.items.add(item.file);
                    }
                });
                const fileInput = document.getElementById('galleryPhotosInput');
                if (fileInput) fileInput.files = dt.files;
            } catch (e) {}

            // 5. Send postMessage to live preview iframe for instant visual update
            const iframe = document.getElementById('builderLivePreviewIframe');
            if (iframe && iframe.contentWindow) {
                if (dataUrls.length > 0) {
                    iframe.contentWindow.postMessage({
                        type: 'UPDATE_PREVIEW_GALLERY',
                        images: dataUrls,
                        photos: dataUrls
                    }, '*');
                } else {
                    iframe.contentWindow.postMessage({
                        type: 'RESET_PREVIEW_GALLERY'
                    }, '*');
                }
            }

            // 6. Trigger auto-save draft
            if (!window._isRestoringDraft && !window._isInitialLoading && typeof triggerAutoSave === 'function') {
                triggerAutoSave();
            }
        }

        function deleteGalleryPhoto(id) {
            const index = builderGalleryItems.findIndex(i => i.id === id);
            if (index === -1) return;
            const deletedName = builderGalleryItems[index].name || `Foto #${index + 1}`;
            builderGalleryItems.splice(index, 1);
            syncGalleryStateAndUI();
            showBuilderToast(`Foto "${deletedName}" berhasil dihapus dari galeri.`, '🗑️');
        }

        function moveGalleryPhoto(id, direction) {
            const index = builderGalleryItems.findIndex(i => i.id === id);
            if (index === -1) return;
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= builderGalleryItems.length) return;
            const temp = builderGalleryItems[index];
            builderGalleryItems[index] = builderGalleryItems[targetIndex];
            builderGalleryItems[targetIndex] = temp;
            syncGalleryStateAndUI();
        }

        function triggerReplaceGalleryPhoto(id) {
            galleryReplaceTargetId = id;
            const input = document.getElementById('gallerySingleReplaceInput');
            if (input) {
                input.value = '';
                input.click();
            }
        }

        async function handleReplaceFileSelected(input) {
            if (!input || !input.files || input.files.length === 0 || !galleryReplaceTargetId) return;
            const file = input.files[0];
            const maxBytes = 5 * 1024 * 1024;
            if (file.size > maxBytes) {
                alert(`Foto ${file.name} melebihi batas 5 MB. Silakan pilih foto dengan ukuran lebih kecil.`);
                return;
            }
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!validTypes.includes(file.type.toLowerCase())) {
                alert(`Format file ${file.name} tidak didukung. Gunakan JPG, PNG, atau WEBP.`);
                return;
            }

            const targetIndex = builderGalleryItems.findIndex(i => i.id === galleryReplaceTargetId);
            if (targetIndex === -1) return;

            const indicator = document.getElementById('galleryProcessingIndicator');
            if (indicator) indicator.classList.remove('hidden');

            try {
                const dataUrl = await optimizeImageFile(file, 1600, 1600, 0.85);
                builderGalleryItems[targetIndex] = {
                    id: galleryReplaceTargetId,
                    file: file,
                    dataUrl: dataUrl,
                    name: file.name,
                    size: file.size,
                    caption: builderGalleryItems[targetIndex].caption || ''
                };
                syncGalleryStateAndUI();
                showBuilderToast(`Foto #${targetIndex + 1} berhasil diperbarui.`, '✅');
            } catch (err) {
                console.error('Error replacing gallery photo:', err);
                alert('Gagal memproses foto baru.');
            } finally {
                if (indicator) indicator.classList.add('hidden');
                galleryReplaceTargetId = null;
            }
        }

        function confirmResetGallery(promptUser = true) {
            if (builderGalleryItems.length === 0) return;
            if (promptUser && !confirm('Apakah Anda yakin ingin mengosongkan seluruh foto galeri?')) return;
            builderGalleryItems = [];
            syncGalleryStateAndUI();
            if (promptUser) {
                showBuilderToast('Seluruh foto galeri berhasil dikosongkan.', '↺');
            }
        }

        function resetGalleryPhotos() {
            confirmResetGallery(false);
        }

        // Lightbox Modal Controls
        function openGalleryLightbox(idOrIndex) {
            if (builderGalleryItems.length === 0) return;
            let index = 0;
            if (typeof idOrIndex === 'number') {
                index = idOrIndex;
            } else {
                const foundIdx = builderGalleryItems.findIndex(i => i.id === idOrIndex);
                if (foundIdx !== -1) index = foundIdx;
            }
            if (index < 0 || index >= builderGalleryItems.length) index = 0;
            lightboxCurrentIndex = index;
            renderGalleryLightbox();
            const modal = document.getElementById('galleryLightboxModal');
            if (modal) modal.classList.remove('hidden');
            document.addEventListener('keydown', handleGalleryLightboxKeydown);
        }

        function renderGalleryLightbox() {
            if (builderGalleryItems.length === 0) {
                closeGalleryLightbox();
                return;
            }
            const item = builderGalleryItems[lightboxCurrentIndex];
            if (!item) return;

            const img = document.getElementById('galleryLightboxImg');
            const title = document.getElementById('galleryLightboxTitle');
            const meta = document.getElementById('galleryLightboxMeta');
            const fname = document.getElementById('galleryLightboxFilename');
            const prevBtn = document.getElementById('btnLightboxPrev');
            const nextBtn = document.getElementById('btnLightboxNext');

            if (img) img.src = item.dataUrl;
            if (title) title.textContent = item.name ? `Foto #${lightboxCurrentIndex + 1}: ${item.name}` : `Foto #${lightboxCurrentIndex + 1}`;
            if (meta) meta.textContent = `Foto ${lightboxCurrentIndex + 1} dari ${builderGalleryItems.length}`;
            if (fname) fname.textContent = item.name || `foto_galeri_${lightboxCurrentIndex + 1}.jpg`;

            const hasMultiple = builderGalleryItems.length > 1;
            if (prevBtn) prevBtn.style.display = hasMultiple ? 'flex' : 'none';
            if (nextBtn) nextBtn.style.display = hasMultiple ? 'flex' : 'none';
        }

        function navGalleryLightbox(dir) {
            if (builderGalleryItems.length <= 1) return;
            lightboxCurrentIndex = (lightboxCurrentIndex + dir + builderGalleryItems.length) % builderGalleryItems.length;
            renderGalleryLightbox();
        }

        function closeGalleryLightbox() {
            const modal = document.getElementById('galleryLightboxModal');
            if (modal) modal.classList.add('hidden');
            document.removeEventListener('keydown', handleGalleryLightboxKeydown);
        }

        function handleGalleryLightboxKeydown(e) {
            if (e.key === 'Escape') {
                closeGalleryLightbox();
            } else if (e.key === 'ArrowLeft') {
                navGalleryLightbox(-1);
            } else if (e.key === 'ArrowRight') {
                navGalleryLightbox(1);
            }
        }

        // ========================================================
        // TEMPLATE SELECTION & LIVE PREVIEW CONTROLS
        // ========================================================
        const allTemplatesData = @json($allTemplates);
        let currentSelectedTheme = @json($selectedTheme) || 'Simple Minimalist Floral';
        let modalActiveTier = 'semua';
        let modalSearchQuery = '';

        // Dynamic category matching logic (identical to TemplateManager::matchesCategory)
        function templateMatchesCategory(tmpl, category, subCategory = '') {
            if (!tmpl) return false;
            const cat = (category || '').toLowerCase().trim();
            const sub = (subCategory || '').toLowerCase().trim();

            const themeCat = (tmpl.category || '').toLowerCase().trim();
            const themeLabel = (tmpl.category_label || '').toLowerCase().trim();
            const themeEvent = (tmpl.event_cat || '').toLowerCase().trim();
            const themeSub = (tmpl.sub_category || '').toLowerCase().trim();
            const themeName = (tmpl.name || '').toLowerCase().trim();

            // 1. Khitan / Khitanan
            if (cat === 'khitan' || cat === 'khitanan' || cat.includes('khitan') || sub.includes('khitan')) {
                return themeCat === 'khitanan' 
                    || themeLabel === 'khitanan' 
                    || themeSub.includes('khitan') 
                    || themeName.includes('khitan');
            }

            // 2. Pernikahan / Wedding
            if (cat === 'pernikahan' || cat === 'wedding') {
                return themeCat === 'pernikahan' || themeLabel === 'pernikahan' || themeEvent === 'pernikahan';
            }

            // 3. Ulang Tahun / Birthday
            if (cat === 'ulang tahun' || cat === 'ulang-tahun' || cat === 'ultah' || cat === 'birthday') {
                return themeCat === 'ultah' || themeLabel === 'ulang tahun' || themeEvent === 'ulang tahun';
            }

            // 4. Wisuda / Kelulusan / Graduation
            if (cat === 'wisuda' || cat === 'kelulusan' || cat === 'graduation') {
                return themeCat === 'wisuda' || themeLabel === 'wisuda' || themeEvent === 'wisuda';
            }

            // 5. Seminar
            if (cat === 'seminar' || sub.includes('seminar')) {
                return themeSub.includes('seminar') || themeName.includes('seminar');
            }

            // 6. Acara Formal
            if (cat === 'acara formal' || cat === 'acara-formal' || cat === 'formal') {
                return themeCat === 'formal' || themeLabel === 'acara formal' || themeEvent === 'acara formal';
            }

            // 7. Aqiqah & Kelahiran
            if (cat === 'aqiqah' || cat.includes('aqiqah') || cat.includes('kelahiran') || cat.includes('tasmiyah')) {
                if (sub.includes('khitan')) {
                    return themeCat === 'khitanan' || themeSub.includes('khitan') || themeName.includes('khitan');
                }
                return (themeCat === 'aqiqah' || themeLabel === 'aqiqah' || themeEvent === 'aqiqah')
                    && !(themeCat === 'khitanan' && !themeName.includes('aqiqah'));
            }

            // 8. Keagamaan
            if (cat === 'keagamaan') {
                if (sub.includes('tahlil') || sub.includes('doa bersama')) {
                    return themeSub.includes('tahlil') || themeCat === 'tahlilan';
                }
                if (sub.includes('halal') || sub.includes('silaturahmi')) {
                    return themeSub.includes('halal') || themeCat === 'halalbihalal';
                }
                if (sub.includes('syukur') || sub.includes('rumah')) {
                    return themeSub.includes('syukur') || themeCat === 'syukuran';
                }
                if (sub.includes('safar') || sub.includes('haji') || sub.includes('umrah')) {
                    return themeSub.includes('safar');
                }
                return themeLabel === 'keagamaan' || themeEvent === 'keagamaan' || ['keagamaan', 'halalbihalal', 'syukuran', 'tahlilan'].includes(themeCat);
            }

            if (cat === 'halalbihalal' || cat === 'halal bihalal') {
                return themeCat === 'halalbihalal' || themeSub.includes('halal');
            }
            if (cat === 'tahlilan' || cat === 'tahlil') {
                return themeCat === 'tahlilan' || themeSub.includes('tahlil');
            }
            if (cat === 'syukuran') {
                return themeCat === 'syukuran' || themeSub.includes('syukur');
            }

            return themeCat === cat || themeLabel === cat || themeEvent === cat;
        }

        // Helper untuk mendapatkan kategori & sub-kategori aktif dari formulir
        function getCurrentFormCategory() {
            const radio = document.querySelector('input[name="category"]:checked');
            const cat = radio ? radio.value : 'Pernikahan';
            const sub = document.getElementById('hiddenSubCategoryInput')?.value 
                     || document.getElementById('subCategorySelect')?.value 
                     || '';
            return { category: cat, subCategory: sub };
        }

        // Open Template Selection Modal (Filtered strictly to active category)
        function openTemplateModal() {
            const modal = document.getElementById('templateModal');
            if (!modal) return;

            const { category, subCategory } = getCurrentFormCategory();
            const chapter = categoryChaptersData[category] || { title: category, icon: '🎨' };

            // Update active category badge in modal header
            const badgeEl = document.getElementById('modalActiveCategoryBadge');
            if (badgeEl) {
                let displayTitle = chapter.title || category;
                if (subCategory && subCategory.toLowerCase().includes('khitan')) {
                    displayTitle = 'Khitan & Tasyakuran';
                } else if (subCategory && subCategory.toLowerCase().includes('seminar')) {
                    displayTitle = 'Seminar & Lokakarya';
                }
                badgeEl.textContent = 'Kategori Aktif: ' + displayTitle;
            }
            const iconEl = document.getElementById('modalActiveCategoryIcon');
            if (iconEl && chapter.icon) {
                iconEl.textContent = chapter.icon;
            }

            // Reset search query
            modalSearchQuery = '';
            const searchInput = document.getElementById('modalTemplateSearchInput');
            if (searchInput) searchInput.value = '';
            const clearBtn = document.getElementById('modalTemplateSearchClear');
            if (clearBtn) clearBtn.classList.add('hidden');

            // Reset tier filter to 'semua'
            modalActiveTier = 'semua';
            document.querySelectorAll('.modal-tier-chip').forEach((b, idx) => {
                b.classList.remove('bg-ink', 'text-white', 'shadow-sm');
                if (idx === 0) b.classList.add('bg-ink', 'text-white', 'shadow-sm');
            });

            applyModalFilters();

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Close Template Selection Modal
        function closeTemplateModal() {
            const modal = document.getElementById('templateModal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        // Filter modal by Tier
        function filterModalTier(tier, btn) {
            modalActiveTier = tier;
            document.querySelectorAll('.modal-tier-chip').forEach(b => {
                b.classList.remove('bg-ink', 'text-white', 'shadow-sm');
            });
            if (btn) {
                btn.classList.add('bg-ink', 'text-white', 'shadow-sm');
            } else {
                const firstBtn = document.querySelector('.modal-tier-chip');
                if (firstBtn) firstBtn.classList.add('bg-ink', 'text-white', 'shadow-sm');
            }
            applyModalFilters();
        }

        // Live Search Input Handler
        function onModalSearchChange(val) {
            modalSearchQuery = (val || '').toLowerCase().trim();
            const clearBtn = document.getElementById('modalTemplateSearchClear');
            if (clearBtn) {
                if (modalSearchQuery.length > 0) clearBtn.classList.remove('hidden');
                else clearBtn.classList.add('hidden');
            }
            applyModalFilters();
        }

        function clearModalSearch() {
            const input = document.getElementById('modalTemplateSearchInput');
            if (input) input.value = '';
            modalSearchQuery = '';
            const clearBtn = document.getElementById('modalTemplateSearchClear');
            if (clearBtn) clearBtn.classList.add('hidden');
            applyModalFilters();
        }

        function resetModalFilters() {
            clearModalSearch();
            filterModalTier('semua');
        }

        // Apply category filter, tier filter, and search to cards in modal
        function applyModalFilters() {
            const { category, subCategory } = getCurrentFormCategory();
            const cards = document.querySelectorAll('.modal-template-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const tmplName = card.dataset.name || '';
                const tmplObj = allTemplatesData.find(t => t.name === tmplName);

                // 1. Strict Category Matching: Must match current form category!
                const matchCat = tmplObj ? templateMatchesCategory(tmplObj, category, subCategory) : false;

                // 2. Tier Matching
                const cardTier = card.dataset.tier || '';
                const matchTier = (modalActiveTier === 'semua') || ((card.dataset.tiers || cardTier).split(',').map(t => t.trim()).includes(modalActiveTier));

                // 3. Search Matching
                let matchSearch = true;
                if (modalSearchQuery.length > 0) {
                    const haystack = (
                        (tmplObj?.name || '') + ' ' + 
                        (tmplObj?.desc || '') + ' ' + 
                        (tmplObj?.badge || '') + ' ' + 
                        (tmplObj?.sub_category || '')
                    ).toLowerCase();
                    matchSearch = haystack.includes(modalSearchQuery);
                }

                if (matchCat && matchTier && matchSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            // Update Counter
            const countEl = document.getElementById('modalVisibleCount');
            if (countEl) countEl.textContent = visibleCount;

            // Show empty state if visibleCount is 0
            const emptyState = document.getElementById('modalEmptyState');
            if (emptyState) {
                if (visibleCount === 0) {
                    emptyState.classList.remove('hidden');
                    const desc = document.getElementById('modalEmptyStateDesc');
                    if (desc) {
                        const chapter = categoryChaptersData[category] || { title: category };
                        desc.textContent = `Tidak ditemukan template untuk kategori "${chapter.title || category}" dengan filter yang dipilih.`;
                    }
                } else {
                    emptyState.classList.add('hidden');
                }
            }
        }

        // Select a template (Ensuring category remains consistent and user data is never wiped)
        function selectTemplate(tmplName, autoClose = true, checkCategoryConsistency = true) {
            const tmpl = allTemplatesData.find(t => t.name === tmplName || t.key === tmplName || t.template_key === tmplName);
            if (!tmpl) return;

            currentSelectedTheme = tmpl.name;

            // Update hidden input
            const themeInput = document.getElementById('selectedThemeInput');
            if (themeInput) {
                themeInput.value = tmpl.name;
                themeInput.dispatchEvent(new Event('input', { bubbles: true }));
                themeInput.dispatchEvent(new Event('change', { bubbles: true }));
            }

            // Update Top Selected Theme Banner
            const bannerText = document.getElementById('selectedThemeBannerText');
            if (bannerText) {
                bannerText.textContent = `Tema: ${tmpl.name} • ${tmpl.package_val || tmpl.package || 'Paket ' + tmpl.tier}`;
            }

            // Update Active Template Card in Step 1
            const cardImg = document.getElementById('activeTemplateImg');
            if (cardImg) cardImg.src = tmpl.img;
            const cardBadge = document.getElementById('activeTemplateBadge');
            if (cardBadge) cardBadge.textContent = tmpl.badge;
            const cardPrice = document.getElementById('activeTemplatePrice');
            if (cardPrice) cardPrice.textContent = tmpl.price;
            const cardTitle = document.getElementById('activeTemplateTitle');
            if (cardTitle) cardTitle.textContent = tmpl.name;
            const cardDesc = document.getElementById('activeTemplateDesc');
            if (cardDesc) cardDesc.textContent = tmpl.desc;

            if (typeof renderQuickTemplateStrip === 'function') { renderQuickTemplateStrip(); }

            // Synchronize matching Package Radio button in Step 1
            const pkgRadios = document.querySelectorAll('input[name="selected_package"]');
            pkgRadios.forEach(r => {
                if (r.value.includes(tmpl.tier.charAt(0).toUpperCase() + tmpl.tier.slice(1)) || 
                    (tmpl.tier === 'kustom' && r.value.includes('Kustom'))) {
                    r.checked = true;
                    onPackageSelect(r.value);
                }
            });

            // Update modal cards checkmark badge and selection buttons
            const cards = document.querySelectorAll('.modal-template-card');
            cards.forEach(card => {
                const isSelected = (card.dataset.name === tmpl.name);
                const checkBadge = card.querySelector('.template-check-badge');
                const selectBtn = card.querySelector('.btn-select-tmpl');

                if (isSelected) {
                    card.classList.add('border-brand', 'ring-2', 'ring-brand/30');
                    card.classList.remove('border-ink/10');
                    if (checkBadge) checkBadge.classList.replace('scale-0', 'scale-100');
                    if (selectBtn) {
                        selectBtn.classList.add('bg-brand', 'text-white');
                        selectBtn.classList.remove('bg-sunk/60', 'text-ink2');
                        selectBtn.textContent = '✓ Terpilih';
                    }
                } else {
                    card.classList.remove('border-brand', 'ring-2', 'ring-brand/30');
                    card.classList.add('border-ink/10');
                    if (checkBadge) checkBadge.classList.replace('scale-100', 'scale-0');
                    if (selectBtn) {
                        selectBtn.classList.remove('bg-brand', 'text-white');
                        selectBtn.classList.add('bg-sunk/60', 'text-ink2');
                        selectBtn.textContent = 'Pilih Template';
                    }
                }
            });

            const prevThemeLabel = document.getElementById('prevCurrentThemeLabel');
            if (prevThemeLabel) prevThemeLabel.textContent = 'Tema: ' + tmpl.name;

            // Trigger immediate preview iframe refresh with current form data and force reload for newly selected template
            updateLivePreviewContent(true, true);

            if (autoClose) {
                closeTemplateModal();
                window._hasPendingDraftPrompt = false;
            }

            // Segera simpan ke draf jika bukan sedang dalam inisialisasi awal atau restorasi draf
            if (!window._isInitialLoading && !window._isRestoringDraft && !window._hasPendingDraftPrompt && !window._draftDiscarded && typeof saveDraftToStorage === 'function') {
                saveDraftToStorage();
            }
        }

        // ========================================================
        // CANONICAL TEMPLATE RESOLVER & LIVE PREVIEW CONTROLS
        // ========================================================
        function getCanonicalTemplateKey(themeName) {
            const tmpl = allTemplatesData.find(t => t.name === themeName || t.template_key === themeName || t.key === themeName);
            if (tmpl && tmpl.template_key) {
                return tmpl.template_key;
            }
            const s = (themeName || '').toLowerCase();
            if (s.includes('cheerful') || s.includes('confetti')) return 'cheerful-birthday';
            if (s.includes('golden') || s.includes('milad')) return 'golden-birthday';
            if (s.includes('kids') || s.includes('anak') || s.includes('balon')) return 'kids-birthday';
            if (s.includes('clean') || s.includes('seminar') || s.includes('workshop')) return 'clean-seminar';
            if (s.includes('modern graduate') || s.includes('graduate')) return 'modern-graduate';
            if (s.includes('scholar') || s.includes('valedictorian') || s.includes('ivy')) return 'scholar-luxury';
            if (s.includes('wisuda') || s.includes('sarjana') || s.includes('kelulusan')) return 'wisuda-sarjana';
            if (s.includes('reuni') || s.includes('alumni')) return 'reuni-akbar';
            if (s.includes('floral midnight') || s.includes('midnight navy') || s.includes('floral-midnight') || s.includes('nocturne') || s.includes('komunitas')) return 'floral-midnight-navy';
            if (s.includes('arctic') || s.includes('frost') || s.includes('adrian') || s.includes('glacial')) return 'arctic-frost';
            if (s.includes('cherry blossom') || s.includes('sakura reverie') || s.includes('editorial cherry') || s.includes('valerie')) return 'editorial-cherry-blossom';
            if (s.includes('orange energy') || s.includes('aura soleil') || s.includes('elegan klasik orange')) return 'orange-energy';
            if (s.includes('purple dream') || s.includes('rustic purple') || s.includes('aurellia keisha') || s.includes('lavender')) return 'rustic-purple-dream';
            if (s.includes('rustic') || s.includes('coral') || s.includes('peach') || s.includes('sweet 17')) return 'rustic-coral-peach';
            if (s.includes('corporate') || s.includes('formal') || s.includes('opening')) return 'formal-corporate';
            if (s.includes('batak') || s.includes('ulos') || s.includes('gorga')) return 'batak-heritage';
            if (s.includes('royal tasmiyah') || s.includes('tasmiyah') || s.includes('sultan')) return 'royal-tasmiyah';
            if (s.includes('little prince') || s.includes('prince') || s.includes('nordic')) return 'little-prince';
            // Adat Jawa suite 01–10 (master registry) — resolve before the generic jawa/keraton branch
            const adatJawaNames = {
                'keraton agung': 'jawa-keraton-agung', 'sekar kedhaton': 'jawa-sekar-kedhaton',
                'gunungan emas': 'jawa-gunungan-emas', 'batik parang': 'jawa-batik-parang',
                'gebyok ukir': 'jawa-gebyok-ukir', 'melati kraton': 'jawa-melati-kraton',
                'sogan klasik': 'jawa-sogan-klasik', 'wijaya kusuma': 'jawa-wijaya-kusuma',
                'sekar jagad': 'jawa-sekar-jagad', 'prada ayu': 'jawa-prada-ayu',
                'arctic frost': 'jawa-arctic-frost', 'purple dream': 'jawa-purple-dream',
                'burgundy': 'jawa-burgundy-wine', 'ruby luxe': 'jawa-ruby-luxe',
                'pastel mix': 'jawa-pastel-mix', 'citrus pop': 'jawa-citrus-pop',
                'soft pink': 'jawa-soft-pink', 'midnight navy': 'jawa-midnight-navy',
                'mega mendung': 'sunda-mega-mendung', 'siger wangi': 'sunda-siger-wangi',
                'parahyangan': 'sunda-parahyangan', 'kembang peuteuy': 'sunda-kembang-peuteuy',
                'ratu sunda': 'sunda-ratu-sunda', 'angklung': 'sunda-angklung-kasih',
                'priangan lembut': 'sunda-priangan-lembut', 'sangkuriang': 'sunda-sangkuriang',
                'dayang sumbi': 'sunda-dayang-sumbi', 'citarum': 'sunda-citarum-ayu',
                'bunga kantil': 'sunda-bunga-kantil', 'cireundeu': 'sunda-cireundeu-asih',
                'rumah gadang': 'minang-rumah-gadang', 'gonjong amah': 'minang-gonjong-amah',
                'suntiang permata': 'minang-suntiang-permata', 'songket padang': 'minang-songket-padang',
                'ranah minang': 'minang-ranah-minang', 'bundo kanduang': 'minang-bundo-kanduang',
                'siti nurbaya': 'minang-siti-nurbaya', 'singgalang': 'minang-singgalang',
                'marawa pusako': 'minang-marawa-pusako', 'anak daro': 'minang-anak-daro',
                'tenun ikat': 'nusantara-tenun-ikat', 'ulos hela': 'nusantara-ulos-hela',
                'nusantara raya': 'nusantara-nusantara-raya', 'wastra timur': 'nusantara-wastra-timur',
                'toraja tallu': 'nusantara-toraja-tallu', 'dayak ranying': 'nusantara-dayak-ranying',
                'bunga cengkeh': 'nusantara-bunga-cengkeh', 'sabu raijua': 'nusantara-sabu-raijua',
                'aria': 'minimalis-aria', 'bening': 'minimalis-bening',
                'nadi': 'minimalis-nadi', 'ruang': 'minimalis-ruang', 'kanvas': 'minimalis-kanvas',
                'selaras': 'minimalis-selaras', 'lumen': 'minimalis-lumen', 'sudut': 'minimalis-sudut',
                'grafik': 'minimalis-grafik', 'sunyi': 'minimalis-sunyi', 'kaca': 'minimalis-kaca',
                'aksara': 'minimalis-aksara',
                'monoline': 'minimalis-monoline', 'rona': 'minimalis-rona',
                'rosalind': 'floral-rosalind', 'peony putih': 'floral-peony-putih',
                'taman ayu': 'floral-taman-ayu', 'anggrek bulan': 'floral-anggrek-bulan',
                'bunga kertas': 'floral-bunga-kertas', 'magnolia': 'floral-magnolia',
                'lavender': 'floral-lavender-fields', 'sakura': 'floral-sakura-lembut',
                'daisy pagi': 'floral-daisy-pagi', 'rosewood': 'floral-rosewood',
                'ar-rum': 'islami-ar-rum-21', 'nurul iman': 'islami-nurul-iman',
                'baarakallahu': 'islami-baarakallahu', 'misykah': 'islami-misykah',
                'mihrab': 'islami-mihrab-cinta', 'salam khusyuk': 'islami-salam-khusyuk',
                'zahra': 'islami-zahra-and-ahmad', 'barokah jannah': 'islami-barokah-jannah',
                'dua janji': 'akad-dua-janji', 'sakral': 'akad-sakral-and-syahdu',
                'satu hari dua acara': 'akad-satu-hari-dua-acara', 'khitbah': 'akad-khitbah',
                'akad dan resepsi': 'akad-akad-and-resepsi', 'maison': 'internasional-maison',
                'editorial vows': 'internasional-editorial-vows', 'nusantara fusion': 'internasional-nusantara-fusion',
                'grand affair': 'internasional-the-grand-affair', 'bilingual bliss': 'internasional-bilingual-bliss'
            };
            for (const [needle, key] of Object.entries(adatJawaNames)) { if (s.includes(needle)) return key; }
            if (s.includes('jawa') || s.includes('keraton')) {
                const adatJawaPalettes = {
                    'ocean blue': 'jawa-keraton-agung', 'clean white': 'jawa-sekar-kedhaton',
                    'dusty rose': 'jawa-gunungan-emas', 'sage green': 'jawa-batik-parang',
                    'rose gold': 'jawa-gebyok-ukir', 'blueberry': 'jawa-melati-kraton',
                    'yellow sunshine': 'jawa-sogan-klasik', 'plum velvet': 'jawa-wijaya-kusuma',
                    'monochrome': 'jawa-sekar-jagad', 'coral': 'jawa-prada-ayu',
                    'arctic frost': 'jawa-arctic-frost', 'purple dream': 'jawa-purple-dream',
                    'burgundy': 'jawa-burgundy-wine', 'ruby': 'jawa-ruby-luxe',
                    'pastel mix': 'jawa-pastel-mix', 'citrus': 'jawa-citrus-pop',
                    'soft pink': 'jawa-soft-pink', 'midnight navy': 'jawa-midnight-navy'
                };
                for (const [needle, key] of Object.entries(adatJawaPalettes)) { if (s.includes(needle)) return key; }
            }
            if (s.includes('nusantara') || s.includes('tenun') || s.includes('ulos') || s.includes('toraja') || s.includes('dayak') || s.includes('wastra') || s.includes('sabu') || s.includes('cengkeh')) {
                const nuPalettes = { 'dusty rose': 'nusantara-tenun-ikat', 'sage green': 'nusantara-ulos-hela', 'rose gold': 'nusantara-nusantara-raya', 'blueberry': 'nusantara-wastra-timur', 'yellow sunshine': 'nusantara-toraja-tallu', 'plum velvet': 'nusantara-dayak-ranying', 'monochrome': 'nusantara-bunga-cengkeh', 'coral': 'nusantara-sabu-raijua' };
                for (const [needle, key] of Object.entries(nuPalettes)) { if (s.includes(needle)) return key; }
                return 'nusantara-tenun-ikat';
            }
            if (s.includes('islami') && !s.includes('floral')) {
                const isPal = { 'burgundy': 'islami-ar-rum-21', 'ruby': 'islami-nurul-iman', 'pastel mix': 'islami-baarakallahu', 'citrus': 'islami-misykah', 'soft pink': 'islami-mihrab-cinta', 'midnight navy': 'islami-salam-khusyuk', 'cyber neon': 'islami-zahra-and-ahmad', 'bold red': 'islami-barokah-jannah' };
                for (const [needle, key] of Object.entries(isPal)) { if (s.includes(needle)) return key; }
                return 'islami-ar-rum-21';
            }
            if (s.includes('akad') || s.includes('resepsi')) {
                const akPal = { 'rose gold': 'akad-dua-janji', 'blueberry': 'akad-sakral-and-syahdu', 'yellow sunshine': 'akad-satu-hari-dua-acara', 'plum velvet': 'akad-khitbah', 'monochrome': 'akad-akad-and-resepsi' };
                for (const [needle, key] of Object.entries(akPal)) { if (s.includes(needle)) return key; }
                return 'akad-dua-janji';
            }
            if (s.includes('internasional') || s.includes('bilingual')) {
                const inPal = { 'earth tone': 'internasional-maison', 'lavender': 'internasional-editorial-vows', 'chocolate': 'internasional-nusantara-fusion', 'orange': 'internasional-the-grand-affair', 'cherry blossom': 'internasional-bilingual-bliss' };
                for (const [needle, key] of Object.entries(inPal)) { if (s.includes(needle)) return key; }
                return 'internasional-maison';
            }
            if (s.includes('floral') || s.includes('pastel floral')) {
                const flPal = { 'clean white': 'floral-rosalind', 'dusty rose': 'floral-peony-putih', 'sage green': 'floral-taman-ayu', 'rose gold': 'floral-anggrek-bulan', 'blueberry': 'floral-bunga-kertas', 'yellow sunshine': 'floral-magnolia', 'plum velvet': 'floral-lavender-fields', 'monochrome': 'floral-sakura-lembut' };
                for (const [needle, key] of Object.entries(flPal)) { if (s.includes(needle)) return key; }
                return 'floral-rosalind';
            }
            if (s.includes('minimalis') || s.includes('korporat') || s.includes('rustic')) {
                const moPal = { 'citrus': 'minimalis-aria', 'soft pink': 'minimalis-bening', 'midnight navy': 'minimalis-nadi', 'cyber neon': 'minimalis-ruang', 'bold red': 'minimalis-kanvas', 'mint': 'minimalis-selaras', 'ocean blue': 'minimalis-lumen', 'clean white': 'minimalis-sudut', 'dusty rose': 'minimalis-grafik', 'sage green': 'minimalis-sunyi', 'rose gold': 'minimalis-kaca', 'blueberry': 'minimalis-aksara', 'yellow sunshine': 'minimalis-monoline', 'plum velvet': 'minimalis-rona' };
                for (const [needle, key] of Object.entries(moPal)) { if (s.includes(needle)) return key; }
                return 'minimalis-aria';
            }
            if (s.includes('minang') || s.includes('padang') || s.includes('gonjong')) {
                const minangPalettes = { 'burgundy': 'minang-rumah-gadang', 'ruby': 'minang-gonjong-amah', 'pastel mix': 'minang-suntiang-permata', 'citrus': 'minang-songket-padang', 'soft pink': 'minang-ranah-minang', 'midnight navy': 'minang-bundo-kanduang', 'cyber neon': 'minang-siti-nurbaya', 'bold red': 'minang-singgalang', 'mint': 'minang-marawa-pusako', 'ocean blue': 'minang-anak-daro' };
                for (const [needle, key] of Object.entries(minangPalettes)) { if (s.includes(needle)) return key; }
                return 'minang-rumah-gadang';
            }
            if (s.includes('sunda')) {
                const sundaPalettes = { 'sage green': 'sunda-mega-mendung', 'sage': 'sunda-mega-mendung', 'rose gold': 'sunda-siger-wangi', 'rose': 'sunda-siger-wangi', 'blueberry': 'sunda-parahyangan', 'yellow sunshine': 'sunda-kembang-peuteuy', 'plum velvet': 'sunda-ratu-sunda', 'monochrome': 'sunda-angklung-kasih', 'coral': 'sunda-priangan-lembut', 'arctic frost': 'sunda-sangkuriang', 'purple dream': 'sunda-dayang-sumbi', 'burgundy': 'sunda-citarum-ayu', 'ruby': 'sunda-bunga-kantil', 'pastel mix': 'sunda-cireundeu-asih' };
                for (const [needle, key] of Object.entries(sundaPalettes)) { if (s.includes(needle)) return key; }
                return 'sunda-mega-mendung';
            }
            if (s.includes('javanese') || s.includes('keraton') || s.includes('jawa') || (s.includes('royal') && !s.includes('tasmiyah')) || s.includes('adat')) return 'javanese-royal';
            if (s.includes('chibi') || s.includes('oriental') || s.includes('chinese')) return 'chibi-red';
            if (s.includes('wildflower') || s.includes('rose') || s.includes('pink')) return 'wildflower-pink';
            if (s.includes('pawiwahan') || s.includes('geometris') || s.includes('botanical') || s.includes('emerald') || s.includes('arya') || s.includes('rania')) return 'botanical-emerald';
            if (s.includes('sahaja') || s.includes('khitan-sahaja')) return 'walimatul-khitan-sahaja';
            if (s.includes('walimatul') || s.includes('khitan') || s.includes('sunat')) return 'walimatul-khitan';
            if (s.includes('green mosque') || s.includes('mosque') || s.includes('syiar')) return 'green-mosque';
            if (s.includes('walimatus safar') || s.includes('safar') || s.includes('haji') || s.includes('umrah')) return 'walimatus-safar';
            if (s.includes('halal') || s.includes('silaturahmi') || s.includes('ketupat')) return 'halal-bihalal';
            if (s.includes('syukuran-rumah') || s.includes('rumah baru') || s.includes('kediaman') || s.includes('tasyakuran rumah')) return 'syukuran-rumah';
            if (s.includes('tahlil') || s.includes('doa bersama') || s.includes('haul')) return 'tahlilan-khusyuk';
            if (s.includes('birthday') || s.includes('ultah') || s.includes('ulang')) return 'golden-birthday';
            if (s.includes('baby') || s.includes('pastel') || s.includes('aqiqah')) return 'baby-aqiqah';
            if (s.includes('snowfall') || s.includes('snow')) return 'snowfall-white';
            if (s.includes('minimalist') || s.includes('floral') || s.includes('editorial') || s.includes('basic')) return 'minimalist-floral';

            // Check selected category for non-wedding events
            const selectedCatVal = (document.querySelector('input[name="category"]:checked')?.value || 'Pernikahan').toLowerCase();
            if (selectedCatVal.includes('wisuda')) return 'modern-graduate';
            if (selectedCatVal.includes('khitan')) return 'walimatul-khitan';
            if (selectedCatVal.includes('keagamaan')) return 'tahlilan-khusyuk';
            if (selectedCatVal.includes('ulang') || selectedCatVal.includes('ultah') || selectedCatVal.includes('birthday')) return 'cheerful-birthday';
            if (selectedCatVal.includes('aqiqah')) return 'baby-aqiqah';
            if (selectedCatVal.includes('formal') || selectedCatVal.includes('bisnis') || selectedCatVal.includes('seminar')) return 'clean-seminar';

            return 'chibi-red';
        }

        let previewDebounceTimer = null;
        // Diubah saat draf dibuang agar URL iframe pasti baru, bukan DOM preview lama.
        let previewResetNonce = null;

        // Build URLSearchParams from current builder form state
        function getLivePreviewParams() {
            const params = new URLSearchParams();
            params.set('preview', '1');
            if (window._previewMediaEnabled) params.set('preview_media', '1');
            if (previewResetNonce) params.set('_preview_reset', previewResetNonce);

            const selectedCatVal = document.querySelector('input[name="category"]:checked')?.value || 'Pernikahan';
            const subCatVal = document.getElementById('hiddenSubCategoryInput')?.value || '';
            const headingVal = document.getElementById('eventHeadingInput')?.value || '';
            const weddingDateVal = document.querySelector('input[name="wedding_date"]')?.value || '';
            const quoteVal = document.getElementById('quoteInput')?.value || '';

            const groomNick = document.getElementById('groomNameInput')?.value || '';
            const groomFull = document.getElementById('groomFullNameInput')?.value || '';
            const groomOrder = document.getElementById('groomBirthOrderInput')?.value || '';
            const groomFather = document.querySelector('input[name="groom_father"]')?.value || '';
            const groomMother = document.querySelector('input[name="groom_mother"]')?.value || '';
            const groomCity = document.querySelector('input[name="groom_city"]')?.value || '';

            const brideNick = document.getElementById('brideNameInput')?.value || '';
            const brideFull = document.getElementById('brideFullNameInput')?.value || '';
            const brideOrder = document.getElementById('brideBirthOrderInput')?.value || '';
            const brideFather = document.querySelector('input[name="bride_father"]')?.value || '';
            const brideMother = document.querySelector('input[name="bride_mother"]')?.value || '';
            const brideCity = document.querySelector('input[name="bride_city"]')?.value || '';
            const cpPhone1 = document.querySelector('input[name="cp_phone_1"]')?.value || '';
            const cpPhone2 = document.querySelector('input[name="cp_phone_2"]')?.value || '';

            // Collect all events from dynamic event cards
            const events = [];
            const container = document.getElementById('eventsListContainer');
            if (container) {
                container.querySelectorAll('.event-card-item').forEach((card, idx) => {
                    const title = card.querySelector('.event-title-input')?.value || '';
                    const date = card.querySelector('.event-date-input')?.value || '';
                    const start = card.querySelector('.event-start-input')?.value || '';
                    const end = card.querySelector('.event-end-input')?.value || '';
                    const venue = card.querySelector('.event-venue-input')?.value || '';
                    const address = card.querySelector('.event-address-input')?.value || '';
                    const maps = card.querySelector('.event-maps-input')?.value || '';
                    const dresscode = card.querySelector('.event-dresscode-input')?.value || '';
                    const dressColors = Array.from(card.querySelectorAll('.event-dresscode-color'))
                        .map((el) => el.value).filter(Boolean).join(',');

                    // Kartu acara ikut tampil bila ADA isian apa pun (bukan hanya nama/tempat),
                    // supaya acara kedua tidak "hilang" hanya karena satu kolom belum diisi.
                    const filled = [title, date, start, end, venue, address, maps, dresscode].some((value) => String(value).trim() !== '');
                    if (filled) {
                        events.push({
                            title: title || `Acara ${idx + 1}`,
                            date: date || weddingDateVal,
                            start_time: start,
                            end_time: end,
                            venue_name: venue,
                            address: address,
                            maps_url: maps,
                            dresscode: dresscode,
                            dresscode_colors: dressColors,
                            sort_order: idx + 1
                        });
                    }
                });
            }

            const bankName1 = document.querySelector('[name="bank_name_1"]')?.value || '';
            const bankAcc1 = document.querySelector('[name="bank_account_1"]')?.value || '';
            const bankHolder1 = document.querySelector('[name="bank_holder_1"]')?.value || '';

            const bankName2 = document.querySelector('[name="bank_name_2"]')?.value || '';
            const bankAcc2 = document.querySelector('[name="bank_account_2"]')?.value || '';
            const bankHolder2 = document.querySelector('[name="bank_holder_2"]')?.value || '';

            const giftAddress = document.querySelector('[name="gift_address"]')?.value || '';

            if (selectedCatVal) params.set('category', selectedCatVal);
            if (subCatVal) params.set('sub_category', subCatVal);
            if (headingVal) params.set('event_heading', headingVal);
            const primaryDate = (events.length > 0 && events[0].date) ? events[0].date : weddingDateVal;
            if (primaryDate) {
                params.set('wedding_date', primaryDate);
            }
            if (quoteVal) params.set('quote', quoteVal);

            if (events.length > 0 && events[0].start_time) {
                params.set('wedding_time', events[0].start_time);
            }
            if (events.length > 0 && events[0].venue_name) {
                params.set('venue_name', events[0].venue_name);
            }

            if (groomNick) params.set('groom_name', groomNick);
            if (groomFull) params.set('groom_fullname', groomFull);
            if (groomOrder) params.set('groom_birth_order', groomOrder);
            if (groomFather) params.set('groom_father', groomFather);
            if (groomMother) params.set('groom_mother', groomMother);
            if (groomCity) params.set('groom_city', groomCity);

            if (brideNick) params.set('bride_name', brideNick);
            if (brideFull) params.set('bride_fullname', brideFull);
            if (brideOrder) params.set('bride_birth_order', brideOrder);
            if (brideFather) params.set('bride_father', brideFather);
            if (brideMother) params.set('bride_mother', brideMother);
            if (brideCity) params.set('bride_city', brideCity);
            if (cpPhone1) params.set('cp_phone_1', cpPhone1);
            if (cpPhone2) params.set('cp_phone_2', cpPhone2);

            if (events.length > 0) {
                params.set('events_json', JSON.stringify(events));

                // Legacy parameters sync for backward compatibility
                params.set('event_1_title', events[0].title);
                if (events[0].date) params.set('event_1_date', events[0].date);
                if (events[0].start_time) params.set('event_1_start_time', events[0].start_time);
                if (events[0].end_time) params.set('event_1_end_time', events[0].end_time);
                if (events[0].venue_name) {
                    params.set('event_1_venue', events[0].venue_name);
                    params.set('venue_name', events[0].venue_name);
                }
                if (events[0].address) {
                    params.set('event_1_address', events[0].address);
                    params.set('venue_address', events[0].address);
                }
                if (events[0].maps_url) {
                    params.set('event_1_maps_url', events[0].maps_url);
                    params.set('maps_url', events[0].maps_url);
                    params.set('google_maps_url', events[0].maps_url);
                }

                if (events.length > 1) {
                    params.set('event_2_title', events[1].title);
                    if (events[1].date) params.set('event_2_date', events[1].date);
                    if (events[1].start_time) params.set('event_2_start_time', events[1].start_time);
                    if (events[1].end_time) params.set('event_2_end_time', events[1].end_time);
                    if (events[1].venue_name) params.set('event_2_venue', events[1].venue_name);
                    if (events[1].address) params.set('event_2_address', events[1].address);
                    if (events[1].maps_url) params.set('event_2_maps_url', events[1].maps_url);
                }

                if (events[0].dresscode) {
                    params.set('dresscode', events[0].dresscode);
                    params.set('event_1_dresscode', events[0].dresscode);
                }
                if (events[0].dresscode_colors) {
                    params.set('dresscode_colors', events[0].dresscode_colors);
                    params.set('event_1_dresscode_colors', events[0].dresscode_colors);
                }
                events.forEach((ev, evIndex) => {
                    if (ev.dresscode) params.set('event_' + (evIndex + 1) + '_dresscode', ev.dresscode);
                    if (ev.dresscode_colors) params.set('event_' + (evIndex + 1) + '_dresscode_colors', ev.dresscode_colors);
                });
            }

            if (bankName1) {
                params.set('bank_name_1', bankName1);
                params.set('bank_name', bankName1);
            }
            if (bankAcc1) {
                params.set('bank_account_1', bankAcc1);
                params.set('account_number', bankAcc1);
            }
            if (bankHolder1) {
                params.set('bank_holder_1', bankHolder1);
                params.set('account_name', bankHolder1);
            }

            if (bankName2) {
                params.set('bank_name_2', bankName2);
            }
            if (bankAcc2) {
                params.set('bank_account_2', bankAcc2);
            }
            if (bankHolder2) {
                params.set('bank_holder_2', bankHolder2);
            }

            if (giftAddress) params.set('gift_address', giftAddress);

            const checkedMusic = document.querySelector('input[name="music_url"]:checked')?.value || document.getElementById('musicUrlSelect')?.value || '';
            if (checkedMusic) params.set('music_url', checkedMusic);
            const audioStart = document.getElementById('audioStartInput')?.value;
            if (audioStart) params.set('audio_start', audioStart);

            // Direct sync for dresscodes (Event 1 & Event 2)
            const ev1Dress = document.getElementById('event1Dresscode')?.value?.trim();
            const ev2Dress = document.getElementById('event2Dresscode')?.value?.trim();
            if (ev1Dress) {
                params.set('dresscode', ev1Dress);
                params.set('event_1_dresscode', ev1Dress);
            }
            if (ev2Dress) {
                params.set('event_2_dresscode', ev2Dress);
            }

            // Tier & Kustom serialization (never hardcode eksklusif!)
            const activeTier = (window.state && window.state.tier) ? window.state.tier : (typeof selectedTier === 'function' ? selectedTier() : 'basic');
            if (activeTier) {
                params.set('tier', activeTier);
            }

            if (activeTier === 'kustom') {
                const kCfg = typeof collectKustomConfig === 'function' ? collectKustomConfig() : {};
                Object.entries(kCfg).forEach(([k, v]) => {
                    if (v !== '' && v !== null && v !== undefined) {
                        params.set(k, v);
                    }
                });
            }

            if (previewGuestTestName) {
                params.set('to', previewGuestTestName);
            }

            return params;
        }

        let previewGuestTestName = '';
        function onPreviewGuestNameChange(val) {
            previewGuestTestName = val ? val.trim() : '';
            try {
                localStorage.setItem('dkarsa_preview_guest_name', previewGuestTestName);
            } catch(e) {}

            // Instant postMessage to preview iframe for immediate live response
            const iframe = document.getElementById('builderLivePreviewIframe');
            if (iframe && iframe.contentWindow) {
                const targetVal = previewGuestTestName || 'Bapak / Ibu / Saudara/i';
                iframe.contentWindow.postMessage({
                    type: 'UPDATE_PREVIEW_FIELD',
                    field: 'guest_name',
                    value: targetVal
                }, '*');
                iframe.contentWindow.postMessage({
                    type: 'UPDATE_PREVIEW_FIELD',
                    field: 'to',
                    value: targetVal
                }, '*');
            }
            updateLivePreviewContent(false, false);
        }

        let currentLoadedTemplateKey = null;
        let currentLoadedPreviewUrl = null;

        function updateLivePreviewContent(immediate = false, forceReload = false) {
            if (previewDebounceTimer) {
                clearTimeout(previewDebounceTimer);
            }

            const executeUpdate = () => {
                const canonicalKey = getCanonicalTemplateKey(currentSelectedTheme);
                const params = getLivePreviewParams();
                const targetUrl = `/demo/${canonicalKey}?${params.toString()}`;

                const iframe = document.getElementById('builderLivePreviewIframe');
                if (iframe) {
                    let currentKey = currentLoadedTemplateKey;
                    if (!currentKey) {
                        try {
                            const curSrc = iframe.getAttribute('src') || iframe.src || '';
                            const match = curSrc.match(/\/demo\/([^\/\?#]+)/);
                            if (match) currentKey = match[1];
                        } catch(e) {}
                    }

                    // Only reload iframe when explicitly forced, when template changed, or if iframe has no src
                    // Data form diterapkan server-side melalui query preview. Karena itu
                    // perubahan data harus me-reload iframe meskipun tema tetap sama.
                    const needsReload = forceReload || (currentKey !== canonicalKey) || (currentLoadedPreviewUrl !== targetUrl) || !iframe.src;
                    if (needsReload) {
                        currentLoadedTemplateKey = canonicalKey;
                        currentLoadedPreviewUrl = targetUrl;
                        iframe.src = targetUrl;
                    }
                }

                const btnFs = document.getElementById('btnBuilderFullscreenDemo');
                if (btnFs) {
                    btnFs.href = targetUrl;
                }

                const label = document.getElementById('prevCurrentThemeLabel');
                if (label) {
                    label.textContent = 'Tema: ' + currentSelectedTheme;
                }
            };

            if (immediate) {
                executeUpdate();
            } else {
                previewDebounceTimer = setTimeout(executeUpdate, 350);
            }
        }

        let isCleanDemoMode = false;

        // Preview a specific template from within the modal (clean authentic demo)
        function previewSpecificTemplate(tmplName) {
            const tmpl = allTemplatesData.find(t => t.name === tmplName);
            const key = tmpl ? (tmpl.template_key || getCanonicalTemplateKey(tmpl.name)) : getCanonicalTemplateKey(tmplName);
            openPreviewModal(true, tmpl ? tmpl.name : tmplName, key);
        }

        // Open Template Modal from Preview
        function openTemplateModalFromPreview() {
            closePreviewModal();
            openTemplateModal();
        }

        // Open Live Preview Modal
        function openPreviewModal(cleanDemo = false, customThemeName = null, customKey = null) {
            isCleanDemoMode = !!cleanDemo;
            const themeToUse = customThemeName || currentSelectedTheme;
            const canonicalKey = customKey || getCanonicalTemplateKey(themeToUse);

            // Enforce consistent proportional smartphone container
            setPreviewDevice(currentPreviewDeviceWidth || 360);

            // 1. Immediately display the modal element
            const modal = document.getElementById('livePreviewModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            const iframe = document.getElementById('builderLivePreviewIframe');
            const label = document.getElementById('prevCurrentThemeLabel');
            const btnFs = document.getElementById('btnBuilderFullscreenDemo');
            const btnUseThis = document.getElementById('btnUseTemplateFromPreview');

            if (cleanDemo) {
                const targetUrl = `/demo/${canonicalKey}`;
                currentLoadedTemplateKey = canonicalKey;
                currentLoadedPreviewUrl = targetUrl;
                if (iframe && iframe.getAttribute('src') !== targetUrl) {
                    iframe.src = targetUrl;
                }
                if (btnFs) btnFs.href = targetUrl;
                if (label) label.textContent = 'Tema: ' + themeToUse + ' (Bawaan Default Template)';
                if (btnUseThis) {
                    btnUseThis.classList.remove('hidden');
                    btnUseThis.onclick = function() {
                        selectTemplate(themeToUse, true);
                        closePreviewModal();
                    };
                }
            } else {
                try {
                    updateLivePreviewContent(true, false);
                } catch(e) {
                    console.error('Error updating live preview content:', e);
                }
                if (btnUseThis) btnUseThis.classList.add('hidden');
                try {
                    if (typeof sendLatestPreviewDataToIframe === 'function') {
                        setTimeout(sendLatestPreviewDataToIframe, 120);
                    }
                } catch(e) {
                    console.error('Error dispatching preview data to iframe:', e);
                }
            }
        }

        // Close Live Preview Modal
        function closePreviewModal() {
            isCleanDemoMode = false;
            const modal = document.getElementById('livePreviewModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        // Reset all builder form inputs, uploaded photos, and preview to template defaults
        function resetFormToTemplateDefaults() {
            if (!confirm('Kembalikan semua isian formulir dan foto ke data bawaan default template?')) return;

            // 1. Purge all preview keys from sessionStorage and localStorage
            ['groom_photo', 'bride_photo', 'cover_photo', 'gallery_photos', 'groom_father', 'groom_mother', 'bride_father', 'bride_mother'].forEach(k => {
                sessionStorage.removeItem('dkarsa_preview_' + k);
                localStorage.removeItem('dkarsa_preview_' + k);
            });

            // 2. Clear photo file inputs and base64 fields
            ['groom', 'bride', 'cover'].forEach(type => {
                const fileInput = document.getElementById(type + 'PhotoInput');
                if (fileInput) fileInput.value = '';
                const base64Input = document.getElementById(type + 'PhotoBase64');
                if (base64Input) base64Input.value = '';
            });
            confirmResetGallery(false);

            // 3. Reset thumbnails to default template photos
            const tmpl = allTemplatesData.find(t => t.name === currentSelectedTheme) || allTemplatesData[0];
            const defaultCover = tmpl?.default_cover || tmpl?.img || 'https://images.unsplash.com/photo-1519741497674-611481863552?w=400';
            const defaultGroom = 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200';
            const defaultBride = 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200';

            const groomImg = document.getElementById('groomPreviewImg');
            if (groomImg) groomImg.src = defaultGroom;
            const brideImg = document.getElementById('bridePreviewImg');
            if (brideImg) brideImg.src = defaultBride;
            const coverImg = document.getElementById('coverPreviewImg');
            if (coverImg) coverImg.src = defaultCover;

            // 4. Clear text inputs
            ['groomNameInput', 'groomFullNameInput', 'groomBirthOrderInput', 'groomFatherInput', 'groomMotherInput', 'groomCityInput',
             'brideNameInput', 'brideFullNameInput', 'brideBirthOrderInput', 'brideFatherInput', 'brideMotherInput', 'brideCityInput',
             'eventHeadingInput', 'quoteInput', 'slugInput'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.value = '';
                    delete el.dataset.manualEdited;
                }
            });
            const dateInput = document.querySelector('input[name="wedding_date"]');
            if (dateInput) dateInput.value = '';
            syncWeddingDateToEvents();

            const guestTestInp = document.getElementById('previewGuestNameTestInput');
            if (guestTestInp) guestTestInp.value = '';
            previewGuestTestName = '';

            // 5. Update live preview iframe to clean default
            updateLivePreviewContent(true, true);
        }

        // Device toggle inside Preview Modal (360px vs 390px)
        let currentPreviewDeviceWidth = 360;
        function setPreviewDevice(width) {
            currentPreviewDeviceWidth = width;
            const chassis = document.getElementById('phoneChassis');
            const guestBar = document.getElementById('previewGuestBar');
            const btnMob = document.getElementById('btnDeviceMobile');
            const btnWide = document.getElementById('btnDeviceWide');

            if (chassis) {
                chassis.style.maxWidth = width + 'px';
            }
            if (guestBar) {
                guestBar.style.maxWidth = width + 'px';
            }
            if (width === 360) {
                btnMob?.classList.add('bg-brand', 'text-white');
                btnMob?.classList.remove('text-white/70');
                btnWide?.classList.remove('bg-brand', 'text-white');
                btnWide?.classList.add('text-white/70');
            } else {
                btnWide?.classList.add('bg-brand', 'text-white');
                btnWide?.classList.remove('text-white/70');
                btnMob?.classList.remove('bg-brand', 'text-white');
                btnMob?.classList.add('text-white/70');
            }
        }

        // Helper: format parent honorifics
        function formatParentsHelper(father, mother) {
            father = (father || '').trim();
            mother = (mother || '').trim();
            if (!father && !mother) return '';
            const fPref = father ? (father.match(/^(bpk|bapak|ayah|alm|almarhum|dr|drs|ir|prof|h\.)/i) ? father : 'Bpk. ' + father) : '';
            const mPref = mother ? (mother.match(/^(ibu|bunda|mama|umi|almh|almarhumah|dra|dr|ir|prof|hj\.)/i) ? mother : 'Ibu ' + mother) : '';
            if (fPref && mPref) return fPref + ' & ' + mPref;
            return fPref || mPref;
        }

        // Live sync parent names to preview iframe
        function syncParentsToPreview() {
            if (isCleanDemoMode) return;

            const gf = document.querySelector('input[name="groom_father"]')?.value?.trim() || '';
            const gm = document.querySelector('input[name="groom_mother"]')?.value?.trim() || '';
            const bf = document.querySelector('input[name="bride_father"]')?.value?.trim() || '';
            const bm = document.querySelector('input[name="bride_mother"]')?.value?.trim() || '';

            const gp = formatParentsHelper(gf, gm);
            const bp = formatParentsHelper(bf, bm);

            const iframe = document.getElementById('builderLivePreviewIframe');
            if (iframe && iframe.contentWindow) {
                try {
                    iframe.contentWindow.postMessage({
                        type: 'UPDATE_PREVIEW_PARENTS',
                        groomParents: gp,
                        brideParents: bp,
                        formatted: gp || bp,
                        resetDefault: (!gp && !bp)
                    }, '*');
                } catch(e) {}
            }
        }

        // Top-level function: send all latest photos, gallery, events, parents to preview iframe
        function sendLatestPreviewDataToIframe() {
            if (isCleanDemoMode) return;
            const iframe = document.getElementById('builderLivePreviewIframe');
            if (!iframe || !iframe.contentWindow) return;

            try {
                // Satu paket media: cover + mempelai + galeri, supaya tidak ada foto yang tertinggal.
                pushPreviewMedia(iframe);

                if (window._previewMediaEnabled) {
                    const groomBase64 = document.getElementById('groomPhotoBase64')?.value || localStorage.getItem('dkarsa_preview_groom_photo') || sessionStorage.getItem('dkarsa_preview_groom_photo');
                    if (groomBase64) {
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_PHOTO', target: 'groom', photoUrl: groomBase64, dataUrl: groomBase64 }, '*');
                    }
                    const brideBase64 = document.getElementById('bridePhotoBase64')?.value || localStorage.getItem('dkarsa_preview_bride_photo') || sessionStorage.getItem('dkarsa_preview_bride_photo');
                    if (brideBase64) {
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_PHOTO', target: 'bride', photoUrl: brideBase64, dataUrl: brideBase64 }, '*');
                    }
                    const coverBase64 = document.getElementById('coverPhotoBase64')?.value || localStorage.getItem('dkarsa_preview_cover_photo') || sessionStorage.getItem('dkarsa_preview_cover_photo');
                    if (coverBase64) {
                        iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_PHOTO', target: 'cover', photoUrl: coverBase64, dataUrl: coverBase64 }, '*');
                    }
                    let galleryBase64 = document.getElementById('galleryPhotosBase64')?.value;
                    if (!galleryBase64) {
                        galleryBase64 = localStorage.getItem('dkarsa_preview_gallery_photos') || sessionStorage.getItem('dkarsa_preview_gallery_photos');
                    }
                    if (galleryBase64) {
                        try {
                            const parsedGal = typeof galleryBase64 === 'string' ? JSON.parse(galleryBase64) : galleryBase64;
                            if (Array.isArray(parsedGal) && parsedGal.length > 0) {
                                iframe.contentWindow.postMessage({ type: 'UPDATE_PREVIEW_GALLERY', images: parsedGal, photos: parsedGal }, '*');
                            }
                        } catch(e) {}
                    }
                }
            } catch(e) {}

            try {
                if (typeof syncEventsToFormAndPreview === 'function') syncEventsToFormAndPreview();
                if (typeof syncParentsToPreview === 'function') syncParentsToPreview();

                const subCatVal = document.getElementById('hiddenSubCategoryInput')?.value || '';
                if (subCatVal) {
                    iframe.contentWindow.postMessage({
                        type: 'UPDATE_PREVIEW_FIELD',
                        field: 'sub_category',
                        value: subCatVal
                    }, '*');
                }

                const weddingDateVal = document.getElementById('weddingDateInput')?.value || '';
                if (weddingDateVal) {
                    iframe.contentWindow.postMessage({
                        type: 'UPDATE_PREVIEW_FIELD',
                        field: 'wedding_date',
                        value: weddingDateVal
                    }, '*');
                    iframe.contentWindow.postMessage({
                        type: 'UPDATE_PREVIEW_DATE',
                        date: weddingDateVal,
                        wedding_date: weddingDateVal
                    }, '*');
                }

                const effectiveGuestVal = previewGuestTestName || localStorage.getItem('dkarsa_preview_guest_name') || 'Bapak / Ibu / Saudara/i';
                iframe.contentWindow.postMessage({
                    type: 'UPDATE_PREVIEW_FIELD',
                    field: 'guest_name',
                    value: effectiveGuestVal
                }, '*');
                iframe.contentWindow.postMessage({
                    type: 'UPDATE_PREVIEW_FIELD',
                    field: 'to',
                    value: effectiveGuestVal
                }, '*');
            } catch(e) {}
        }

        // Close preview or template modal on Escape key
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const liveModal = document.getElementById('livePreviewModal');
                if (liveModal && liveModal.style.display !== 'none' && !liveModal.classList.contains('hidden')) {
                    closePreviewModal();
                    return;
                }
                const tmplModal = document.getElementById('templateModal');
                if (tmplModal && tmplModal.style.display !== 'none' && !tmplModal.classList.contains('hidden')) {
                    closeTemplateModal();
                    return;
                }
            }
        });

        /* ========================================================
           FITUR AUTO-SAVE DRAFT (LOCALSTORAGE)
        ======================================================== */
        const DRAFT_STORAGE_KEY = 'dkarsa_builder_draft_v1';
        let autoSaveDebounceTimer = null;

        function showBuilderToast(message, icon = '✨', duration = 3500) {
            const toast = document.getElementById('dkarsaToastNotification');
            const toastMsg = document.getElementById('toastMessage');
            const toastIco = document.getElementById('toastIcon');
            if (!toast || !toastMsg) return;
            toastMsg.textContent = message;
            if (toastIco) toastIco.textContent = icon;
            toast.classList.remove('-translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
            clearTimeout(window._toastTimeout);
            window._toastTimeout = setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
                toast.classList.add('-translate-y-24', 'opacity-0', 'pointer-events-none');
            }, duration);
        }

        function formatDraftTimeAgo(timestamp) {
            if (!timestamp) return 'baru saja';
            const diffMs = Date.now() - timestamp;
            const diffSec = Math.floor(diffMs / 1000);
            const diffMin = Math.floor(diffSec / 60);
            const diffHour = Math.floor(diffMin / 60);
            const diffDay = Math.floor(diffHour / 24);

            if (diffSec < 60) return 'baru saja';
            if (diffMin < 60) return `${diffMin} menit yang lalu`;
            if (diffHour < 24) return `${diffHour} jam yang lalu`;
            if (diffDay === 1) return 'kemarin';
            return `${diffDay} hari yang lalu`;
        }

        function checkAndPromptSavedDraft() {
            try {
                const rawDraft = localStorage.getItem(DRAFT_STORAGE_KEY);
                if (!rawDraft) return;
                const draft = JSON.parse(rawDraft);
                if (!draft) return;

                const f = draft.fields || {};
                const hasTextData = !!(
                    (f.groom_name && f.groom_name.trim().length > 0) ||
                    (f.bride_name && f.bride_name.trim().length > 0) ||
                    (f.customer_name && f.customer_name.trim().length > 0) ||
                    (f.venue_name && f.venue_name.trim().length > 0) ||
                    (f.quote && f.quote.trim().length > 0) ||
                    (f.wedding_date && f.wedding_date.trim().length > 0)
                );
                const hasCustomChoice = !!(
                    (draft.selected_theme && draft.selected_theme.trim().length > 0) ||
                    (draft.category && draft.category !== 'Pernikahan') ||
                    (draft.sub_category && draft.sub_category.trim().length > 0)
                );

                if (hasTextData || hasCustomChoice) {
                    window._hasPendingDraftPrompt = true;
                    const banner = document.getElementById('draftRecoveryBanner');
                    const badge = document.getElementById('draftTimeAgoBadge');
                    const clearBtn = document.getElementById('btnClearDraftManual');
                    const summaryEl = document.getElementById('draftSavedSummaryText');

                    if (badge) badge.textContent = `Tersimpan ${formatDraftTimeAgo(draft.saved_at)}`;
                    if (summaryEl) {
                        const themeName = draft.selected_theme || draft.fields?.selected_theme || '';
                        const catName = draft.category || '';
                        if (themeName) {
                            summaryEl.innerHTML = `Draf tersimpan: <b>Tema "${themeName}"</b> ${catName ? '• Kategori ' + catName : ''}. Klik <b>⚡ Pulihkan Draf</b> untuk melanjutkan dengan tema ini.`;
                        }
                    }
                    if (banner) banner.classList.remove('hidden');
                    if (clearBtn) clearBtn.classList.remove('hidden');
                }
            } catch (e) {
                console.warn('Gagal membaca draf dari localStorage:', e);
            }
        }

        function saveDraftToStorage() {
            try {
                if (window._isInitialLoading || window._isRestoringDraft || window._hasPendingDraftPrompt || window._draftDiscarded) {
                    return;
                }
                const form = document.getElementById('invitationBuilderForm');
                if (!form) return;

                const fields = {};
                form.querySelectorAll('input, textarea, select').forEach(el => {
                    if (!el.name || el.type === 'file' || el.type === 'password' || el.type === 'submit' || el.type === 'button') return;
                    if (el.name.startsWith('_') || el.name.includes('base64')) return;

                    if (el.type === 'checkbox') {
                        fields[el.name] = el.checked;
                    } else if (el.type === 'radio') {
                        if (el.checked) fields[el.name] = el.value;
                    } else {
                        fields[el.name] = el.value;
                    }
                });

                const events = [];
                document.querySelectorAll('.event-card-item').forEach(card => {
                    events.push({
                        title: card.querySelector('.event-title-input')?.value || '',
                        date: card.querySelector('.event-date-input')?.value || '',
                        start_time: card.querySelector('.event-start-input')?.value || '',
                        end_time: card.querySelector('.event-end-input')?.value || '',
                        venue_name: card.querySelector('.event-venue-input')?.value || '',
                        address: card.querySelector('.event-address-input')?.value || '',
                        maps_url: card.querySelector('.event-maps-input')?.value || ''
                    });
                });

                const activeCat = form.querySelector('input[name="category"]:checked')?.value || 'Pernikahan';
                const activeSubCat = document.getElementById('hiddenSubCategoryInput')?.value || '';
                const activeTheme = currentSelectedTheme || document.getElementById('selectedThemeInput')?.value || '';
                const activePkg = form.querySelector('input[name="selected_package"]:checked')?.value || '';

                const hasTextData = !!(
                    (fields.groom_name && fields.groom_name.trim().length > 0) ||
                    (fields.bride_name && fields.bride_name.trim().length > 0) ||
                    (fields.customer_name && fields.customer_name.trim().length > 0) ||
                    (fields.venue_name && fields.venue_name.trim().length > 0) ||
                    (fields.quote && fields.quote.trim().length > 0) ||
                    (fields.wedding_date && fields.wedding_date.trim().length > 0)
                );
                const hasCustomChoice = !!(
                    (activeTheme && activeTheme.trim().length > 0) ||
                    (activeCat && activeCat !== 'Pernikahan') ||
                    (activeSubCat && activeSubCat.trim().length > 0)
                );

                const hasGalleryData = Array.isArray(builderGalleryItems) && builderGalleryItems.length > 0;

                if (!hasTextData && !hasCustomChoice && !hasGalleryData) return;

                const payload = {
                    saved_at: Date.now(),
                    category: activeCat,
                    sub_category: activeSubCat,
                    selected_theme: activeTheme,
                    selected_package: activePkg,
                    current_step: currentStep || 1,
                    fields: fields,
                    events: events,
                    gallery_photos: builderGalleryItems.map(i => ({
                        dataUrl: i.dataUrl,
                        name: i.name || '',
                        caption: i.caption || ''
                    }))
                };

                localStorage.setItem(DRAFT_STORAGE_KEY, JSON.stringify(payload));

                const ind = document.getElementById('autoSaveIndicator');
                const txt = document.getElementById('autoSaveText');
                const clearBtn = document.getElementById('btnClearDraftManual');
                if (txt) {
                    const now = new Date();
                    const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    txt.textContent = `Draf tersimpan (${timeStr})`;
                }
                if (ind) ind.classList.remove('opacity-0');
                if (clearBtn) clearBtn.classList.remove('hidden');
            } catch (e) {
                console.warn('Gagal menyimpan draf ke localStorage:', e);
            }
        }

        function triggerAutoSave() {
            if (window._isInitialLoading || window._isRestoringDraft || window._hasPendingDraftPrompt || window._draftDiscarded) {
                return;
            }
            const ind = document.getElementById('autoSaveIndicator');
            const txt = document.getElementById('autoSaveText');
            if (txt) txt.textContent = 'Menyimpan draf...';
            if (ind) ind.classList.remove('opacity-0');

            clearTimeout(autoSaveDebounceTimer);
            autoSaveDebounceTimer = setTimeout(() => {
                saveDraftToStorage();
            }, 800);
        }

        function restoreDraftData() {
            try {
                window._hasPendingDraftPrompt = false;
                window._previewMediaEnabled = true;
                const rawDraft = localStorage.getItem(DRAFT_STORAGE_KEY);
                if (!rawDraft) return;
                const draft = JSON.parse(rawDraft);
                if (!draft) return;

                const form = document.getElementById('invitationBuilderForm');
                if (!form) return;

                // Kunci restorasi agar event change tidak menimpa kembali tema yang dipulihkan
                window._isRestoringDraft = true;

                // 1. Pulihkan Bab Kategori & Sub-bab
                if (draft.category && typeof onSelectCategoryChapter === 'function') {
                    onSelectCategoryChapter(draft.category, draft.sub_category || null);
                }

                // 2. Pulihkan Paket Terpilih
                if (draft.selected_package) {
                    const pkgR = form.querySelector(`input[name="selected_package"][value="${draft.selected_package}"]`);
                    if (pkgR) {
                        pkgR.checked = true;
                        if (typeof onPackageSelect === 'function') onPackageSelect(draft.selected_package);
                    }
                }

                // 3. Pulihkan field input dasar (lewati category, sub_category, selected_theme, selected_package)
                if (draft.fields) {
                    // Catat tanggal Hari-H draf agar tracking auto-sync bekerja mulus saat user mengubah tanggal
                    const restoredWeddingDate = draft.fields?.wedding_date || (draft.events && draft.events[0]?.date) || '';
                    if (restoredWeddingDate) {
                        window._previousWeddingDate = restoredWeddingDate;
                        try {
                            localStorage.setItem('dkarsa_preview_wedding_date', restoredWeddingDate);
                        } catch(e) {}
                    }

                    Object.keys(draft.fields).forEach(key => {
                        if (['category', 'sub_category', 'selected_theme', 'selected_package'].includes(key)) {
                            return;
                        }
                        const val = draft.fields[key];
                        const el = form.querySelector(`[name="${key}"]`);
                        if (el && el.type !== 'file' && el.type !== 'button' && el.type !== 'submit') {
                            if (el.type === 'checkbox') {
                                el.checked = !!val;
                            } else if (el.type === 'radio') {
                                const r = form.querySelector(`[name="${key}"][value="${val}"]`);
                                if (r) r.checked = true;
                            } else {
                                el.value = val;
                            }
                            el.dispatchEvent(new Event('input', { bubbles: true }));
                            el.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });
                }

                // 4. Pulihkan Event Cards
                if (draft.events && Array.isArray(draft.events) && draft.events.length > 0) {
                    const container = document.getElementById('eventsListContainer');
                    if (container) {
                        while (container.querySelectorAll('.event-card-item').length < draft.events.length) {
                            if (typeof addNewEventCard === 'function') addNewEventCard();
                        }
                        const cards = container.querySelectorAll('.event-card-item');
                        draft.events.forEach((ev, idx) => {
                            const card = cards[idx];
                            if (card) {
                                const t = card.querySelector('.event-title-input');
                                const d = card.querySelector('.event-date-input');
                                const s = card.querySelector('.event-start-input');
                                const e = card.querySelector('.event-end-input');
                                const v = card.querySelector('.event-venue-input');
                                const a = card.querySelector('.event-address-input');
                                const m = card.querySelector('.event-maps-input');
                                if (t && ev.title) t.value = ev.title;
                                if (d && ev.date) d.value = ev.date;
                                if (s && ev.start_time) {
                                    s.value = normalizeTimeValue(ev.start_time);
                                    handleStartTimeChange(card);
                                }
                                if (e && ev.end_time) {
                                    e.value = normalizeTimeValue(ev.end_time);
                                }
                                if (v && ev.venue_name) v.value = ev.venue_name;
                                if (a && ev.address) a.value = ev.address;
                                if (m && ev.maps_url) m.value = ev.maps_url;
                                updateEventDatePreview(card);
                            }
                        });
                        if (typeof syncEventsToFormAndPreview === 'function') syncEventsToFormAndPreview();
                    }
                }

                // 5. PULIHKAN TEMA TEMPLATE SECARA EKSPLISIT SETELAH KATEGORI DAN FIELD TERPASANG
                let themeToRestore = draft.selected_theme || draft.fields?.selected_theme;
                const currentCat = draft.category || 'Pernikahan';
                const currentSub = draft.sub_category || '';
                if (themeToRestore && Array.isArray(allTemplatesData) && typeof templateMatchesCategory === 'function') {
                    const tmplObj = allTemplatesData.find(t => t.name === themeToRestore);
                    if (!tmplObj || !templateMatchesCategory(tmplObj, currentCat, currentSub)) {
                        const fallbackTmpl = allTemplatesData.find(t => templateMatchesCategory(t, currentCat, currentSub));
                        if (fallbackTmpl) {
                            themeToRestore = fallbackTmpl.name;
                        }
                    }
                }
                if (themeToRestore && typeof selectTemplate === 'function') {
                    selectTemplate(themeToRestore, false, false);
                }

                // 5b. Pulihkan Foto Galeri dari Draf
                if (draft.gallery_photos && Array.isArray(draft.gallery_photos) && draft.gallery_photos.length > 0) {
                    builderGalleryItems = draft.gallery_photos.map((item, idx) => {
                        const dataUrl = typeof item === 'string' ? item : (item.dataUrl || item.image || '');
                        const name = typeof item === 'object' && item.name ? item.name : `Foto Galeri #${idx + 1}`;
                        const caption = typeof item === 'object' && item.caption ? item.caption : '';
                        return {
                            id: 'gal_restored_' + idx + '_' + Date.now(),
                            file: null,
                            dataUrl: dataUrl,
                            name: name,
                            size: 0,
                            caption: caption
                        };
                    }).filter(item => !!item.dataUrl);
                    syncGalleryStateAndUI();
                }

                // Buka kembali lock restorasi
                window._isRestoringDraft = false;

                // 6. Sinkronisasi tampilan & live preview
                if (typeof syncWeddingDateToEvents === 'function') syncWeddingDateToEvents(false);
                if (typeof syncEventsToFormAndPreview === 'function') syncEventsToFormAndPreview();
                if (typeof syncParentsToPreview === 'function') syncParentsToPreview();
                if (typeof sendLatestPreviewDataToIframe === 'function') sendLatestPreviewDataToIframe();
                if (typeof updateLivePreviewContent === 'function') updateLivePreviewContent(true, true);

                // 7. Pindah ke langkah terakhir yang sedang diisi
                if (draft.current_step && draft.current_step > 1 && typeof goToStep === 'function') {
                    goToStep(draft.current_step);
                }

                // 8. Sembunyikan banner & beri feedback positif
                const banner = document.getElementById('draftRecoveryBanner');
                if (banner) banner.classList.add('hidden');

                showBuilderToast(`🎉 Draf berhasil dipulihkan! Tema "${themeToRestore || 'Pilihan'}" aktif kembali.`, '✅');

                // Update waktu auto-save & persist state tersimpan
                const ind = document.getElementById('autoSaveIndicator');
                const txt = document.getElementById('autoSaveText');
                if (txt) txt.textContent = 'Draf aktif dipulihkan';
                if (ind) ind.classList.remove('opacity-0');

                // Simpan draf konsisten
                saveDraftToStorage();
            } catch (e) {
                window._isRestoringDraft = false;
                window._hasPendingDraftPrompt = false;
                console.error('Error memulihkan draf:', e);
                showBuilderToast('Gagal memulihkan draf.', '⚠️');
            }
        }

        function discardDraftData() {
            window._hasPendingDraftPrompt = false;
            window._draftDiscarded = true;
            window._previewMediaEnabled = false;
            clearTimeout(autoSaveDebounceTimer);
            try {
                localStorage.removeItem(DRAFT_STORAGE_KEY);
                clearDraftPreviewMedia();
                previewResetNonce = Date.now();
                const banner = document.getElementById('draftRecoveryBanner');
                const clearBtn = document.getElementById('btnClearDraftManual');
                const ind = document.getElementById('autoSaveIndicator');
                if (banner) banner.classList.add('hidden');
                if (clearBtn) clearBtn.classList.add('hidden');
                if (ind) ind.classList.add('opacity-0');
                if (typeof updateLivePreviewContent === 'function') updateLivePreviewContent(true, true);
                showBuilderToast('Draf tersimpan telah dihapus.', '🗑️');
            } catch (e) {}
        }

        function clearOrphanedPreviewMediaOnLoad() {
            try {
                const rawDraft = localStorage.getItem(DRAFT_STORAGE_KEY);
                const draft = rawDraft ? JSON.parse(rawDraft) : null;
                const fields = draft?.fields || {};
                const hasDraftMedia = Boolean(
                    fields.groom_photo_base64 ||
                    fields.bride_photo_base64 ||
                    fields.cover_photo_base64 ||
                    fields.gallery_photos_base64 ||
                    (Array.isArray(draft?.gallery_photos) && draft.gallery_photos.length)
                );

                // Foto tanpa draf aktif adalah cache yatim; jangan pernah tampilkan lagi
                // pada template baru atau live preview.
                if (!hasDraftMedia) {
                    window._previewMediaEnabled = false;
                    clearDraftPreviewMedia();
                    previewResetNonce = Date.now();
                }
            } catch (e) {
                // Draf rusak juga tidak boleh membuat foto lama terus digunakan.
                window._previewMediaEnabled = false;
                clearDraftPreviewMedia();
                previewResetNonce = Date.now();
            }
        }

        function confirmResetDraft() {
            if (confirm('Apakah Anda yakin ingin menghapus draf tersimpan dan mengosongkan pengisian formulir?')) {
                discardDraftData();
                location.reload();
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            ['eventHeadingInput', 'quoteInput', 'event1TitleInput', 'event2TitleInput'].forEach(id => {
                const el = document.getElementById(id);
                if (el && el.value.trim() !== '') {
                    el.dataset.manualEdited = "true";
                }
                el?.addEventListener('input', function() {
                    this.dataset.manualEdited = "true";
                });
            });

            // Unggahan hanya dipertahankan bila benar-benar menjadi bagian dari draf aktif.
            // Ini mencegah foto draf yang sudah dibuang muncul pada template berikutnya.
            clearOrphanedPreviewMediaOnLoad();

            // Setup iframe load listener and handshake listener to post latest photos, gallery, and dynamic events
            const iframe = document.getElementById('builderLivePreviewIframe');
            if (iframe) {
                iframe.addEventListener('load', sendLatestPreviewDataToIframe);
            }

            window.addEventListener('message', (event) => {
                if (event.data && event.data.type === 'PREVIEW_IFRAME_READY') {
                    sendLatestPreviewDataToIframe();
                }
            });

            // Bind real-time input listeners to parents fields without prefilling old stale test data
            ['groom_father', 'groom_mother', 'bride_father', 'bride_mother'].forEach(field => {
                const input = document.querySelector(`input[name="${field}"]`);
                if (input) {
                    input.addEventListener('input', () => {
                        syncParentsToPreview();
                    });
                }
            });

            // Attach input listeners to event cards
            document.querySelectorAll('.event-card-item input').forEach(input => {
                input.addEventListener('input', () => {
                    const card = input.closest('.event-card-item');
                    if (card) {
                        const titleInput = card.querySelector('.event-title-input');
                        const headerLabel = card.querySelector('.event-header-label');
                        if (titleInput && headerLabel) {
                            const idx = card.dataset.eventIndex;
                            const icon = idx == 1 ? '💍' : (idx == 2 ? '🎉' : '✨');
                            headerLabel.textContent = `${icon} Acara ${idx}: ${titleInput.value || 'Acara Baru'}`;
                        }
                    }
                    syncEventsToFormAndPreview();
                });
            });

            const initialCat = @json($selectedCat) || 'Pernikahan';
            const initialSubCat = @json($selectedSubCat) || '';
            onSelectCategoryChapter(initialCat, initialSubCat);

            // Bind smart wedding_date listener for auto-syncing to all event cards
            const weddingDateInput = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
            if (weddingDateInput) {
                weddingDateInput.addEventListener('input', () => {
                    syncWeddingDateToEvents();
                    updateLivePreviewContent(false);
                });
                weddingDateInput.addEventListener('change', () => {
                    syncWeddingDateToEvents();
                    updateLivePreviewContent(false);
                });
            }

            // Inisialisasi _previousWeddingDate pada saat halaman dimuat
            const initWedDateInput = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
            const initEv1Date = document.getElementById('event1DateInput');
            window._previousWeddingDate = initWedDateInput?.value || initEv1Date?.value || '';
            if (window._previousWeddingDate) {
                try {
                    localStorage.setItem('dkarsa_preview_wedding_date', window._previousWeddingDate);
                } catch(e) {}
            }

            // Dynamic URL generation for Fullscreen button on click
            const btnFs = document.getElementById('btnBuilderFullscreenDemo');
            if (btnFs) {
                btnFs.addEventListener('click', function() {
                    const canonicalKey = getCanonicalTemplateKey(currentSelectedTheme);
                    const params = getLivePreviewParams();
                    this.href = `/demo/${canonicalKey}?${params.toString()}`;
                });
            }

            // Initialize event cards date previews and start/end time dropdown states
            document.querySelectorAll('.event-card-item').forEach(card => {
                updateEventDatePreview(card);
                handleStartTimeChange(card);
            });
            syncWeddingDateToEvents();

            // Connect form live-binding listeners & auto-save
            const form = document.getElementById('invitationBuilderForm');
            if (form) {
                form.addEventListener('input', () => {
                    window._draftDiscarded = false;
                    updateLivePreviewContent(false);
                    triggerAutoSave();
                });
                form.addEventListener('change', () => {
                    window._draftDiscarded = false;
                    updateLivePreviewContent(false);
                    triggerAutoSave();
                });

                // Prevent accidental submit on Enter key inside inputs on steps 1-5
                form.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'submit') {
                        if (currentStep < totalSteps) {
                            e.preventDefault();
                            nextStep();
                        }
                    }
                });

                form.addEventListener('submit', (e) => {
                    // Check Step 1 required fields
                    const weddingDate = document.getElementById('weddingDateInput') || document.querySelector('input[name="wedding_date"]');
                    if (!weddingDate || !weddingDate.value) {
                        e.preventDefault();
                        goToStep(1);
                        showBuilderToast('Mohon tentukan tanggal acara terlebih dahulu.', '⚠️');
                        highlightInvalidInput(weddingDate);
                        return false;
                    }

                    // Check Step 2 required fields
                    const groomName = document.getElementById('groomNameInput') || document.querySelector('input[name="groom_name"]');
                    if (!groomName || !groomName.value.trim()) {
                        e.preventDefault();
                        goToStep(2);
                        showBuilderToast('Mohon isi nama mempelai / tokoh utama terlebih dahulu.', '⚠️');
                        highlightInvalidInput(groomName);
                        return false;
                    }

                    // Check Step 6 required fields
                    const customerName = document.getElementById('customerNameInput') || document.querySelector('input[name="customer_name"]');
                    if (!customerName || !customerName.value.trim()) {
                        e.preventDefault();
                        goToStep(6);
                        showBuilderToast('Mohon isi nama lengkap pemesan untuk verifikasi.', '⚠️');
                        highlightInvalidInput(customerName);
                        return false;
                    }

                    const customerPhone = document.getElementById('customerPhoneInput') || document.querySelector('input[name="customer_phone"]');
                    if (!customerPhone || !customerPhone.value.trim()) {
                        e.preventDefault();
                        goToStep(6);
                        showBuilderToast('Mohon isi nomor WhatsApp aktif pemesan.', '⚠️');
                        highlightInvalidInput(customerPhone);
                        return false;
                    }

                    // Sync all dynamic events to hidden inputs before submit
                    syncEventsToFormAndPreview();

                    const cdHidden = document.getElementById('customDesignHidden');
                    if (cdHidden && typeof collectKustomDesign === 'function') {
                        const cd = collectKustomDesign();
                        cdHidden.value = cd ? JSON.stringify(cd) : '';
                    }

                    // Bersihkan draf begitu form valid dan disubmit
                    try { localStorage.removeItem(DRAFT_STORAGE_KEY); } catch(err) {}

                    // Prevent double submission
                    const submitBtn = document.getElementById('submitBtn');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                        submitBtn.innerHTML = `
                            <span class="inline-block animate-spin mr-2">⏳</span>
                            <span>Memproses Pesanan &amp; Mengarahkan ke Midtrans...</span>
                        `;
                    }
                });
            }

            syncEventsToFormAndPreview();
            updateLivePreviewContent(true);

            // Cek apakah ada draf tersimpan dari sesi sebelumnya
            checkAndPromptSavedDraft();

            // Selesai inisialisasi awal. Izinkan auto-save untuk interaksi pengguna selanjutnya.
            setTimeout(() => {
                window._isInitialLoading = false;
            }, 600);
        });
    </script>
</body>
</html>
