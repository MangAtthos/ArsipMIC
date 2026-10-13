<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminGuruController extends Controller
{
    public function index()
    {
        $gurus = User::where('role', 'guru')->withCount('documents')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.gurus.index', compact('gurus'));
    }

    public function acc(User $user)
    {
        if ($user->role !== 'guru') {
            return redirect()->back()->with('error', 'Hanya akun guru yang bisa di-ACC.');
        }

        $user->update(['status_akun' => 'aktif']);
        
        return redirect()->route('admin.gurus.index')->with('success', 'Akun guru berhasil di-ACC.');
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
