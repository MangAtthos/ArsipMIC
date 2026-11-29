<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuruDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Document::with(['category'])
            ->where('user_id', Auth::id());

        if ($request->filled('q')) {
            $search = trim($request->get('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->get('category') !== 'ALL') {
            $query->where('category_id', $request->get('category'));
        }

        $documents = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::where('is_for_guru', true)->orderBy('name')->get();

        return view('guru.documents.index', compact(
            'documents',
            'categories'
        ));
    }

    public function create(): View
    {
        $categories = Category::where('is_for_guru', true)->orderBy('name')->get();

        return view('guru.documents.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->hasFile('pdf_file') && ! $request->hasFile('pdf_files')) {
            $request->merge(['pdf_files' => [$request->file('pdf_file')]]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('is_for_guru', true)),
            ],
            'pdf_files' => 'required|array|min:1|max:10',
            'pdf_files.*' => 'required|file|mimes:pdf|max:5120',
            'description' => 'nullable|string',
        ], [
            'category_id.required' => 'Pilih kategori dokumen.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid atau belum diizinkan untuk Guru.',
            'pdf_files.required' => 'Pilih minimal 1 berkas PDF untuk diunggah.',
            'pdf_files.array' => 'Format berkas yang diunggah tidak valid.',
            'pdf_files.min' => 'Pilih minimal 1 berkas PDF.',
            'pdf_files.max' => 'Jumlah unggahan berkas dibatasi maksimal 10 dokumen sekaligus.',
            'pdf_files.*.required' => 'Berkas PDF wajib disertakan.',
            'pdf_files.*.file' => 'Berkas yang diunggah harus berupa file yang valid.',
            'pdf_files.*.mimes' => 'Semua berkas yang diunggah harus berformat PDF.',
            'pdf_files.*.max' => 'Ukuran setiap berkas PDF maksimal 5 MB.',
        ]);

        $files = $request->file('pdf_files');
        $count = count($files);

        foreach ($files as $index => $file) {
            $hashedName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
            $filePath = $file->storeAs('documents', $hashedName, 'local');

            $docTitle = $count > 1
                ? $validated['title'].' ('.($index + 1).') - '.pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                : $validated['title'];

            Document::create([
                'user_id' => Auth::id(),
                'title' => $docTitle,
                'category_id' => $validated['category_id'],
                'file_path' => $filePath,
                'description' => $validated['description'],
            ]);
        }

        $successMsg = $count > 1
            ? "{$count} berkas dokumen berhasil diunggah."
            : 'Dokumen berhasil diunggah.';

        return redirect()->route('guru.documents.index')
            ->with('success', $successMsg);
    }

    public function edit(Document $document): View
    {
        if ($document->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::where('is_for_guru', true)
            ->when($document->category_id, fn ($q) => $q->orWhere('id', $document->category_id))
            ->orderBy('name')
            ->get();

        return view('guru.documents.edit', compact(
            'document',
            'categories'
        ));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        if ($document->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($q) use ($document) {
                    $q->where('is_for_guru', true)->orWhere('id', $document->category_id);
                }),
            ],
            'pdf_file' => 'nullable|file|mimes:pdf|max:5120',
            'description' => 'nullable|string',
        ], [
            'category_id.required' => 'Pilih kategori dokumen.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid atau belum diizinkan untuk Guru.',
            'pdf_file.mimes' => 'Berkas yang diunggah harus berformat PDF.',
            'pdf_file.max' => 'Ukuran berkas PDF maksimal 5 MB.',
        ]);

        $data = [
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');

            if (Storage::disk('local')->exists($document->file_path)) {
                Storage::disk('local')->delete($document->file_path);
            }

            $hashedName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
            $data['file_path'] = $file->storeAs('documents', $hashedName, 'local');
        }

        $document->update($data);

        return redirect()->route('guru.documents.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        if ($document->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('guru.documents.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}
