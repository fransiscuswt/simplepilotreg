<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PilotsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pilots', [PilotsController::class, 'index'])->name('pilots.index');