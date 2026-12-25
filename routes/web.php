<?php

use App\Http\Controllers\PacificJayaController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', [PacificJayaController::class, 'landing'])->name('landing');
Route::get('/login', [PacificJayaController::class, 'showLogin'])->name('login');
Route::post('/login', [PacificJayaController::class, 'login'])->name('login.submit');
Route::post('/logout', [PacificJayaController::class, 'logout'])->name('logout');

Route::get('/', [PacificJayaController::class, 'index'])->name('dashboard');
Route::post('/notifikasi/baca', [PacificJayaController::class, 'markNotificationsRead'])->name('notifikasi.read');

// Manajemen Akun Pengguna (Khusus Owner)
Route::post('/pengguna', [PacificJayaController::class, 'storePengguna'])->name('pengguna.store');
Route::post('/pengguna/{id_pengguna}/update', [PacificJayaController::class, 'updatePengguna'])->name('pengguna.update');
Route::post('/pengguna/{id_pengguna}/toggle', [PacificJayaController::class, 'togglePengguna'])->name('pengguna.toggle');
Route::post('/pengguna/{id_pengguna}/delete', [PacificJayaController::class, 'destroyPengguna'])->name('pengguna.destroy');

// Master Barang & Harga
Route::post('/barang', [PacificJayaController::class, 'storeBarang'])->name('barang.store');
Route::post('/barang/{kode_barang}/update', [PacificJayaController::class, 'updateBarang'])->name('barang.update');
Route::post('/barang/{kode_barang}/delete', [PacificJayaController::class, 'destroyBarang'])->name('barang.destroy');
Route::post('/harga', [PacificJayaController::class, 'updateHarga'])->name('harga.update');

// Master Supplier & Multi-Nomor Telepon
Route::post('/supplier', [PacificJayaController::class, 'storeSupplier'])->name('supplier.store');
Route::post('/supplier/{id_supplier}/update', [PacificJayaController::class, 'updateSupplier'])->name('supplier.update');
Route::post('/supplier/{id_supplier}/delete', [PacificJayaController::class, 'destroySupplier'])->name('supplier.destroy');
Route::post('/supplier/{id_supplier}/telepon', [PacificJayaController::class, 'storeTeleponSupplier'])->name('supplier.telepon.store');
Route::post('/telepon-supplier/{id_telepon}/delete', [PacificJayaController::class, 'destroyTeleponSupplier'])->name('supplier.telepon.destroy');

// Pengadaan (PO) & Penerimaan Gudang
Route::post('/po', [PacificJayaController::class, 'storePo'])->name('po.store');
Route::post('/po/{id_po}/approve', [PacificJayaController::class, 'approvePo'])->name('po.approve');
Route::post('/po/{id_po}/reject', [PacificJayaController::class, 'rejectPo'])->name('po.reject');
Route::post('/penerimaan', [PacificJayaController::class, 'storePenerimaan'])->name('penerimaan.store');

// Penjualan (Nota) & Sync CSV
Route::post('/penjualan', [PacificJayaController::class, 'storePenjualan'])->name('penjualan.store');
Route::post('/penjualan/import-csv', [PacificJayaController::class, 'importPenjualanCsv'])->name('penjualan.import_csv');
Route::get('/penjualan/template-csv', [PacificJayaController::class, 'downloadCsvTemplate'])->name('penjualan.template_csv');

// Koreksi Stok / Opname
Route::post('/koreksi', [PacificJayaController::class, 'storeKoreksi'])->name('koreksi.store');
