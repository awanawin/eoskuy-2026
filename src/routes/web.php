<?php

use App\Livewire\Auth\LoginClient;
use App\Livewire\Auth\RegisterClient;
use App\Livewire\DashboardClient; // <- Pintu gerbang Dashboard Utama Pelanggan
use App\Livewire\EventBookingWizard;
use App\Livewire\CheckoutPayment;
use App\Livewire\MyBookings;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/
Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});
/*
/ END
*/

// =========================================================================
// ROUTE FRONT-END APLIKASI EO (SISI PELANGGAN) MUTAKHIR & PRESISI
// =========================================================================

// 1. Root URL Utama: Mengarah ke Component Livewire DashboardClient (Tempat Galeri & Profil)
Route::get('/', DashboardClient::class)->name('home');

// 2. Halaman Transaksi: Formulir Pengisian Wizard Pemesanan (Standard / Custom)
Route::get('/booking-wizard', EventBookingWizard::class)->name('booking.wizard');

// 3. Halaman Invoice & Transfer Bank Manual (Menerima ID Booking Dinamis)
Route::get('/checkout/{id}', CheckoutPayment::class)->name('booking.checkout');

// 4. Modul Autentikasi Klien Mandiri
Route::get('/login', LoginClient::class)->name('login');
Route::get('/register', RegisterClient::class)->name('register');

// 5. Modul Riwayat Pemesanan Klien & Unduh Invoice PDF Resmi
Route::get('/my-bookings', MyBookings::class)->name('my-bookings');

// 6. Fitur Aksi Log Out Klien (Aman dari Keluhan Intelephense)
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
