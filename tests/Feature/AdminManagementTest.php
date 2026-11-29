<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    protected function getAdmin(): User
    {
        $admin = User::where('role', 'admin')->first();
        if (! $admin) {
            $admin = User::create([
                'name' => 'Admin Test',
                'username' => 'admintest_cat',
                'email' => 'admintest_cat@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]);
        }

        return $admin;
    }

    /**
     * Test category deletion is blocked when referenced by documents.
     */
    public function test_category_deletion_blocked_if_has_documents(): void
    {
        $admin = $this->getAdmin();

        $category = Category::firstOrCreate(
            ['name' => 'Kategori Tes Dokumen'],
            ['description' => 'Kategori khusus pengujian']
        );

        $document = Document::create([
            'title' => 'Dokumen Terikat Kategori',
            'category_id' => $category->id,
            'user_id' => $admin->id,
            'file_path' => 'documents/dummy.pdf',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $document->delete();
        $category->delete();
    }

    /**
     * Test creating a category with an identical name fails and returns error notification.
     */
    public function test_category_duplicate_creation_is_blocked_with_error_notification(): void
    {
        $admin = $this->getAdmin();

        $existing = Category::firstOrCreate(
            ['name' => 'Surat Keputusan (SK) & Legalitas'],
            ['description' => 'Kategori eksisting']
        );

        // Coba buat kategori baru dengan nama yang sama persis
        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Surat Keputusan (SK) & Legalitas',
            'description' => 'Coba tambah kategori duplikat',
            'is_for_guru' => 0,
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Pembuatan kategori baru gagal', session('error'));

        // Coba buat kategori baru dengan nama yang sama huruf kecil/besar (case-insensitive)
        $responseCase = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'surat keputusan (sk) & legalitas',
            'description' => 'Coba tambah kategori duplikat lowercase',
            'is_for_guru' => 0,
        ]);

        $responseCase->assertRedirect(route('admin.categories.index'));
        $responseCase->assertSessionHas('error');
        $this->assertStringContainsString('Pembuatan kategori baru gagal', session('error'));
    }

    /**
     * Test updating a category to another existing category's name is blocked.
     */
    public function test_category_duplicate_update_is_blocked_with_error_notification(): void
    {
        $admin = $this->getAdmin();

        $cat1 = Category::firstOrCreate(
            ['name' => 'Kategori Sumber 1'],
            ['description' => 'Deskripsi 1']
        );
        $cat2 = Category::firstOrCreate(
            ['name' => 'Kategori Sumber 2'],
            ['description' => 'Deskripsi 2']
        );

        // Coba ubah cat2 menjadi nama cat1
        $response = $this->actingAs($admin)->put(route('admin.categories.update', $cat2->id), [
            'name' => 'Kategori Sumber 1',
            'description' => 'Ubah jadi nama cat 1',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Pembaruan kategori gagal', session('error'));

        $cat1->delete();
        $cat2->delete();
    }
}
