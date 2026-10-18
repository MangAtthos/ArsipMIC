<?php

namespace Tests\Feature;

use App\Mail\AdminNewGuruRegistrationMail;
use App\Mail\GuruAccountApprovedMail;
use App\Mail\GuruRegistrationPendingMail;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuruEmailNotificationTest extends TestCase
{
    public function test_guru_registration_triggers_pending_email_to_guru_and_notification_to_admin(): void
    {
        Mail::fake();
        Storage::fake('public');

        // Pastikan ada admin di database
        $admin = User::firstOrCreate(
            ['username' => 'admin_test_mail'],
            [
                'name' => 'Admin Penguji',
                'email' => 'admin.test@mic-suryanata.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        $testEmail = 'ustadz.ahmad.'.time().'@example.com';
        $testUsername = 'ustadz_'.time();
        $testNik = substr(str_pad(time(), 16, '3201', STR_PAD_LEFT), 0, 16);

        $response = $this->post(route('register.submit'), [
            'name' => 'Ustadz Ahmad Fauzi, S.Pd.I',
            'username' => $testUsername,
            'nik' => $testNik,
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
            'email' => $testEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register.pending'));

        // Verifikasi User tersimpan dengan status 'pending'
        $guru = User::where('email', $testEmail)->first();
        $this->assertNotNull($guru);
        $this->assertEquals('pending', $guru->status_akun);
        $this->assertEquals('guru', $guru->role);

        // Verifikasi email konfirmasi terkirim ke Guru
        Mail::assertSent(GuruRegistrationPendingMail::class, function ($mail) use ($testEmail) {
            return $mail->hasTo($testEmail) && $mail->hasSubject('[SIARSIP] Pendaftaran Akun Guru Berhasil - Menunggu Verifikasi');
        });

        // Verifikasi email pemberitahuan pendaftaran baru terkirim ke Admin
        Mail::assertSent(AdminNewGuruRegistrationMail::class, function ($mail) {
            return str_contains($mail->envelope()->subject, 'Pendaftaran Guru Baru:');
        });

        // Cleanup
        $guru->delete();
        $admin->delete();
    }

    public function test_admin_acc_triggers_approved_email_to_guru(): void
    {
        Mail::fake();

        // 1. Siapkan user admin
        $admin = User::firstOrCreate(
            ['username' => 'admin_acc_tester'],
            [
                'name' => 'Admin ACC Tester',
                'email' => 'admin.acc@mic-suryanata.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        // 2. Siapkan guru dengan status pending
        $guru = User::create([
            'name' => 'Ustadzah Siti Aminah, S.Pd',
            'username' => 'siti_aminah_'.time(),
            'nik' => substr(str_pad((string) rand(100000, 999999), 16, '3203', STR_PAD_LEFT), 0, 16),
            'email' => 'siti.aminah.'.time().'@example.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'status_akun' => 'pending',
        ]);

        // 3. Admin melakukan aksi ACC
        $response = $this->actingAs($admin)->patch(route('admin.gurus.acc', $guru->id));

        $response->assertRedirect(route('admin.gurus.index'));
        $response->assertSessionHas('success');

        // 4. Verifikasi status guru berubah menjadi 'aktif'
        $guru->refresh();
        $this->assertEquals('aktif', $guru->status_akun);

        // 5. Verifikasi email persetujuan (ACC) terkirim ke email guru
        Mail::assertSent(GuruAccountApprovedMail::class, function ($mail) use ($guru) {
            return $mail->hasTo($guru->email) &&
                   $mail->hasSubject('[SIARSIP] Selamat! Akun Guru Anda Telah Disetujui (ACC)');
        });

        // Cleanup
        $guru->delete();
        $admin->delete();
    }
}
