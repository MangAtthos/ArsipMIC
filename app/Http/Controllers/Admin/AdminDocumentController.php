<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminDocumentController extends Controller
{
    /**
     * Display a listing of documents.
     */
    public function index(Request $request): View
    {
        $query = Document::with(['category', 'user']);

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

        if ($request->filled('uploader')) {
            if ($request->get('uploader') === 'admin') {
                $query->whereHas('user', fn ($q) => $q->where('role', 'admin'));
            } elseif ($request->get('uploader') === 'guru') {
                $query->whereHas('user', fn ($q) => $q->where('role', 'guru'));
            }
        }

        if ($request->filled('user_id') && $request->get('user_id') !== 'ALL') {
            $query->where('user_id', $request->get('user_id'));
        }

        $documents = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::withCount('documents')->orderBy('name')->get();
        $gurus = User::where('role', 'guru')->orderBy('name')->get();

        return view('admin.documents.index', compact(
            'documents',
            'categories',
            'gurus'
        ));
    }

    /**
     * Show the form for creating a new document.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.documents.create', compact('categories'));
    }

    /**
     * Store a newly created document in private storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->hasFile('pdf_file') && ! $request->hasFile('pdf_files')) {
            $request->merge(['pdf_files' => [$request->file('pdf_file')]]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'pdf_files' => 'required|array|min:1|max:10',
            'pdf_files.*' => 'required|file|mimes:pdf|max:5120',
            'description' => 'nullable|string',
        ], [
            'category_id.required' => 'Pilih kategori dokumen.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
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
            ? "{$count} berkas dokumen berhasil diunggah ke repositori privat."
            : 'Dokumen berhasil diunggah ke repositori privat.';

        return redirect()->route('admin.documents.index')
            ->with('success', $successMsg);
    }

    /**
     * Show the form for editing the specified document.
     */
    public function edit(Document $document): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.documents.edit', compact(
            'document',
            'categories'
        ));
    }

    /**
     * Update the specified document.
     */
    public function update(Request $request, Document $document): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'pdf_file' => 'nullable|file|mimes:pdf|max:5120',
            'description' => 'nullable|string',
        ], [
            'category_id.required' => 'Pilih kategori dokumen.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'pdf_file.mimes' => 'Berkas yang diunggah harus berformat PDF.',
            'pdf_file.max' => 'Ukuran berkas PDF maksimal 5 MB.',
        ]);

        $data = [
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
        ];

        // If a new PDF file is uploaded, replace the old physical file
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');

            // Delete old file if exists
            if (Storage::disk('local')->exists($document->file_path)) {
                Storage::disk('local')->delete($document->file_path);
            }

            $hashedName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
            $data['file_path'] = $file->storeAs('documents', $hashedName, 'local');
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    /**
     * Remove the specified document and delete physical file from private disk.
     */
    public function destroy(Document $document): RedirectResponse
    {
        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil dihapus dari repositori.');
    }
}
