@extends('layouts.admin')

@section('title', 'Manajemen Dokumen Berkas')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen Dokumen Berkas</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola berkas bukti fisik arsip madrasah dengan pengelompokan Kategori secara terstruktur.</p>
        </div>
        <div>
            <a href="{{ route('admin.documents.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Dokumen PDF Baru
            </a>
        </div>
    </div>

    <!-- FILTER TOOLBAR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
        <form action="{{ route('admin.documents.index') }}" method="GET" class="flex flex-wrap items-end gap-3">

            <div class="flex-1 min-w-[200px]">
                <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Cari Judul / Berkas</label>
                <div class="relative">
                    <input type="text" 
                           name="q" 
                           id="search" 
                           value="{{ request('q') }}" 
                           placeholder="Ketik kata kunci judul dokumen..." 
                           class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg pl-8 pr-3 py-2 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <div class="w-48">
                <label for="category" class="block text-xs font-semibold text-slate-600 mb-1">Kategori Berkas</label>
                <select name="category" id="category" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-2 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    <option value="ALL">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-48">
                <label for="uploader" class="block text-xs font-semibold text-slate-600 mb-1">Pengunggah Dokumen</label>
                <select name="uploader" id="uploader" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-2 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    <option value="">Semua Pengunggah</option>
                    <option value="admin" {{ request('uploader') == 'admin' ? 'selected' : '' }}>Hanya Admin</option>
                    <option value="guru" {{ request('uploader') == 'guru' ? 'selected' : '' }}>Hanya Guru (Semua)</option>
                    @if(isset($gurus) && count($gurus) > 0)
                        <optgroup label="Pilih Guru Spesifik">
                            @foreach($gurus as $g)
                                <option value="user_{{ $g->id }}" {{ request('user_id') == $g->id ? 'selected' : '' }} onclick="document.getElementById('user_id_input').value='{{ $g->id }}'">
                                    Guru: {{ $g->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
                @if(request('user_id'))
                    <input type="hidden" name="user_id" id="user_id_input" value="{{ request('user_id') }}">
                @endif
            </div>

            <div class="flex gap-2">
                <button type="submit" class="py-2 px-4 text-xs font-bold rounded-lg text-white bg-slate-900 hover:bg-slate-800 transition-colors" title="Terapkan Filter">
                    Filter
                </button>
                <a href="{{ route('admin.documents.index') }}" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg border border-slate-200 transition-colors" title="Reset Semua Filter">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </a>
            </div>
        </form>
    </div>

    @if(request('category') || request('uploader') || request('user_id') || request('q'))
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="font-semibold text-slate-500">Filter Aktif:</span>

            @if(request('category') && request('category') !== 'ALL')
                @php $catObj = $categories->firstWhere('id', request('category')); @endphp
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-sky-50 text-sky-700 border border-sky-200 font-medium">
                    Kategori: {{ $catObj ? $catObj->name : request('category') }}
                    <a href="{{ route('admin.documents.index', request()->except('category')) }}" class="hover:text-rose-600 ml-0.5">&times;</a>
                </span>
            @endif

            @if(request('uploader'))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-purple-50 text-purple-700 border border-purple-200 font-medium">
                    Pengunggah: {{ request('uploader') === 'admin' ? 'Hanya Admin' : 'Hanya Guru' }}
                    <a href="{{ route('admin.documents.index', request()->except('uploader')) }}" class="hover:text-rose-600 ml-0.5">&times;</a>
                </span>
            @endif

            @if(request('user_id'))
                @php $guruUser = $gurus->firstWhere('id', request('user_id')); @endphp
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-teal-50 text-teal-700 border border-teal-200 font-medium">
                    Guru: {{ $guruUser ? $guruUser->name : 'ID ' . request('user_id') }}
                    <a href="{{ route('admin.documents.index', request()->except('user_id')) }}" class="hover:text-rose-600 ml-0.5">&times;</a>
                </span>
            @endif

            @if(request('q'))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 border border-slate-200 font-medium">
                    Kata Kunci: "{{ request('q') }}"
                    <a href="{{ route('admin.documents.index', request()->except('q')) }}" class="hover:text-rose-600 ml-0.5">&times;</a>
                </span>
            @endif

            <a href="{{ route('admin.documents.index') }}" class="text-xs text-rose-600 hover:underline font-semibold ml-2">
                Hapus Semua Filter
            </a>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 min-w-[240px]">Judul Dokumen</th>
                        <th class="py-3.5 px-4 min-w-[160px]">Pengunggah</th>
                        <th class="py-3.5 px-4 min-w-[200px] bg-sky-50/40 border-l border-slate-100">
                            <span class="flex items-center gap-1 text-sky-800">
                                Kategori
                            </span>
                        </th>
                        <th class="py-3.5 px-4 whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($documents as $idx => $doc)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4 text-center font-mono text-xs text-slate-400">
                                {{ $documents->firstItem() + $idx }}
                            </td>
                            <td class="py-4 px-4 max-w-sm">
                                <div class="font-bold text-slate-900 text-sm mb-1 leading-snug">
                                    {{ $doc->title }}
                                </div>
                                @if($doc->description)
                                    <div class="text-[11px] text-slate-500 line-clamp-1">
                                        {{ $doc->description }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($doc->user)
                                    @if($doc->user->role === 'admin')
                                        <div class="flex items-center gap-1.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                                Admin
                                            </span>
                                            <span class="text-xs font-bold text-slate-800">{{ $doc->user->name }}</span>
                                        </div>
                                    @else
                                        <div class="flex flex-col">
                                            <div class="flex items-center gap-1.5">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                                    Guru
                                                </span>
                                                <span class="text-xs font-bold text-slate-800">{{ $doc->user->name }}</span>
                                            </div>
                                            <span class="text-[10px] text-slate-400 font-mono mt-0.5">@ {{ $doc->user->username }}</span>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400 italic">Sistem / -</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 bg-sky-50/20 border-l border-slate-100">
                                @if($doc->category)
                                    <a href="{{ route('admin.documents.index', ['category' => $doc->category->id]) }}" 
                                       class="inline-flex items-center gap-1 text-xs font-bold text-sky-800 hover:text-sky-950 hover:underline">
                                        <span class="line-clamp-2 leading-tight">{{ $doc->category->name }}</span>
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tanpa Kategori</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('document.stream', $doc->id) }}" target="_blank" class="p-2 text-slate-500 hover:text-brand-700 hover:bg-brand-50 rounded-lg transition-colors" title="Lihat PDF">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </a>
                                    <a href="{{ route('admin.documents.edit', $doc->id) }}" class="p-2 text-slate-500 hover:text-sky-700 hover:bg-sky-50 rounded-lg transition-colors" title="Edit Metadata">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    </a>
                                    <form action="{{ route('admin.documents.destroy', $doc->id) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus berkas dokumen ini secara permanen?" data-confirm-title="Hapus Dokumen" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Dokumen">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                Tidak ada data dokumen yang ditemukan sesuai filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
            <p>
                Menampilkan <span class="font-bold text-slate-800">{{ $documents->firstItem() ?? 0 }}</span> sampai <span class="font-bold text-slate-800">{{ $documents->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $documents->total() }}</span> total dokumen
            </p>
            <div>
                {{ $documents->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
