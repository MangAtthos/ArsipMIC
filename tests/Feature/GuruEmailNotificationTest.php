<?php

namespace Tests\Feature;

use App\Mail\AdminNewGuruRegistrationMail;
use App\Mail\GuruAccountApprovedMail;
use App\Mail\GuruVerificationCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class GuruEmailNotificationTest extends TestCase
{
    public function test_guru_registration_sends_verification_code_email_and_redirects_to_verification_page(): void
    {
        Mail::fake();

        $testEmail = 'ustadz.ahmad.'.time().'@example.com';
        $testUsername = 'ustadz_'.time();
        $testPhone = '081234567890';

        $response = $this->post(route('register.submit'), [
            'name' => 'Ustadz Ahmad Fauzi, S.Pd.I',
            'username' => $testUsername,
            'phone' => $testPhone,
            'email' => $testEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register.verify'));

        // Verifikasi User tersimpan dengan status 'pending' dan kode verifikasi 6 digit
        $guru = User::where('email', $testEmail)->first();
        $this->assertNotNull($guru);
        $this->assertEquals('pending', $guru->status_akun);
        $this->assertEquals('guru', $guru->role);
        $this->assertNotNull($guru->verification_code);
        $this->assertEquals(6, strlen($guru->verification_code));
        $this->assertEquals($testPhone, $guru->phone);

        // Verifikasi email kode verifikasi terkirim ke Guru
        Mail::assertSent(GuruVerificationCodeMail::class, function ($mail) use ($testEmail, $guru) {
            return $mail->hasTo($testEmail) &&
                   $mail->code === $guru->verification_code &&
                   str_contains($mail->envelope()->subject, $guru->verification_code);
        });

        // Cleanup
        $guru->delete();
    }

    public function test_guru_can_verify_code_and_automatically_activate_account(): void
    {
        Mail::fake();

        $admin = User::firstOrCreate(
            ['username' => 'admin_test_mail'],
            [
                'name' => 'Admin Test Mail',
                'email' => 'admin.test.mail@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        $code = '654321';
        $guru = User::create([
            'name' => 'Ustadzah Siti Aminah, S.Pd',
            'username' => 'siti_aminah_'.time(),
            'phone' => '081234567891',
            'email' => 'siti.aminah.'.time().'@example.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'status_akun' => 'pending',
            'verification_code' => $code,
            'verification_code_expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->post(route('register.verify.submit'), [
            'email' => $guru->email,
            'code' => $code,
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        // Akun guru otomatis berstatus aktif
        $guru->refresh();
        $this->assertEquals('aktif', $guru->status_akun);
        $this->assertNotNull($guru->email_verified_at);
        $this->assertNull($guru->verification_code);

        // Verifikasi email informasi akun terdaftar terkirim ke Guru
        Mail::assertSent(GuruAccountApprovedMail::class, function ($mail) use ($guru) {
            return $mail->hasTo($guru->email) &&
                   str_contains($mail->envelope()->subject, 'Berhasil Terdaftar');
        });

        // Verifikasi email pemberitahuan pendaftaran baru terkirim ke Admin
        Mail::assertSent(AdminNewGuruRegistrationMail::class, function ($mail) use ($admin, $guru) {
            return $mail->hasTo($admin->email) &&
                   str_contains($mail->envelope()->subject, $guru->name);
        });

        // Cleanup
        $guru->delete();
    }

    public function test_guru_cannot_verify_with_wrong_code(): void
    {
        $guru = User::create([
            'name' => 'Ustadzah Wrong Code',
            'username' => 'wrong_code_'.time(),
            'phone' => '081234567892',
            'email' => 'wrong.code.'.time().'@example.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'status_akun' => 'pending',
            'verification_code' => '123456',
            'verification_code_expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->from(route('register.verify'))->post(route('register.verify.submit'), [
            'email' => $guru->email,
            'code' => '999999',
        ]);

        $response->assertRedirect(route('register.verify'));
        $response->assertSessionHas('error', 'Kode verifikasi yang Anda masukkan salah.');

        $guru->refresh();
        $this->assertEquals('pending', $guru->status_akun);

        // Cleanup
        $guru->delete();
    }
}
