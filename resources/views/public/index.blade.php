@extends('layouts.app')

@section('title', 'Repositori Dokumen Akreditasi - Ponpes MIC Suryanata Samarinda')

@section('content')
<!-- Hero Section with Polos Medium Turquoise (#48D1CC) to White Gradient -->
<section class="relative overflow-hidden py-12 lg:py-16 rounded-b-3xl border-b border-teal-100/80 shadow-xs" style="background: linear-gradient(180deg, #48D1CC 0%, #7de5e1 28%, #bdf4f1 58%, #ebfaf9 82%, #ffffff 100%);">
    <!-- Soft Highlights -->
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-white/30 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-teal-200/30 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Left Hero Text & Institution Details -->
            <div class="lg:col-span-8 space-y-5">
                <!-- Accreditation & Institutional Badges -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/90 text-teal-950 border border-teal-600/30 backdrop-blur-xs shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-teal-600 animate-pulse"></span>
                        Portal Akreditasi Institusi Terpadu
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-white/80 text-slate-800 border border-slate-300/80 shadow-xs">
                        BAN-PDM & Kemenag RI
                    </span>
                </div>

                <!-- Main Title -->
                <div class="space-y-2">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        Repositori Dokumen Akreditasi
                        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-teal-950 via-teal-900 to-cyan-900">
                            Ponpes MIC Suryanata Samarinda
                        </span>
                    </h1>
                    <p class="text-sm sm:text-base text-slate-800 max-w-2xl leading-relaxed font-medium">
                        Pusat arsip berkas bukti fisik, instrumen evaluasi diri, dan dokumen penjaminan mutu akreditasi untuk unit <span class="text-slate-950 font-bold">Madrasah Aliyah (MA)</span>, <span class="text-slate-950 font-bold">Madrasah Tsanawiyah (MTs)</span>, dan <span class="text-slate-950 font-bold">Madrasah Diniyah (Madin)</span> Pondok Pesantren Muslimin Indonesia Center.
                    </p>
                </div>

                <!-- Institutional Contact & Address Bar -->
                <div class="flex flex-wrap items-center gap-y-2 gap-x-6 text-xs text-slate-700 pt-2 border-t border-teal-700/20 font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Jl. Pangeran Suryanata, Air Putih, Kec. Samarinda Ulu, Samarinda, Kaltim</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-cyan-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Sistem Keamanan Dokumen: Private Storage & Token Akses</span>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#katalog-section" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-teal-800 to-emerald-800 hover:from-teal-900 hover:to-emerald-900 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Eksplorasi Arsip Dokumen
                    </a>
                    @if($hasValidToken && $activeToken)
                        <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-teal-950 bg-white/95 border border-teal-300 shadow-xs backdrop-blur-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping shrink-0"></span>
                            <span>Akses Asesor: <strong>{{ $activeToken->target_user }}</strong> (1 Token Buka Semua Dokumen)</span>
                        </div>
                    @else
                        <button type="button" onclick="openTokenCheckDirect()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-teal-950 bg-white/90 hover:bg-white border border-teal-300 shadow-xs backdrop-blur-xs transition-all hover:shadow-sm cursor-pointer">
                            <svg class="w-4 h-4 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                            Punya Token Asesor? (Buka Semua Berkas)
                        </button>
                    @endif
                </div>
            </div>

            <!-- Right Hero Card / Official MIC Logo Component -->
            <div class="lg:col-span-4">
                <div class="bg-white/85 backdrop-blur-md rounded-3xl border border-teal-100 p-6 shadow-xl relative overflow-hidden text-center">
                    <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-teal-200/30 rounded-full blur-2xl"></div>

                    <!-- Official MIC Emblem Logo -->
                    <div class="inline-block relative mb-4 p-2.5 bg-white rounded-2xl shadow-md border-2 border-teal-300/80">
                        <img src="{{ asset('images/logo-mic.png') }}" 
                             onerror="this.onerror=null; this.src='{{ asset('images/logo-placeholder.svg') }}';" 
                             alt="Logo Pondok Pesantren MIC Suryanata" 
                             class="w-24 h-24 sm:w-28 sm:h-28 object-contain mx-auto transition-transform duration-300 hover:scale-105"
                             style="width: 100px; height: 100px; max-width: 100px; max-height: 100px; object-fit: contain;"
                             id="hero-mic-logo">
                        <span class="absolute -bottom-2 -right-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-800 text-white shadow-xs">
                            MIC 2026
                        </span>
                    </div>

                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                        Pondok Pesantren MIC
                    </h2>
                    <p class="text-xs text-teal-800 font-semibold mb-4">
                        Muslimin Indonesia Center Suryanata Samarinda
                    </p>

                    <div class="bg-teal-50/90 rounded-xl p-3.5 border border-teal-200/80 text-left space-y-2 text-xs shadow-2xs">
                        <div class="flex justify-between items-center text-slate-700 font-medium">
                            <span>Status Asesmen:</span>
                            <span class="font-bold text-emerald-700 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-ping"></span>
                                Siap Akreditasi
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-slate-700 font-medium">
                            <span>Standar Digunakan:</span>
                            <span class="font-bold text-slate-900">9 Kriteria Standar</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-700 font-medium">
                            <span>Unit Tercakup:</span>
                            <span class="font-bold text-slate-900">MA, MTs & Madin</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@if($hasValidToken && $activeToken)
    <!-- Active Asesor Session Notice (1 Token Unlocks All Documents) -->
    <div class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-2 mb-6">
        <div class="rounded-2xl p-4 sm:p-5 shadow-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border border-teal-200" style="background: linear-gradient(135deg, #48D1CC 0%, #3bbdb9 60%, #e6faf9 100%);">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-white/50 backdrop-blur-xs flex items-center justify-center shrink-0 border border-white/80 shadow-xs text-teal-950">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 016 0h2a5 5 0 00-5-5z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-extrabold text-sm text-teal-950 uppercase tracking-wider">Akses Asesor Terverifikasi (1 Token Membuka Seluruh Dokumen)</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-900 text-white shadow-2xs">Semua Berkas Terbuka</span>
                    </div>
                    <p class="text-xs text-teal-900 font-medium mt-1 leading-relaxed">
                        Asesor: <strong class="font-bold text-teal-950">{{ $activeToken->target_user }}</strong> &bull; Sisa Waktu Sesi: <span class="font-mono font-bold text-teal-950">{{ $activeToken->remaining_time_text }}</span> &bull; Seluruh dokumen akreditasi di bawah terbuka otomatis tanpa perlu input token berulang.
                    </p>
                </div>
            </div>
            <form action="{{ route('token.logout') }}" method="POST" class="shrink-0" data-confirm="Apakah Anda ingin mengakhiri sesi asesmen ini? Seluruh dokumen akreditasi akan kembali terkunci." data-confirm-title="Kunci Kembali Seluruh Dokumen">
                @csrf
                <button type="submit" class="px-4 py-2.5 text-xs font-bold rounded-xl bg-white text-teal-950 hover:bg-teal-50 border border-teal-300 shadow-sm transition-all flex items-center gap-1.5 cursor-pointer hover:shadow">
                    <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Kunci Kembali / Selesai</span>
                </button>
            </form>
        </div>
    </div>
@endif

<!-- Section Widget Statistik -->
<section id="stats-section" class="relative -mt-6 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Box 1: Total Dokumen -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-brand-50 border border-brand-200 flex items-center justify-center text-brand-700 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Dokumen</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['total_documents']) }}</h3>
                    <span class="text-xs text-brand-600 font-semibold">Berkas</span>
                </div>
                <p class="text-[11px] text-slate-400">Tersimpan di Private Storage</p>
            </div>
        </div>

        <!-- Box 2: Total Views & Kunjungan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-sky-50 border border-sky-200 flex items-center justify-center text-sky-700 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Tayangan</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['total_views']) }}</h3>
                    <span class="text-xs text-sky-600 font-semibold">Views</span>
                </div>
                <p class="text-[11px] text-slate-400">Kunjungan Terpantau</p>
            </div>
        </div>

        <!-- Box 3: Total Unduhan / Akses Dokumen -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-50 border border-teal-200 flex items-center justify-center text-teal-700 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Akses / Unduhan</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['total_downloads']) }}</h3>
                    <span class="text-xs text-teal-600 font-semibold">Akses</span>
                </div>
                <p class="text-[11px] text-slate-400">Streaming PDF Asesor</p>
            </div>
        </div>

        <!-- Box 4: Kriteria & Kategori -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Struktur Standar</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-2xl font-extrabold text-slate-900">{{ $stats['total_criterias'] }}</h3>
                    <span class="text-xs text-amber-700 font-semibold">Kriteria / {{ $stats['total_categories'] }} Kategori</span>
                </div>
                <p class="text-[11px] text-slate-400">Instrumen Akreditasi</p>
            </div>
        </div>
    </div>
