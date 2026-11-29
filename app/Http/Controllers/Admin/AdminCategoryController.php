<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    /**
     * Display a listing of document categories.
     */
    public function index(): View
    {
        $categories = Category::withCount('documents')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request): RedirectResponse
    {
        $name = trim((string) $request->input('name', ''));

        // Cek apakah nama kategori sudah ada persis sebelumnya (case-insensitive)
        $existing = Category::whereRaw('LOWER(TRIM(name)) = ?', [strtolower($name)])->first();
        if ($existing) {
            return redirect()->route('admin.categories.index')
                ->withInput()
                ->with('error', 'Pembuatan kategori baru gagal! Kategori "'.$existing->name.'" sudah ada sebelumnya.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'is_for_guru' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Pembuatan kategori baru gagal! Kategori ini sudah ada sebelumnya.',
        ]);

        $validated['name'] = $name;
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_for_guru'] = $request->boolean('is_for_guru');

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori dokumen baru berhasil ditambahkan.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $name = trim((string) $request->input('name', ''));

        // Cek apakah nama kategori sudah digunakan oleh kategori lain (case-insensitive)
        $existing = Category::where('id', '!=', $category->id)
            ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($name)])
            ->first();
        if ($existing) {
            return redirect()->route('admin.categories.index')
                ->withInput()
                ->with('error', 'Pembaruan kategori gagal! Kategori "'.$existing->name.'" sudah digunakan oleh kategori lain.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'description' => 'nullable|string',
            'is_for_guru' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Pembaruan kategori gagal! Kategori ini sudah ada sebelumnya.',
        ]);

        $validated['name'] = $name;
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_for_guru'] = $request->boolean('is_for_guru');

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori dokumen berhasil diperbarui.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->documents()->count();
        if ($count > 0) {
            return back()->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih digunakan oleh {$count} dokumen.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori dokumen berhasil dihapus.');
    }
}
