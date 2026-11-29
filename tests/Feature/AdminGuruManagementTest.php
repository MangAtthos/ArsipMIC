<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminGuruManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_admin_can_view_guru_management_page(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin_test_mgr'],
            [
                'name' => 'Admin Test',
                'email' => 'admin.test.mgr@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        $guru = User::create([
            'name' => 'Guru Cek Berkas',
            'username' => 'guru_cek_'.time(),
            'phone' => '081234567893',
            'email' => 'guru_cek_'.time().'@example.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.gurus.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen & Verifikasi Akun Guru');
        $response->assertSee('Cek Berkas', false);
        $response->assertDontSee('Reset Sandi', false);
        $response->assertSee('<th class="py-3.5 px-4 text-center">Status Akun</th>', false);
        $response->assertDontSee('ACC Akun', false);

        $guru->delete();
    }

    public function test_admin_can_reset_guru_password_to_default(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin_test_mgr'],
            [
                'name' => 'Admin Test',
                'email' => 'admin.test.mgr@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        $guru = User::create([
            'name' => 'Guru Test Reset',
            'username' => 'guru_reset_'.time(),
            'phone' => '081234567894',
            'email' => 'guru_reset_'.time().'@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.gurus.reset-password', $guru->id), [
            'new_password' => '', // empty triggers default mic12345
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('password_reset_info');

        $guru->refresh();
        $this->assertTrue(Hash::check('mic12345', $guru->password));

        // Cleanup
        $guru->delete();
    }

    public function test_admin_can_reset_guru_password_with_custom_password(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin_test_mgr'],
            [
                'name' => 'Admin Test',
                'email' => 'admin.test.mgr@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        $guru = User::create([
            'name' => 'Guru Test Custom Reset',
            'username' => 'guru_custom_'.time(),
            'phone' => '081234567895',
            'email' => 'guru_custom_'.time().'@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.gurus.reset-password', $guru->id), [
            'new_password' => 'santri2026',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('password_reset_info');

        $guru->refresh();
        $this->assertTrue(Hash::check('santri2026', $guru->password));

        // Cleanup
        $guru->delete();
    }

    public function test_guest_cannot_reset_guru_password(): void
    {
        $guru = User::create([
            'name' => 'Guru Test Unauth',
            'username' => 'guru_unauth_'.time(),
            'phone' => '081234567896',
            'email' => 'guru_unauth_'.time().'@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);

        $response = $this->patch(route('admin.gurus.reset-password', $guru->id), [
            'new_password' => 'hacked123',
        ]);

        $response->assertRedirect(route('login'));

        $guru->refresh();
        $this->assertTrue(Hash::check('oldpassword123', $guru->password));

        // Cleanup
        $guru->delete();
    }
}
