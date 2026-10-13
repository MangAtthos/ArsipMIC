<?php

namespace Tests\Feature;

use App\Models\AccessToken;
use App\Models\Category;
use App\Models\Criteria;
use App\Models\Document;
use App\Models\User;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    /**
     * Test admin can create, revoke, and reactivate an access token.
     */
    public function test_admin_token_management_lifecycle(): void
    {
        $admin = User::first();
        $this->assertNotNull($admin);

        // 1. Store new token
        $response = $this->actingAs($admin)->post('/admin/tokens', [
            'target_user' => 'Asesor BAN-PDM Uji Coba',
            'duration_type' => '24h',
            'custom_prefix' => 'MIC-TEST-',
        ]);

        $response->assertRedirect(route('admin.tokens.index'));
        $token = AccessToken::where('target_user', 'Asesor BAN-PDM Uji Coba')->first();
        $this->assertNotNull($token);
        $this->assertFalse($token->is_revoked);
        $this->assertTrue($token->isValid());

        // 2. Revoke token
        $revokeResponse = $this->actingAs($admin)->patch('/admin/tokens/'.$token->id.'/revoke');
        $revokeResponse->assertRedirect();
        $token->refresh();
        $this->assertTrue($token->is_revoked);

        // 3. Reactivate token
        $reactivateResponse = $this->actingAs($admin)->patch('/admin/tokens/'.$token->id.'/reactivate');
        $reactivateResponse->assertRedirect();
        $token->refresh();
        $this->assertFalse($token->is_revoked);

        // Clean up
        $token->delete();
    }

    /**
     * Test admin can quick-toggle document lock status.
     */
    public function test_admin_can_toggle_document_lock_status(): void
    {
        $admin = User::first();
        $document = Document::first();
        $this->assertNotNull($document);

        $initialStatus = $document->is_locked;

        $response = $this->actingAs($admin)->patch(route('admin.documents.toggle-lock', $document));
        $response->assertRedirect();

        $document->refresh();
        $this->assertSame(! $initialStatus, $document->is_locked);

        // Revert to initial state
        $this->actingAs($admin)->patch(route('admin.documents.toggle-lock', $document));
        $document->refresh();
        $this->assertSame($initialStatus, $document->is_locked);
    }

    /**
     * Test criteria deletion is blocked when referenced by documents.
     */
    public function test_criteria_deletion_blocked_if_has_documents(): void
    {
        $admin = User::first();
        $criteriaWithDocs = Criteria::has('documents')->first();
        $this->assertNotNull($criteriaWithDocs);

        $response = $this->actingAs($admin)->delete(route('admin.criterias.destroy', $criteriaWithDocs));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('criterias', ['id' => $criteriaWithDocs->id]);
    }

    /**
     * Test category deletion is blocked when referenced by documents.
     */
    public function test_category_deletion_blocked_if_has_documents(): void
    {
        $admin = User::first();
        $categoryWithDocs = Category::has('documents')->first();
        $this->assertNotNull($categoryWithDocs);

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $categoryWithDocs));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $categoryWithDocs->id]);
    }

    /**
     * Test public asesor token logout terminates the session.
     */
    public function test_public_token_logout_clears_session(): void
    {
        $admin = User::first();
        $token = AccessToken::firstOrCreate(
            ['token' => 'MIC-TESTSESSION'],
            [
                'target_user' => 'Asesor Sesi Test',
                'expires_at' => now()->addDay(),
                'is_revoked' => false,
                'used_count' => 0,
                'created_by' => $admin?->id ?? 1,
            ]
        );
        $token->update(['is_revoked' => false, 'expires_at' => now()->addDay()]);

        // Simulate active session
        $response = $this->withSession(['authorized_tokens' => [$token->token]])
            ->post('/token/logout');

        $response->assertRedirect(route('home'));
        $response->assertSessionMissing('authorized_tokens');
    }
}
