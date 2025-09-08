<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendapatanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\RekapController;
use Illuminate\Support\Facades\Route;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use App\Models\Stok;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Ambil total pendapatan dari database
    $totalPendapatan = Pendapatan::sum('jumlah');

    // Ambil total pengeluaran dari database
    $totalPengeluaran = Pengeluaran::sum('total');

    // Perbaikan: Laba Kotor adalah Total Pendapatan
    $labaKotor = $totalPendapatan;

    // Perbaikan: Laba Bersih dihitung dari Laba Kotor - Total Pengeluaran
    $labaBersih = $labaKotor - $totalPengeluaran;

    // Ambil 5 data pendapatan terbaru untuk Pembaruan Terbaru
    $pendapatanTerbaru = Pendapatan::latest()->take(5)->get();

    return view('dashboard', [
        'totalPendapatan' => $totalPendapatan,
        'totalPengeluaran' => $totalPengeluaran,
        'labaKotor' => $labaKotor,
        'labaBersih' => $labaBersih,
        'pendapatanTerbaru' => $pendapatanTerbaru
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Rute untuk Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk Pendapatan
    Route::resource('pendapatan', PendapatanController::class);

    // Rute untuk Pengeluaran
    Route::resource('pengeluaran', PengeluaranController::class);

    // Rute untuk Stok
    Route::resource('stok', StokController::class);

    // Rute untuk Rekap
    Route::get('rekap', [RekapController::class, 'index'])->name('rekap.index');
});

require __DIR__.'/auth.php';