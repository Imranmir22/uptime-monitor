<?php

use App\Http\Controllers\MonitorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MonitorController::class, 'index'])->name('home');
Route::get('/clients/{client}/websites', [MonitorController::class, 'websites'])->name('clients.websites');
