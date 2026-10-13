@extends('layouts.admin')

@section('title', 'Manajemen Akun Guru')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen Akun Guru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola dan verifikasi pendaftaran akun Guru untuk akses repositori.</p>
        </div>
    </div>

    <!-- TABEL GURU -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 min-w-[200px]">Nama Guru & Username</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4 text-center">Status Akun</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Dokumen</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($gurus as $idx => $guru)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- No -->
                            <td class="py-4 px-4 text-center font-mono text-xs text-slate-400">
                                {{ $gurus->firstItem() + $idx }}
                            </td>

                            <!-- Nama & Username -->
                            <td class="py-4 px-4 max-w-sm">
                                <div class="font-bold text-slate-900 text-sm mb-0.5">
                                    {{ $guru->name }}
                                </div>
                                <div class="text-[11px] text-slate-400 font-mono">
                                    {{ $guru->username }}
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="py-4 px-4">
                                {{ $guru->email }}
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4 text-center">
                                @if($guru->status_akun === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Menunggu ACC
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @endif
                            </td>

                            <!-- Jumlah Dokumen -->
                            <td class="py-4 px-4 text-center">
                                <span class="px-2 py-1 bg-slate-100 text-slate-700 font-bold rounded-lg text-xs">
                                    {{ $guru->documents_count ?? 0 }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    @if($guru->status_akun === 'pending')
                                        <form action="{{ route('admin.gurus.acc', $guru->id) }}" method="POST" class="inline" data-confirm="Setujui (ACC) akun guru ini agar dapat masuk ke sistem?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-sm" title="Terima Akun">
                                                ACC Akun
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.gurus.destroy', $guru->id) }}" method="POST" class="inline" data-confirm="Hapus akun guru ini? Semua dokumen yang diunggah guru ini juga akan terhapus." data-confirm-title="Hapus Akun Guru">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors border border-transparent hover:border-rose-200" title="Hapus Akun">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Tidak ada data guru yang mendaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
            <p>
                Menampilkan <span class="font-bold text-slate-800">{{ $gurus->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-800">{{ $gurus->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $gurus->total() }}</span> total guru
            </p>
            <div>
                {{ $gurus->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
