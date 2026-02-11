<?php

use App\Http\Controllers\TodolistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodolistController::class, 'index'])->name('beranda');
Route::post('/task', [TodolistController::class, 'createTask'])->name('buatTask');
Route::delete('/taskhapus/{id}', [TodolistController::class, 'deleteTask'])->name('hapusTask');
 