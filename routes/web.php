<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->to('/admin');
});

Route::get('/qr/{data}.svg', App\Http\Controllers\QrCodeGenerator::class)
    ->name('qr.generate');

Route::get('/qr/print', function () {
    return view('qr-codes-print', [
        'qrcodes' => cache('qrcodes', []),
    ]);
})->name('qr.print');
