@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-br from-brand-600 to-brand-800 rounded-3xl p-8 text-white shadow-lg relative overflow-hidden">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute bottom-0 right-32 -mb-16 w-48 h-48 rounded-full bg-brand-400/20 blur-xl"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p class="text-brand-100 max-w-xl text-sm leading-relaxed">
                    Anda login sebagai Guru. Anda dapat mengunggah dan mengelola dokumen bukti fisik akreditasi milik Anda di repositori ini.
                </p>
            </div>
            <div class="shrink-0 flex gap-3">
                <a href="{{ route('guru.documents.create') }}" class="px-5 py-2.5 rounded-xl bg-white text-brand-700 font-bold text-sm shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                    + Upload Dokumen Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total Dokumen Anda -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-start gap-4 shadow-2xs hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Total Dokumen Anda</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-3xl font-black text-slate-900 leading-none">{{ $totalDocuments }}</h3>
                    <span class="text-xs font-semibold text-slate-400">Berkas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Documents -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Dokumen Terbaru Anda</h3>
                <p class="text-xs text-slate-500 mt-0.5">5 berkas fisik PDF yang terakhir kali Anda unggah.</p>
            </div>
            <a href="{{ route('guru.documents.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-800 transition-colors">
                Lihat Semua &rarr;
            </a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentDocuments as $doc)
                <div class="p-4 sm:px-6 hover:bg-slate-50/50 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0 text-red-500 shadow-sm mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-slate-900 truncate mb-1">
                                {{ $doc->title }}
                            </h4>
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-medium text-slate-500">
                                @if($doc->category)
                                    <span class="px-2 py-0.5 bg-slate-100 rounded text-slate-700 font-semibold">{{ $doc->category->name }}</span>
                                @endif
                                <span>{{ $doc->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('document.stream', $doc->id) }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-bold text-brand-700 bg-brand-50 hover:bg-brand-100 transition-colors">
                            Buka
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400 text-sm">
                    Belum ada dokumen yang diunggah.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
