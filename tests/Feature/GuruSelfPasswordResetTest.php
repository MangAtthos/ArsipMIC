<?php

namespace Tests\Feature;

use App\Mail\GuruResetPasswordMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class GuruSelfPasswordResetTest extends TestCase
{
    public function test_guru_can_view_forgot_password_form(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Lupa Kata Sandi', false);
        $response->assertSee('Kirim Tautan Atur Ulang Sandi', false);
    }

    public function test_guru_can_request_reset_password_link_email(): void
    {
        Mail::fake();

        $testEmail = 'guru_reset_test_'.time().'@example.com';
        $guru = User::create([
            'name' => 'Guru Pengetes Sandi',
            'username' => 'guru_reset_'.time(),
            'email' => $testEmail,
            'password' => Hash::make('oldpassword123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => $testEmail,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status_email_sent');

        Mail::assertSent(GuruResetPasswordMail::class, function ($mail) use ($testEmail) {
            return $mail->hasTo($testEmail) &&
                   str_contains($mail->envelope()->subject, 'Permintaan Atur Ulang Kata Sandi');
        });

        // Cleanup
        $guru->delete();
    }

    public function test_unregistered_email_receives_error_message(): void
    {
        Mail::fake();

        $response = $this->post(route('password.email'), [
            'email' => 'tidak_ada_'.time().'@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');

        Mail::assertNothingSent();
    }

    public function test_guru_can_view_reset_password_page_with_token(): void
    {
        $guru = User::create([
            'name' => 'Guru View Reset',
            'username' => 'guru_view_'.time(),
            'email' => 'guru_view_'.time().'@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $token = Password::broker()->createToken($guru);

        $response = $this->get(route('password.reset', [
            'token' => $token,
            'email' => $guru->email,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Atur Kata Sandi Baru', false);
        $response->assertSee($guru->email, false);
        $response->assertSee('Perbarui & Simpan Kata Sandi', false);

        // Cleanup
        $guru->delete();
    }

    public function test_guru_can_successfully_update_password_and_is_redirected_to_login_with_success_session(): void
    {
        $guru = User::create([
            'name' => 'Guru Final Update',
            'username' => 'guru_update_'.time(),
            'email' => 'guru_update_'.time().'@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $token = Password::broker()->createToken($guru);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $guru->email,
            'password' => 'kataSandiBaru2026',
            'password_confirmation' => 'kataSandiBaru2026',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('password_reset_success');

        $guru->refresh();
        $this->assertTrue(Hash::check('kataSandiBaru2026', $guru->password));

        // Follow redirect to login page and check popup markup
        $loginResponse = $this->get(route('login'));
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('Lupa Kata Sandi?', false);

        // Cleanup
        $guru->delete();
    }

    public function test_invalid_or_expired_token_is_rejected(): void
    {
        $guru = User::create([
            'name' => 'Guru Invalid Token',
            'username' => 'guru_inv_'.time(),
            'email' => 'guru_inv_'.time().'@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $response = $this->post(route('password.update'), [
            'token' => 'invalid-token-string-123',
            'email' => $guru->email,
            'password' => 'kataSandiBaru2026',
            'password_confirmation' => 'kataSandiBaru2026',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');

        $guru->refresh();
        $this->assertTrue(Hash::check('oldpassword123', $guru->password));

        // Cleanup
        $guru->delete();
    }
}
