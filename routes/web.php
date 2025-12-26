<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Guest\AuthController;
use App\Http\Controllers\Guest\JadwalController;
use App\Http\Controllers\Guest\PemesananController;
use App\Http\Controllers\Guest\PembayaranController;
use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Admin\SopirController;
use App\Http\Controllers\Admin\loginController;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\JadwalHarianController;
use App\Http\Controllers\Admin\JadwalTravelController;
use App\Http\Controllers\Admin\RuteTravelController;
use App\Http\Controllers\Admin\PenumpangController;
use App\Http\Controllers\Admin\PemesananAdminController;
use App\Http\Controllers\Admin\PembayaranAdminController;
use App\Http\Controllers\Admin\ManajemenUserController;
use App\Models\Mobil;

Route::get('/', [HomeController::class, 'index'])->name('guest.beranda');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/jadwalTravel', [JadwalController::class, 'jadwal'])->name('guest.jadwal');

Route::middleware('auth')->group(function () {
    Route::get('/pemesanan/{jadwalId}', [PemesananController::class, 'Pemesanan'])->name('guest.pemesanan');
    Route::get('/pemesanan/{jadwal}/kursi-terpakai', [PemesananController::class, 'getKursiTerpakai'])->name('pemesanan.kursi-terpakai');
    Route::post('/pemesanan/store', [PemesananController::class, 'storePemesanan'])->name('pemesanan.store');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'Pembayaran'])->name('guest.pembayaran');
    Route::post('/pembayaran/proses', [PembayaranController::class, 'prosesPembayaran'])->name('guest.pembayaran.proses');
    Route::get('/faktur/{id}', [PembayaranController::class, 'faktur'])->name('pemesanan.faktur');
    Route::post('/faktur/{id}/upload', [PembayaranController::class, 'uploadBukti'])->name('pemesanan.upload');
    Route::get('/etiket/{id}', [PembayaranController::class, 'etiket'])->name('pemesanan.etiket');
    Route::get('/etiket', [PembayaranController::class, 'myTicket'])->name('my.ticket');
    Route::get('/pemesanan/{id}/cetak', [PemesananController::class, 'cetak'])->name('pemesanan.cetak');
    Route::get('/pemesanan/{id}/batalkan', [PemesananController::class, 'halamanBatalkan'])->name('pemesanan.batalkan');
    Route::post('/pemesanan/{id}/batalkan', [PemesananController::class, 'prosesBatalkan'])->name('pemesanan.batalkan.proses');
    Route::get('/pemesanan/selesai/{id}', [PembayaranController::class, 'selesai'])->name('guest.selesai');
});
Route::get('/Administrator', [loginController::class, 'Login'])->name('loginAdmin.form');
Route::post('/Administrator', [loginController::class, 'LoginProses'])->name('loginAdmin.proses');
Route::post('/Administrator/logout', [LoginController::class, 'Logout'])->name('loginAdmin.logout');


