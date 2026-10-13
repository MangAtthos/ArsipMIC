@extends('layouts.admin')

@section('title', 'Generator & Riwayat Token Akses Asesor')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Generator & Manajer Token Akses</h1>
            <p class="text-sm text-slate-500 mt-0.5">Buat string token unik untuk Asesor BAN-PDM/Kemenag dan pantau masa berlakunya.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                {{ $stats['active'] }} Token Aktif
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                {{ $stats['revoked'] }} Dicabut
            </span>
        </div>
    </div>

    <!-- Generator Token Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-400 via-brand-500 to-teal-500"></div>

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Buat Token Akses Baru</h2>
                <p class="text-xs text-slate-500">Token otomatis dihasilkan secara acak dan aman. <strong>1 token ini membuka akses ke seluruh dokumen terkunci</strong> sekaligus untuk asesor terkait.</p>
            </div>
        </div>

        <form action="{{ route('admin.tokens.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Target Pengguna -->
                <div>
                    <label for="target_user" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Target Pengguna / Asesor <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="target_user" 
                           name="target_user" 
                           required 
                           value="{{ old('target_user') }}"
                           placeholder="Misal: Asesor BAN-PDM (Dr. H. Ahmad)" 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 @error('target_user') border-rose-400 @enderror">
                    @error('target_user')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Durasi Aktif Token -->
                <div>
                    <label for="duration_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Durasi Masa Aktif <span class="text-rose-500">*</span>
                    </label>
                    <select id="duration_type" 
                            name="duration_type" 
                            required 
                            onchange="toggleCustomDuration(this.value)"
                            class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="1h" {{ old('duration_type') == '1h' ? 'selected' : '' }}>1 Jam (Sesi Kilat)</option>
                        <option value="6h" {{ old('duration_type') == '6h' ? 'selected' : '' }}>6 Jam (Sesi Visitasi Pagi-Sore)</option>
                        <option value="24h" {{ old('duration_type', '24h') == '24h' ? 'selected' : '' }}>1 Hari (24 Jam Penuh)</option>
                        <option value="3d" {{ old('duration_type') == '3d' ? 'selected' : '' }}>3 Hari (Asesmen Lapangan)</option>
                        <option value="7d" {{ old('duration_type') == '7d' ? 'selected' : '' }}>7 Hari (1 Minggu Kerja)</option>
                        <option value="custom" {{ old('duration_type') == 'custom' ? 'selected' : '' }}>Kustom Tanggal & Jam</option>
                    </select>
                </div>

                <!-- Prefix Token (Opsional) -->
                <div>
                    <label for="custom_prefix" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Prefix Kode Token
                    </label>
                    <input type="text" 
                           id="custom_prefix" 
                           name="custom_prefix" 
                           value="{{ old('custom_prefix', 'MIC-') }}" 
                           placeholder="Contoh: MIC- atau ASSR-" 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 font-mono uppercase">
                </div>
            </div>

            <!-- Custom Expired Date (Hidden unless 'custom' selected) -->
            <div id="custom-date-container" class="{{ old('duration_type') == 'custom' ? '' : 'hidden' }} pt-2 max-w-sm">
                <label for="custom_expires_at" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Tentukan Waktu Kedaluwarsa Kustom
                </label>
                <input type="datetime-local" 
                       id="custom_expires_at" 
                       name="custom_expires_at" 
                       value="{{ old('custom_expires_at') }}"
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                @error('custom_expires_at')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Button -->
            <div class="flex items-center justify-end pt-2">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-xs sm:text-sm font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Generate & Simpan Token
                </button>
            </div>
        </form>
    </div>

    <!-- Token History & Manager Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <!-- Table Header & Filters -->
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Riwayat & Status Token Akses</h2>
                <p class="text-xs text-slate-400">Semua token yang pernah diterbitkan beserta masa aktif dan frekuensi pemakaiannya.</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.tokens.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('status') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('admin.tokens.index', ['status' => 'active']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') == 'active' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    Aktif
                </a>
                <a href="{{ route('admin.tokens.index', ['status' => 'revoked']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') == 'revoked' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                    Dicabut
                </a>
                <a href="{{ route('admin.tokens.index', ['status' => 'expired']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') == 'expired' ? 'bg-slate-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Kedaluwarsa
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Kode Token</th>
                        <th class="py-3.5 px-4">Pengguna / Asesor</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Sisa Masa Aktif</th>
                        <th class="py-3.5 px-4">Batas Expired</th>
                        <th class="py-3.5 px-4 text-center">Pemakaian</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($tokens as $t)
                        @php $badge = $t->status_badge; @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Token Code + Copy -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-sm bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200 text-slate-900 tracking-wider">
                                        {{ $t->token }}
                                    </span>
                                    <button type="button" 
                                            onclick="copyToClipboard('{{ $t->token }}', this)" 
                                            class="p-1 text-slate-400 hover:text-brand-700 hover:bg-brand-50 rounded-md transition-colors" 
                                            title="Salin Kode Token">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>

                            <!-- Target Pengguna -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-900 text-xs sm:text-sm">
                                    {{ $t->target_user }}
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    Dibuat: {{ $t->created_at->translatedFormat('d M Y H:i') }}
                                </div>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['class'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                    {{ $badge['status'] }}
                                </span>
                            </td>

                            <!-- Sisa Waktu -->
                            <td class="py-4 px-4 whitespace-nowrap text-xs font-semibold {{ $t->isValid() ? 'text-emerald-700' : 'text-slate-400' }}">
                                {{ $t->remaining_time_text }}
                            </td>

                            <!-- Batas Waktu Expired -->
                            <td class="py-4 px-4 whitespace-nowrap text-xs text-slate-700">
                                {{ $t->expires_at->translatedFormat('d M Y, H:i') }} WITA
                            </td>

                            <!-- Pemakaian -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                                    {{ $t->used_count }} &times;
                                </span>
                            </td>

                            <!-- Aksi (Revoke / Reactivate / Delete) -->
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($t->isValid())
                                        <!-- Tombol Cabut (Revoke) -->
                                        <form action="{{ route('admin.tokens.revoke', $t->id) }}" method="POST" data-confirm="Apakah Anda yakin ingin mencabut akses token {{ $t->token }} sekarang juga?" data-confirm-title="Cabut Akses Token" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition-colors" title="Cabut Akses Paksa">
                                                Cabut Akses
                                            </button>
                                        </form>
                                    @else
                                        <!-- Tombol Aktifkan Kembali -->
                                        <form action="{{ route('admin.tokens.reactivate', $t->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg transition-colors" title="Aktifkan Kembali">
                                                Aktifkan
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Tombol Hapus Riwayat -->
                                    <form action="{{ route('admin.tokens.destroy', $t->id) }}" method="POST" data-confirm="Hapus permanen riwayat token ini?" data-confirm-title="Hapus Riwayat Token" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-700 rounded-lg transition-colors" title="Hapus">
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
                            <td colspan="7" class="p-8 text-center text-slate-400">
                                Belum ada token akses yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $tokens->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleCustomDuration(val) {
        const container = document.getElementById('custom-date-container');
        if (val === 'custom') {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }

    function copyToClipboard(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const originalHTML = btn.innerHTML;
            btn.innerHTML = `<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
            setTimeout(() => {
                btn.innerHTML = originalHTML;
            }, 1500);
        });
    }
</script>
@endpush
