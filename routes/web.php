<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaliranController;
use App\Models\Pengaliran;
use Illuminate\Support\Facades\Route;

// DEBUG: Cek data petugas
Route::get('/check-petugas', function () {
    $petugasList = Pengaliran::select('petugas')->distinct()->get()->pluck('petugas')->toArray();
    
    echo "<h2>Daftar Petugas yang Ada:</h2><ul>";
    foreach ($petugasList as $petugas) {
        $count = Pengaliran::where('petugas', $petugas)->count();
        echo "<li><strong>'{$petugas}'</strong> = {$count} data</li>";
    }
    echo "</ul>";
    
    echo "<h2>Filter Exact 'DAL':</h2>";
    $exactDal = Pengaliran::where('petugas', 'DAL')->count();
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

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalPengaliran' => \App\Models\Pengaliran::count(),
        ]);
    })->name('dashboard');

    Route::get('/pengaliran/cursor', [PengaliranController::class, 'cursor'])->name('pengaliran.cursor');
    Route::get('/pengaliran/pdf', [PengaliranController::class, 'pdfPage'])->name('pengaliran.pdf-page');
    Route::get('/pengaliran-export/pdf', [PengaliranController::class, 'pdfAll'])->name('pengaliran.pdf.all');
    Route::get('/pengaliran/{pengaliran}/pdf', [PengaliranController::class, 'pdfSingle'])->name('pengaliran.pdf.single');

    Route::resource('pengaliran', PengaliranController::class)->except(['show']);
});
