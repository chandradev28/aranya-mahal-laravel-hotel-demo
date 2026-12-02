<?php

use App\Http\Controllers\Api\V1\BookingRequestController;
use App\Http\Controllers\Api\V1\RoomTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/rooms', [RoomTypeController::class, 'index'])->name('rooms.index');
    Route::post('/booking-requests', [BookingRequestController::class, 'store'])
        ->middleware('throttle:booking-requests')
        ->name('booking-requests.store');
});
