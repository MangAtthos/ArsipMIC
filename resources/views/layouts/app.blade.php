<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Repositori Dokumen Akreditasi') - Ponpes MIC Suryanata Samarinda</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN with custom Teal/Cyan configuration -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        },
                    }
                }
            }
        }
    </script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .islamic-pattern {
            background-color: #0f172a;
            background-image: radial-gradient(rgba(20, 184, 166, 0.18) 1px, transparent 0);
            background-size: 24px 24px;
        }
        .floating-cog {
            position: fixed;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 999;
        }
        @keyframes checkmarkPop {
            0% { transform: scale(0.5); opacity: 0; }
            60% { transform: scale(1.15); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-checkmark {
            animation: checkmarkPop 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col selection:bg-brand-500 selection:text-white">

    <!-- Floating Admin Button -->
    <div class="floating-cog">
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" 
           class="w-11 h-11 rounded-xl bg-brand-700 hover:bg-brand-800 text-white flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-110 border-2 border-white"
           title="{{ auth()->check() ? 'Buka Panel Admin Dashboard' : 'Login Admin Sistem' }}">
            <svg class="w-6 h-6 animate-spin-slow" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
            </svg>
        </a>
    </div>

    <!-- Header & Navigation Bar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Institution Name -->
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                        <!-- Official MIC Emblem Logo Component -->
                        <div class="relative shrink-0 w-12 h-12 flex items-center justify-center">
                            <img src="{{ asset('images/logo-mic.png') }}" 
                                 onerror="this.onerror=null; this.src='{{ asset('images/logo-placeholder.svg') }}';" 
                                 alt="Logo Ponpes MIC Suryanata" 
                                 class="w-12 h-12 rounded-xl p-0.5 bg-white border border-brand-200 shadow-xs object-contain"
                                 style="width: 48px; height: 48px; max-width: 48px; max-height: 48px; object-fit: contain;"
                                 id="header-mic-logo">
                            <span class="absolute -bottom-1 -right-1 flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-brand-50 text-brand-700 border border-brand-200/80">
                                <svg class="w-3 h-3 text-brand-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd" />
                                </svg>
                                Repositori Akreditasi Resmi
                            </span>
                            <h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-tight group-hover:text-brand-700 transition-colors">
                                Ponpes MIC Suryanata Samarinda
                            </h1>
                            <p class="text-xs text-slate-500 font-medium">Muslimin Indonesia Center (MA &bull; MTs &bull; Madin &bull; Ponpes)</p>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links & Action Button -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="text-brand-700 hover:text-brand-800 transition-colors flex items-center gap-1.5 py-1 font-semibold">
                        <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Beranda
                    </a>
                    <a href="#katalog-section" class="text-slate-600 hover:text-brand-700 transition-colors">Data Dokumen</a>
                    <a href="#tentang-mic" class="text-slate-600 hover:text-brand-700 transition-colors">Tentang</a>
                </nav>

                <!-- Admin Action Button -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Panel Admin
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Keluar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs sm:text-sm font-semibold rounded-xl text-slate-700 bg-slate-100 hover:bg-brand-50 hover:text-brand-700 border border-slate-200 hover:border-brand-200 transition-colors">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-xs mb-4">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm font-medium">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-xs mb-4">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm font-medium">{{ session('error') }}</div>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer / Tentang MIC Section with Upward Medium Turquoise (#48D1CC) to White Gradient -->
    <footer id="tentang-mic" class="pt-14 pb-10 mt-16 rounded-t-3xl border-t border-teal-100/80 shadow-xs relative overflow-hidden" style="background: linear-gradient(0deg, #48D1CC 0%, #7de5e1 28%, #bdf4f1 58%, #ebfaf9 82%, #ffffff 100%);">
        <!-- Soft Highlights -->
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-teal-200/25 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-teal-300/60">
                <!-- Institution Details -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-mic.png') }}" 
                             onerror="this.onerror=null; this.src='{{ asset('images/logo-placeholder.svg') }}';" 
                             alt="Logo MIC" 
                             class="w-11 h-11 rounded-xl p-1 bg-white object-contain shadow-xs border border-teal-200"
                             style="width: 44px; height: 44px; max-width: 44px; max-height: 44px; object-fit: contain;">
                        <div>
                            <h3 class="text-slate-900 font-extrabold text-base tracking-tight">Ponpes MIC Suryanata Samarinda</h3>
                            <p class="text-xs text-teal-800 font-bold">Muslimin Indonesia Center Samarinda</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed max-w-md font-medium">
                        Sistem Repositori Digital Dokumen Akreditasi Terpadu untuk menunjang keterbukaan data asesmen akreditasi BAN-PDM dan Kementerian Agama di lingkungan Pondok Pesantren MIC Suryanata.
                    </p>
                    <div class="text-xs text-slate-700 space-y-2 pt-1 font-medium">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-teal-800 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Jl. Pangeran Suryanata, Kel. Air Putih, Kec. Samarinda Ulu, Kota Samarinda, Kalimantan Timur 75124</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-teal-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>akreditasi@mic-suryanata.sch.id / sekretariat.mic@gmail.com</span>
                        </div>
                    </div>
                </div>

                <!-- Units -->
                <div>
                    <h4 class="text-slate-900 font-extrabold text-sm mb-4 tracking-wider uppercase">Unit Pendidikan</h4>
                    <ul class="space-y-2.5 text-sm text-slate-800 font-medium">
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Madrasah Aliyah (MA) MIC</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                            <span>Madrasah Tsanawiyah (MTs) MIC</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                            <span>Madrasah Diniyah (Madin)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-teal-700"></span>
                            <span>Pondok Pesantren & Tahfidz</span>
                        </li>
                    </ul>
                </div>

                <!-- Keamanan & Asesor Info -->
                <div>
                    <h4 class="text-slate-900 font-extrabold text-sm mb-4 tracking-wider uppercase">Keamanan Dokumen</h4>
                    <p class="text-xs text-slate-700 font-medium leading-relaxed mb-3">
                        Dokumen berkas akreditasi disimpan di private server storage dan hanya dialirkan secara aman (streaming) kepada asesor berwenang melalui sistem token akses dinamis.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/90 border border-teal-300 text-xs text-teal-950 font-bold shadow-xs backdrop-blur-xs">
                        <svg class="w-4 h-4 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>Enkripsi Alur Streaming</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-teal-950 font-semibold gap-4">
                <p>&copy; {{ date('Y') }} Pondok Pesantren Muslimin Indonesia Center (MIC) Suryanata Samarinda. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4 text-slate-700 font-medium">
                    <span>Standar 9 Kriteria BAN-PDM & Kemenag</span>
                    <span>&bull;</span>
                    <span>Sistem Akreditasi 2026</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Centered Confirmation Modal Popup (#48D1CC to White Gradient Theme) -->
    <div id="global-confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <!-- Backdrop Overlay -->
        <div id="global-confirm-modal-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity duration-300 opacity-0"></div>

        <!-- Centered Modal Card -->
        <div id="global-confirm-modal-card" class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-teal-100/80 transition-all duration-300 opacity-0 scale-95 z-10">
            
            <!-- Header Banner with Plain #48D1CC to White Gradient -->
            <div class="pt-8 pb-3 px-6 text-center relative" style="background: linear-gradient(180deg, #48D1CC 0%, #7de2de 30%, #baf1ee 65%, #ffffff 100%);">
                <!-- Close Button (X) -->
                <button type="button" id="global-confirm-modal-close-btn" class="absolute top-4 right-4 p-1.5 rounded-full text-slate-700 hover:text-slate-900 hover:bg-white/60 transition-colors" title="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Centered Emblem / Icon -->
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white border-2 border-teal-300 shadow-md mb-2 transform transition-transform hover:scale-105">
                    <svg id="global-confirm-modal-icon" class="w-8 h-8 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <!-- Title -->
                <h3 id="global-confirm-modal-title" class="text-xl font-extrabold text-slate-900 tracking-tight">
                    Konfirmasi Tindakan
                </h3>
            </div>

            <!-- Modal Body -->
            <div class="px-6 pb-6 pt-2 text-center space-y-4">
                <p id="global-confirm-modal-message" class="text-sm font-semibold text-slate-700 leading-relaxed">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </p>

                <div class="p-3 bg-teal-50/80 rounded-xl border border-teal-200/70 text-xs text-teal-950 font-medium text-left flex items-start gap-2.5 shadow-2xs">
                    <svg class="w-4 h-4 text-teal-700 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <span>Mohon pastikan tindakan ini sudah sesuai. Data terkait akan diproses langsung oleh sistem.</span>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-3 pt-2">
                    <button type="button" id="global-confirm-modal-cancel-btn" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200/80 transition-all shadow-2xs">
                        Batal
                    </button>
                    <button type="button" id="global-confirm-modal-confirm-btn" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-teal-800 to-emerald-800 hover:from-teal-900 hover:to-emerald-900 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                        Ya, Lanjutkan
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Centered Success Pop-up Modal (#48D1CC to White Gradient Theme) -->
    <div id="global-success-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <!-- Backdrop Overlay -->
        <div id="global-success-modal-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity duration-300 opacity-0"></div>

        <!-- Centered Modal Card -->
        <div id="global-success-modal-card" class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-teal-100/80 transition-all duration-300 opacity-0 scale-95 z-10">
            
            <!-- Header Banner with Plain #48D1CC to White Gradient -->
            <div class="pt-8 pb-3 px-6 text-center relative" style="background: linear-gradient(180deg, #48D1CC 0%, #7de2de 30%, #baf1ee 65%, #ffffff 100%);">
                <!-- Close Button (X) -->
                <button type="button" id="global-success-modal-close-btn" class="absolute top-4 right-4 p-1.5 rounded-full text-slate-700 hover:text-slate-900 hover:bg-white/60 transition-colors" title="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- State 1: Quick Loading Animation Indicator -->
                <div id="success-modal-loading-box" class="py-2 flex flex-col items-center">
                    <div class="w-16 h-16 rounded-2xl bg-white border-2 border-teal-300 shadow-md flex items-center justify-center mb-2">
                        <svg class="w-8 h-8 text-teal-600 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">
                        Memproses Data...
                    </h3>
                </div>

                <!-- State 2: Success Checkmark Emblem (revealed after loading) -->
                <div id="success-modal-check-box" class="hidden py-1 flex flex-col items-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white border-2 border-emerald-400 shadow-lg mb-2 animate-checkmark">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                    <h3 id="global-success-modal-title" class="text-xl font-extrabold text-slate-900 tracking-tight">
                        Berhasil!
                    </h3>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="px-6 pb-6 pt-3 text-center space-y-4">
                <p id="global-success-modal-message" class="text-sm font-semibold text-slate-700 leading-relaxed min-h-[38px] flex items-center justify-center">
                    Tindakan berhasil diselesaikan.
                </p>

                <div id="success-modal-status-badge" class="hidden p-2.5 bg-emerald-50/90 rounded-xl border border-emerald-200/80 text-xs text-emerald-950 font-semibold items-center justify-center gap-2 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Sistem dan data telah diperbarui secara otomatis</span>
                </div>

                <div class="pt-1">
                    <button type="button" id="global-success-modal-ok-btn" class="w-full px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-teal-800 to-emerald-800 hover:from-teal-900 hover:to-emerald-900 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                        Selesai
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        (function() {
            // Confirmation Modal Elements
            const confirmModal = document.getElementById('global-confirm-modal');
            const confirmBackdrop = document.getElementById('global-confirm-modal-backdrop');
            const confirmCard = document.getElementById('global-confirm-modal-card');
            const confirmTitleEl = document.getElementById('global-confirm-modal-title');
            const confirmMsgEl = document.getElementById('global-confirm-modal-message');
            const confirmBtn = document.getElementById('global-confirm-modal-confirm-btn');
            const cancelBtn = document.getElementById('global-confirm-modal-cancel-btn');
            const confirmCloseBtn = document.getElementById('global-confirm-modal-close-btn');

            let currentOnConfirm = null;

            function closeConfirmModal() {
                confirmBackdrop.classList.add('opacity-0');
                confirmCard.classList.remove('opacity-100', 'scale-100');
                confirmCard.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    confirmModal.classList.add('hidden');
                    confirmModal.classList.remove('flex');
                }, 200);
                document.removeEventListener('keydown', onEscConfirm);
            }

            function onEscConfirm(e) {
                if (e.key === 'Escape') closeConfirmModal();
            }

            window.showConfirmModal = function(options) {
                const {
                    title = 'Konfirmasi Tindakan',
                    message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
                    confirmText = 'Ya, Lanjutkan',
                    cancelText = 'Batal',
                    isDanger = false,
                    onConfirm = () => {}
                } = options;

                confirmTitleEl.textContent = title;
                confirmMsgEl.textContent = message;
                confirmBtn.innerHTML = confirmText;
                confirmBtn.disabled = false;
                cancelBtn.textContent = cancelText;
                cancelBtn.disabled = false;
                confirmCloseBtn.disabled = false;
                currentOnConfirm = onConfirm;

                if (isDanger) {
                    confirmBtn.className = 'flex-1 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5';
                } else {
                    confirmBtn.className = 'flex-1 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-teal-800 to-emerald-800 hover:from-teal-900 hover:to-emerald-900 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5';
                }

                confirmModal.classList.remove('hidden');
                confirmModal.classList.add('flex');

                setTimeout(() => {
                    confirmBackdrop.classList.remove('opacity-0');
                    confirmCard.classList.remove('opacity-0', 'scale-95');
                    confirmCard.classList.add('opacity-100', 'scale-100');
                }, 10);

                document.addEventListener('keydown', onEscConfirm);
            };

            confirmBtn.addEventListener('click', function() {
                // Show loading state immediately on button click
                confirmBtn.innerHTML = '<span class="inline-flex items-center gap-1.5"><svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Memproses...</span>';
                confirmBtn.disabled = true;
                cancelBtn.disabled = true;
                confirmCloseBtn.disabled = true;

                const fn = currentOnConfirm;
                if (typeof fn === 'function') {
                    fn();
                }
            });

            cancelBtn.addEventListener('click', closeConfirmModal);
            confirmCloseBtn.addEventListener('click', closeConfirmModal);
            confirmBackdrop.addEventListener('click', closeConfirmModal);

            // Success Modal Elements
            const successModal = document.getElementById('global-success-modal');
            const successBackdrop = document.getElementById('global-success-modal-backdrop');
            const successCard = document.getElementById('global-success-modal-card');
            const loadingBox = document.getElementById('success-modal-loading-box');
            const checkBox = document.getElementById('success-modal-check-box');
            const successTitleEl = document.getElementById('global-success-modal-title');
            const successMsgEl = document.getElementById('global-success-modal-message');
            const statusBadge = document.getElementById('success-modal-status-badge');
            const okBtn = document.getElementById('global-success-modal-ok-btn');
            const successCloseBtn = document.getElementById('global-success-modal-close-btn');

            let autoDismissTimer = null;

            function closeSuccessModal() {
                if (autoDismissTimer) clearTimeout(autoDismissTimer);
                successBackdrop.classList.add('opacity-0');
                successCard.classList.remove('opacity-100', 'scale-100');
                successCard.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    successModal.classList.add('hidden');
                    successModal.classList.remove('flex');
                }, 200);
            }

            window.showSuccessWithQuickLoading = function(message, title = 'Berhasil!') {
                // Initial State: Loading animation
                loadingBox.classList.remove('hidden');
                checkBox.classList.add('hidden');
                statusBadge.classList.add('hidden');
                statusBadge.classList.remove('flex');
                successMsgEl.textContent = 'Menyinkronkan data perubahan...';

                successModal.classList.remove('hidden');
                successModal.classList.add('flex');

                setTimeout(() => {
                    successBackdrop.classList.remove('opacity-0');
                    successCard.classList.remove('opacity-0', 'scale-95');
                    successCard.classList.add('opacity-100', 'scale-100');
                }, 10);

                // Quick loading transition (650ms) -> morph into success checkmark
                setTimeout(() => {
                    loadingBox.classList.add('hidden');
                    checkBox.classList.remove('hidden');
                    successTitleEl.textContent = title;
                    successMsgEl.textContent = message;
                    statusBadge.classList.remove('hidden');
                    statusBadge.classList.add('flex');
                }, 650);

                okBtn.onclick = closeSuccessModal;
                successCloseBtn.onclick = closeSuccessModal;
                successBackdrop.onclick = closeSuccessModal;

                // Auto-dismiss after 4.5 seconds
                autoDismissTimer = setTimeout(() => {
                    if (!successModal.classList.contains('hidden')) {
                        closeSuccessModal();
                    }
                }, 4500);
            };

            function convertConfirmForms() {
                document.querySelectorAll('form[onsubmit*="confirm("]').forEach(form => {
                    const onsubmitAttr = form.getAttribute('onsubmit');
                    const match = onsubmitAttr.match(/confirm\(\s*['"]([\s\S]*?)['"]\s*\)/);
                    if (match && match[1]) {
                        form.setAttribute('data-confirm', match[1]);
                        form.removeAttribute('onsubmit');
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', convertConfirmForms);
            } else {
                convertConfirmForms();
            }

            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (form._isConfirmed) return;

                let message = form.getAttribute('data-confirm');
                let title = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';

                if (!message) {
                    const onsubmitAttr = form.getAttribute('onsubmit');
                    if (onsubmitAttr && onsubmitAttr.includes('confirm(')) {
                        const match = onsubmitAttr.match(/confirm\(\s*['"]([\s\S]*?)['"]\s*\)/);
                        if (match && match[1]) {
                            message = match[1];
                            form.removeAttribute('onsubmit');
                        }
                    }
                }

                if (message) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    const isDanger = /hapus|delete|cabut|revoke|permanen/i.test(message);
                    let confirmText = 'Ya, Lanjutkan';
                    if (/hapus|delete/i.test(message)) confirmText = 'Ya, Hapus';
                    else if (/cabut|revoke/i.test(message)) confirmText = 'Ya, Cabut';

                    window.showConfirmModal({
                        title: title,
                        message: message,
                        confirmText: confirmText,
                        isDanger: isDanger,
                        onConfirm: function() {
                            form._isConfirmed = true;
                            if (typeof form.requestSubmit === 'function') {
                                form.requestSubmit();
                            } else {
                                form.submit();
                            }
                        }
                    });
                }
            }, true);
        })();
    </script>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                window.showSuccessWithQuickLoading(@json(session('success')));
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
