<?php
use App\Http\Controllers\Api\EventApiController;
use App\Http\Controllers\Api\SeatApiController;
use App\Http\Controllers\Api\CheckoutController;
use Illuminate\Support\Facades\Route;



Route::get('/events/{event}', [EventApiController::class,'show']);
Route::get('/events/{event}/seats', [SeatApiController::class,'index']);
  