</section>

<!-- Main Directory: Live Filter & Search & Compact Document List -->
<section id="katalog-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16">
    <!-- Section Title & Info -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
        <div>
            <span class="text-xs font-bold text-brand-700 uppercase tracking-wider">Katalog Dokumen Resmi</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Daftar Dokumen Bukti Fisik Akreditasi
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Tampilan daftar dokumen ringkas & padat. Gunakan pencarian dan filter untuk menavigasi dokumen.
            </p>
        </div>

        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Terbuka: Akses Langsung
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                Terkunci: Perlu Token Asesor
            </span>
        </div>
    </div>

    <!-- Live Filter & Search Toolbar (Card) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5 mb-6">
        <form id="filter-form" action="{{ route('home') }}" method="GET" class="space-y-3.5">
            <!-- Row 1: Search Input -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       id="search-input" 
                       name="q" 
                       value="{{ request('q') }}" 
                       placeholder="Cari judul dokumen, nomor SK, atau kata kunci..." 
                       class="w-full pl-10 pr-10 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all text-slate-800 placeholder-slate-400">
                <div id="search-spinner" class="hidden absolute inset-y-0 right-0 pr-3.5 flex items-center text-brand-600">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </div>
            </div>

            <!-- Row 2: Dropdowns Filter (Terpisah: Unit, Kriteria, Kategori, Tahun, Status) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Filter Unit -->
                <div>
                    <label for="unit-select" class="block text-xs font-semibold text-slate-600 mb-1">Unit Pendidikan</label>
                    <select id="unit-select" name="unit" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-2 text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="ALL">Semua Unit</option>
                        <option value="MA" {{ request('unit') == 'MA' ? 'selected' : '' }}>MA (Madrasah Aliyah)</option>
                        <option value="MTS" {{ request('unit') == 'MTS' ? 'selected' : '' }}>MTs (Madrasah Tsanawiyah)</option>
                        <option value="MADIN" {{ request('unit') == 'MADIN' ? 'selected' : '' }}>Madin (Madrasah Diniyah)</option>
                        <option value="PONPES" {{ request('unit') == 'PONPES' ? 'selected' : '' }}>Pondok Pesantren</option>
                    </select>
                </div>

                <!-- Filter Kriteria -->
                <div>
                    <label for="criteria-select" class="block text-xs font-semibold text-slate-600 mb-1">Kriteria Akreditasi</label>
                    <select id="criteria-select" name="criteria" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-2 text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="ALL">Semua Kriteria</option>
                        @foreach($criterias as $crit)
                            <option value="{{ $crit->id }}" {{ request('criteria') == $crit->id ? 'selected' : '' }}>
                                {{ $crit->code }} - {{ Str::limit($crit->name, 26) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Kategori -->
                <div>
                    <label for="category-select" class="block text-xs font-semibold text-slate-600 mb-1">Kategori Dokumen</label>
                    <select id="category-select" name="category" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-2 text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="ALL">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ Str::limit($cat->name, 26) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Tahun -->
                <div>
                    <label for="year-select" class="block text-xs font-semibold text-slate-600 mb-1">Tahun Dokumen</label>
                    <select id="year-select" name="year" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-2 text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="ALL">Semua Tahun</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status -->
                <div>
                    <label for="status-select" class="block text-xs font-semibold text-slate-600 mb-1">Status Proteksi</label>
                    <div class="flex items-center gap-1.5">
                        <select id="status-select" name="status" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-2 text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                            <option value="ALL">Semua Status</option>
                            <option value="unlocked" {{ request('status') == 'unlocked' ? 'selected' : '' }}>Terbuka</option>
                            <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>Terkunci</option>
                        </select>
                        <button type="button" onclick="resetFilters()" class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg border border-slate-200 transition-colors shrink-0" title="Reset Filter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Active Result Count & Documents List Container -->
    <div class="flex items-center justify-between mb-3 text-xs text-slate-500">
        <p>
            Menampilkan <span id="total-count" class="font-bold text-slate-800">{{ $documents->total() }}</span> berkas dokumen akreditasi
        </p>
    </div>

    <!-- Compact List Container -->
    <div id="document-container">
        @include('public.partials.document-list', ['documents' => $documents, 'hasValidToken' => $hasValidToken, 'activeToken' => $activeToken])
    </div>
</section>

<!-- ============================================================== -->
<!-- POP-UP / MODAL INPUT TOKEN AKSES                               -->
<!-- ============================================================== -->
<div id="token-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="relative bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-teal-100 overflow-hidden text-center">
        <!-- Top decorative banner with #48D1CC to white gradient -->
        <div class="absolute top-0 left-0 right-0 h-2" style="background: linear-gradient(90deg, #48D1CC 0%, #20B2AA 100%);"></div>

        <!-- Close Button -->
        <button type="button" onclick="closeTokenModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <!-- Icon Header -->
        <div class="w-13 h-13 rounded-2xl flex items-center justify-center mb-3 mx-auto shadow-sm border border-teal-200" style="background: linear-gradient(135deg, #e6faf9 0%, #c1f3f0 100%);">
            <svg class="w-7 h-7 text-teal-800" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
        </div>

        <div class="text-center mb-4">
            <h3 id="modal-heading-title" class="text-lg font-extrabold text-slate-900 tracking-tight">Aktivasi Token Akses Asesor</h3>
            <p id="modal-heading-desc" class="text-xs text-slate-600 max-w-xs mx-auto mt-1 leading-relaxed">
                Cukup masukkan <strong>1 token</strong> untuk membuka akses ke <strong>seluruh dokumen akreditasi</strong> sekaligus.
            </p>
        </div>

        <!-- Target Document Preview Card (Only displayed if clicked from a specific locked document button) -->
        <div id="modal-doc-preview" class="hidden bg-teal-50/60 border border-teal-200/80 rounded-xl p-3 mb-4 text-left">
            <div class="flex items-center gap-1.5 mb-1">
                <span id="modal-doc-unit" class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">UNIT</span>
                <span id="modal-doc-criteria" class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-200 text-slate-700">KRITERIA</span>
            </div>
            <h4 id="modal-doc-title" class="text-xs font-bold text-slate-800 line-clamp-2 leading-snug">
                Judul Dokumen Terpilih
            </h4>
        </div>

        <!-- Global Multi-Document Access Notice Badge -->
        <div id="modal-global-notice" class="bg-teal-50 border border-teal-200 rounded-xl p-3 mb-4 text-left flex items-start gap-2.5 text-xs text-teal-900 shadow-2xs">
            <svg class="w-4 h-4 text-teal-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Setelah token berhasil diverifikasi, <strong>semua dokumen</strong> di repositori ini langsung terbuka untuk Anda selama masa aktif token.</span>
        </div>

        <!-- Form Token Verification -->
        <form id="token-verify-form" onsubmit="handleTokenSubmit(event)">
            <input type="hidden" id="modal-document-id" name="document_id" value="">

            <div class="mb-4 text-left">
                <label for="access-token-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Kode Token Akses:
                </label>
                <input type="text" 
                       id="access-token-input" 
                       name="token" 
                       required 
                       placeholder="Contoh: MIC-ASESOR1" 
                       autocomplete="off"
                       class="w-full px-3.5 py-2.5 text-sm font-mono tracking-wider uppercase bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500 font-bold text-slate-900">
                <p class="text-[11px] text-slate-400 italic mt-1">
                    *Token diberikan resmi oleh Administrator kepada Asesor BAN-PDM/Kemenag.
                </p>
            </div>

            <!-- Error / Feedback Alert Box -->
            <div id="modal-alert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium text-left"></div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-2">
                <button type="button" onclick="closeTokenModal()" class="py-2.5 px-4 text-xs font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-verify-token" class="py-2.5 px-5 text-xs font-bold rounded-xl text-white shadow-sm flex items-center gap-1.5 transition-all transform hover:-translate-y-0.5 cursor-pointer" style="background: linear-gradient(135deg, #0f766e 0%, #047857 100%);">
                    <span id="btn-text">Buka Akses Dokumen</span>
                    <svg id="btn-spinner" class="hidden animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Live Filter & Search Logic
    const filterForm = document.getElementById('filter-form');
    const searchInput = document.getElementById('search-input');
    const searchSpinner = document.getElementById('search-spinner');
    const unitSelect = document.getElementById('unit-select');
    const criteriaSelect = document.getElementById('criteria-select');
    const categorySelect = document.getElementById('category-select');
    const yearSelect = document.getElementById('year-select');
    const statusSelect = document.getElementById('status-select');
    const documentContainer = document.getElementById('document-container');
    const totalCount = document.getElementById('total-count');

    let debounceTimer = null;

    function triggerLiveFilter() {
        if (searchSpinner) searchSpinner.classList.remove('hidden');

        const params = new URLSearchParams(new FormData(filterForm));
        const url = '{{ route("home") }}?' + params.toString();

        window.history.replaceState({}, '', url);

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (searchSpinner) searchSpinner.classList.add('hidden');
            if (documentContainer && data.html) {
                documentContainer.innerHTML = data.html;
            }
            if (totalCount && data.total !== undefined) {
                totalCount.innerText = data.total;
            }
        })
        .catch(err => {
            if (searchSpinner) searchSpinner.classList.add('hidden');
            console.error('Filter request error:', err);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(triggerLiveFilter, 300);
        });
    }

    [unitSelect, criteriaSelect, categorySelect, yearSelect, statusSelect].forEach(element => {
        if (element) {
            element.addEventListener('change', triggerLiveFilter);
        }
    });

    function resetFilters() {
        if (searchInput) searchInput.value = '';
        if (unitSelect) unitSelect.value = 'ALL';
        if (criteriaSelect) criteriaSelect.value = 'ALL';
        if (categorySelect) categorySelect.value = 'ALL';
        if (yearSelect) yearSelect.value = 'ALL';
        if (statusSelect) statusSelect.value = 'ALL';
        triggerLiveFilter();
    }

    // Modal Token Logic
    const tokenModal = document.getElementById('token-modal');
    const modalDocId = document.getElementById('modal-document-id');
    const modalDocTitle = document.getElementById('modal-doc-title');
    const modalDocUnit = document.getElementById('modal-doc-unit');
    const modalDocCriteria = document.getElementById('modal-doc-criteria');
    const tokenInput = document.getElementById('access-token-input');
    const modalAlert = document.getElementById('modal-alert');
    const btnVerify = document.getElementById('btn-verify-token');
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');

    function openTokenModal(docId, title, unitLabel, criteriaCode) {
        modalDocId.value = docId || '';
        const previewEl = document.getElementById('modal-doc-preview');
        const headingTitle = document.getElementById('modal-heading-title');
        const headingDesc = document.getElementById('modal-heading-desc');

        if (docId) {
            if (previewEl) previewEl.classList.remove('hidden');
            modalDocTitle.innerText = title || '';
            modalDocUnit.innerText = unitLabel || 'DOKUMEN';
            modalDocCriteria.innerText = criteriaCode || 'KRITERIA';
            if (headingTitle) headingTitle.innerText = 'Buka Dokumen Terkunci';
            if (headingDesc) headingDesc.innerHTML = 'Token ini akan membuka <strong>seluruh dokumen</strong> di repositori, termasuk dokumen ini.';
            btnText.innerText = 'Buka & Alirkan Dokumen';
        } else {
            if (previewEl) previewEl.classList.add('hidden');
            if (headingTitle) headingTitle.innerText = 'Aktivasi Token Akses Asesor';
            if (headingDesc) headingDesc.innerHTML = 'Cukup masukkan <strong>1 token</strong> untuk membuka akses ke <strong>seluruh dokumen akreditasi</strong> sekaligus.';
            btnText.innerText = 'Buka Akses Dokumen';
        }
        
        tokenInput.value = '';
        hideModalAlert();
        tokenModal.classList.remove('hidden');
        setTimeout(() => tokenInput.focus(), 100);
    }

    function openTokenCheckDirect() {
        openTokenModal(null);
    }

    function closeTokenModal() {
        tokenModal.classList.add('hidden');
        hideModalAlert();
    }

    function showModalAlert(message, isSuccess = false) {
        modalAlert.classList.remove('hidden');
        if (isSuccess) {
            modalAlert.className = 'mb-4 p-3 rounded-xl text-xs font-medium text-left bg-emerald-50 border border-emerald-200 text-emerald-800';
            modalAlert.innerText = message;
        } else {
            modalAlert.className = 'mb-4 p-3 rounded-xl text-xs font-medium text-left bg-rose-50 border border-rose-200 text-rose-800';
            modalAlert.innerText = message;
        }
    }

    function hideModalAlert() {
        modalAlert.classList.add('hidden');
        modalAlert.innerText = '';
    }

    function handleTokenSubmit(event) {
        event.preventDefault();
        const docId = modalDocId.value;
        const tokenVal = tokenInput.value.trim();

        if (!tokenVal) {
            showModalAlert('Silakan ketikkan kode token akses terlebih dahulu.');
            return;
        }

        btnVerify.disabled = true;
        btnText.innerText = 'Memverifikasi...';
        btnSpinner.classList.remove('hidden');
        hideModalAlert();

        fetch('{{ route("token.verify") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: JSON.stringify({ document_id: docId || null, token: tokenVal })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            btnVerify.disabled = false;
            btnText.innerText = docId ? 'Buka & Alirkan Dokumen' : 'Buka Akses Dokumen';
            btnSpinner.classList.add('hidden');

            if (res.body.success) {
                closeTokenModal();

                // Trigger centered success modal with quick loading animation
                if (typeof window.showSuccessWithQuickLoading === 'function') {
                    window.showSuccessWithQuickLoading(
                        res.body.message || `Token Valid (${res.body.target_user})! Seluruh berkas akreditasi kini terbuka untuk Anda.`,
                        'Akses Repositori Terbuka!'
                    );
                }

                // If specific document was requested, open in new tab
                if (res.body.stream_url) {
                    setTimeout(() => {
                        window.open(res.body.stream_url, '_blank');
                    }, 500);
                }

                // Reload page after 1.3 seconds so all table rows show "Akses Terbuka" and the session banner appears
                setTimeout(() => {
                    window.location.reload();
                }, 1300);
            } else {
                showModalAlert(res.body.message || 'Token tidak valid atau telah kedaluwarsa.');
            }
        })
        .catch(err => {
            btnVerify.disabled = false;
            btnText.innerText = docId ? 'Buka & Alirkan Dokumen' : 'Buka Akses Dokumen';
            btnSpinner.classList.add('hidden');
            showModalAlert('Terjadi kendala jaringan saat memverifikasi token.');
            console.error('Verify error:', err);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !tokenModal.classList.contains('hidden')) {
            closeTokenModal();
        }
    });
</script>
@endpush
