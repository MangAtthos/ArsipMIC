<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\GuruAccountApprovedMail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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

        // Kirim email notifikasi persetujuan akun ke Guru secara otomatis
        try {
            Mail::to($user->email)->send(new GuruAccountApprovedMail($user));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email persetujuan guru: '.$e->getMessage());
        }

        return redirect()->route('admin.gurus.index')->with('success', 'Akun guru berhasil di-ACC dan email pemberitahuan telah dikirim ke '.$user->email.'.');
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
