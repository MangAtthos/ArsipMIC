<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Criteria;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $query = Document::with(['criteria', 'category']);

        if ($request->filled('q')) {
            $search = trim($request->get('q'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $documents = $query->latest()->paginate(10)->withQueryString();
        $criterias = Criteria::withCount('documents')->orderBy('order_index')->get();
        $categories = Category::withCount('documents')->orderBy('name')->get();

        return view('admin.documents.index', compact(
            'documents',
            'criterias',
            'categories'
        ));
    }

    /**
     * Show the form for creating a new document.
     */
    public function create(): View
    {
        $criterias = Criteria::orderBy('order_index')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.documents.create', compact(
            'criterias',
            'categories'
        ));
    }

    /**
     * Store a newly created document in private storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'criteria_id' => 'required|exists:criterias,id',
            'category_id' => 'required|exists:categories,id',
            'pdf_file' => 'required|file|mimes:pdf|max:30720',
            'description' => 'nullable|string',
        ]);

        $file = $request->file('pdf_file');
        $hashedName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('documents', $hashedName, 'local');

        Document::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'title' => $validated['title'],
            'criteria_id' => $validated['criteria_id'],
            'category_id' => $validated['category_id'],
            'file_path' => $filePath,
            'description' => $validated['description'],
        ]);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen akreditasi berhasil diunggah ke repositori privat.');
    }

    /**
     * Show the form for editing the specified document.
     */
    public function edit(Document $document): View
    {
        $criterias = Criteria::orderBy('order_index')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.documents.edit', compact(
            'document',
            'criterias',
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
            'criteria_id' => 'required|exists:criterias,id',
            'category_id' => 'required|exists:categories,id',
            'pdf_file' => 'nullable|file|mimes:pdf|max:30720',
            'description' => 'nullable|string',
        ]);

        $data = [
            'title' => $validated['title'],
            'criteria_id' => $validated['criteria_id'],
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

            $hashedName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $data['file_path'] = $file->storeAs('documents', $hashedName, 'local');
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen akreditasi berhasil diperbarui.');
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

    // toggleLock method removed as it's no longer used
}
