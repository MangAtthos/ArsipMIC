<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCriteriaController extends Controller
{
    /**
     * Display listing of criterias.
     */
    public function index(): View
    {
        $criterias = Criteria::withCount('documents')
            ->orderBy('order_index')
            ->get();

        return view('admin.criterias.index', compact('criterias'));
    }

    /**
     * Store a newly created criteria.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:criterias,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer',
        ]);

        if (empty($validated['order_index'])) {
            $validated['order_index'] = (Criteria::max('order_index') ?? 0) + 1;
        }

        Criteria::create($validated);

        return redirect()->route('admin.criterias.index')
            ->with('success', 'Kriteria / Standar Akreditasi baru berhasil ditambahkan.');
    }

    /**
     * Update the specified criteria.
     */
    public function update(Request $request, Criteria $criteria): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:criterias,code,' . $criteria->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order_index' => 'required|integer',
        ]);

        $criteria->update($validated);

        return redirect()->route('admin.criterias.index')
            ->with('success', 'Kriteria akreditasi berhasil diperbarui.');
    }

    /**
     * Remove the specified criteria.
     */
    public function destroy(Criteria $criteria): RedirectResponse
    {
        $count = $criteria->documents()->count();
        if ($count > 0) {
            return back()->with('error', "Kriteria \"{$criteria->code}\" tidak dapat dihapus karena masih digunakan oleh {$count} dokumen akreditasi.");
        }

        $criteria->delete();

        return redirect()->route('admin.criterias.index')
            ->with('success', 'Kriteria akreditasi berhasil dihapus.');
    }
}
