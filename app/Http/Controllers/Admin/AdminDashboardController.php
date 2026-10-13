<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Criteria;
use App\Models\Document;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display admin overview dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_documents' => Document::count(),
            'total_criterias' => Criteria::count(),
            'total_categories' => Category::count(),
        ];

        // Recent documents
        $recentDocuments = Document::with(['criteria', 'category'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentDocuments'
        ));
    }
}
