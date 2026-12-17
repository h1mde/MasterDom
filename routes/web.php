<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;


Route::get('/', [PageController::class, 'main'])->name('main');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::get('/contractors', [PageController::class, 'contractors'])->name('contractors');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('howItWorks');
