<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [BookingController::class, 'beranda'])->name('beranda');          // sambutan + lobby + kalender + jadwal 1 bulan
Route::get('/lobby', fn () => redirect(route('beranda') . '#lobby'))->name('lobby');   // lobby sudah menyatu di halaman utama
Route::get('/jadwal', fn () => redirect(route('beranda') . '#jadwal'))->name('booking.jadwal');

Route::get('/ajukan', [BookingController::class, 'create'])->name('booking.create');
Route::post('/ajukan', [BookingController::class, 'store'])->name('booking.store');
Route::get('/berhasil/{kode}', [BookingController::class, 'sukses'])->name('booking.sukses');
Route::get('/status', [BookingController::class, 'status'])->name('booking.status');
Route::get('/bukti/{kode}', [BookingController::class, 'bukti'])->name('booking.bukti');
Route::post('/status/{kode}/batal', [BookingController::class, 'batal'])->name('booking.batal')->middleware('throttle:10,1');

// ---------- Login admin ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/pengajuan/{booking}', [AdminController::class, 'show'])->name('show');
    Route::post('/pengajuan/{booking}/setujui', [AdminController::class, 'approve'])->name('approve');
    Route::post('/pengajuan/{booking}/tolak', [AdminController::class, 'reject'])->name('reject');
    Route::post('/pengajuan/{booking}/pindah', [AdminController::class, 'pindah'])->name('pindah');
    Route::get('/pengajuan/{booking}/file', [AdminController::class, 'download'])->name('download');

    // Rekap bulanan (semua peran)
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap');

    // Akun saya (semua peran)
    Route::get('/akun', [AccountController::class, 'edit'])->name('akun');
    Route::post('/akun/sandi', [AccountController::class, 'update'])->name('akun.sandi');

    // Kelola pengguna (admin)
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna');
    Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
    Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
    Route::post('/pengguna/{user}/password', [UserController::class, 'resetPassword'])->name('pengguna.password');
    Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('pengguna.destroy');

    // Data master: ruangan, bidang, seksi (admin)
    Route::get('/master', [MasterController::class, 'index'])->name('master');
    Route::post('/master/{jenis}', [MasterController::class, 'store'])->name('master.store')->where('jenis', 'ruangan|bidang|seksi');
    Route::put('/master/{jenis}/{id}', [MasterController::class, 'update'])->name('master.update')->where('jenis', 'ruangan|bidang|seksi')->whereNumber('id');
    Route::delete('/master/{jenis}/{id}', [MasterController::class, 'destroy'])->name('master.destroy')->where('jenis', 'ruangan|bidang|seksi')->whereNumber('id');
});
