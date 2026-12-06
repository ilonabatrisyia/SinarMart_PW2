<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PortalPemasokController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pemasok
    Route::middleware('role:pemasok')->group(function () {
        Route::get('/portal-pemasok', [PortalPemasokController::class, 'index'])->name('portal.pemasok');
        Route::post('/portal-pemasok/{penerimaan}/konfirmasi', [PortalPemasokController::class, 'konfirmasiPengiriman'])->name('portal.pemasok.konfirmasi');
        Route::post('/portal-pemasok/pesanan/{pesanan}/kirim', [PortalPemasokController::class, 'konfirmasiPesanan'])->name('portal.pemasok.kirim');
    });

    // Barang (Pemilik & Admin Gudang)
    Route::middleware('role:pemilik,admin_gudang')->group(function () {
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::put('/barang/{kode}', [BarangController::class, 'update'])->name('barang.update');
        Route::patch('/barang/{kode}/toggle', [BarangController::class, 'toggleAktif'])->name('barang.toggle');
        Route::post('/pemasok/pesan', [PemasokController::class, 'pesan'])->name('pemasok.pesan');

        Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
        Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');

        Route::get('/pemasok', [PemasokController::class, 'index'])->name('pemasok.index');
        Route::post('/pemasok', [PemasokController::class, 'store'])->name('pemasok.store');
        Route::put('/pemasok/{pemasok}', [PemasokController::class, 'update'])->name('pemasok.update');
    });

    // Verifikasi Penerimaan (Khusus Pemilik)
    Route::middleware('role:pemilik')->group(function () {
        Route::post('/penerimaan/{penerimaan}/setujui', [PenerimaanController::class, 'setujui'])->name('penerimaan.setujui');
        Route::post('/penerimaan/{penerimaan}/tolak', [PenerimaanController::class, 'tolak'])->name('penerimaan.tolak');

        Route::post('/retur/{retur}/setujui', [ReturController::class, 'setujui'])->name('retur.setujui');
        Route::post('/retur/{retur}/tolak', [ReturController::class, 'tolak'])->name('retur.tolak');

        Route::post('/shift/{shift}/klarifikasi', [ShiftController::class, 'klarifikasi'])->name('shift.klarifikasi');
        Route::post('/penerimaan/{penerimaan}/lunasi', [PenerimaanController::class, 'lunasi'])->name('penerimaan.lunasi');
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::patch('/pengguna/{pengguna}/toggle', [PenggunaController::class, 'toggleAktif'])->name('pengguna.toggle');
        Route::post('/pengaturan/logo', [PenggunaController::class, 'updatePengaturan'])->name('pengaturan.update');
    });

    // Kasir & Pemilik
    Route::middleware('role:pemilik,kasir')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos/transaksi', [PosController::class, 'store'])->name('pos.store');
        Route::get('/transaksi/{transaksi}/struk', [PosController::class, 'struk'])->name('transaksi.struk');

        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::post('/transaksi/{transaksi}/duplikat', [TransaksiController::class, 'tandaiDuplikat'])->name('transaksi.duplikat');
        Route::post('/transaksi/{transaksi}/alasan', [TransaksiController::class, 'catatAlasan'])->name('transaksi.alasan');

        Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');
        Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');

        Route::get('/shift', [ShiftController::class, 'index'])->name('shift.index');
        Route::post('/shift/buka', [ShiftController::class, 'buka'])->name('shift.buka');
        Route::post('/shift/{shift}/tutup', [ShiftController::class, 'tutup'])->name('shift.tutup');
    });
});
