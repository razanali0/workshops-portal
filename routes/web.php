<?php

use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WorkshopController::class, 'home'])->name('home');
Route::get('/about', [WorkshopController::class, 'about'])->name('about');

Route::resource('workshops', WorkshopController::class);
