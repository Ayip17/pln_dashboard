<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GangguanController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [GangguanController::class, 'index'])->name('gangguan.index');

// CRUD Gangguan
Route::post('/gangguan/store', [GangguanController::class, 'store'])->name('gangguan.store');
Route::put('/gangguan/{id}', [GangguanController::class, 'update'])->name('gangguan.update');
Route::delete('/gangguan/{id}', [GangguanController::class, 'destroy'])->name('gangguan.destroy');
