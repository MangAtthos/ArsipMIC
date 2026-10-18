<?php

use App\Models\Category;
use App\Models\Criteria;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$c1 = Category::firstOrCreate(['name' => 'Materi / Bahan Ajar']);
$c2 = Category::firstOrCreate(['name' => 'Laporan Penilaian']);
$crit = Criteria::firstOrCreate([
    'code' => 'K-GURU',
    'name' => 'Dokumen Guru & Siswa',
    'order_index' => 99,
]);

echo "Cats: {$c1->id}, {$c2->id} | Crit: {$crit->id}\n";
