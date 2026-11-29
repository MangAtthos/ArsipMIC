<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminActivityLogController extends Controller
{
    /**
     * Display a listing of user login & logout activity logs.
     * Accessible exclusively by administrators.
     */
    public function index(Request $request): View
    {
        if (! Auth::user()?->isAdmin()) {
            abort(403, 'Akses ditolak. Log aktivitas hanya dapat dilihat oleh Administrator.');
        }

        $query = ActivityLog::with('user')->latest('id');

        // Filter Role (admin, guru)
        if ($request->filled('role') && $request->role !== 'ALL') {
            $query->where('role', $request->role);
        }

        // Filter Action (login, logout)
        if ($request->filled('action') && $request->action !== 'ALL') {
            $query->where('action', $request->action);
        }

        // Search by User Name, Username, or IP Address
        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        $today = Carbon::today();
        $stats = [
            'today_logins' => ActivityLog::where('action', 'login')->whereDate('created_at', $today)->count(),
            'today_logouts' => ActivityLog::where('action', 'logout')->whereDate('created_at', $today)->count(),
            'admin_activities' => ActivityLog::where('role', 'admin')->count(),
            'guru_activities' => ActivityLog::where('role', 'guru')->count(),
        ];

        return view('admin.activity_logs.index', compact('logs', 'stats'));
    }
}
