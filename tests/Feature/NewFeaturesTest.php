<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    protected function createAdmin(): User
    {
        return User::firstOrCreate(
            ['username' => 'admin_feature_test'],
            [
                'name' => 'Admin Penguji Fitur',
                'email' => 'admin.feature@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );
    }

    protected function createGuru(): User
    {
        return User::create([
            'name' => 'Guru Penguji',
            'username' => 'guru_feat_'.time().rand(10, 99),
            'email' => 'guru.feat.'.time().rand(10, 99).'@example.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * Test Multiple documents upload and 5MB limit
     */
    public function test_multiple_document_upload_and_size_limit(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();

        $category = Category::firstOrCreate(
            ['name' => 'Kategori Dokumen Uji'],
            ['description' => 'Untuk uji coba berkas']
        );

        // Unggah 3 dokumen PDF sekaligus
        $file1 = UploadedFile::fake()->create('berkas1.pdf', 500, 'application/pdf');
        $file2 = UploadedFile::fake()->create('berkas2.pdf', 800, 'application/pdf');
        $file3 = UploadedFile::fake()->create('berkas3.pdf', 1200, 'application/pdf');

        $response = $this->actingAs($admin)->post(route('admin.documents.store'), [
            'title' => 'Berkas Rencana Kerja',
            'category_id' => $category->id,
            'pdf_files' => [$file1, $file2, $file3],
            'description' => 'Uji unggah banyak dokumen',
        ]);

        $response->assertRedirect(route('admin.documents.index'));
        $response->assertSessionHas('success');

        // Pastikan 3 dokumen tersimpan
        $docs = Document::where('category_id', $category->id)->get();
        $this->assertCount(3, $docs);

        // Uji file melebihi 5 MB (misal 6000 KB) ditolak
        $oversizedFile = UploadedFile::fake()->create('dokumen_besar.pdf', 6000, 'application/pdf');
        $responseOversized = $this->actingAs($admin)->post(route('admin.documents.store'), [
            'title' => 'Berkas Besar Ditolak',
            'category_id' => $category->id,
            'pdf_files' => [$oversizedFile],
        ]);
        $responseOversized->assertSessionHasErrors(['pdf_files.0']);

        // Cleanup
        foreach ($docs as $doc) {
            $doc->delete();
        }
        $category->delete();
    }

    /**
     * Test Activity logs for login and logout, accessible only by admin
     */
    public function test_login_and_logout_activity_logging_and_admin_only_access(): void
    {
        $guru = $this->createGuru();
        $admin = $this->createAdmin();

        // 1. Guru melakukan login
        $this->post(route('login.submit'), [
            'username' => $guru->username,
            'password' => 'password123',
        ]);

        // Verifikasi log login tercatat
        $loginLog = ActivityLog::where('user_id', $guru->id)
            ->where('action', 'login')
            ->first();
        $this->assertNotNull($loginLog);
        $this->assertEquals('guru', $loginLog->role);

        // 2. Guru melakukan logout
        $this->actingAs($guru)->post(route('logout'));

        // Verifikasi log logout tercatat
        $logoutLog = ActivityLog::where('user_id', $guru->id)
            ->where('action', 'logout')
            ->first();
        $this->assertNotNull($logoutLog);

        // 3. Guru mencoba mengakses halaman activity logs (harus 403 Forbidden)
        $forbiddenResponse = $this->actingAs($guru)->get(route('admin.activity-logs.index'));
        $forbiddenResponse->assertStatus(403);

        // 4. Admin mengakses halaman activity logs (harus 200 OK)
        $adminResponse = $this->actingAs($admin)->get(route('admin.activity-logs.index'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Log Aktivitas Pengguna');
        $adminResponse->assertSee($guru->name);

        // Cleanup
        $loginLog?->delete();
        $logoutLog?->delete();
        $guru->delete();
    }
}
