<?php

use App\Http\Controllers\CapitalController;
use Illuminate\Support\Facades\Route;

Route::get('/capitals/catalog', [CapitalController::class, 'catalog'])
    ->name('capitals.catalog');
Route::resource('capitals', CapitalController::class);
Route::redirect('/', '/capitals');
Route::resource('capitals', CapitalController::class);
Route::view('/about', 'about')->name('about');