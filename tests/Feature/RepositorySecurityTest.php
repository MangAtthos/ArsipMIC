<?php

namespace Tests\Feature;

use App\Models\AccessToken;
use App\Models\Document;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class RepositorySecurityTest extends TestCase
{
    /**
     * Test public homepage returns status 200.
     */
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Ponpes MIC Suryanata Samarinda');
        $response->assertSee('Repositori Dokumen Akreditasi');
    }

    /**
     * Test unlocked document streams directly.
     */
    public function test_unlocked_document_can_be_streamed_publicly(): void
    {
        $unlockedDoc = Document::where('is_locked', false)->first();
        if ($unlockedDoc) {
            $response = $this->get('/document/stream/' . $unlockedDoc->id);
            $response->assertStatus(200);
            $response->assertHeader('Content-Type', 'application/pdf');
        }
    }

    /**
     * Test locked document rejects access without token.
     */
    public function test_locked_document_requires_token(): void
    {
        $lockedDoc = Document::where('is_locked', true)->first();
        if ($lockedDoc) {
            $response = $this->get('/document/stream/' . $lockedDoc->id);
            $response->assertStatus(403);
            $response->assertSee('Akses Berkas Dibatasi');
        }
    }

    /**
     * Test locked document with valid token streams successfully.
     */
    public function test_locked_document_streams_with_valid_token(): void
    {
        $lockedDoc = Document::where('is_locked', true)->first();
        $token = AccessToken::active()->first();

        if ($lockedDoc && $token) {
            $response = $this->get('/document/stream/' . $lockedDoc->id . '?token=' . $token->token);
            $response->assertStatus(200);
            $response->assertHeader('Content-Type', 'application/pdf');
        }
    }

    /**
     * Test locked document rejects expired token.
     */
    public function test_locked_document_rejects_expired_token(): void
    {
        $lockedDoc = Document::where('is_locked', true)->first();
        $expiredToken = AccessToken::where('expires_at', '<', now())->first();

        if ($lockedDoc && $expiredToken) {
            $response = $this->get('/document/stream/' . $lockedDoc->id . '?token=' . $expiredToken->token);
            $response->assertStatus(403);
        }
    }

    /**
     * Test AJAX token verification endpoint.
     */
    public function test_ajax_token_verification(): void
    {
        $lockedDoc = Document::where('is_locked', true)->first();
        $token = AccessToken::active()->first();

        if ($lockedDoc && $token) {
            $response = $this->postJson('/token/verify', [
                'token' => $token->token,
                'document_id' => $lockedDoc->id,
            ]);

            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
            ]);
        }
    }

    /**
     * Test admin login and dashboard access.
     */
    public function test_admin_authentication_flow(): void
    {
        $admin = User::where('email', 'admin@mic-suryanata.sch.id')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Repositori Akreditasi');
    }

    /**
     * Test admin documents page renders separated criteria and category columns.
     */
    public function test_admin_documents_page_renders_separated_columns(): void
    {
        $admin = User::where('email', 'admin@mic-suryanata.sch.id')->first();

        $response = $this->actingAs($admin)->get('/admin/documents');
        $response->assertStatus(200);
        $response->assertSee('Semua Kriteria');
        $response->assertSee('Kriteria');
        $response->assertSee('Kategori');
    }
}
