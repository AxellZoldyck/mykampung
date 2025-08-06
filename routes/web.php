<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
});

route::get('/dashboard', function () {
    return view('pages.dashboard');
});

Route::get('/residents', [App\Http\Controllers\ResidentController::class, 'index'])->name('residents.index');
Route::get('/residents/create', [App\Http\Controllers\ResidentController::class, 'create'])->name('residents.create');
Route::post('/residents', [App\Http\Controllers\ResidentController::class, 'store'])->name('residents.store');
Route::get('/residents/{id}/edit', [App\Http\Controllers\ResidentController::class, 'edit'])->name('residents.edit');
Route::put('/residents/{id}', [App\Http\Controllers\ResidentController::class, 'update'])->name ('residents.update');
Route::delete('/residents/{id}', [App\Http\Controllers\ResidentController::class, 'destroy'])->name('residents.destroy');
