<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/bookings', [BookingController::class,'index']);
Route::post('/bookings', [BookingController::class,'store']);
Route::get('/bookings/{booking}', [BookingController::class,'show']);
Route::patch('/bookings/{booking}/status', [BookingController::class,'updateStatus']);
Route::delete('/bookings/{booking}', [BookingController::class,'destroy']);
Route::post('/bookings/{booking}/proof', [BookingController::class,'updateProof']);
