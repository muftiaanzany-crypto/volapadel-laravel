<?php

/*
|--------------------------------------------------------------------------
| Web Routes — VolaPadel (Platform Reservasi & Booking Lapangan Padel)
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OpenMatchController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

// Halaman Publik: Landing, Lapangan, Jadwal Live, Perlengkapan & Pelatih, Open Match
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lapangan', [CourtController::class, 'index'])->name('courts.index');
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedule.index');
Route::get('/open-match', [OpenMatchController::class, 'index'])->name('matches.index');
Route::get('/perlengkapan', [CatalogController::class, 'index'])->name('catalog.index');

// JSON Endpoints untuk Live Slot Picker & Validasi Promo
Route::get('/api/slots', [ScheduleController::class, 'slotsJson'])->name('api.slots');
Route::get('/api/promo/check', [ScheduleController::class, 'validatePromo'])->name('api.promo');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Terproteksi (Member & Admin Klub)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Booking & Reservasi Lapangan
    Route::get('/reservasi', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking/baru', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/reservasi', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/reservasi/{id}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/reservasi/{id}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/reservasi/{id}', [BookingController::class, 'update'])->name('bookings.update');
    Route::patch('/reservasi/{id}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::post('/reservasi/{id}/checkin', [BookingController::class, 'checkin'])->name('bookings.checkin');
    Route::delete('/reservasi/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    // Gabung / Keluar Open Match
    Route::post('/open-match/{id}/join', [OpenMatchController::class, 'join'])->name('matches.join');
    Route::delete('/open-match/{id}/leave', [OpenMatchController::class, 'leave'])->name('matches.leave');

    // Manajemen Lapangan (Admin)
    Route::get('/lapangan/tambah', [CourtController::class, 'create'])->name('courts.create');
    Route::post('/lapangan', [CourtController::class, 'store'])->name('courts.store');
    Route::get('/lapangan/{id}/edit', [CourtController::class, 'edit'])->name('courts.edit');
    Route::put('/lapangan/{id}', [CourtController::class, 'update'])->name('courts.update');
    Route::delete('/lapangan/{id}', [CourtController::class, 'destroy'])->name('courts.destroy');

    // Manajemen Perlengkapan & Pelatih (Admin)
    Route::post('/perlengkapan/item', [CatalogController::class, 'storeEquipment'])->name('catalog.equipment.store');
    Route::delete('/perlengkapan/item/{id}', [CatalogController::class, 'destroyEquipment'])->name('catalog.equipment.destroy');
    Route::post('/perlengkapan/pelatih', [CatalogController::class, 'storeCoach'])->name('catalog.coach.store');
    Route::delete('/perlengkapan/pelatih/{id}', [CatalogController::class, 'destroyCoach'])->name('catalog.coach.destroy');
});
