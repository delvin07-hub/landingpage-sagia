<?php

use App\Http\Controllers\Api\BusinessSectorController;
use App\Http\Controllers\Api\CompanyProfileController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\MediaPostController;
use App\Http\Controllers\Api\MissionController;
use App\Http\Controllers\Api\SubsidiaryController;
use App\Http\Controllers\Api\VisionController;
use Illuminate\Support\Facades\Route;

Route::get('/company-profile', [CompanyProfileController::class,  'index']);
Route::get('/visions', [VisionController::class,          'index']);
Route::get('/missions', [MissionController::class,         'index']);
Route::get('/business-sectors', [BusinessSectorController::class,  'index']);
Route::get('/business-sectors/{id}', [BusinessSectorController::class, 'show']);
Route::get('/subsidiaries', [SubsidiaryController::class,      'index']);
Route::get('/media-posts', [MediaPostController::class,       'index']);
Route::get('/media-posts/{slug}', [MediaPostController::class,       'show']);
Route::post('/contact-messages', [ContactMessageController::class,  'store']);
