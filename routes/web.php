<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingRequestController as AdminBookingRequestController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/availability', AvailabilityController::class)->name('availability.index');
Route::get('/book/{roomType:slug}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking-requests', [BookingController::class, 'store'])
    ->middleware('throttle:booking-requests')
    ->name('booking.store');
Route::get('/booking-received', [BookingController::class, 'received'])->name('booking.received');

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])
    ->middleware('throttle:admin-login')
    ->name('admin.login.store');
Route::post('/admin/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/bookings', [AdminBookingRequestController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{bookingRequest}/status', [AdminBookingRequestController::class, 'update'])->name('bookings.update');
});
