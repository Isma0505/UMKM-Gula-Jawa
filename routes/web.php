<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriRasaController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\SearchController;
use App\Models\Produk;
use App\Models\KategoriRasa;
use App\Models\Umkm;

// Home Route
Route::get('/', function () {
    $produkTerbaru = Produk::with('umkm', 'kategoriRasa', 'fotoProduk')
        ->where('status', 'tersedia')
        ->latest()
        ->take(6)
        ->get();
    $produkPopuler = Produk::with('umkm', 'kategoriRasa', 'fotoProduk')
        ->where('status', 'tersedia')
        ->orderBy('terjual', 'desc')
        ->take(6)
        ->get();
    $kategoriList = KategoriRasa::withCount('produk')->get();
    $umkmList = Umkm::where('status', 'aktif')->take(4)->get();
    return view('welcome', compact('produkTerbaru', 'produkPopuler', 'kategoriList', 'umkmList'));
})->name('home');

// Search Routes
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/produk/populer', [SearchController::class, 'popular'])->name('search.popular');

// Public Product Routes
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/bukti', [PesananController::class, 'uploadBukti'])->name('pesanan.upload-bukti');
    Route::post('/produk/{produk}/pesan', [PesananController::class, 'store'])
        ->name('pesanan.store')
        ->middleware('customer');

    // Dashboard (only owner)
    Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // UMKM Management
    Route::resource('umkm', UmkmController::class)->except(['show']);
    Route::get('/umkm/{umkm}', [UmkmController::class, 'show'])->name('umkm.show');

    // Product Management (full CRUD for owner)
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::delete('/foto-produk/{id}', [ProdukController::class, 'deleteFoto'])->name('produk.delete-foto');

    // Kategori Rasa Management (only owner)
    Route::resource('kategori', KategoriRasaController::class);

    Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])
        ->name('pesanan.update-status');
    });
});

// Must be after /produk/create to avoid wildcard matching "create"
Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');

require __DIR__.'/auth.php';
