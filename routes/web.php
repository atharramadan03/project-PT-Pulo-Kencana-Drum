<?php

use App\Http\Controllers\LaporanExportController;
use App\Livewire\BarangIndex;
use App\Livewire\BarangMasukIndex;
use App\Livewire\DashboardUtama;
use App\Livewire\LaporanIndex;
use App\Livewire\PemasokIndex;
use App\Livewire\PenggunaIndex;
use App\Livewire\ProsesDrumIndex;
use Illuminate\Support\Facades\Route;

// Halaman Utama: Otomatis arahkan ke Dashboard sesuai level_akses atau halaman login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Pengarah Otomatis (Redirector Central)
Route::get('dashboard', function () {
    if (auth()->user()?->isOwner()) {
        return redirect()->route('owner.dashboard');
    }

    return redirect()->route('gudang.dashboard');
})->middleware(['auth'])->name('dashboard');

// Profil Pengguna (dapat diakses Owner maupun Gudang)
Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Endpoint Ekspor Laporan PDF & Excel (.xlsx) untuk Owner dan Gudang
Route::middleware(['auth', 'role:owner,gudang'])
    ->prefix('laporan/ekspor')
    ->name('laporan.ekspor.')
    ->group(function () {
        Route::get('pdf', [LaporanExportController::class, 'exportPdf'])->name('pdf');
        Route::get('excel-semua', [LaporanExportController::class, 'exportAllExcel'])->name('excel-semua');
        Route::get('excel-barang-masuk', [LaporanExportController::class, 'exportBarangMasukExcel'])->name('excel-barang-masuk');
        Route::get('excel-proses', [LaporanExportController::class, 'exportProsesExcel'])->name('excel-proses');
    });

// ==========================================
// 1. RUTE KHUSUS OWNER (MASTER DATA, PENGGUNA & MONITORING)
// ==========================================
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('dashboard', DashboardUtama::class)->name('dashboard');
        Route::get('barang', BarangIndex::class)->name('barang');
        Route::get('pemasok', PemasokIndex::class)->name('pemasok');
        Route::get('pengguna', PenggunaIndex::class)->name('pengguna');
        Route::get('barang-masuk', BarangMasukIndex::class)->name('barang-masuk');
        Route::get('proses-drum', ProsesDrumIndex::class)->name('proses-drum');
        Route::get('laporan', LaporanIndex::class)->name('laporan');
    });

// ==========================================
// 2. RUTE KHUSUS GUDANG (OPERASIONAL TRANSAKSI & PROSES)
// ==========================================
Route::middleware(['auth', 'role:gudang'])
    ->prefix('gudang')
    ->name('gudang.')
    ->group(function () {
        Route::get('dashboard', DashboardUtama::class)->name('dashboard');
        Route::get('barang-masuk', BarangMasukIndex::class)->name('barang-masuk');
        Route::get('proses-drum', ProsesDrumIndex::class)->name('proses-drum');
        Route::get('laporan', LaporanIndex::class)->name('laporan');
        Route::get('barang', BarangIndex::class)->name('barang');
        Route::get('pemasok', PemasokIndex::class)->name('pemasok');
    });

require __DIR__.'/auth.php';
