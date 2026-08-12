<?php

use App\Http\Controllers\Api\v1\authController;
use App\Http\Controllers\Api\v1\eventController;
use App\Http\Controllers\Api\v1\ticketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function(){

    Route::post('/logout', [authController::class, 'logout'])->name('logout.register');
    Route::get('/user', [authController::class, 'user']);

    Route::post('/events', [eventController::class, 'store'])->name('events.store');
    Route::put('/events/{event}', [eventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [eventController::class, 'destroy'])->name('events.destroy');

    Route::post('/events/{event}/register', [ticketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/my', [ticketController::class, 'myTickets'])->name('tickets.mine');
    Route::get('/tickets/{ticket}', [ticketController::class, 'show'])->name('tickets.show');

});

Route::post('/register', [authController::class, 'register'])->name('event.register');
Route::post('/login', [authController::class, 'login'])->name('login.register');


Route::get('/events', [eventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [eventController::class, 'show'])->name('events.show');






