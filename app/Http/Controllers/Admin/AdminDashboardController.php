<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\User;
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
            'total_categories' => Category::count(),
            'total_gurus' => User::where('role', 'guru')->count(),
        ];

        // Recent documents with uploader
        $recentDocuments = Document::with(['category', 'user'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentDocuments'
        ));
    }
}
