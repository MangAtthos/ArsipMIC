<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminGuruController extends Controller
{
    public function index()
    {
        $gurus = User::where('role', 'guru')
            ->withCount('documents')
            ->with(['documents' => function ($query) {
                $query->with(['category'])->latest();
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.gurus.index', compact('gurus'));
    }

    public function activity(Request $request)
    {
        $userId = $request->input('user_id');

        $logs = ActivityLog::where('user_id', $userId)
            ->latest()
            ->limit(50)
            ->get(['action', 'created_at', 'ip_address', 'user_agent'])
            ->map(function ($log) {
                return [
                    'action' => $log->action,
                    'created_at' => $log->created_at->translatedFormat('d M Y, H:i').' WIB',
                    'ip_address' => $log->ip_address,
                    'user_agent' => $log->user_agent,
                ];
            });

        return response()->json($logs);
    }

    public function resetPassword(Request $request, User $user)
    {
        if ($user->role !== 'guru') {
            return redirect()->back()->with('error', 'Hanya akun guru yang bisa direset kata sandinya.');
        }

        $newPassword = $request->input('new_password');
        if (empty($newPassword)) {
            $newPassword = 'mic12345';
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return redirect()->route('admin.gurus.index')->with('password_reset_info', [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'password' => $newPassword,
        ])->with('success', "Kata sandi untuk {$user->name} (@{$user->username}) berhasil direset menjadi: {$newPassword}");
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'guru') {
            return redirect()->back()->with('error', 'Hanya akun guru yang bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.gurus.index')->with('success', 'Akun guru berhasil dihapus.');
    }
}
