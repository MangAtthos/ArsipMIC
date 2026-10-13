<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Criteria;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator MIC Suryanata',
                'email' => 'admin@mic-suryanata.sch.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status_akun' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        // 2. Kriteria / Standar Akreditasi
        $criteriasData = [
            [
                'code' => 'K1',
                'name' => 'Visi, Misi, Tujuan dan Strategi',
                'description' => 'Dokumen perumusan, sosialisasi, dan ketercapaian visi misi Pondok Pesantren MIC Suryanata',
                'order_index' => 1,
            ],
            [
                'code' => 'K2',
                'name' => 'Tata Kelola, Kepemimpinan dan Kerjasama',
                'description' => 'Struktur organisasi pondok, tata kelola madrasah, SOP, dan MoU kerjasama antar lembaga',
                'order_index' => 2,
            ],
            // ... (I will include a few to keep it brief)
            [
                'code' => 'K3',
                'name' => 'Mahasantri & Kesiswaan',
                'description' => 'Sistem seleksi santri baru, pembinaan kedisiplinan, tahfidz, dan kegiatan ekstrakurikuler',
                'order_index' => 3,
            ]
        ];

        $criteriaMap = [];
        foreach ($criteriasData as $item) {
            $c = Criteria::updateOrCreate(['code' => $item['code']], $item);
            $criteriaMap[$item['code']] = $c->id;
        }

        // 3. Kategori Berkas
        $categoriesData = [
            ['name' => 'Surat Keputusan (SK) & Legalitas', 'description' => 'SK Kemenag, SK Yayasan, SK Pengangkatan Guru'],
            ['name' => 'Kurikulum & Silabus (KOM)', 'description' => 'Kurikulum Operasional Madrasah dan perangkat ajar'],
            ['name' => 'Laporan Evaluasi Diri (LED)', 'description' => 'Dokumen evaluasi kinerja dan instrumen akreditasi'],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cat) {
            $created = Category::firstOrCreate(['name' => $cat['name']], $cat);
            $categoryMap[$cat['name']] = $created->id;
        }

        // 4. Sample PDF generation in private storage
        $generateSamplePdf = function ($title) {
            $cleanTitle = substr(preg_replace('/[^A-Za-z0-9 _-]/', '', $title), 0, 45);
            $pdf = "%PDF-1.4\n";
            $pdf .= "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n";
            $pdf .= "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n";
            $pdf .= "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n";
            $streamContent = "BT /F1 20 Tf 50 720 Td (PONDOK PESANTREN MIC SURYANATA SAMARINDA) Tj ET\n";
            $streamContent .= "BT /F1 14 Tf 50 690 Td (REPOSITORI AKREDITASI RESMI) Tj ET\n";
            $streamContent .= "BT /F1 12 Tf 50 650 Td (Judul Dokumen: " . $cleanTitle . ") Tj ET\n";
            $streamContent .= "BT /F1 10 Tf 50 620 Td (Status: Terverifikasi oleh Tim Penjaminan Mutu Internal) Tj ET\n";
            $streamContent .= "BT /F1 10 Tf 50 600 Td (Tanggal Generate: " . date('d F Y') . ") Tj ET\n";
            $streamLen = strlen($streamContent);
            $pdf .= "4 0 obj << /Length " . $streamLen . " >> stream\n" . $streamContent . "endstream endobj\n";
            $pdf .= "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n";
            $pdf .= "xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000244 00000 n \n0000000450 00000 n \ntrailer << /Size 6 /Root 1 0 R >>\nstartxref\n550\n%%EOF";
            return $pdf;
        };

        // Ensure storage directory exists
        Storage::disk('local')->makeDirectory('documents');

        // 5. Dokumen Contoh
        $documentsData = [
            [
                'title' => 'SK Izin Operasional dan Pendirian MA MIC Suryanata Samarinda',
                'criteria_code' => 'K1',
                'category_name' => 'Surat Keputusan (SK) & Legalitas',
                'description' => 'Surat Keputusan Kementerian Agama tentang izin operasional Madrasah Aliyah MIC Suryanata Samarinda.',
            ],
            [
                'title' => 'Laporan Evaluasi Diri (LED) Akreditasi BAN-PDM MA MIC',
                'criteria_code' => 'K2',
                'category_name' => 'Laporan Evaluasi Diri (LED)',
                'description' => 'Instrumen Laporan Evaluasi Diri lengkap 9 Kriteria untuk asesmen kecukupan akreditasi.',
            ],
        ];

        foreach ($documentsData as $idx => $doc) {
            $fileName = 'sample_doc_' . ($idx + 1) . '.pdf';
            $filePath = 'documents/' . $fileName;

            // Generate physical sample PDF in storage/app/private/documents/
            $content = $generateSamplePdf($doc['title']);
            Storage::disk('local')->put($filePath, $content);

            Document::updateOrCreate(
                ['title' => $doc['title']],
                [
                    'user_id' => $admin->id,
                    'criteria_id' => $criteriaMap[$doc['criteria_code']] ?? null,
                    'category_id' => $categoryMap[$doc['category_name']] ?? null,
                    'file_path' => $filePath,
                    'description' => $doc['description'],
                ]
            );
        }
    }
}
