@extends('layouts.admin')

@section('title', 'Manajemen & Verifikasi Akun Guru')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen & Verifikasi Akun Guru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Periksa keabsahan berkas identitas KTP dan verifikasi pendaftaran akun Guru untuk akses repositori.</p>
        </div>
    </div>

    <!-- TABEL GURU -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 min-w-[180px]">Nama Guru & Username</th>
                        <th class="py-3.5 px-4">NIK (KTP)</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4 text-center">Foto KTP</th>
                        <th class="py-3.5 px-4 text-center">Status Akun</th>
                        <th class="py-3.5 px-4 text-center">Dokumen</th>
                        <th class="py-3.5 px-4 text-right min-w-[200px]">Aksi & Verifikasi</th>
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
                            <td class="py-4 px-4 max-w-xs">
                                <div class="font-bold text-slate-900 text-sm mb-0.5">
                                    {{ $guru->name }}
                                </div>
                                <div class="text-[11px] text-teal-800 font-mono font-semibold flex items-center gap-1">
                                    <span>@</span>{{ $guru->username }}
                                </div>
                            </td>

                            <!-- NIK -->
                            <td class="py-4 px-4 font-mono text-xs text-slate-700">
                                @if($guru->nik)
                                    <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 rounded-md font-semibold tracking-wider">
                                        {{ $guru->nik }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">-</span>
                                @endif
                            </td>

                            <!-- Email -->
                            <td class="py-4 px-4 text-slate-600">
                                {{ $guru->email }}
                            </td>

                            <!-- Berkas Foto KTP -->
                            <td class="py-4 px-4 text-center">
                                @if($guru->ktp_photo_path)
                                    <button type="button" 
                                            onclick="openGuruModal(this)"
                                            data-id="{{ $guru->id }}"
                                            data-name="{{ $guru->name }}"
                                            data-username="{{ $guru->username }}"
                                            data-nik="{{ $guru->nik ?? '-' }}"
                                            data-email="{{ $guru->email }}"
                                            data-status="{{ $guru->status_akun }}"
                                            data-ktp="{{ asset('storage/' . $guru->ktp_photo_path) }}"
                                            data-created="{{ $guru->created_at ? $guru->created_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}"
                                            data-acc-url="{{ route('admin.gurus.acc', $guru->id) }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-teal-50 text-teal-700 border border-teal-200 hover:bg-teal-100 transition-colors"
                                            title="Klik untuk melihat foto KTP">
                                        <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Lihat KTP
                                    </button>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-400">
                                        Belum Ada
                                    </span>
                                @endif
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
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Tombol Cek Berkas (Modal) -->
                                    <button type="button" 
                                            onclick="openGuruModal(this)"
                                            data-id="{{ $guru->id }}"
                                            data-name="{{ $guru->name }}"
                                            data-username="{{ $guru->username }}"
                                            data-nik="{{ $guru->nik ?? '-' }}"
                                            data-email="{{ $guru->email }}"
                                            data-status="{{ $guru->status_akun }}"
                                            data-ktp="{{ $guru->ktp_photo_path ? asset('storage/' . $guru->ktp_photo_path) : '' }}"
                                            data-created="{{ $guru->created_at ? $guru->created_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}"
                                            data-acc-url="{{ route('admin.gurus.acc', $guru->id) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold rounded-lg text-slate-700 bg-slate-100 hover:bg-teal-50 hover:text-teal-800 border border-slate-200 hover:border-teal-300 transition-colors" 
                                            title="Periksa Dokumen & Foto KTP">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Cek Berkas</span>
                                    </button>

                                    <!-- Tombol ACC Cepat -->
                                    @if($guru->status_akun === 'pending')
                                        <form action="{{ route('admin.gurus.acc', $guru->id) }}" method="POST" class="inline" data-confirm="Setujui (ACC) akun guru ini agar dapat masuk ke sistem?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-xs" title="Terima & ACC Akun">
                                                ACC Akun
                                            </button>
                                        </form>
                                    @endif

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
                            <td colspan="8" class="p-8 text-center text-slate-400">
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
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-slate-200">
            
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-teal-800 to-emerald-800 px-6 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-teal-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white tracking-tight" id="modal-title">
                            Verifikasi Berkas & Identitas Guru
                        </h3>
                        <p class="text-xs text-teal-200">Periksa kecocokan data NIK dan keabsahan foto KTP pendaftar sebelum menyetujui akun.</p>
                    </div>
                </div>
                <button type="button" onclick="closeGuruModal()" class="text-teal-200 hover:text-white p-1 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    
                    <!-- Sisi Kiri: Foto KTP (7 Kolom) -->
                    <div class="md:col-span-7 flex flex-col">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Dokumen Foto KTP Asli
                        </label>
                        
                        <div id="ktpContainer" class="flex-1 min-h-[260px] bg-slate-900 rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center relative group">
                            <!-- Image Element -->
                            <img id="modalKtpImg" src="" alt="Foto KTP Pendaftar" class="max-h-[320px] w-full object-contain transition-transform duration-300 group-hover:scale-105">
                            
                            <!-- Fallback jika tidak ada KTP -->
                            <div id="ktpPlaceholder" class="hidden text-center p-6">
                                <svg class="w-12 h-12 text-slate-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-xs text-slate-400 font-medium">Foto KTP tidak tersedia atau belum diunggah.</p>
                            </div>
                        </div>

                        <!-- Tombol Buka Tab Baru -->
                        <div class="mt-2.5 flex justify-end">
                            <a id="modalKtpLink" href="#" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 hover:text-teal-900 bg-teal-50 hover:bg-teal-100 px-3 py-1.5 rounded-lg border border-teal-200 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Buka Foto Resolusi Penuh ↗
                            </a>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Rincian Data Pendaftar (5 Kolom) -->
                    <div class="md:col-span-5 flex flex-col justify-between space-y-4">
                        <div class="space-y-3.5 bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs">
                            <div>
                                <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</span>
                                <span id="modalGuruName" class="text-sm font-extrabold text-slate-900 block mt-0.5">-</span>
                            </div>

                            <div>
                                <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nomor Induk Kependudukan (NIK)</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span id="modalGuruNik" class="text-xs font-mono font-bold bg-white px-2.5 py-1 rounded-md border border-slate-200 text-teal-900 tracking-wider">-</span>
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
                                <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status Saat Ini</span>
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
                                Cocokkan angka <strong>NIK</strong> dan <strong>Nama</strong> pendaftar dengan yang tertera pada kartu identitas fisik. Jika sesuai, silakan setujui akun di bawah ini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" onclick="closeGuruModal()" class="w-full sm:w-auto px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">
                    Tutup Jendela
                </button>

                <!-- Tombol ACC Langsung Dari Modal -->
                <div id="modalAccSection">
                    <form id="modalAccForm" action="" method="POST" class="inline" data-confirm="Setujui (ACC) akun guru ini agar dapat masuk ke sistem?">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>ACC & Setujui Akun Guru Ini</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    function openGuruModal(btn) {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const username = btn.getAttribute('data-username');
        const nik = btn.getAttribute('data-nik');
        const email = btn.getAttribute('data-email');
        const status = btn.getAttribute('data-status');
        const ktpUrl = btn.getAttribute('data-ktp');
        const created = btn.getAttribute('data-created');
        const accUrl = btn.getAttribute('data-acc-url');

        // Isi data teks
        document.getElementById('modalGuruName').textContent = name;
        document.getElementById('modalGuruUsername').textContent = '@' + username;
        document.getElementById('modalGuruNik').textContent = nik;
        document.getElementById('modalGuruEmail').textContent = email;
        document.getElementById('modalGuruCreated').textContent = created;

        // Foto KTP
        const imgElem = document.getElementById('modalKtpImg');
        const placeholderElem = document.getElementById('ktpPlaceholder');
        const linkElem = document.getElementById('modalKtpLink');

        if (ktpUrl && ktpUrl.trim() !== '') {
            imgElem.src = ktpUrl;
            imgElem.classList.remove('hidden');
            placeholderElem.classList.add('hidden');
            linkElem.href = ktpUrl;
            linkElem.classList.remove('hidden');
        } else {
            imgElem.src = '';
            imgElem.classList.add('hidden');
            placeholderElem.classList.remove('hidden');
            linkElem.classList.add('hidden');
        }

        // Status Badge
        const badgeContainer = document.getElementById('modalStatusBadge');
        const accSection = document.getElementById('modalAccSection');
        const accForm = document.getElementById('modalAccForm');

        if (status === 'pending') {
            badgeContainer.innerHTML = `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Menunggu Verifikasi & ACC
                </span>
            `;
            accForm.action = accUrl;
            accSection.classList.remove('hidden');
        } else {
            badgeContainer.innerHTML = `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Akun Aktif & Terverifikasi
                </span>
            `;
            accSection.classList.add('hidden');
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
            closeGuruModal();
        }
    });
</script>
@endpush
@endsection
