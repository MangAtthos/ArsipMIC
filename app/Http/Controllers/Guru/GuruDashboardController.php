<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalDocuments = Document::where('user_id', $userId)->count();
        $recentDocuments = Document::with('category')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('guru.dashboard', compact('totalDocuments', 'recentDocuments'));
    }
}
