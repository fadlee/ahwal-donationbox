<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/qr/{data}.svg', App\Http\Controllers\QrCodeGenerator::class)
    ->name('qr.generate');
