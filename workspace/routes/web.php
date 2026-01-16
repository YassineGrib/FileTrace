<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('documents', \App\Http\Controllers\DocumentController::class);
Route::resource('companies', \App\Http\Controllers\CompanyController::class);
