<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AdminNewGuruRegistrationMail;
use App\Mail\GuruAccountApprovedMail;
use App\Mail\GuruVerificationCodeMail;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('guru.dashboard');
            }
        }

        return view('auth.login');
    }

    /**
     * Handle login attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->isGuru() && ! $user->isActive()) {
                $email = $user->email;
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                session(['verification_email' => $email]);

                return redirect()->route('register.verify', ['email' => $email])
                    ->with('error', 'Akun Anda belum aktif. Silakan masukkan kode verifikasi email untuk mengaktifkannya.');
            }

            // Track login activity
            ActivityLog::record($user, 'login', $request);

            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, '.$user->name.'!');
            } else {
                return redirect()->intended(route('guru.dashboard'))
                    ->with('success', 'Selamat datang kembali, '.$user->name.'!');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            ActivityLog::record(Auth::user(), 'logout', $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah berhasil keluar dari sesi.');
    }

    /**
     * Show guru registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle guru registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $verificationCode = (string) random_int(100000, 999999);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'guru',
            'status_akun' => 'pending',
            'verification_code' => $verificationCode,
            'verification_code_expires_at' => now()->addMinutes(15),
        ]);

        // Kirim email kode verifikasi otomatis
        try {
            Mail::to($user->email)->send(new GuruVerificationCodeMail($user, $verificationCode));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email verifikasi guru: '.$e->getMessage());
        }

        session(['verification_email' => $user->email]);

        return redirect()->route('register.verify')
            ->with('info', 'Kode verifikasi 6-digit telah dikirim ke email '.$user->email.'. Silakan masukkan kode untuk menyelesaikan pendaftaran.');
    }

    /**
     * Show verification code form.
     */
    public function showVerificationForm(): View
    {
        return view('auth.verify');
    }

    /**
     * Handle verification code submission.
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
        ], [
            'code.required' => 'Kode verifikasi 6 digit wajib diisi.',
            'code.size' => 'Kode verifikasi harus terdiri dari 6 digit angka.',
        ]);

        $email = trim((string) $request->input('email'));
        $code = trim((string) $request->input('code'));

        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withInput()->with('error', 'Alamat email tidak terdaftar.');
        }

        if ($user->status_akun === 'aktif') {
            return redirect()->route('login')
                ->with('info', 'Akun Anda sudah berstatus aktif. Silakan langsung login.');
        }

        if ($user->verification_code !== $code) {
            return back()->withInput()->with('error', 'Kode verifikasi yang Anda masukkan salah.');
        }

        if ($user->verification_code_expires_at && $user->verification_code_expires_at->isPast()) {
            return back()->withInput()->with('error', 'Kode verifikasi telah kadaluarsa. Silakan klik "Kirim Ulang Kode".');
        }

        // Verifikasi akun berhasil -> Otomatis aktifkan akun (ACC otomatis)
        $user->update([
            'status_akun' => 'aktif',
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_code_expires_at' => null,
        ]);

        session()->forget('verification_email');

        // 1. Kirim email informasi akun berhasil terdaftar & aktif ke Guru
        try {
            Mail::to($user->email)->send(new GuruAccountApprovedMail($user));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email konfirmasi akun aktif ke guru: '.$e->getMessage());
        }

        // 2. Kirim email informasi pendaftaran akun baru ke Admin
        try {
            $adminEmails = User::where('role', 'admin')->pluck('email')->filter()->all();
            if (empty($adminEmails)) {
                $adminEmails = [config('mail.from.address', 'ponpesmicsmd@gmail.com')];
            }
            Mail::to($adminEmails)->send(new AdminNewGuruRegistrationMail($user));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email notifikasi guru terdaftar ke admin: '.$e->getMessage());
        }

        return redirect()->route('login')
            ->with('success', 'Selamat! Akun Anda telah berhasil diverifikasi dan aktif. Silakan masuk.');
    }

    /**
     * Resend verification code.
     */
    public function resendVerificationCode(Request $request): RedirectResponse
    {
        $email = trim((string) ($request->input('email') ?? session('verification_email')));

        if (empty($email)) {
            return back()->with('error', 'Mohon sertakan alamat email Anda.');
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->with('error', 'Alamat email tidak terdaftar.');
        }

        if ($user->status_akun === 'aktif') {
            return redirect()->route('login')
                ->with('info', 'Akun Anda sudah aktif. Silakan langsung login.');
        }

        $newCode = (string) random_int(100000, 999999);
        $user->update([
            'verification_code' => $newCode,
            'verification_code_expires_at' => now()->addMinutes(15),
        ]);

        try {
            Mail::to($user->email)->send(new GuruVerificationCodeMail($user, $newCode));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim ulang email kode verifikasi: '.$e->getMessage());
        }

        session(['verification_email' => $user->email]);

        return back()->with('info', 'Kode verifikasi baru telah dikirim ke '.$user->email.'. Silakan periksa kembali email Anda.');
    }

    /**
     * Show pending approval page (fallback redirect).
     */
    public function pending(): RedirectResponse
    {
        return redirect()->route('register.verify');
    }
}
