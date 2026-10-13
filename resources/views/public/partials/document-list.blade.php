@if($documents->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-xs">
        <div class="w-14 h-14 mx-auto mb-3.5 rounded-full bg-brand-50 border border-brand-200 flex items-center justify-center text-brand-600">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Dokumen Tersedia</h3>
        <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
            Repositori dokumen akreditasi saat ini belum memiliki berkas terunggah atau tidak ada dokumen yang cocok dengan filter yang dipilih.
        </p>
        <button type="button" onclick="resetFilters()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold rounded-lg text-brand-700 bg-brand-50 hover:bg-brand-100 border border-brand-200 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Reset Filter
        </button>
    </div>
@else
    <!-- COMPACT LIST VIEW OF DOCUMENTS (Clean & Non-Bulky) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-3 w-10 text-center">No</th>
                        <th class="py-3 px-4 min-w-[280px]">Judul Dokumen Akreditasi</th>
                        <th class="py-3 px-3 whitespace-nowrap">Unit</th>
                        <th class="py-3 px-3 whitespace-nowrap">Kriteria</th>
                        <th class="py-3 px-3 whitespace-nowrap">Kategori</th>
                        <th class="py-3 px-3 whitespace-nowrap">Tahun</th>
                        <th class="py-3 px-3 whitespace-nowrap text-center">Status</th>
                        <th class="py-3 px-4 whitespace-nowrap text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($documents as $idx => $doc)
                        @php
                            $badge = $doc->unit_badge;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <!-- No -->
                            <td class="py-3.5 px-3 text-center text-xs font-mono text-slate-400">
                                {{ $documents->firstItem() + $idx }}
                            </td>

                            <!-- Judul Dokumen -->
                            <td class="py-3.5 px-4 max-w-md">
                                <div class="font-bold text-slate-900 group-hover:text-brand-700 transition-colors leading-snug">
                                    {{ $doc->title }}
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        PDF &bull; {{ $doc->formatted_file_size }}
                                    </span>
                                    <span>&bull;</span>
                                    <span>{{ $doc->views_count }} views</span>
                                </div>
                            </td>

                            <!-- Unit -->
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $badge['bg'] }}">
                                    {{ $doc->unit }}
                                </span>
                            </td>

                            <!-- Kriteria -->
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @if($doc->criteria)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200/80" title="{{ $doc->criteria->name }}">
                                        {{ $doc->criteria->code }}
                                    </span>
                                @else
                                    <span class="text-[11px] text-slate-400">-</span>
                                @endif
                            </td>

                            <!-- Kategori -->
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="text-xs text-brand-800 font-semibold truncate max-w-[150px] inline-block" title="{{ $doc->category?->name }}">
                                    {{ $doc->category?->name ?? 'Umum' }}
                                </span>
                            </td>

                            <!-- Tahun -->
                            <td class="py-3.5 px-3 whitespace-nowrap text-xs font-semibold text-slate-700">
                                {{ $doc->year }}
                            </td>

                            @php
                                $canAccess = !$doc->is_locked || ($hasValidToken ?? false);
                            @endphp

                            <!-- Status (Locked / Unlocked / Unlocked via Asesor) -->
                            <td class="py-3.5 px-3 whitespace-nowrap text-center">
                                @if(!$doc->is_locked)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 016 0h2a5 5 0 00-5-5z" />
                                        </svg>
                                        Terbuka
                                    </span>
                                @elseif($canAccess)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200 shadow-2xs" title="Akses penuh terbuka melalui Token Asesor">
                                        <svg class="w-3 h-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 016 0h2a5 5 0 00-5-5z" />
                                        </svg>
                                        Akses Terbuka
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        <svg class="w-3 h-3 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                        </svg>
                                        Terkunci
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi (Tombol Buka PDF) -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                @if($canAccess)
                                    <a href="{{ route('document.stream', $doc->id) }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-lg text-white bg-gradient-to-r from-teal-800 to-emerald-800 hover:from-teal-900 hover:to-emerald-900 shadow-2xs transition-all transform hover:-translate-y-0.5">
                                        <svg class="w-3.5 h-3.5 text-teal-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Buka PDF</span>
                                    </a>
                                @else
                                    <button type="button" 
                                            onclick="openTokenModal({{ $doc->id }}, '{{ addslashes($doc->title) }}', '{{ $badge['label'] }}', '{{ $doc->criteria?->code ?? '' }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-lg text-amber-900 bg-amber-100 hover:bg-amber-200 border border-amber-300 transition-colors shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-amber-700" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Buka (Token)</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="p-3.5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
            <p>
                Menampilkan <span class="font-bold text-slate-800">{{ $documents->firstItem() ?? 0 }}</span> - <span class="font-bold text-slate-800">{{ $documents->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $documents->total() }}</span> total arsip
            </p>
            <div>
                {{ $documents->links() }}
            </div>
        </div>
    </div>
@endif
