<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class RepositorySecurityTest extends TestCase
{
    /**
     * Test public homepage redirects to login.
     */
    public function test_homepage_redirects_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    /**
     * Test admin login and dashboard access.
     */
    public function test_admin_authentication_flow(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin_test_sec'],
            [
                'name' => 'Admin Test Sec',
                'email' => 'admin.sec@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Repositori Dokumen');
    }

    /**
     * Test admin documents page renders category column.
     */
    public function test_admin_documents_page_renders_category_column(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin_test_sec'],
            [
                'name' => 'Admin Test Sec',
                'email' => 'admin.sec@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        $response = $this->actingAs($admin)->get('/admin/documents');
        $response->assertStatus(200);
        $response->assertSee('Kategori');
        $response->assertDontSee('Kriteria');
    }

    /**
     * Test unauthenticated streaming redirects to login.
     */
    public function test_unauthenticated_streaming_redirects_to_login(): void
    {
        $response = $this->get('/document/stream/999999');
        $response->assertRedirect(route('login'));
    }
}
