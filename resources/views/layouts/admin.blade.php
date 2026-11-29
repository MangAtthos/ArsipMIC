<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Repositori Akreditasi MIC Samarinda</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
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
<body class="h-full antialiased text-slate-800 selection:bg-brand-500 selection:text-white">
    <div class="min-h-full flex flex-col lg:flex-row">
        
        <!-- Sidebar Navigation with Polos Medium Turquoise (#48D1CC) to White Gradient -->
        <aside class="w-full lg:w-72 text-slate-800 lg:min-h-screen flex flex-col justify-between border-r border-teal-200/80 shrink-0 shadow-sm" style="background: linear-gradient(180deg, #48D1CC 0%, #7de2de 20%, #b8f0ed 45%, #e6faf9 72%, #ffffff 100%);">
            <div>
                <!-- Brand Header -->
                <div class="min-h-[80px] py-3.5 flex items-center gap-3 px-5 border-b border-teal-700/15 bg-white/25 backdrop-blur-xs">
                    <img src="{{ asset('images/logo-mic.png') }}" 
                         onerror="this.onerror=null; this.src='{{ asset('images/logo-placeholder.svg') }}';" 
                         alt="Logo MIC" 
                         class="h-10 w-10 shrink-0 object-contain rounded-xl p-0.5 bg-white border border-teal-300 shadow-xs"
                         style="width: 40px; height: 40px; max-width: 40px; max-height: 40px; object-fit: contain;">
                    <div class="min-w-0">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-teal-950 block">Admin Dashboard</span>
                        <h2 class="text-xs sm:text-sm font-extrabold text-slate-900 tracking-tight leading-tight">
                            ARSIP MIC SAMARINDA
                        </h2>
                        <span class="text-[9.5px] text-teal-950 font-bold tracking-tight block truncate" title="PONPES MUSLIMIN INDONESIA CENTER">PONPES MUSLIMIN INDONESIA CENTER</span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-1.5 text-sm font-medium">
                    <div class="px-3 pt-2 pb-1 text-[11px] font-extrabold text-teal-950 uppercase tracking-wider">
                        Menu Utama
                    </div>

                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-teal-800 to-emerald-800 text-white font-bold shadow-md' : 'text-slate-800 hover:bg-white/70 hover:text-teal-950 font-semibold' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-teal-900' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Dashboard
                    </a>

                    <!-- Dokumen Akreditasi -->
                    <a href="{{ route('admin.documents.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.documents.*') ? 'bg-gradient-to-r from-teal-800 to-emerald-800 text-white font-bold shadow-md' : 'text-slate-800 hover:bg-white/70 hover:text-teal-950 font-semibold' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.documents.*') ? 'text-white' : 'text-teal-900' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Manajemen Dokumen
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[11px] font-extrabold text-teal-950 uppercase tracking-wider">
                        Struktur Dinamis
                    </div>

                    <!-- Kategori Berkas -->
                    <a href="{{ route('admin.categories.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-teal-800 to-emerald-800 text-white font-bold shadow-md' : 'text-slate-800 hover:bg-white/70 hover:text-teal-950 font-semibold' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-teal-900' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Kelola Kategori Dokumen
                    </a>

                    <div class="px-3 pt-4 pb-1 text-[11px] font-extrabold text-teal-950 uppercase tracking-wider">
                        Sistem Keamanan
                    </div>

                    <!-- Kelola Guru -->
                    <a href="{{ route('admin.gurus.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.gurus.*') ? 'bg-gradient-to-r from-teal-800 to-emerald-800 text-white font-bold shadow-md' : 'text-slate-800 hover:bg-white/70 hover:text-teal-950 font-semibold' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.gurus.*') ? 'text-white' : 'text-teal-900' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Manajemen Guru
                    </a>

                    <!-- Log Aktivitas -->
                    <a href="{{ route('admin.activity-logs.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.activity-logs.*') ? 'bg-gradient-to-r from-teal-800 to-emerald-800 text-white font-bold shadow-md' : 'text-slate-800 hover:bg-white/70 hover:text-teal-950 font-semibold' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.activity-logs.*') ? 'text-white' : 'text-teal-900' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Log Aktivitas (Waktu)
                    </a>
                </nav>
            </div>

            <!-- Bottom User Card & Portal Link -->
            <div class="p-4 border-t border-teal-200/80 bg-white/60 backdrop-blur-xs space-y-3">


                <div class="flex items-center justify-between pt-1">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-teal-700 to-emerald-800 text-white flex items-center justify-center font-bold text-xs shadow-xs shrink-0">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ trim(str_ireplace('Suryanata', '', auth()->user()->name ?? 'Administrator MIC')) }}</p>
                            <p class="text-[10px] text-slate-600 truncate">{{ (auth()->user() && auth()->user()->email && !str_contains(auth()->user()->email, 'suryanata')) ? auth()->user()->email : 'ponpesmicsmd@gmail.com' }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors border border-transparent hover:border-rose-200" title="Keluar">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Header Bar -->
            <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-6 sm:px-8">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-brand-700 bg-brand-50 px-2.5 py-1 rounded-md border border-brand-200">
                        Pondok Pesantren MIC Samarinda
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-slate-500 font-medium hidden sm:inline">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </header>

            <!-- Body Content -->
            <main class="flex-1 p-6 sm:p-8 overflow-y-auto">
                <!-- Alerts -->
                @if(session('success'))
                    <!-- Handled via global centered success popup modal -->
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-xs mb-6">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm font-medium">{{ session('error') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-xs mb-6">
                        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm font-medium">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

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

    <!-- Centered Error / Warning Pop-up Modal (#fee2e2 to White Gradient Theme) -->
    <div id="global-error-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <!-- Backdrop Overlay -->
        <div id="global-error-modal-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity duration-300 opacity-0"></div>

        <!-- Centered Modal Card -->
        <div id="global-error-modal-card" class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-rose-200/80 transition-all duration-300 opacity-0 scale-95 z-10">
            
            <!-- Header Banner with Rose to White Gradient -->
            <div class="pt-8 pb-3 px-6 text-center relative" style="background: linear-gradient(180deg, #fee2e2 0%, #fecaca 30%, #fef2f2 65%, #ffffff 100%);">
                <!-- Close Button (X) -->
                <button type="button" id="global-error-modal-close-btn" class="absolute top-4 right-4 p-1.5 rounded-full text-slate-700 hover:text-slate-900 hover:bg-white/60 transition-colors" title="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Warning Emblem -->
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white border-2 border-rose-400 shadow-lg mb-2 animate-bounce">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-600 to-amber-500 flex items-center justify-center text-white shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
                <h3 id="global-error-modal-title" class="text-xl font-extrabold text-slate-900 tracking-tight">
                    Peringatan / Tindakan Gagal
                </h3>
            </div>

            <!-- Modal Body -->
            <div class="px-6 pb-6 pt-3 text-center space-y-4">
                <p id="global-error-modal-message" class="text-sm font-semibold text-slate-700 leading-relaxed min-h-[38px] flex items-center justify-center">
                    Tindakan tidak dapat diproses.
                </p>

                <div id="error-modal-status-badge" class="p-2.5 bg-rose-50/90 rounded-xl border border-rose-200/80 text-xs text-rose-950 font-semibold flex items-center justify-center gap-2 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <span id="error-modal-badge-text">Kategori sudah tersedia di dalam sistem</span>
                </div>

                <div class="pt-1">
                    <button type="button" id="global-error-modal-ok-btn" class="w-full px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                        Tutup & Perbaiki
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

            // Error Modal Elements
            const errorModal = document.getElementById('global-error-modal');
            const errorBackdrop = document.getElementById('global-error-modal-backdrop');
            const errorCard = document.getElementById('global-error-modal-card');
            const errorTitleEl = document.getElementById('global-error-modal-title');
            const errorMsgEl = document.getElementById('global-error-modal-message');
            const errorBadgeText = document.getElementById('error-modal-badge-text');
            const errorOkBtn = document.getElementById('global-error-modal-ok-btn');
            const errorCloseBtn = document.getElementById('global-error-modal-close-btn');

            function closeErrorModal() {
                errorBackdrop.classList.add('opacity-0');
                errorCard.classList.remove('opacity-100', 'scale-100');
                errorCard.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    errorModal.classList.add('hidden');
                    errorModal.classList.remove('flex');
                }, 200);
            }

            window.showErrorModal = function(message, title = 'Tindakan Gagal', badgeText = 'Kategori telah tersedia di dalam sistem') {
                if (errorTitleEl) errorTitleEl.textContent = title;
                if (errorMsgEl) errorMsgEl.textContent = message;
                if (errorBadgeText) errorBadgeText.textContent = badgeText;

                errorModal.classList.remove('hidden');
                errorModal.classList.add('flex');

                setTimeout(() => {
                    errorBackdrop.classList.remove('opacity-0');
                    errorCard.classList.remove('opacity-0', 'scale-95');
                    errorCard.classList.add('opacity-100', 'scale-100');
                }, 10);

                if (errorOkBtn) errorOkBtn.onclick = closeErrorModal;
                if (errorCloseBtn) errorCloseBtn.onclick = closeErrorModal;
                if (errorBackdrop) errorBackdrop.onclick = closeErrorModal;
            };

            // Convert existing forms with onsubmit="return confirm(...)"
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

            // Global capture listener for any form submission with data-confirm or confirm()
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

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                window.showErrorModal(@json(session('error')), 'Peringatan / Tindakan Gagal');
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
