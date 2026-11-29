@extends('layouts.app')

@section('title', 'Akses Dokumen Terproteksi')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl p-8 sm:p-12 relative overflow-hidden">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mx-auto mb-6 shadow-sm">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 mb-3">
            Status Dokumen: Terproteksi
        </span>

        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-3">
            Akses Berkas Dibatasi
        </h2>

        <p class="text-sm text-slate-600 leading-relaxed max-w-md mx-auto mb-6">
            {{ $message ?? 'Dokumen ini diproteksi ketat. Silakan login menggunakan akun terverifikasi untuk membuka berkas ini.' }}
        </p>

        @if(isset($document))
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 max-w-md mx-auto mb-6 text-left">
                <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Dokumen yang Dituju</div>
                <div class="text-sm font-bold text-slate-800">{{ $document->title }}</div>
                <div class="text-xs text-slate-500 mt-1">Kategori: {{ $document->category ? $document->category->name : 'Umum' }}</div>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-brand-700 to-teal-600 hover:from-brand-800 hover:to-teal-700 shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Masuk ke Akun
            </a>
        </div>
    </div>
</div>
@endsection
