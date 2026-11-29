@extends('layouts.admin')

@section('title', 'Kelola Kategori Dokumen')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Kategori Dokumen</h1>
            <p class="text-sm text-slate-500 mt-0.5">Tambah, ubah, dan sesuaikan klasifikasi berkas (misal: Surat Keputusan, Kurikulum, LED, RKAM).</p>
        </div>
        <button type="button" onclick="openAddCategoryModal()" class="inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kategori Baru
        </button>
    </div>

    <!-- Table of Categories -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Nama Kategori</th>
                        <th class="py-3.5 px-4">Slug URL</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center">Hak Akses</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Dokumen</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4 font-bold text-slate-900 text-sm">
                                {{ $cat->name }}
                            </td>
                            <td class="py-4 px-4 font-mono text-xs text-slate-500">
                                {{ $cat->slug }}
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-500 max-w-sm">
                                {{ $cat->description ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($cat->is_for_guru)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200" title="Kategori ini dapat dilihat dan digunakan oleh Guru">
                                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                        Bisa Sama Guru
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200" title="Hanya Administrator yang dapat melihat & menggunakan kategori ini">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Khusus Admin
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                                    {{ $cat->documents_count }} Berkas
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <!-- Edit Button -->
                                    <button type="button" 
                                            onclick="openEditCategoryModal({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description ?? '') }}', {{ $cat->is_for_guru ? 1 : 0 }})"
                                            class="p-2 text-slate-500 hover:text-sky-700 hover:bg-sky-50 rounded-lg transition-colors" title="Edit Kategori">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <!-- Delete Button -->
                                    @if($cat->documents_count == 0)
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" data-confirm="Hapus kategori ini secara permanen?" data-confirm-title="Hapus Kategori" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <span class="p-2 text-slate-300 cursor-not-allowed" title="Tidak dapat dihapus karena masih digunakan oleh dokumen">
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
                            <td colspan="6" class="p-8 text-center text-slate-400">Belum ada kategori dokumen yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="add-category-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <h3 class="text-lg font-extrabold text-slate-900 mb-1">Tambah Kategori Baru</h3>
        <p class="text-xs text-slate-500 mb-5">Klasifikasikan dokumen akreditasi dengan kategori baru.</p>

        <form id="add-category-form" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kategori</label>
                <input type="text" id="add-cat-name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Dokumen Kerjasama & MoU" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Penjelasan berkas apa saja yang masuk kategori ini..." class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hak Akses Kategori</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-slate-100 transition-colors">
                        <input type="radio" name="is_for_guru" value="0" checked class="mt-0.5 text-brand-600 focus:ring-brand-500">
                        <div>
                            <div class="text-xs font-bold text-slate-800">Khusus Admin</div>
                            <div class="text-[10px] text-slate-500 leading-tight">Hanya admin yang dapat memakai</div>
                        </div>
                    </label>
                    <label class="flex items-start gap-2.5 p-3 rounded-xl border border-teal-200 bg-teal-50/50 cursor-pointer hover:bg-teal-50 transition-colors">
                        <input type="radio" name="is_for_guru" value="1" class="mt-0.5 text-teal-600 focus:ring-teal-500">
                        <div>
                            <div class="text-xs font-bold text-teal-900">Bisa Sama Guru</div>
                            <div class="text-[10px] text-teal-700 leading-tight">Muncul di akun Guru untuk upload</div>
                        </div>
                    </label>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3">
                <button type="button" onclick="closeAddCategoryModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-brand-700 hover:bg-brand-800 rounded-xl shadow-xs">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="edit-category-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <h3 class="text-lg font-extrabold text-slate-900 mb-1">Edit Kategori Dokumen</h3>
        <p class="text-xs text-slate-500 mb-5">Perbarui nama atau deskripsi kategori terpilih.</p>

        <form id="edit-category-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Kategori</label>
                <input type="text" id="edit-cat-name" name="name" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                <textarea id="edit-cat-desc" name="description" rows="3" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hak Akses Kategori</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-slate-100 transition-colors">
                        <input type="radio" id="edit-cat-for-guru-0" name="is_for_guru" value="0" class="mt-0.5 text-brand-600 focus:ring-brand-500">
                        <div>
                            <div class="text-xs font-bold text-slate-800">Khusus Admin</div>
                            <div class="text-[10px] text-slate-500 leading-tight">Hanya admin yang dapat memakai</div>
                        </div>
                    </label>
                    <label class="flex items-start gap-2.5 p-3 rounded-xl border border-teal-200 bg-teal-50/50 cursor-pointer hover:bg-teal-50 transition-colors">
                        <input type="radio" id="edit-cat-for-guru-1" name="is_for_guru" value="1" class="mt-0.5 text-teal-600 focus:ring-teal-500">
                        <div>
                            <div class="text-xs font-bold text-teal-900">Bisa Sama Guru</div>
                            <div class="text-[10px] text-teal-700 leading-tight">Muncul di akun Guru untuk upload</div>
                        </div>
                    </label>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3">
                <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-brand-700 hover:bg-brand-800 rounded-xl shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const existingCategoryNames = @json($categories->pluck('name')->map(fn($n) => strtolower(trim($n))));
    let currentEditingOriginalName = '';

    function openAddCategoryModal() {
        document.getElementById('add-cat-name').value = '';
        document.getElementById('add-category-modal').classList.remove('hidden');
    }
    function closeAddCategoryModal() {
        document.getElementById('add-category-modal').classList.add('hidden');
    }
    function openEditCategoryModal(id, name, desc, isForGuru) {
        currentEditingOriginalName = name;
        const form = document.getElementById('edit-category-form');
        form.action = `/admin/categories/${id}`;
        document.getElementById('edit-cat-name').value = name;
        document.getElementById('edit-cat-desc').value = desc;
        if (isForGuru == 1) {
            document.getElementById('edit-cat-for-guru-1').checked = true;
        } else {
            document.getElementById('edit-cat-for-guru-0').checked = true;
        }
        document.getElementById('edit-category-modal').classList.remove('hidden');
    }
    function closeEditCategoryModal() {
        document.getElementById('edit-category-modal').classList.add('hidden');
    }

    // Intercept form submission dan tampilkan pop up modal jika nama kategori sama persis
    document.addEventListener('DOMContentLoaded', function() {
        const addForm = document.getElementById('add-category-form');
        if (addForm) {
            addForm.addEventListener('submit', function(e) {
                const nameInput = document.getElementById('add-cat-name');
                const rawName = nameInput ? nameInput.value.trim() : '';
                const lowerName = rawName.toLowerCase();

                if (existingCategoryNames.includes(lowerName)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    if (typeof window.showErrorModal === 'function') {
                        window.showErrorModal(
                            'Pembuatan kategori baru gagal karena nama kategori "' + rawName + '" sudah ada sebelumnya. Silakan gunakan nama kategori yang berbeda.',
                            'Pembuatan Kategori Gagal!',
                            'Kategori telah tersedia di dalam sistem'
                        );
                    } else {
                        alert('Pembuatan kategori baru gagal! Kategori "' + rawName + '" sudah ada sebelumnya.');
                    }
                    return false;
                }
            });
        }

        const editForm = document.getElementById('edit-category-form');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                const nameInput = document.getElementById('edit-cat-name');
                const rawName = nameInput ? nameInput.value.trim() : '';
                const lowerName = rawName.toLowerCase();

                if (lowerName !== currentEditingOriginalName.trim().toLowerCase() && existingCategoryNames.includes(lowerName)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    if (typeof window.showErrorModal === 'function') {
                        window.showErrorModal(
                            'Pembaruan kategori gagal karena nama kategori "' + rawName + '" sudah digunakan oleh kategori lain.',
                            'Pembaruan Kategori Gagal!',
                            'Kategori telah tersedia di dalam sistem'
                        );
                    } else {
                        alert('Pembaruan kategori gagal! Kategori "' + rawName + '" sudah ada sebelumnya.');
                    }
                    return false;
                }
            });
        }
    });
</script>
@if($errors->has('name'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.showErrorModal === 'function') {
                window.showErrorModal(@json($errors->first('name')), 'Pembuatan Kategori Gagal!', 'Kategori telah tersedia di dalam sistem');
            }
        });
    </script>
@endif
@endpush
