<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c1 = \App\Models\Category::firstOrCreate(['name' => 'Materi / Bahan Ajar']);
$c2 = \App\Models\Category::firstOrCreate(['name' => 'Laporan Penilaian']);
$crit = \App\Models\Criteria::firstOrCreate([
    'code' => 'K-GURU',
    'name' => 'Dokumen Guru & Siswa',
    'order_index' => 99
]);

echo "Cats: {$c1->id}, {$c2->id} | Crit: {$crit->id}\n";
