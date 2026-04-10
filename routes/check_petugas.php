<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pengaliran;

Route::get('/check-petugas', function () {
    $petugasList = Pengaliran::select('petugas')
        ->distinct()
        ->get()
        ->pluck('petugas')
        ->toArray();
    
    echo "<h2>Daftar Petugas yang Ada:</h2><ul>";
    foreach ($petugasList as $petugas) {
        $count = Pengaliran::where('petugas', $petugas)->count();
        $exactDal = Pengaliran::where('petugas', 'DAL')->count();
        echo "<li><strong>'{$petugas}'</strong> = {$count} data</li>";
    }
    echo "</ul>";
    
    echo "<h2>Filter Exact 'DAL':</h2>";
    echo "<p>Jumlah data dengan petugas exact 'DAL': {$exactDal}</p>";
    
    echo "<h2>Sample Data DAL (jika ada):</h2>";
    $samples = Pengaliran::where('petugas', 'DAL')->limit(5)->get();
    if ($samples->count() > 0) {
        echo "<ul>";
        foreach ($samples as $s) {
            echo "<li>ID: {$s->id}, Nama: {$s->nama}, Petugas: '{$s->petugas}'</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Tidak ada data dengan petugas exact 'DAL'</p>";
    }
    
    echo "<h2>Sample Data yang mengandung 'DAL' (LIKE):</h2>";
    $likeDal = Pengaliran::where('petugas', 'like', '%DAL%')->limit(5)->get();
    echo "<ul>";
    foreach ($likeDal as $s) {
        echo "<li>ID: {$s->id}, Nama: {$s->nama}, Petugas: '{$s->petugas}'</li>";
    }
    echo "</ul>";
    
    echo "<h2>Total Data:</h2>";
    echo "<p>" . Pengaliran::count() . " data</p>";
});
