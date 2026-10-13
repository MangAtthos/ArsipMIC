@extends('layouts.admin')

@section('title', 'Dashboard Administrator')

@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                Dashboard Repositori Akreditasi
            </h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Panel kontrol terpusat untuk berkas akreditasi, proteksi dokumen, dan manajemen token asesor.
            </p>
        </div>

        <div class="flex items-center gap-2.5">

            <a href="{{ route('admin.documents.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Unggah Dokumen PDF
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Stat 1: Total Dokumen -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Dokumen</span>
                <span class="w-9 h-9 rounded-xl bg-brand-50 border border-brand-200 flex items-center justify-center text-brand-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mb-1">{{ $stats['total_documents'] }}</div>

        </div>

        <!-- Stat 4: Struktur Standar -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kriteria & Kategori</span>
                <span class="w-9 h-9 rounded-xl bg-teal-50 border border-teal-200 flex items-center justify-center text-teal-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mb-1">{{ $stats['total_criterias'] }} <span class="text-sm font-semibold text-slate-400">/ {{ $stats['total_categories'] }}</span></div>
            <p class="text-xs text-slate-400">Dapat dikelola dinamis di admin</p>
        </div>
    </div>



    <!-- Two Columns: Recent Documents & Active Tokens -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Documents Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Dokumen Terbaru</h2>
                <a href="{{ route('admin.documents.index') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800">
                    Lihat Semua &rarr;
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentDocuments as $doc)
                    <div class="p-4 hover:bg-slate-50 flex items-center justify-between gap-4 transition-colors">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="text-[10px] font-medium text-slate-400">Public</span>
                            </div>
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 truncate">
                                {{ $doc->title }}
                            </h3>
                            <p class="text-[11px] text-slate-400 truncate">
                                {{ $doc->category?->name ?? 'Uncategorized' }} &bull; {{ $doc->criteria?->code ?? '-' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('document.stream', $doc->id) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-brand-700 hover:bg-brand-50 rounded-lg transition-colors" title="Lihat PDF">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="{{ route('admin.documents.edit', $doc->id) }}" class="p-1.5 text-slate-400 hover:text-sky-700 hover:bg-sky-50 rounded-lg transition-colors" title="Edit Dokumen">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-400">Belum ada dokumen yang diunggah.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
