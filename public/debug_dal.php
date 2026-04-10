<?php
// Debug file untuk cek jumlah data DAL
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = App\Models\Pengaliran::where('petugas', 'DAL')->count();
echo "Total data DAL: " . $count . "\n";

$allPetugas = App\Models\Pengaliran::select('petugas')->distinct()->get();
echo "Semua petugas:\n";
foreach ($allPetugas as $p) {
    $count = App\Models\Pengaliran::where('petugas', $p->petugas)->count();
    echo "- " . $p->petugas . ": " . $count . " data\n";
}
