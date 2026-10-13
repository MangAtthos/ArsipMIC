@extends('layouts.admin')

@section('title', 'Edit Dokumen: ' . $document->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Dokumen Akreditasi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Perbarui metadata dokumen atau ganti berkas fisik PDF.</p>
        </div>
        <a href="{{ route('admin.documents.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 transition-colors">
            &larr; Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
        <form action="{{ route('admin.documents.update', $document->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul Dokumen -->
            <div>
                <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Judul Dokumen Akreditasi <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="{{ old('title', $document->title) }}" 
                       required 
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
                    <select id="criteria_id" name="criteria_id" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="">-- Pilih Kriteria --</option>
                        @foreach($criterias as $crit)
                            <option value="{{ $crit->id }}" {{ old('criteria_id', $document->criteria_id) == $crit->id ? 'selected' : '' }}>
                                {{ $crit->code }} - {{ $crit->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Kategori Dinamis -->
                <div>
                    <label for="category_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kategori Dokumen <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $document->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>



            <!-- Current File Preview & Optional Replace -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Berkas PDF Saat Ini
                </label>
                <div class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200 mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-bold text-xs">
                            PDF
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">{{ basename($document->file_path) }}</p>
                            <p class="text-[11px] text-slate-400">Diunggah {{ $document->created_at->translatedFormat('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('document.stream', $document->id) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:text-brand-800 px-3 py-1.5 rounded-lg bg-white border border-slate-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Lihat Berkas
                    </a>
                </div>

                <label for="pdf_file" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Ganti File Berkas PDF (Kosongkan jika tidak ingin mengubah file)
                </label>
                <input type="file" 
                       id="pdf_file" 
                       name="pdf_file" 
                       accept="application/pdf" 
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer border border-slate-200 rounded-xl p-2 bg-slate-50">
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
                          class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">{{ old('description', $document->description) }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.documents.index') }}" class="px-5 py-2.5 text-xs sm:text-sm font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 text-xs sm:text-sm font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 shadow-sm transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
