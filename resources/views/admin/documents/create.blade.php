@extends('layouts.admin')

@section('title', 'Tambah Dokumen Akreditasi Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Upload Dokumen Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Unggah berkas bukti fisik PDF ke penyimpanan privat server.</p>
        </div>
        <a href="{{ route('admin.documents.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 transition-colors">
            &larr; Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
        <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Judul Dokumen -->
            <div>
                <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Judul Dokumen Akreditasi <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="{{ old('title') }}" 
                       required 
                       placeholder="Contoh: SK Tim Penjaminan Mutu Madrasah Aliyah Tahun 2025" 
                       class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 @error('title') border-rose-400 @enderror">
                @error('title')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori Dokumen -->
            <div>
                <label for="category_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kategori Dokumen <span class="text-rose-500">*</span>
                </label>
                <select id="category_id" name="category_id" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 @error('category_id') border-rose-400 @enderror">
                    <option value="">-- Pilih Kategori Dokumen --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>



            <!-- Upload File PDF (Private Storage) -->
            <div>
                <label for="pdf_files" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                    <span>Unggah File Berkas PDF (Bisa Multiple) <span class="text-rose-500">*</span></span>
                    <span class="text-[11px] font-semibold text-teal-800 bg-teal-50 px-2 py-0.5 rounded border border-teal-200">Maks. 10 Berkas (Maks. 5 MB/berkas)</span>
                </label>
                <div class="relative border-2 border-dashed border-slate-300 hover:border-brand-500 rounded-2xl p-6 text-center transition-colors bg-slate-50 hover:bg-white">
                    <input type="file" 
                           id="pdf_files" 
                           name="pdf_files[]" 
                           accept="application/pdf" 
                           multiple
                           required 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                           onchange="updateFileNamePreview(this)">
                    <div class="flex flex-col items-center justify-center pointer-events-none">
                        <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                        </div>
                        <p id="file-name-preview" class="text-sm font-bold text-slate-700 mb-1">
                            Pilih atau Tarik Satu / Banyak Berkas PDF ke Sini
                        </p>
                        <p class="text-xs text-slate-400">
                            Format berkas wajib PDF. Bisa pilih beberapa berkas sekaligus (maksimal 10 dokumen, ukuran per file maksimal 5 MB).
                        </p>
                        <div id="file-list-preview" class="mt-3 flex flex-wrap gap-1.5 justify-center hidden"></div>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-brand-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    File disimpan aman di direktori non-publik (<code class="font-mono text-brand-700">storage/app/private/documents/</code>).
                </p>
                @error('pdf_files')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
                @error('pdf_files.*')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>



            <!-- Deskripsi / Keterangan -->
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Keterangan / Catatan Tambahan (Opsional)
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="3" 
                          placeholder="Tuliskan ringkasan isi dokumen atau nomor SK pendukung..." 
                          class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">{{ old('description') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.documents.index') }}" class="px-5 py-2.5 text-xs sm:text-sm font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 text-xs sm:text-sm font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
                    Simpan & Unggah Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateFileNamePreview(input) {
        const preview = document.getElementById('file-name-preview');
        const listPreview = document.getElementById('file-list-preview');
        listPreview.innerHTML = '';

        if (input.files && input.files.length > 0) {
            const count = input.files.length;
            if (count === 1) {
                const file = input.files[0];
                const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                preview.innerText = `1 Berkas Terpilih: ${file.name} (${sizeMB} MB)`;
            } else {
                let totalBytes = 0;
                for (let i = 0; i < count; i++) {
                    totalBytes += input.files[i].size;
                }
                const totalMB = (totalBytes / (1024 * 1024)).toFixed(2);
                preview.innerText = `${count} Berkas Terpilih (Total: ${totalMB} MB)`;
            }
            preview.classList.add('text-brand-700');

            // Render tags/badges for files
            listPreview.classList.remove('hidden');
            for (let i = 0; i < Math.min(count, 10); i++) {
                const file = input.files[i];
                const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
                const badge = document.createElement('span');
                badge.className = 'inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold ' + 
                    (file.size > 5 * 1024 * 1024 ? 'bg-rose-100 text-rose-800 border border-rose-300' : 'bg-teal-50 text-teal-800 border border-teal-200');
                badge.innerText = `${file.name} (${sizeMB} MB)`;
                listPreview.appendChild(badge);
            }
            if (count > 10) {
                const warnBadge = document.createElement('span');
                warnBadge.className = 'inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300';
                warnBadge.innerText = `+${count - 10} berkas lainnya (Maksimal diperbolehkan 10 berkas)`;
                listPreview.appendChild(warnBadge);
            }
        } else {
            preview.innerText = 'Pilih atau Tarik Satu / Banyak Berkas PDF ke Sini';
            preview.classList.remove('text-brand-700');
            listPreview.classList.add('hidden');
        }
    }
</script>
@endpush
