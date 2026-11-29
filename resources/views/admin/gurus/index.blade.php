@extends('layouts.admin')

@section('title', 'Manajemen & Verifikasi Akun Guru')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen & Verifikasi Akun Guru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Periksa data pendaftar (Nomor HP & Email), verifikasi pendaftaran akun, dan kelola berkas akreditasi guru.</p>
        </div>
    </div>

    @if(session('password_reset_info'))
        <div class="p-4 bg-emerald-50 border-2 border-emerald-300 rounded-2xl flex items-start justify-between gap-4 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <div>
                    <h4 class="text-sm font-extrabold text-emerald-950">Kata Sandi Berhasil Direset!</h4>
                    <p class="text-xs text-emerald-800 mt-0.5">Sampaikan informasi akun dan kata sandi baru ini kepada guru yang bersangkutan agar dapat login:</p>
                    <div class="mt-2.5 inline-flex flex-wrap items-center gap-3 p-2.5 bg-white rounded-xl border border-emerald-200 text-xs shadow-2xs">
                        <div><span class="text-slate-400 font-bold">Nama Guru:</span> <span class="font-bold text-slate-800">{{ session('password_reset_info')['name'] }}</span></div>
                        <div class="text-slate-300">•</div>
                        <div><span class="text-slate-400 font-bold">Username:</span> <span class="font-mono font-bold text-teal-800">{{ session('password_reset_info')['username'] }}</span></div>
                        <div class="text-slate-300">•</div>
                        <div><span class="text-slate-400 font-bold">Kata Sandi Baru:</span> <span class="font-mono font-black text-emerald-700 bg-emerald-100/80 px-2.5 py-0.5 rounded-lg border border-emerald-300 select-all">{{ session('password_reset_info')['password'] }}</span></div>
                    </div>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1 rounded-lg hover:bg-emerald-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- TABEL GURU -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 min-w-[180px]">Nama Guru & Username</th>
                        <th class="py-3.5 px-4">No HP</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4 text-center">Status Akun</th>
                        <th class="py-3.5 px-4 text-center">Dokumen</th>
                        <th class="py-3.5 px-4 text-center min-w-[160px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($gurus as $idx => $guru)
                        @php
                            $docsPayload = $guru->documents->map(function($d) {
                                return [
                                    'id' => $d->id,
                                    'title' => $d->title,
                                    'category_name' => $d->category ? $d->category->name : 'Tanpa Kategori',
                                    'created_at' => $d->created_at ? $d->created_at->translatedFormat('d M Y, H:i') . ' WIB' : '-',
                                    'stream_url' => route('document.stream', $d->id),
                                    'edit_url' => route('admin.documents.edit', $d->id),
                                ];
                            });
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- No -->
                            <td class="py-4 px-4 text-center font-mono text-xs text-slate-400">
                                {{ $gurus->firstItem() + $idx }}
                            </td>

                            <!-- Nama & Username -->
                            <td class="py-4 px-4 max-w-xs">
                                <div class="font-bold text-slate-900 text-sm mb-0.5">
                                    {{ $guru->name }}
                                </div>
                                <div class="text-[11px] text-teal-800 font-mono font-semibold flex items-center gap-1">
                                    <span>@</span>{{ $guru->username }}
                                </div>
                            </td>

                            <!-- No HP -->
                            <td class="py-4 px-4 font-mono text-xs text-slate-700">
                                @if($guru->phone)
                                    <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 rounded-md font-semibold tracking-wider">
                                        {{ $guru->phone }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">-</span>
                                @endif
                            </td>

                            <!-- Email -->
                            <td class="py-4 px-4 text-slate-600">
                                {{ $guru->email }}
                            </td>

                            <!-- Status Akun -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($guru->status_akun === 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif (Terverifikasi)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200" title="Menunggu verifikasi kode email dari guru">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Belum Verifikasi
                                    </span>
                                @endif
                            </td>

                            <!-- Jumlah Dokumen -->
                            <td class="py-4 px-4 text-center">
                                                            <button type="button"
                                                                    onclick="openGuruModal(this)"
                                                                    data-id="{{ $guru->id }}"
                                                                    data-name="{{ $guru->name }}"
                                                                    data-username="{{ $guru->username }}"
                                                                    data-phone="{{ $guru->phone ?? '-' }}"
                                                                    data-email="{{ $guru->email }}"
                                                                    data-status="{{ $guru->status_akun }}"
                                                                    data-created="{{ $guru->created_at ? $guru->created_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}"
                                                                    data-reset-url="{{ route('admin.gurus.reset-password', $guru->id) }}"
                                                                    data-documents='@json($docsPayload)'
                                                                    data-filter-url="{{ route('admin.documents.index', ['user_id' => $guru->id]) }}"
                                                                    class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 hover:bg-teal-50 hover:text-teal-800 text-slate-700 font-bold rounded-lg text-xs transition-colors border border-slate-200"
                                                                    title="Klik untuk melihat data pendaftar & berkas yang diunggah guru ini">
                                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                                <span>{{ $guru->documents_count ?? 0 }} Berkas</span>
                                                            </button>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Tombol Cek Berkas & Aktivitas (Modal) -->
                                                                        <button type="button"
                                                                                onclick="openGuruModal(this)"
                                                                                data-id="{{ $guru->id }}"
                                                                                data-name="{{ $guru->name }}"
                                                                                data-username="{{ $guru->username }}"
                                                                                data-phone="{{ $guru->phone ?? '-' }}"
                                                                                data-email="{{ $guru->email }}"
                                                                                data-status="{{ $guru->status_akun }}"
                                                                                data-created="{{ $guru->created_at ? $guru->created_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}"
                                                                                data-reset-url="{{ route('admin.gurus.reset-password', $guru->id) }}"
                                                                                data-documents='@json($docsPayload)'
                                                                                data-filter-url="{{ route('admin.documents.index', ['user_id' => $guru->id]) }}"
                                                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg text-slate-700 bg-slate-100 hover:bg-teal-50 hover:text-teal-800 border border-slate-200 hover:border-teal-300 transition-colors"
                                                                                title="Periksa Data Pendaftar, Status Akun, & Aktivitas Unggahan">
                                                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                                            </svg>
                                                                            <span>Cek Berkas & Aktivitas</span>
                                                                        </button>

                                    <!-- Tombol Hapus -->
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

<!-- ========================================== -->
<!-- MODAL DETAIL & VERIFIKASI BERKAS GURU      -->
<!-- ========================================== -->
<div id="guruDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop Gelap -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeGuruModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-slate-200" onclick="event.stopPropagation()">
            
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-brand-700 via-teal-600 to-cyan-600 px-6 py-4 flex items-center justify-between text-white border-b border-teal-200/30">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-teal-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white tracking-tight" id="modal-title">
                            Verifikasi Berkas & Aktivitas Guru
                        </h3>
                        <p class="text-xs text-teal-100">Periksa data pendaftar dan daftar berkas akreditasi yang diunggah oleh guru ini.</p>
                    </div>
                </div>
                <button type="button" onclick="closeGuruModal()" class="text-teal-100 hover:text-white p-1 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
                        <div class="p-6 space-y-6 max-h-[80vh] overflow-y-auto">

                            <!-- Data Pendaftar -->
                            <div class="space-y-3 bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs">
                                <div>
                                    <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</span>
                                    <span id="modalGuruName" class="text-sm font-extrabold text-slate-900 block mt-0.5">-</span>
                                </div>

                                <div>
                                    <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nomor HP</span>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span id="modalGuruPhone" class="text-xs font-mono font-bold bg-white px-2.5 py-1 rounded-md border border-slate-200 text-teal-900 tracking-wider">-</span>
                                    </div>
                                </div>

                                <div>
                                    <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Username Akun</span>
                                    <span id="modalGuruUsername" class="font-mono font-semibold text-slate-800 block mt-0.5">-</span>
                                </div>

                                <div>
                                    <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Alamat Email</span>
                                    <span id="modalGuruEmail" class="text-slate-700 block mt-0.5 break-all">-</span>
                                </div>

                                <div>
                                    <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Waktu Pendaftaran</span>
                                    <span id="modalGuruCreated" class="text-slate-600 block mt-0.5">-</span>
                                </div>

                                <div class="pt-2 border-t border-slate-200">
                                    <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status Akun Saat Ini</span>
                                    <div id="modalStatusBadge"></div>
                                </div>
                            </div>

                            <!-- Petunjuk Verifikasi -->
                            <div class="p-3 bg-teal-50/70 border border-teal-200 rounded-xl text-[11px] text-teal-900 space-y-1">
                                <div class="font-bold flex items-center gap-1.5 text-teal-950">
                                    <svg class="w-4 h-4 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    Panduan Petugas Admin:
                                </div>
                                <p class="leading-relaxed text-teal-800">
                                    Cocokkan <strong>Nomor HP</strong> dan <strong>Nama</strong> pendaftar. Jika sesuai, akun sudah terverifikasi otomatis via email.
                                </p>
                            </div>

                            <!-- SECTION AKTIVITAS UNGGAH DOKUMEN OLEH GURU -->
                            <div class="pt-6 border-t border-slate-200 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-lg bg-teal-50 border border-teal-200 flex items-center justify-center text-teal-700 shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </span>
                                        <div>
                                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                                                Aktivitas Dokumen Yang Diunggah Guru
                                            </h4>
                                            <p class="text-[11px] text-slate-400">Daftar seluruh berkas akreditasi yang diunggah oleh guru ini.</p>
                                        </div>
                                    </div>
                                    <a id="modalAllDocsLink" href="#" class="inline-flex items-center gap-1.5 text-xs font-bold text-teal-700 hover:text-teal-900 bg-teal-50 hover:bg-teal-100 px-3 py-1.5 rounded-lg border border-teal-200 transition-colors shrink-0">
                                        <span>Kelola di Manajemen Dokumen</span>
                                        <span>&rarr;</span>
                                    </a>
                                </div>

                                <!-- Tabel Aktivitas Dokumen -->
                                <div class="bg-slate-50 rounded-xl border border-slate-200 overflow-hidden">
                                    <div class="overflow-x-auto max-h-56">
                                        <table class="w-full text-left text-xs text-slate-600">
                                            <thead class="bg-slate-100/90 text-slate-700 font-bold border-b border-slate-200 uppercase text-[10px] tracking-wider sticky top-0">
                                                <tr>
                                                    <th class="py-2.5 px-3">Judul Dokumen</th>
                                                    <th class="py-2.5 px-3">Kategori</th>
                                                    <th class="py-2.5 px-3">Waktu Unggah</th>
                                                    <th class="py-2.5 px-3 text-right">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="modalDocsTableBody" class="divide-y divide-slate-200 bg-white font-medium">
                                                <!-- Populated by JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION AKTIVITAS LOGIN & LOGOUT GURU -->
                            <div class="pt-6 border-t border-slate-200 space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-700 shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </span>
                                    <div>
                                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                                            Aktivitas Login & Logout
                                        </h4>
                                        <p class="text-[11px] text-slate-400">Riwayat masuk & keluar sistem oleh guru ini.</p>
                                    </div>
                                </div>

                                <!-- Tabel Aktivitas Login -->
                                <div class="bg-slate-50 rounded-xl border border-slate-200 overflow-hidden">
                                    <div class="overflow-x-auto max-h-56">
                                        <table class="w-full text-left text-xs text-slate-600">
                                            <thead class="bg-slate-100/90 text-slate-700 font-bold border-b border-slate-200 uppercase text-[10px] tracking-wider sticky top-0">
                                                <tr>
                                                    <th class="py-2.5 px-3">Aksi</th>
                                                    <th class="py-2.5 px-3">Waktu</th>
                                                    <th class="py-2.5 px-3">IP Address</th>
                                                    <th class="py-2.5 px-3">Device / Browser</th>
                                                </tr>
                                            </thead>
                                            <tbody id="modalLoginTableBody" class="divide-y divide-slate-200 bg-white font-medium">
                                                <!-- Populated by JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

            <!-- Modal Footer -->
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" onclick="closeGuruModal()" class="w-full sm:w-auto px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">
                    Tutup Jendela
                </button>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentModalGuruData = null;

    async function openGuruModal(btn) {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const username = btn.getAttribute('data-username');
        const phone = btn.getAttribute('data-phone');
        const email = btn.getAttribute('data-email');
        const status = btn.getAttribute('data-status');
        const created = btn.getAttribute('data-created');
        const resetUrl = btn.getAttribute('data-reset-url');
        const docsJson = btn.getAttribute('data-documents');
        const filterUrl = btn.getAttribute('data-filter-url');

        currentModalGuruData = { id, name, username, resetUrl };

        // Isi data teks
        document.getElementById('modalGuruName').textContent = name;
        document.getElementById('modalGuruUsername').textContent = '@' + username;
        document.getElementById('modalGuruPhone').textContent = phone;
        document.getElementById('modalGuruEmail').textContent = email;
        document.getElementById('modalGuruCreated').textContent = created;

        // Status Badge
        const badgeContainer = document.getElementById('modalStatusBadge');

        if (status === 'pending') {
            badgeContainer.innerHTML = `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Menunggu Verifikasi Kode Email
                </span>
            `;
        } else {
            badgeContainer.innerHTML = `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Akun Aktif & Terverifikasi
                </span>
            `;
        }

        // Render Aktivitas Dokumen Yang Diunggah
        const docsTableBody = document.getElementById('modalDocsTableBody');
        const allDocsLink = document.getElementById('modalAllDocsLink');
        if (allDocsLink && filterUrl) {
            allDocsLink.href = filterUrl;
        }

        let docs = [];
        try {
            const parsed = docsJson?.trim();
            if (parsed && parsed !== '[]' && parsed !== '') {
                docs = JSON.parse(parsed);
            }
        } catch (e) {
            console.warn('Failed to parse docs JSON:', e);
            docs = [];
        }

        if (docs.length === 0) {
            docsTableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="py-6 px-4 text-center text-xs text-slate-400 italic">
                        Guru ini belum pernah mengunggah dokumen apapun.
                    </td>
                </tr>
            `;
        } else {
            docsTableBody.innerHTML = docs.map((doc) => `
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="py-2.5 px-3 font-bold text-slate-800 max-w-xs truncate" title="${doc.title}">
                        ${doc.title}
                    </td>
                    <td class="py-2.5 px-3 text-slate-600 text-[11px] truncate max-w-[140px]">
                        ${doc.category_name}
                    </td>
                    <td class="py-2.5 px-3 text-slate-400 text-[11px] whitespace-nowrap font-mono">
                        ${doc.created_at}
                    </td>
                    <td class="py-2.5 px-3 text-right whitespace-nowrap">
                        <div class="flex items-center justify-end gap-1">
                            <a href="${doc.stream_url}" target="_blank" class="p-1.5 text-slate-500 hover:text-brand-700 hover:bg-brand-50 rounded-lg transition-colors inline-flex items-center" title="Lihat Berkas PDF">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="${doc.edit_url}" class="p-1.5 text-slate-500 hover:text-sky-700 hover:bg-sky-50 rounded-lg transition-colors inline-flex items-center" title="Edit Dokumen">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Fetch & Render Aktivitas Login & Logout
        const loginTableBody = document.getElementById('modalLoginTableBody');
        try {
            const response = await fetch('{{ route('admin.gurus.activity') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ user_id: id })
            });
            const logs = await response.json();

            if (!logs || logs.length === 0) {
                loginTableBody.innerHTML = `
                    <tr>
                        <td colspan="4" class="py-6 px-4 text-center text-xs text-slate-400 italic">
                            Belum ada aktivitas login/logout.
                        </td>
                    </tr>
                `;
            } else {
                loginTableBody.innerHTML = logs.map((log) => `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-2.5 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold ${
                                log.action === 'login' 
                                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
                                    : 'bg-amber-50 text-amber-700 border border-amber-200'
                            }">
                                <span class="w-1.5 h-1.5 rounded-full ${
                                    log.action === 'login' ? 'bg-emerald-500' : 'bg-amber-500'
                                }"></span>
                                ${log.action === 'login' ? 'Login' : 'Logout'}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-slate-600 text-[11px] font-mono whitespace-nowrap">
                            ${log.created_at}
                        </td>
                        <td class="py-2.5 px-3 text-slate-500 text-[11px] font-mono">
                            ${log.ip_address || '-'}
                        </td>
                        <td class="py-2.5 px-3 text-slate-500 text-[11px] truncate max-w-[200px]">
                            ${log.user_agent || '-'}
                        </td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            loginTableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="py-6 px-4 text-center text-xs text-rose-500 italic">
                        Gagal memuat aktivitas login.
                </tr>
            `;
        }

        // Tampilkan Modal
        document.getElementById('guruDetailModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeGuruModal() {
        document.getElementById('guruDetailModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Tutup modal jika tombol ESC ditekan
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!document.getElementById('guruDetailModal').classList.contains('hidden')) {
                closeGuruModal();
            }
        }
    });
</script>
@endpush
@endsection
