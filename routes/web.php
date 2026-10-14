<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnmeldeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AnmeldeController::class, 'register']);
