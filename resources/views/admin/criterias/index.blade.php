@extends('layouts.admin')

@section('title', 'Kelola Kriteria / Standar Akreditasi')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Kriteria Akreditasi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kustomisasi daftar kriteria atau komponen standar akreditasi (Kriteria 1-9 / Komponen 1-4) tanpa mengubah kode program.</p>
        </div>
        <button type="button" onclick="openAddCriteriaModal()" class="inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kriteria Baru
        </button>
    </div>

    <!-- Table of Criterias -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Urutan</th>
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Nama Kriteria / Komponen</th>
                        <th class="py-3.5 px-4">Deskripsi / Ruang Lingkup</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Dokumen</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($criterias as $crit)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4 font-mono font-bold text-slate-400">
                                #{{ $crit->order_index }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-brand-50 text-brand-800 border border-brand-200">
                                    {{ $crit->code }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-900 text-sm">
                                {{ $crit->name }}
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-500 max-w-sm">
                                {{ $crit->description ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                                    {{ $crit->documents_count }} Berkas
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <!-- Edit Button -->
                                    <button type="button" 
                                            onclick="openEditCriteriaModal({{ $crit->id }}, '{{ addslashes($crit->code) }}', '{{ addslashes($crit->name) }}', '{{ addslashes($crit->description ?? '') }}', {{ $crit->order_index }})"
                                            class="p-2 text-slate-500 hover:text-sky-700 hover:bg-sky-50 rounded-lg transition-colors" title="Edit Kriteria">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <!-- Delete Button -->
                                    @if($crit->documents_count == 0)
                                        <form action="{{ route('admin.criterias.destroy', $crit->id) }}" method="POST" data-confirm="Hapus kriteria ini secara permanen?" data-confirm-title="Hapus Kriteria" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <span class="p-2 text-slate-300 cursor-not-allowed" title="Tidak dapat dihapus karena masih memiliki berkas dokumen">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">Belum ada data kriteria yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Kriteria -->
<div id="add-criteria-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <h3 class="text-lg font-extrabold text-slate-900 mb-1">Tambah Kriteria Baru</h3>
        <p class="text-xs text-slate-500 mb-5">Tambahkan kriteria atau standar akreditasi baru secara dinamis.</p>

        <form action="{{ route('admin.criterias.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kode Kriteria</label>
                <input type="text" name="code" required placeholder="Contoh: K10 atau Standar 5" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kriteria</label>
                <input type="text" name="name" required placeholder="Contoh: Pengelolaan dan Manajemen Mutu" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Urutan (Angka)</label>
                <input type="number" name="order_index" value="{{ count($criterias) + 1 }}" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" placeholder="Ruang lingkup standar ini..." class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3">
                <button type="button" onclick="closeAddCriteriaModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-brand-700 hover:bg-brand-800 rounded-xl shadow-xs">Simpan Kriteria</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kriteria -->
<div id="edit-criteria-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <h3 class="text-lg font-extrabold text-slate-900 mb-1">Edit Kriteria Akreditasi</h3>
        <p class="text-xs text-slate-500 mb-5">Perbarui nama atau rincian kriteria akreditasi terpilih.</p>

        <form id="edit-criteria-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kode Kriteria</label>
                <input type="text" id="edit-code" name="code" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kriteria</label>
                <input type="text" id="edit-name" name="name" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Urutan</label>
                <input type="number" id="edit-order" name="order_index" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                <textarea id="edit-description" name="description" rows="2" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3">
                <button type="button" onclick="closeEditCriteriaModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-brand-700 hover:bg-brand-800 rounded-xl shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddCriteriaModal() {
        document.getElementById('add-criteria-modal').classList.remove('hidden');
    }
    function closeAddCriteriaModal() {
        document.getElementById('add-criteria-modal').classList.add('hidden');
    }
    function openEditCriteriaModal(id, code, name, desc, order) {
        const form = document.getElementById('edit-criteria-form');
        form.action = `/admin/criterias/${id}`;
        document.getElementById('edit-code').value = code;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-description').value = desc;
        document.getElementById('edit-order').value = order;
        document.getElementById('edit-criteria-modal').classList.remove('hidden');
    }
    function closeEditCriteriaModal() {
        document.getElementById('edit-criteria-modal').classList.add('hidden');
    }
</script>
@endpush
