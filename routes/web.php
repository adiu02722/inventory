<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalProduk = \App\Models\Product::count();
    $totalStok = \App\Models\Product::sum(DB::raw('stock * price'));
    $totalUser = \App\Models\User::count();
    $stokRendah = \App\Models\Product::where('stock', '<=', 10)->get();
    $pergerakanStok = collect()
        ->merge(\App\Models\StockIn::with('product', 'user')->orderByDesc('created_at')->take(5)->get()->map(function($item){
            return [
                'produk' => $item->product->name ?? '-',
                'tipe' => 'Masuk',
                'jumlah' => $item->qty,
                'pengguna' => $item->user->name ?? '-',
                'waktu' => $item->created_at,
            ];
        }))
        ->merge(\App\Models\StockOut::with('product', 'user')->orderByDesc('created_at')->take(5)->get()->map(function($item){
            return [
                'produk' => $item->product->name ?? '-',
                'tipe' => 'Keluar',
                'jumlah' => $item->qty,
                'pengguna' => $item->user->name ?? '-',
                'waktu' => $item->created_at,
            ];
        }))
        ->sortByDesc('waktu')->take(5);
    return view('dashboard', compact('totalProduk', 'totalStok', 'totalUser', 'stokRendah', 'pergerakanStok'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    // Produk hanya untuk admin
    Route::resource('products', ProductController::class)->middleware('can:isAdmin');
    // Laporan untuk semua user
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    // Scan QR for stock management
    Route::get('products/scan', [ProductController::class, 'scan'])->name('products.scan');
    Route::post('products/scan-barcode', [ProductController::class, 'scanBarcode'])->name('products.scan-barcode');
    Route::post('products/process-scan', [ProductController::class, 'processScan'])->name('products.process-scan');
});

// Barcode routes - public for image display, protected for downloads
Route::get('products/{id}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
Route::middleware(['auth'])->group(function () {
    Route::get('products/{id}/download-barcode', [ProductController::class, 'downloadBarcode'])->name('products.download-barcode')->middleware('can:isAdmin');
    Route::post('products/download-multiple-barcodes', [ProductController::class, 'downloadMultipleBarcodes'])->name('products.download-multiple-barcodes')->middleware('can:isAdmin');
});

require __DIR__.'/auth.php';
