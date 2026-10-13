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

            <!-- Grid 2 Kolom: Kriteria & Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Dropdown Kriteria Dinamis -->
                <div>
                    <label for="criteria_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kriteria / Standar <span class="text-rose-500">*</span>
                    </label>
                    <select id="criteria_id" name="criteria_id" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 @error('criteria_id') border-rose-400 @enderror">
                        <option value="">-- Pilih Kriteria --</option>
                        @foreach($criterias as $crit)
                            <option value="{{ $crit->id }}" {{ old('criteria_id') == $crit->id ? 'selected' : '' }}>
                                {{ $crit->code }} - {{ $crit->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('criteria_id')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dropdown Kategori Dinamis -->
                <div>
                    <label for="category_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kategori Dokumen <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 @error('category_id') border-rose-400 @enderror">
                        <option value="">-- Pilih Kategori --</option>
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
            </div>



            <!-- Upload File PDF (Private Storage) -->
            <div>
                <label for="pdf_file" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Unggah File Berkas PDF <span class="text-rose-500">*</span>
                </label>
                <div class="relative border-2 border-dashed border-slate-300 hover:border-brand-500 rounded-2xl p-6 text-center transition-colors bg-slate-50 hover:bg-white">
                    <input type="file" 
                           id="pdf_file" 
                           name="pdf_file" 
                           accept="application/pdf" 
                           required 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                           onchange="updateFileNamePreview(this)">
                    <div class="flex flex-col items-center justify-center">
                        <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                        </div>
                        <p id="file-name-preview" class="text-sm font-bold text-slate-700 mb-1">
                            Pilih atau Tarik File PDF ke Sini
                        </p>
                        <p class="text-xs text-slate-400">
                            Format berkas wajib PDF. Maksimal ukuran 30 MB.
                        </p>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-brand-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    File disimpan aman di direktori non-publik (<code class="font-mono text-brand-700">storage/app/private/documents/</code>).
                </p>
                @error('pdf_file')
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
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const sizeKB = (file.size / 1024).toFixed(1);
            preview.innerText = `File Terpilih: ${file.name} (${sizeKB} KB)`;
            preview.classList.add('text-brand-700');
        } else {
            preview.innerText = 'Pilih atau Tarik File PDF ke Sini';
            preview.classList.remove('text-brand-700');
        }
    }
</script>
@endpush
