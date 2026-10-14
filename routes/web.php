<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EintragController;

// kann ich entfernen
Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [EintragController::class, 'register']);
