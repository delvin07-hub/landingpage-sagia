<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BusinessSectorController;
use App\Http\Controllers\VisionMissionController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/bisnis-kami', [BusinessSectorController::class, 'index'])->name('business-sectors.index');
Route::get('/bisnis-kami/{id}', [BusinessSectorController::class, 'show'])->name('business-sectors.show');

Route::get('/visi-misi', [VisionMissionController::class, 'index'])->name('vision-mission.index');

Route::get('/media', [MediaController::class, 'index'])->name('media.index');
Route::get('/media/{slug}', [MediaController::class, 'show'])->name('media.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
