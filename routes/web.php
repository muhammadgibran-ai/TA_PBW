<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\NotaController;
use App\Http\Controllers\Admin\FakturController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\PesananController as CustomerPesananController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Admin\LaporanController;

// Landing page
Route::view('/', 'landing')->name('landing');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master - Barang
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

    // Master - Customer
    Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('/customer/create', [CustomerController::class, 'create'])->name('customer.create');
    Route::post('/customer', [CustomerController::class, 'store'])->name('customer.store');
    Route::get('/customer/{id}/edit', [CustomerController::class, 'edit'])->name('customer.edit');
    Route::put('/customer/{id}', [CustomerController::class, 'update'])->name('customer.update');
    Route::delete('/customer/{id}', [CustomerController::class, 'destroy'])->name('customer.destroy');

    // Master - Petugas
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::get('/petugas/create', [PetugasController::class, 'create'])->name('petugas.create');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::get('/petugas/{id}/edit', [PetugasController::class, 'edit'])->name('petugas.edit');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

    // Master - Supplier
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/supplier/create', [SupplierController::class, 'create'])->name('supplier.create');
    Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
    Route::get('/supplier/{id}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
    Route::put('/supplier/{id}', [SupplierController::class, 'update'])->name('supplier.update');
    Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

    // Transaksi - Nota
    Route::get('/nota', [NotaController::class, 'index'])->name('nota.index');
    Route::get('/nota/create', [NotaController::class, 'create'])->name('nota.create');
    Route::post('/nota', [NotaController::class, 'store'])->name('nota.store');
    Route::get('/nota/{id}/edit', [NotaController::class, 'edit'])->name('nota.edit');
    Route::put('/nota/{id}', [NotaController::class, 'update'])->name('nota.update');
    Route::delete('/nota/{id}', [NotaController::class, 'destroy'])->name('nota.destroy');
    Route::get('/nota/{id}/detail', [NotaController::class, 'detail'])->name('nota.detail');
    Route::get('/nota/{id}/detail/create', [NotaController::class, 'detailCreate'])->name('nota.detail.create');
    Route::post('/nota/{id}/detail', [NotaController::class, 'detailStore'])->name('nota.detail.store');
    Route::get('/nota/{notaId}/detail/{barangId}/edit', [NotaController::class, 'detailEdit'])->name('nota.detail.edit');
    Route::put('/nota/{notaId}/detail/{barangId}', [NotaController::class, 'detailUpdate'])->name('nota.detail.update');
    Route::delete('/nota/{notaId}/detail/{barangId}', [NotaController::class, 'detailDestroy'])->name('nota.detail.destroy');
    Route::get('/nota/{id}/cetak', [NotaController::class, 'cetak'])->name('nota.cetak');

    // Transaksi - Faktur
    Route::get('/faktur', [FakturController::class, 'index'])->name('faktur.index');
    Route::get('/faktur/create', [FakturController::class, 'create'])->name('faktur.create');
    Route::post('/faktur', [FakturController::class, 'store'])->name('faktur.store');
    Route::get('/faktur/{id}/edit', [FakturController::class, 'edit'])->name('faktur.edit');
    Route::put('/faktur/{id}', [FakturController::class, 'update'])->name('faktur.update');
    Route::delete('/faktur/{id}', [FakturController::class, 'destroy'])->name('faktur.destroy');
    Route::get('/faktur/{id}/detail', [FakturController::class, 'detail'])->name('faktur.detail');
    Route::get('/faktur/{id}/detail/create', [FakturController::class, 'detailCreate'])->name('faktur.detail.create');
    Route::post('/faktur/{id}/detail', [FakturController::class, 'detailStore'])->name('faktur.detail.store');
    Route::get('/faktur/{fakturId}/detail/{barangId}/edit', [FakturController::class, 'detailEdit'])->name('faktur.detail.edit');
    Route::put('/faktur/{fakturId}/detail/{barangId}', [FakturController::class, 'detailUpdate'])->name('faktur.detail.update');
    Route::delete('/faktur/{fakturId}/detail/{barangId}', [FakturController::class, 'detailDestroy'])->name('faktur.detail.destroy');
    Route::get('/faktur/{id}/cetak', [FakturController::class, 'cetak'])->name('faktur.cetak');

    // Transaksi - Pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::post('/pesanan/{id}/convert', [PesananController::class, 'convertToNota'])->name('pesanan.convert');
    Route::post('/pesanan/{id}/clean', [PesananController::class, 'clean'])->name('pesanan.clean');

    // Laporan - Laba Rugi
    Route::get('/laporan/laba-rugi', [LaporanController::class, 'labaRugi'])->name('laporan.laba-rugi');
});

// Customer routes
Route::prefix('customer')->middleware(['auth', 'customer'])->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pesanan', [CustomerPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/create', [CustomerPesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan', [CustomerPesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{id}', [CustomerPesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{id}/upload-bukti', [CustomerPesananController::class, 'uploadBukti'])->name('pesanan.uploadBukti');
});

// API routes
Route::prefix('api')->group(function () {
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/session', [SessionController::class, 'index']);
});
