<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutoController;

Route::get('/', [AutoController::class, 'index'])->name('autos.index');
Route::post('/autos', [AutoController::class, 'store'])->name('autos.store');


