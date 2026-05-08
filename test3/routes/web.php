<?php

use App\Http\Controllers\GetByDateController;
use App\Http\Controllers\MetricaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/getByDate', [GetByDateController::class, 'index'])->name('metrica.getbydate');

    Route::get('/integration', function () {
        return view('integration');
    })->name('integration');
});
Route::middleware('guest')->group(function () {
    Route::get('/metrica', [MetricaController::class, 'index'])->name('metrica.add');
});

require __DIR__.'/auth.php';
