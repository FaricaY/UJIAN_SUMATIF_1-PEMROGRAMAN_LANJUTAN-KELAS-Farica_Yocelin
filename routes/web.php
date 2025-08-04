<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/students', function () {
//     return "Ini adalah halaman siswa";
// })->name('students.index');

Route::name('students.')->prefix("students")->group(function () {
    Route::get('/', [SiswaController::class, 'index'])
        ->name('index');

    Route::get('/{id}', function($id) {
    return "Selamat datang di halaman siswa dengan ID: " . $id;
})->name('show');
});