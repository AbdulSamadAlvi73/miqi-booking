<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\AdminBookingController;
// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [BookingController::class, 'index'])
    ->name('booking.index');

Route::get('/booking/slots', [BookingController::class, 'slots'])
    ->name('booking.slots');

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::get('/booking/review', [BookingController::class, 'review'])
    ->name('booking.review');

Route::get('/booking/payment', [PaymentController::class, 'show'])
    ->name('booking.payment');

Route::post('/booking/payment', [PaymentController::class, 'process'])
    ->name('booking.payment.process');

Route::get('/booking/{booking}/confirmation', [PaymentController::class, 'confirmation'])
    ->name('booking.confirmation');

Route::get('/booking/{booking}/calendar/google', [CalendarController::class, 'google'])
    ->name('calendar.google');

Route::get('/booking/{booking}/calendar/ics', [CalendarController::class, 'ics'])
    ->name('calendar.ics');

Route::get('/admin/bookings', [AdminBookingController::class, 'index'])
    ->name('admin.bookings');