Route::prefix('Administrator')
    ->name('admin.')
    ->group(function () {
        Route::get('/beranda', [HomeAdminController::class, 'index'])->name('beranda');
        // Sopir
        Route::get('/supir', [SopirController::class, 'supir'])->name('supir');
        Route::get('/tambahSupir', [SopirController::class, 'tambahSupir'])->name('tambah.supir');
        Route::post('/tambahSupir', [SopirController::class, 'storeSupir'])->name('store.supir');
        Route::get('edit/{id_supir}', [SopirController::class, 'editSupir'])->name('supir.edit');
        Route::put('update/{id_supir}', [SopirController::class, 'updateSupir'])->name('supir.update');
        Route::delete('delete/{id_supir}', [SopirController::class, 'deleteSupir'])->name('supir.delete');

        // Mobil
        Route::get('/mobil', [MobilController::class, 'Mobil'])->name('mobil');
        Route::get('/tambahMobil', [MobilController::class, 'tambahMobil'])->name('tambah.mobil');
        Route::post('/tambahMobil', [MobilController::class, 'storeMobil'])->name('store.mobil');
        Route::get('edit/{id_mobil}', [MobilController::class, 'editMobil'])->name('mobil.edit');
        Route::put('update/{id_mobil}', [MobilController::class, 'updateMobil'])->name('mobil.update');
        Route::delete('delete/{id_mobil}', [MobilController::class, 'deleteMobil'])->name('mobil.delete');

        // Jadwal Harian
        Route::get('/jadwalHarian', [JadwalHarianController::class, 'jadwalHarian'])->name('jadwal.harian');
        Route::get('/jadwalHarian/create', [JadwalHarianController::class, 'create'])->name('jadwal.harian.create');
        Route::post('/jadwalHarian/store', [JadwalHarianController::class, 'store'])->name('jadwal.harian.store');
        Route::get('/jadwalHarian/edit/{id_jadwal_harian}', [JadwalHarianController::class, 'edit'])->name('jadwal.harian.edit');
        Route::put('/jadwalHarian/update/{id_jadwal_harian}', [JadwalHarianController::class, 'update'])->name('jadwal.harian.update');
        Route::delete('/jadwalHarian/delete/{id_jadwal_harian}', [JadwalHarianController::class, 'destroy'])->name('jadwal.harian.delete');

        // Jadwal Travel
        Route::get('/jadwalTravel', [JadwalTravelController::class, 'jadwalTravel'])->name('jadwal.travel');
        Route::patch('/jadwal-travel/{id_jadwal}/toggle-status', [JadwalTravelController::class, 'toggleStatus'])->name('jadwal.travel.toggle-status');
        Route::get('/jadwalTravel/create', [JadwalTravelController::class, 'create'])->name('jadwal.travel.create');
        Route::post('/jadwalTravel/store', [JadwalTravelController::class, 'store'])->name('jadwal.travel.store');
        Route::get('/jadwalTravel/edit/{id_jadwal}', [JadwalTravelController::class, 'edit'])->name('jadwal.travel.edit');
        Route::put('/jadwalTravel/update/{id_jadwal}', [JadwalTravelController::class, 'update'])->name('jadwal.travel.update');
        Route::delete('/jadwalTravel/delete/{id_jadwal}', [JadwalTravelController::class, 'destroy'])->name('jadwal.travel.delete');

        // Rute Travel
        Route::get('/ruteTravel', [RuteTravelController::class, 'ruteTravel'])->name('rute.travel');
        Route::get('/ruteTravel/create', [RuteTravelController::class, 'create'])->name('rute.travel.create');
        Route::post('/ruteTravel/store', [RuteTravelController::class, 'store'])->name('rute.travel.store');
        Route::get('/ruteTravel/edit/{id_rute}', [RuteTravelController::class, 'edit'])->name('rute.travel.edit');
        Route::put('/ruteTravel/update/{id_rute}', [RuteTravelController::class, 'update'])->name('rute.travel.update');
        Route::delete('/ruteTravel/delete/{id_rute}', [RuteTravelController::class, 'destroy'])->name('rute.travel.delete');

        // Penumpang
        Route::get('/penumpang', [PenumpangController::class, 'penumpang'])->name('penumpang');
        Route::get('/penumpang/edit/{id_penumpang}', [PenumpangController::class, 'edit'])->name('penumpang.edit');
        Route::put('/penumpang/update/{id_penumpang}', [PenumpangController::class, 'update'])->name('penumpang.update');
        Route::delete('/penumpang/delete/{id_penumpang}', [PenumpangController::class, 'destroy'])->name('penumpang.delete');

        // Pemesanan
        Route::get('/pemesanan', [PemesananAdminController::class, 'pemesanan'])->name('pemesanan');
        Route::get('/pemesanan/cetak', [PemesananAdminController::class, 'cetakLaporan'])->name('pemesanan.cetak');
        Route::get('/pemesanan/cetak/{id_pemesanan}', [PemesananAdminController::class, 'cetakDetail'])->name('pemesanan.cetak.detail');

        // Pembayaran
        Route::get('/pembayaran', [PembayaranAdminController::class, 'pembayaran'])->name('pembayaran');
        Route::patch('/pembayaran/{id_pembayaran}/toggle-status', [PembayaranAdminController::class, 'toggleStatus'])->name('pembayaran.toggle-status');
        Route::get('/pembayaran/cetak', [PembayaranAdminController::class, 'cetakLaporan'])->name('pembayaran.cetak');
        Route::get('/pembayaran/cetak/{id_pembayaran}', [PembayaranAdminController::class, 'cetakDetail'])->name('pembayaran.cetak.detail');

        // Manajemen User
        Route::get('/users', [ManajemenUserController::class, 'users'])->name('user');
        Route::get('/users/create', [ManajemenUserController::class, 'create'])->name('user.create');
        Route::post('/users/store', [ManajemenUserController::class, 'store'])->name('user.store');
        Route::get('/users/edit/{id_user}', [ManajemenUserController::class, 'edit'])->name('user.edit');
        Route::put('/users/update/{id_user}', [ManajemenUserController::class, 'update'])->name('user.update');
        Route::delete('/users/delete/{id_user}', [ManajemenUserController::class, 'destroy'])->name('user.delete');

    });
