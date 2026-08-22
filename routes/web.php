<?php

use App\Http\Controllers\POSController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Cashier Dewiza Pizza
|--------------------------------------------------------------------------
*/

// Halaman Utama Kasir (POS)
Route::get('/', [POSController::class, 'index'])->name('pos.index');

// Route Simpan Menu (POST) & Fallback GET
Route::post('/menu/store', [POSController::class, 'storeMenu'])->name('menu.store');
Route::get('/menu/store', function () {
    return redirect()->route('pos.index');
});

// Route Simpan Pesanan Transaksi (POST) & Fallback GET
Route::post('/order/store', [POSController::class, 'storeOrder'])->name('order.store');
Route::get('/order/store', function () {
    return redirect()->route('pos.index');
});

// Route Histori Transaksi & Cetak Struk PDF
Route::get('/history', [POSController::class, 'history'])->name('pos.history');
Route::get('/order/{id}/receipt', [POSController::class, 'printReceipt'])->name('order.receipt');

// Route Export Excel
Route::get('/history/export', [POSController::class, 'exportExcel'])->name('pos.export');