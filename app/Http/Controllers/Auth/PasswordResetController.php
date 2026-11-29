<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\GuruResetPasswordMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    /**
     * Tampilkan formulir permintaan tautan reset kata sandi (Lupa Kata Sandi).
     */
    public function showLinkRequestForm(): View|RedirectResponse
    {
        if (auth()->check()) {
            return auth()->user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('guru.dashboard');
        }

        return view('auth.forgot-password');
    }

    /**
     * Kirim email berisi tautan reset kata sandi ke alamat guru.
     */
    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Silakan masukkan alamat email akun Anda.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Alamat email tersebut tidak terdaftar dalam pangkalan data SIARSIP.',
            ])->withInput();
        }

        if ($user->isGuru() && ! $user->isActive()) {
            return back()->withErrors([
                'email' => 'Akun dengan email ini belum disetujui (ACC) oleh Administrator madrasah.',
            ])->withInput();
        }

        // Buat token reset aman menggunakan Laravel Password Broker
        $token = Password::broker()->createToken($user);
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        try {
            Mail::to($user->email)->send(new GuruResetPasswordMail($user, $token, $resetUrl));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email reset kata sandi: '.$e->getMessage());

            return back()->withErrors([
                'email' => 'Gagal mengirimkan email reset kata sandi. Pastikan koneksi internet atau server email aktif.',
            ])->withInput();
        }

        return back()->with('status_email_sent', [
            'email' => $user->email,
            'name' => $user->name,
        ]);
    }

    /**
     * Tampilkan halaman formulir pembuatan kata sandi baru.
     */
    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        if (auth()->check()) {
            return auth()->user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('guru.dashboard');
        }

        $email = $request->query('email', '');

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Simpan kata sandi baru ke database dan hapus token yang digunakan.
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'token.required' => 'Token reset kata sandi tidak ditemukan.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Alamat email ini tidak ditemukan.',
            ])->withInput();
        }

        // Verifikasi keabsahan token dan masa kedaluwarsa (60 menit)
        if (! Password::broker()->tokenExists($user, $request->token)) {
            return back()->withErrors([
                'email' => 'Tautan reset kata sandi tidak valid atau telah kedaluwarsa. Silakan ajukan permintaan ulang.',
            ])->withInput();
        }

        // Update password baru & reset token
        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        Password::broker()->deleteToken($user);

        return redirect()->route('login')->with('password_reset_success', [
            'name' => $user->name,
            'username' => $user->username,
        ]);
    }
}
